<?php
/**
 * Creates the files of a GitHub release: unyson.zip and update.json (read by github-update.php).
 *
 * Usage: php .github/build-release.php v2.8.4 output-dir
 *
 * The zip contains the committed files, not the ones from the working directory.
 */

function fail( $message ) {
	fwrite( STDERR, $message . PHP_EOL );
	exit( 1 );
}

function match_in( $file, $regex ) {
	return preg_match( $regex, file_get_contents( $file ), $m ) ? trim( $m[1] ) : fail( "$regex not found in $file" );
}

if ( 3 !== $argc || ! preg_match( '/^v(\d+(\.\d+)+)$/', $argv[1], $m ) ) {
	fail( 'Usage: php .github/build-release.php v1.2.3 output-dir' );
}

$version = $m[1];
$output  = $argv[2];

is_dir( $output ) || mkdir( $output, 0777, true ) || fail( "Cannot create $output" );
$output = realpath( $output );

chdir( dirname( __DIR__ ) );

// A site that installs a zip with other version than the announced one would be offered the same update forever
foreach ( array(
	'unyson.php'             => '/^ \* Version: (.+)$/m',
	'framework/manifest.php' => "/\\\$manifest\['version'\] = '(.+)';/",
	'readme.txt'             => '/^Stable tag: (.+)$/m',
) as $file => $regex ) {
	$found = match_in( $file, $regex );
	$found === $version || fail( "The version is $found in $file, but the tag is v$version" );
}

// "= 2.8.4 =\n* Change\n* Change"
$changelog = '';
$sections  = preg_split( '/^= ([\d.]+) =$/m', explode( '== Changelog ==', file_get_contents( 'readme.txt' ), 2 )[1], -1, PREG_SPLIT_DELIM_CAPTURE );

$sections[1] === $version || fail( "The first version from the readme.txt changelog is {$sections[1]}, not $version" );

for ( $i = 1; $i < min( count( $sections ), 11 ); $i += 2 ) {
	preg_match_all( '/^\* (.+)$/m', $sections[ $i + 1 ], $changes );

	$changelog .= '<h4>' . $sections[ $i ] . '</h4><ul>';
	foreach ( $changes[1] as $change ) {
		$changelog .= '<li>' . preg_replace( '/`(.+?)`/', '<code>$1</code>', htmlspecialchars( $change ) ) . '</li>';
	}
	$changelog .= '</ul>';
}

file_put_contents( "$output/update.json", json_encode( array(
	'version'      => $version,
	'requires'     => match_in( 'readme.txt', '/^Requires at least: (.+)$/m' ),
	'requires_php' => match_in( 'readme.txt', '/^Requires PHP: (.+)$/m' ),
	'tested'       => match_in( 'readme.txt', '/^Tested up to: (.+)$/m' ),
	'changelog'    => $changelog,
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) || fail( 'Cannot write update.json' );

passthru(
	'git archive --format=zip --prefix=unyson/ -o ' . escapeshellarg( "$output/unyson.zip" )
	. ' HEAD framework github-update.php readme.txt uninstall.php unyson.php',
	$exit_code
);

exit( $exit_code );
