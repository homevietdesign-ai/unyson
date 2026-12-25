<?php
/**
 * Creates and activates a theme that contains a copy of framework/, like a theme distributed with Unyson.
 */

$_theme_dir = sys_get_temp_dir() . '/unyson-tests-themes/unyson-embedded';

$_copy = function ( $from, $to ) use ( &$_copy ) {
	is_dir( $to ) || mkdir( $to, 0777, true );

	foreach ( array_diff( scandir( $from ), array( '.', '..' ) ) as $name ) {
		is_dir( "$from/$name" ) ? $_copy( "$from/$name", "$to/$name" ) : copy( "$from/$name", "$to/$name" );
	}
};

$_remove = function ( $dir ) use ( &$_remove ) {
	foreach ( array_diff( scandir( $dir ), array( '.', '..' ) ) as $name ) {
		is_dir( "$dir/$name" ) ? $_remove( "$dir/$name" ) : unlink( "$dir/$name" );
	}

	rmdir( $dir );
};

is_dir( $_theme_dir ) && $_remove( $_theme_dir );

$_copy( dirname( __DIR__, 2 ) . '/framework', $_theme_dir . '/framework' );

file_put_contents( $_theme_dir . '/style.css', "/*\nTheme Name: Unyson Embedded\nVersion: 1.0\n*/\n" );
file_put_contents( $_theme_dir . '/index.php', "<?php\n" );
file_put_contents(
	$_theme_dir . '/functions.php',
	"<?php\nrequire_once get_template_directory() . '/framework/bootstrap.php';\n"
);

$GLOBALS['wp_tests_options'] += array(
	'template'   => 'unyson-embedded',
	'stylesheet' => 'unyson-embedded',
);

$_theme_root = dirname( $_theme_dir );

tests_add_filter( 'theme_root', function () use ( $_theme_root ) {
	return $_theme_root;
} );

tests_add_filter( 'theme_root_uri', function () {
	return content_url( 'themes' );
} );
