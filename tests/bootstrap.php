<?php
/**
 * PHPUnit bootstrap. See readme.md.
 */

$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
	$_tests_dir = '/tmp/unyson-tests/7.2/develop/tests/phpunit';
}

$_tests_dir = rtrim( $_tests_dir, '/' );

if ( ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
	echo "WordPress test library not found in $_tests_dir. Run tests/bin/install-wp.sh first." . PHP_EOL;
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', __DIR__ . '/vendor/yoast/phpunit-polyfills' );

// Lets WordPress resolve the plugin's paths and URLs without copying it into wp-content.
define( 'WP_PLUGIN_DIR', dirname( __DIR__, 2 ) );

require_once $_tests_dir . '/includes/functions.php';

// The extensions are inactive on a fresh install.
$GLOBALS['wp_tests_options'] = array(
	'fw_active_extensions' => array(
		'builder'      => array(),
		'shortcodes'   => array(),
		'page-builder' => array(),
	),
);

if ( 'theme' === getenv( 'UNYSON_MODE' ) ) {
	// Embed a copy of the framework in a theme. The plugin is not loaded.
	require __DIR__ . '/framework/embed-in-theme.php';
} else {
	tests_add_filter( 'muplugins_loaded', function () {
		require dirname( __DIR__ ) . '/unyson.php';
	} );
}

// The tests must not depend on other servers.
tests_add_filter( 'pre_http_request', function () {
	return new WP_Error( 'http_disabled', 'HTTP requests are disabled in tests.' );
} );

// PHPUnit already printed something, so a session can't be started.
tests_add_filter( 'fw_use_sessions', '__return_false' );

require $_tests_dir . '/includes/bootstrap.php';
require_once __DIR__ . '/framework/class-wp-unyson-unit-test-case.php';
