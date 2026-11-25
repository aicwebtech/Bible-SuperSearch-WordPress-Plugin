<?php

namespace BibleSuperSearch\WordPress\Tests\Unit;

use BibleSuperSearch\WordPress\ApiProxy;
use BibleSuperSearch\WordPress\Tests\Support\TestOptions;
use BibleSuperSearch\WordPress\Tests\Support\WP;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * ApiProxy - the REST routes relaying the client's API requests.
 */
class ApiProxyTest extends TestCase
{
    protected $options;

    protected function setUp(): void
    {
        WP::reset();
        $this->options = TestOptions::install();
    }

    protected function tearDown(): void
    {
        TestOptions::uninstall();
    }

    protected function makeRequest($method, $action = null, $version = null, array $headers = [])
    {
        $request = new \WP_REST_Request($method, '/biblesupersearch/v1/api');
        $request->set_url_params(array_filter(['bss_action' => $action, 'bss_version' => $version]));

        foreach($headers as $name => $value) {
            $request->set_header($name, $value);
        }

        return $request;
    }

    public function testRoutesUseThePermissionCheck()
    {
        ApiProxy::registerRoutes();

        $this->assertCount(2, WP::$routes);

        foreach(WP::$routes as $route) {
            $this->assertSame('biblesupersearch/v1', $route[0]);
            $this->assertSame([ApiProxy::class, 'permissionCheck'], $route[2]['permission_callback']);
        }

        $this->assertSame(['GET', 'POST'], WP::$routes[0][2]['methods']);
        $this->assertSame('/proxy_check', WP::$routes[1][1]);
    }

    public function testProxyCheckRouteAnswersWithoutTheApi()
    {
        ApiProxy::registerRoutes();

        $this->assertSame(['ok' => true], call_user_func(WP::$routes[1][2]['callback']));
        $this->assertSame([], $this->options->api_requests);
    }

    public function testClientUrlIsTheRestNamespaceWithATrailingSlash()
    {
        $this->assertSame('https://example.com/wp-json/biblesupersearch/v1/', ApiProxy::getUrl());
    }

    public static function permittedHeaders()
    {
        return [
            'same-origin'            => [['Sec-Fetch-Site' => 'same-origin']],
            'opened directly'        => [['Sec-Fetch-Site' => 'none']],
            'Origin is home_url'     => [['Origin' => 'https://example.com']],
            'Origin is site_url'     => [['Origin' => 'https://wp.example.com']],
            'no browser headers'     => [[]],
        ];
    }

    /**
     * @dataProvider permittedHeaders
     */
    #[DataProvider('permittedHeaders')]
    public function testOwnPagesArePermitted($headers)
    {
        WP::$site_url = 'https://wp.example.com/wordpress';

        $this->assertTrue(ApiProxy::permissionCheck($this->makeRequest('GET', 'books', null, $headers)));
    }

    public static function refusedHeaders()
    {
        return [
            'cross-site'          => [['Sec-Fetch-Site' => 'cross-site']],
            'same-site'           => [['Sec-Fetch-Site' => 'same-site', 'Origin' => 'https://sub.example.com']],
            'foreign Origin'      => [['Origin' => 'https://evil.example']],
            'other scheme Origin' => [['Origin' => 'http://example.com']],
        ];
    }

    /**
     * @dataProvider refusedHeaders
     */
    #[DataProvider('refusedHeaders')]
    public function testOtherWebsitesAreRefused($headers)
    {
        $result = ApiProxy::permissionCheck($this->makeRequest('POST', 'query', null, $headers));

        $this->assertInstanceOf(\WP_Error::class, $result);
        $this->assertSame('rest_forbidden', $result->get_error_code());
        $this->assertSame(['status' => 403], $result->get_error_data());
    }

    public function testJsonActionIsRelayedWithItsStatus()
    {
        $body = ['results' => [], 'errors' => ['No results'], 'error_level' => 4];
        $this->options->api_response = ['status' => 404, 'body' => json_encode($body)];

        $response = ApiProxy::handle($this->makeRequest('GET', 'query'));

        $this->assertInstanceOf(\WP_REST_Response::class, $response);
        $this->assertSame(404, $response->get_status());
        $this->assertSame($body, $response->get_data());

        list($url, , $method, $ignore_errors) = $this->options->api_requests[0];
        $this->assertSame('https://api.biblesupersearch.com/api', $url);
        $this->assertSame('GET', $method);
        $this->assertTrue($ignore_errors);
    }

