<?php

namespace BibleSuperSearch\WordPress\Tests\Support;

use BibleSuperSearch\WordPress\Options;

/**
 * The plugin's Options, kept offline: API requests are recorded and answered with
 * a canned response, raw (file) actions are recorded but never streamed, and
 * getStatics() returns a fixture.
 *
 * install() makes it the instance Options::getInstance() returns, so the code under
 * test uses it.
 */
class TestOptions extends Options
{
    /** @var array[] Requests passed to _apiRequest(): each [url, data, method, ignore_errors] */
    public $api_requests = [];

    /** @var array Response returned by _apiRequest() (merged over a 200 JSON default) */
    public $api_response = [];

    /** @var array|false Statics returned by getStatics() */
    public $statics_fixture = ['version' => '5.0.0', 'timestamp' => 1700000000, 'bibles' => []];

    /**
     * @param array $stored options as stored in the database (merged over the defaults)
     */
    public static function install(array $stored = [])
    {
        static::$instance = null;
        $options = new static();

        if($stored) {
            update_option('biblesupersearch_options', array_replace($options->getDefaultOptions(), $stored));
        }

        static::$instance = $options;
        return $options;
    }

    public static function uninstall()
    {
        static::$instance = null;
    }

    public function getStatics($force = FALSE)
    {
        return $this->statics_fixture;
    }

    protected function _apiRequest($url, $data, $method = 'POST', $ignore_errors = FALSE)
    {
        $this->api_requests[] = [$url, $data, $method, $ignore_errors];

        $this->last_api_response = array_replace([
            'body'              => json_encode(['results' => [], 'errors' => [], 'error_level' => 0]),
            'status'            => 200,
            'headers'           => [],
            'method_used'       => 'Test',
            'methods_attempted' => ['Test'],
            'curl_info'         => null,
        ], $this->api_response);

        return $this->last_api_response;
    }

    /** @var array[] Raw (file) actions passed to apiStream() */
    public $streams = [];

    /**
     * Overridden to keep the suite offline - records the raw action, and reports
     * the API as unreachable: on success ApiProxy::handle() would exit()
     */
    public function apiStream($raw)
    {
        $this->streams[] = $raw;
        return FALSE;
    }

    /* ---- test-only accessors for protected members ---- */

    public function callApiDomain()
    {
        return $this->_apiDomain();
    }

    public function getOptionsList()
    {
        return $this->options_list;
    }
}
