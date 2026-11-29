<?php

namespace BibleSuperSearch\WordPress\Tests\Unit;

use BibleSuperSearch\WordPress\ApiProxyCheck;
use BibleSuperSearch\WordPress\Shortcodes;
use BibleSuperSearch\WordPress\Tests\Support\TestOptions;
use BibleSuperSearch\WordPress\Tests\Support\WP;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Shortcodes::clientApiUrl() - which API URL the browser is given.
 */
class ShortcodesTest extends TestCase
{
    const PROXY  = 'https://example.com/wp-json/biblesupersearch/v1/';
    const DIRECT = 'https://api.example.org';

    protected function setUp(): void
    {
        WP::reset();
        TestOptions::install();
    }

    protected function tearDown(): void
    {
        TestOptions::uninstall();
    }

    public static function cases()
    {
        return [
            'proxy enabled'           => [true, '/%postname%/', null, self::PROXY],
            'proxy disabled'          => [false, '/%postname%/', null, self::DIRECT],
            'plain permalinks'        => [true, '', null, self::DIRECT],
            'REST API reachable'      => [true, '/%postname%/', 'ok', self::PROXY],
            'REST API blocked'        => [true, '/%postname%/', 'blocked', self::DIRECT],
            'reachability unknown'    => [true, '/%postname%/', 'unknown', self::PROXY],
        ];
    }

    /**
     * @dataProvider cases
     */
    #[DataProvider('cases')]
    public function testClientApiUrl($proxy, $permalinks, $state, $expected)
    {
        WP::$options['permalink_structure'] = $permalinks;

        if($state) {
            update_option(ApiProxyCheck::OPTION_INDEX, ['state' => $state, 'checked' => time(), 'detail' => '']);
        }

        $this->assertSame($expected, Shortcodes::clientApiUrl(['apiProxy' => $proxy], self::DIRECT));
    }
}
