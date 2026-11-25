<?php

/**
 * Minimal stand-ins for the WordPress functions and classes used by the code under test.
 *
 * WordPress is not loaded: these stubs keep the suite fast and offline.  They mimic only
 * the behaviour the plugin relies on, so add to them as more code is covered.  All state
 * lives in WP, which each test resets.
 */

namespace BibleSuperSearch\WordPress\Tests\Support {

    class WP
    {
        /** @var array Stored options: get_option() / update_option() */
        public static $options = [];

        /** @var array Filter callbacks: hook => [callable, ...] */
        public static $filters = [];

        /** @var int Current user ID */
        public static $user_id = 0;

        /** @var bool Result of current_user_can() */
        public static $user_can = true;

        public static $home_url = 'https://example.com';
        public static $site_url = 'https://example.com';

        /** @var array|\WP_Error Response returned by wp_remote_get() */
        public static $remote_response = null;

        /** @var array[] Requests passed to wp_remote_get(): each [url, args] */
        public static $remote_requests = [];

        /** @var array[] Routes passed to register_rest_route(): each [namespace, route, args] */
        public static $routes = [];

        /** @var object|null Result of get_current_screen() */
        public static $screen = null;

        public static function reset()
        {
            static::$options         = ['permalink_structure' => '/%postname%/'];
            static::$filters         = [];
            static::$user_id         = 0;
            static::$user_can        = true;
            static::$home_url        = 'https://example.com';
            static::$site_url        = 'https://example.com';
            static::$remote_response = static::response(200, '{"ok":true}');
            static::$remote_requests = [];
            static::$routes          = [];
            static::$screen          = null;
        }

        /**
         * Builds a wp_remote_get() style response
         */
        public static function response($code, $body)
        {
            return ['response' => ['code' => $code, 'message' => ''], 'body' => $body, 'headers' => []];
        }
    }
}

namespace {

    use BibleSuperSearch\WordPress\Tests\Support\WP;

    define('ABSPATH', __DIR__ . '/');
    define('ARRAY_A', 'ARRAY_A');

    class WP_Error
    {
        protected $code;
        protected $message;
        protected $data;

        public function __construct($code = '', $message = '', $data = '')
        {
            $this->code    = $code;
            $this->message = $message;
            $this->data    = $data;
        }

        public function get_error_code()
        {
            return $this->code;
        }

        public function get_error_message()
        {
            return $this->message;
        }

        public function get_error_data()
        {
            return $this->data;
        }
    }

    class WP_REST_Request
    {
        protected $method;
        protected $route;
        protected $headers = [];
        protected $params  = ['URL' => [], 'GET' => [], 'POST' => [], 'JSON' => null];

        public function __construct($method = 'GET', $route = '')
        {
            $this->method = strtoupper($method);
            $this->route  = $route;
        }

        public function get_method()
        {
            return $this->method;
        }

        /** As WordPress: header names are lower case, with underscores for dashes */
        public static function canonicalize_header_name($key)
        {
            return str_replace('-', '_', strtolower($key));
        }

        public function set_header($key, $value)
        {
            $this->headers[static::canonicalize_header_name($key)] = [$value];
        }

        public function get_header($key)
        {
            $key = static::canonicalize_header_name($key);
            return isset($this->headers[$key]) ? implode(',', $this->headers[$key]) : null;
        }

        public function set_url_params($params)
        {
            $this->params['URL'] = $params;
        }

        public function set_query_params($params)
        {
            $this->params['GET'] = $params;
        }

        public function get_query_params()
        {
            return $this->params['GET'];
        }

        public function set_body_params($params)
        {
            $this->params['POST'] = $params;
        }

        public function get_body_params()
        {
            return $this->params['POST'];
        }

        /** Sets a JSON body, as sent with Content-Type: application/json */
        public function set_json_params($params)
        {
            $this->params['JSON'] = $params;
        }

        public function get_json_params()
        {
            return $this->params['JSON'];
        }

        /** As WordPress: JSON, then POST, then GET, then URL params */
        public function get_param($key)
        {
            foreach(['JSON', 'POST', 'GET', 'URL'] as $type) {
                if(is_array($this->params[$type]) && array_key_exists($key, $this->params[$type])) {
                    return $this->params[$type][$key];
                }
            }

            return null;
        }
    }

    class WP_REST_Response
    {
        protected $data;
        protected $status;

        public function __construct($data = null, $status = 200, $headers = [])
        {
            $this->data   = $data;
            $this->status = $status;
        }

        public function get_data()
        {
            return $this->data;
        }

        public function get_status()
        {
            return $this->status;
        }
    }

    function get_option($name, $default = false)
    {
        return array_key_exists($name, WP::$options) ? WP::$options[$name] : $default;
    }

    function update_option($name, $value)
    {
        WP::$options[$name] = $value;
        return true;
    }

    function delete_option($name)
    {
        unset(WP::$options[$name]);
        return true;
    }

    function add_filter($hook, $callback)
    {
        WP::$filters[$hook][] = $callback;
        return true;
    }

    function add_action($hook, $callback)
    {
        return add_filter($hook, $callback);
    }

    function apply_filters($hook, $value)
    {
        $args = func_get_args();

        foreach(isset(WP::$filters[$hook]) ? WP::$filters[$hook] : [] as $callback) {
            $args[1] = $value = call_user_func_array($callback, array_slice($args, 1));
        }

        return $value;
    }

    function get_current_user_id()
    {
        return WP::$user_id;
    }

    function wp_set_current_user($id)
    {
        WP::$user_id = (int) $id;
    }

    function current_user_can($capability)
    {
        return WP::$user_can;
    }

    function trailingslashit($value)
    {
        return untrailingslashit($value) . '/';
    }

    function untrailingslashit($value)
    {
        return rtrim($value, '/\\');
    }

    function home_url($path = '')
    {
        return WP::$home_url . ($path ? '/' . ltrim($path, '/') : '');
    }

    function site_url($path = '')
    {
        return WP::$site_url . ($path ? '/' . ltrim($path, '/') : '');
    }

    function rest_url($path = '')
    {
        return home_url('wp-json/' . ltrim($path, '/'));
    }

    function register_rest_route($namespace, $route, $args)
    {
        WP::$routes[] = [$namespace, $route, $args];
        return true;
    }

    function is_wp_error($thing)
    {
        return $thing instanceof WP_Error;
    }

    function wp_remote_get($url, $args = [])
    {
        WP::$remote_requests[] = [$url, $args];
        return WP::$remote_response;
    }

    function wp_remote_retrieve_response_code($response)
    {
        return is_array($response) ? $response['response']['code'] : '';
    }

    function wp_remote_retrieve_body($response)
    {
        return is_array($response) ? $response['body'] : '';
    }

    function get_current_screen()
    {
        return WP::$screen;
    }

    function get_locale()
    {
        return 'en_US';
    }

    function esc_html($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }

    function esc_attr($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }

    // Landing pages are looked up with SQL; no database here
    $GLOBALS['wpdb'] = new class {
        public $prefix = 'wp_';

        public function get_results($sql, $output = null)
        {
            return [];
        }
    };
}
