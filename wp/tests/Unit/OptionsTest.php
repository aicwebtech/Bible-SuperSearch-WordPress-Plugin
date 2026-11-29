<?php

namespace BibleSuperSearch\WordPress\Tests\Unit;

use BibleSuperSearch\WordPress\Tests\Support\TestOptions;
use BibleSuperSearch\WordPress\Tests\Support\WP;
use PHPUnit\Framework\TestCase;

/**
 * Options - the WordPress bindings of OptionsAbstract.
 */
class OptionsTest extends TestCase
{
    protected function setUp(): void
    {
        WP::reset();
    }

    protected function tearDown(): void
    {
        TestOptions::uninstall();
    }

    public function testApiDomainIsTheSiteUrlDomain()
    {
        WP::$site_url = 'https://www.bible.example.org/wordpress';

        $this->assertSame('bible.example.org', TestOptions::install()->callApiDomain());
    }

    public function testOptionsAreStoredInWordPressOptions()
    {
        $options = TestOptions::install();
        $options->setOptions(array_replace($options->getDefaultOptions(), ['_tab' => 'all', 'apiProxy' => false]));

        $this->assertFalse(get_option('biblesupersearch_options')['apiProxy']);
        $this->assertFalse($options->getOptions()['apiProxy']);
    }

    public function testApiProxyIsOnByDefault()
    {
        $this->assertTrue(TestOptions::install()->getOptions()['apiProxy']);
    }

    public function testWordPressOptionsAreAdded()
    {
        $defaults = TestOptions::install()->getDefaultOptions();

        $this->assertTrue($defaults['overrideCss']);
        $this->assertSame('', $defaults['extraCss']);
    }

    public function testApiProxyHelpMentionsTheFallback()
    {
        $desc = TestOptions::install()->getOptionsList()['advanced']['apiProxy']['desc'];

        $this->assertStringContainsString('Requires permalinks', $desc);
    }
}