    public function testVersionedActionUrl()
    {
        ApiProxy::handle($this->makeRequest('GET', 'audio_check', 'v2'));

        $this->assertSame('https://api.biblesupersearch.com/api/v2/audio_check', $this->options->api_requests[0][0]);
    }

    public function testQueryBodyAndJsonParamsAreMerged()
    {
        $request = $this->makeRequest('POST', 'query');
        $request->set_query_params(['reference' => 'Rom 1', 'bible' => 'kjv']);
        $request->set_body_params(['search' => 'faith']);
        $request->set_json_params(['bible' => 'bbe', 'whole_words' => true]);

        ApiProxy::handle($request);

        $data = $this->options->api_requests[0][1];
        $this->assertSame('Rom 1', $data['reference']);
        $this->assertSame('faith', $data['search']);
        $this->assertSame('bbe', $data['bible']);
        $this->assertTrue($data['whole_words']);
    }

    public function testWordPressParamsAreNotRelayed()
    {
        $request = $this->makeRequest('GET', 'query');
        $request->set_query_params([
            'reference'   => 'Rom 1',
            'rest_route'  => '/biblesupersearch/v1/api',
            'bss_action'  => 'query',
            'bss_version' => 'v2',
            '_jsonp'      => 'cb',
            '_envelope'   => '1',
            '_fields'     => 'results',
            '_embed'      => '1',
            '_method'     => 'DELETE',
            '_wpnonce'    => 'abc',
            '_locale'     => 'user',
        ]);

        ApiProxy::handle($request);

        $data = $this->options->api_requests[0][1];
        unset($data['domain']);
        $this->assertSame(['reference' => 'Rom 1'], $data);
    }

    public function testDomainComesFromSiteUrl()
    {
        WP::$site_url = 'https://www.bible.example.org/wordpress';

        $request = $this->makeRequest('GET', 'books');
        $request->set_query_params(['domain' => 'evil.example']);

        ApiProxy::handle($request);

        $this->assertSame('bible.example.org', $this->options->api_requests[0][1]['domain']);
    }

    public function testUnsupportedActionIsNotFound()
    {
        $response = ApiProxy::handle($this->makeRequest('GET', 'requirements'));

        $this->assertSame(404, $response->get_status());
        $this->assertSame(['Unsupported action'], $response->get_data()['errors']);
        $this->assertSame([], $this->options->api_requests);
    }

    public function testStaticsAreServedFromTheCache()
    {
        $response = ApiProxy::handle($this->makeRequest('GET', 'statics'));

        $this->assertSame(200, $response->get_status());
        $this->assertSame($this->options->statics_fixture, $response->get_data()['results']);
        $this->assertSame([], $this->options->api_requests);
    }

    public function testRawActionIsStreamedWithTheSiteDomain()
    {
        $request = $this->makeRequest('GET', 'audio', 'v2');
        $request->set_query_params(['bible' => 'kjv', 'book' => '1B', 'chapter_verse' => '1', '_fields' => 'x', 'domain' => 'evil.example']);

        ApiProxy::handle($request);

        $this->assertCount(1, $this->options->streams);
        $stream = $this->options->streams[0];
        $this->assertSame('https://api.biblesupersearch.com/api/v2/audio', $stream['url']);
        $this->assertSame('GET', $stream['method']);
        $this->assertSame(['bible' => 'kjv', 'book' => '1B', 'chapter_verse' => '1', 'domain' => 'example.com'], $stream['data']);
        $this->assertSame([], $this->options->api_requests, 'Files are streamed, not buffered');
    }

    public function testUnreachableApiOnARawActionIsABadGateway()
    {
        $response = ApiProxy::handle($this->makeRequest('POST', 'download'));

        $this->assertSame(502, $response->get_status());
        $this->assertSame(5, $response->get_data()['error_level']);
    }

    public static function headRequests()
    {
        return [
            'raw action'     => ['download', null, 200],
            'versioned raw'  => ['audio', 'v2', 200],
            'json action'    => ['query', null, 200],
            'unsupported'    => ['requirements', null, 404],
        ];
    }

    /**
     * @dataProvider headRequests
     */
    #[DataProvider('headRequests')]
    public function testHeadIsAnsweredWithoutTheApi($action, $version, $status)
    {
        $response = ApiProxy::handle($this->makeRequest('HEAD', $action, $version));

        $this->assertSame($status, $response->get_status());
        $this->assertNull($response->get_data());
        $this->assertSame([], $this->options->api_requests);
        $this->assertSame([], $this->options->streams);
    }
}
