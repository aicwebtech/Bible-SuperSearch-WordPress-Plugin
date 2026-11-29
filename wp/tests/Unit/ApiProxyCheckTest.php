<?php

namespace BibleSuperSearch\WordPress\Tests\Unit;

use BibleSuperSearch\WordPress\ApiProxyCheck;
use BibleSuperSearch\WordPress\Tests\Support\TestOptions;
use BibleSuperSearch\WordPress\Tests\Support\WP;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * ApiProxyCheck - detecting a REST API blocked to visitors who are not logged in.
 */
class ApiProxyCheckTest extends TestCase
{
    protected function setUp(): void
    {
        WP::reset();
        TestOptions::install();
    }

    protected function tearDown(): void
    {
        TestOptions::uninstall();
    }

    protected function blockAnonymousRest()
    {
        add_filter('rest_authentication_errors', function($result) {
            return get_current_user_id() ? $result : new \WP_Error('rest_not_logged_in', 'Only logged-in users', ['status' => 401]);
        });
    }

    public function testNoStatusBeforeTheFirstCheck()
    {
        $this->assertSame(['state' => null, 'checked' => 0, 'detail' => ''], ApiProxyCheck::getStatus());
        $this->assertFalse(ApiProxyCheck::isBlocked());
    }

    public function testReachableRestApiIsOk()
    {
        $status = ApiProxyCheck::run();

        $this->assertSame('ok', $status['state']);
        $this->assertFalse(ApiProxyCheck::isBlocked());

        list($url, $args) = WP::$remote_requests[0];
        $this->assertSame('https://example.com/wp-json/biblesupersearch/v1/proxy_check', $url);
        $this->assertSame('same-origin', $args['headers']['Sec-Fetch-Site']);
    }

    public function testResultIsStoredWithItsTime()
    {
        $before = time();
        ApiProxyCheck::run();

        $stored = get_option(ApiProxyCheck::OPTION_INDEX);
        $this->assertSame('ok', $stored['state']);
        $this->assertGreaterThanOrEqual($before, $stored['checked']);
    }

    public function testRestRestrictedToLoggedInUsersIsBlockedWithoutALoopback()
    {
        WP::$user_id = 7; // an admin is logged in while the check runs
        $this->blockAnonymousRest();

        $status = ApiProxyCheck::run();

        $this->assertSame('blocked', $status['state']);
        $this->assertStringContainsString('rest_not_logged_in', $status['detail']);
        $this->assertTrue(ApiProxyCheck::isBlocked());
        $this->assertSame([], WP::$remote_requests);
        $this->assertSame(7, get_current_user_id(), 'The current user is restored');
    }

    public static function loopbackResponses()
    {
        return [
            'unauthorised'        => [401, '{"code":"rest_forbidden"}', 'blocked'],
            'forbidden'           => [403, 'Forbidden', 'blocked'],
            'not found'           => [404, '<html>Not Found</html>', 'blocked'],
            'not the route'       => [200, '<html>Home page</html>', 'blocked'],
            'wrong JSON'          => [200, '{"ok":false}', 'blocked'],
            'server error'        => [500, 'Internal Server Error', 'unknown'],
        ];
    }

    /**
     * @dataProvider loopbackResponses
     */
    #[DataProvider('loopbackResponses')]
    public function testLoopbackResponse($code, $body, $state)
    {
        WP::$remote_response = WP::response($code, $body);

        $status = ApiProxyCheck::run();

        $this->assertSame($state, $status['state']);
        $this->assertStringContainsString((string) $code, $status['detail']);
    }

    public function testFailedLoopbackIsUnknownNotBlocked()
    {
        WP::$remote_response = new \WP_Error('http_request_failed', 'cURL error 7: Failed to connect');

        $status = ApiProxyCheck::run();

        $this->assertSame('unknown', $status['state']);
        $this->assertStringContainsString('Failed to connect', $status['detail']);
        $this->assertFalse(ApiProxyCheck::isBlocked());
    }

    public function testFreshResultIsNotRechecked()
    {
        update_option(ApiProxyCheck::OPTION_INDEX, ['state' => 'blocked', 'checked' => time() - 60, 'detail' => '']);

        $this->assertSame('blocked', ApiProxyCheck::runIfStale()['state']);
        $this->assertSame([], WP::$remote_requests);
    }

    public function testStaleResultIsRechecked()
    {
        update_option(ApiProxyCheck::OPTION_INDEX, ['state' => 'blocked', 'checked' => time() - ApiProxyCheck::MAX_AGE - 1, 'detail' => '']);

        $this->assertSame('ok', ApiProxyCheck::runIfStale()['state']);
        $this->assertCount(1, WP::$remote_requests);
    }

    public function testMissingResultIsChecked()
    {
        ApiProxyCheck::runIfStale();

        $this->assertCount(1, WP::$remote_requests);
    }

    protected function onSettingsPage()
    {
        WP::$screen = (object) ['id' => 'toplevel_page_biblesupersearch'];
    }

    public function testBlockedNoticeOnTheSettingsPage()
    {
        $this->onSettingsPage();
        update_option(ApiProxyCheck::OPTION_INDEX, ['state' => 'blocked', 'checked' => time(), 'detail' => 'HTTP <403>']);

        $this->expectOutputRegex('#notice-error.*/wp-json/biblesupersearch/.*Details: HTTP &lt;403&gt;#s');
        ApiProxyCheck::adminNotice();
    }

    public function testUnknownNoticeOnTheSettingsPage()
    {
        $this->onSettingsPage();
        update_option(ApiProxyCheck::OPTION_INDEX, ['state' => 'unknown', 'checked' => time(), 'detail' => '']);

        $this->expectOutputRegex('#notice-warning#');
        ApiProxyCheck::adminNotice();
    }

    public static function silentNotices()
    {
        return [
            'ok'                 => ['toplevel_page_biblesupersearch', 'ok', true, true],
            'other admin page'   => ['dashboard', 'blocked', true, true],
            'no screen'          => [null, 'blocked', true, true],
            'proxy disabled'     => ['toplevel_page_biblesupersearch', 'blocked', false, true],
            'not an admin'       => ['toplevel_page_biblesupersearch', 'blocked', true, false],
        ];
    }

    /**
     * @dataProvider silentNotices
     */
    #[DataProvider('silentNotices')]
    public function testNoNotice($screen, $state, $proxy, $user_can)
    {
        WP::$screen = $screen ? (object) ['id' => $screen] : null;
        WP::$user_can = $user_can;
        TestOptions::install(['apiProxy' => $proxy]);
        update_option(ApiProxyCheck::OPTION_INDEX, ['state' => $state, 'checked' => time(), 'detail' => '']);

        $this->expectOutputString('');
        ApiProxyCheck::adminNotice();
    }
}
