<?php

/**
 * PHPUnit bootstrap for the WordPress-specific code of the plugin (wp/php).
 *
 * WordPress itself is not loaded: Support/WordPress.php stubs what the code under
 * test calls.  The plugin's own autoloader is registered as biblesupersearch.php
 * does, plus one for the test namespace.
 */

$plugin = dirname(__DIR__, 2);

require_once(__DIR__ . '/Support/WordPress.php');
require_once($plugin . '/wp/Autoloader.php');

$biblesupersearch_autoloader = new BibleSuperSearch_Autoloader();
$biblesupersearch_autoloader->addNamespace('BibleSuperSearch\\WordPress\\Tests', __DIR__);
$biblesupersearch_autoloader->addNamespace('BibleSuperSearch\\WordPress', $plugin . '/wp/php');
$biblesupersearch_autoloader->addNamespace('BibleSuperSearch\\Common', $plugin . '/com_test/php/src');
$biblesupersearch_autoloader->register();

require_once($plugin . '/com_test/php/init.php');
