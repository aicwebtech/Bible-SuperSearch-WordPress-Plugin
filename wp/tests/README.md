# Tests for `wp/php`

PHPUnit coverage for the WordPress-specific code of the plugin: the REST API
proxy (`ApiProxy`), its reachability check (`ApiProxyCheck`), and the WordPress
bindings of `Options` and `Shortcodes`.

The platform-agnostic library has its own suite in `com_test/php/tests`. Keep the
two apart: tests of WordPress-bound code belong here, never under `com_test`.

## Running

```sh
cd wp/tests
./run-tests.sh                          # whole suite
./run-tests.sh --filter ApiProxyCheck   # arguments are passed through to phpunit
PHP_BIN=php7.3 ./run-tests.sh           # run against another PHP build
./run-tests-all.sh                      # every supported PHP that is installed
```

The runner works the same way as `com_test/php/run-tests.sh`:
- PHPUnit is a standalone PHAR, downloaded on first run into `wp/tests/bin/` (git-ignored).
- PHP 8.2+ uses PHPUnit 11.5 with `phpunit.xml`; PHP 7.3–8.1 uses PHPUnit 9.6 with `phpunit-9.xml`. Keep the two configs in step.
- Declare data providers with both `#[DataProvider]` and a `@dataProvider` doc-comment, and stick to PHP 7.3 syntax.
- The suite is strict: stray output, notices and warnings fail the run.
- A test for broken code should fail, not skip.

## WordPress is not loaded

The suite runs offline, without WordPress or a database.
`Support/WordPress.php` stubs only the WordPress functions and classes the code
under test calls, such as `get_option`, `apply_filters`, `wp_remote_get`,
`WP_REST_Request`, `WP_REST_Response` and `WP_Error`. All their state lives in
`Support\WP`, which each test resets in `setUp()`:

```php
WP::reset();
WP::$site_url = 'https://www.example.org/wordpress';      // site_url()
WP::$remote_response = WP::response(403, 'Forbidden');    // wp_remote_get()
add_filter('rest_authentication_errors', $callback);      // honoured by apply_filters()
```

The stubs only mimic the behaviour the plugin relies on. When covering new code,
add the stubs it needs and match WordPress's behaviour; header names in
`WP_REST_Request`, for example, are canonicalised the same way WordPress does it.

`Support\TestOptions` is the plugin's real `Options` with API requests answered
from `$api_response`, recorded in `$api_requests`, and statics coming from
`$statics_fixture`. `TestOptions::install()` makes it the instance that
`Options::getInstance()` returns, so `ApiProxy`, `Shortcodes` and the rest use it:

```php
$options = TestOptions::install(['apiProxy' => false]);   // stored options
$options->api_response = ['status' => 404, 'body' => '{"errors":["No results"]}'];
```

Call `TestOptions::uninstall()` in `tearDown()`.

## Layout

| Path | Contents |
| --- | --- |
| `phpunit.xml`, `phpunit-9.xml` | Suite configuration |
| `bootstrap.php` | Loads the stubs and registers the plugin's autoloader |
| `Support/WordPress.php` | WordPress stubs, and their state (`Support\WP`) |
| `Support/TestOptions.php` | Offline `Options` |
| `Unit/` | The tests, namespace `BibleSuperSearch\WordPress\Tests\Unit`, `Test.php` suffix |

Not covered: anything that needs a real WordPress, such as rendering the full
shortcode, the admin pages and the streamed file passthrough. Check those
manually in the live install (see CLAUDE.md).
