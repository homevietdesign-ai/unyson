<?php
/**
 * Updates framework/helpers/google-fonts.json, the fonts of the typography options.
 *
 * Usage, from the repository:
 *   npm pack google-font-metadata && tar xzf google-font-metadata-*.tgz
 *   php .github/update-google-fonts.php package/data/api-response.json
 */

$fonts = json_decode( file_get_contents( $argv[1] ), true );

if ( ! is_array( $fonts ) || count( $fonts ) < 1000 ) {
	fwrite( STDERR, 'Not a list of Google fonts' . PHP_EOL );
	exit( 1 );
}

$items = array();

foreach ( $fonts as $font ) {
	$items[ $font['family'] ] = array_intersect_key(
		$font,
		array( 'family' => 1, 'category' => 1, 'variants' => 1, 'subsets' => 1 )
	);
}

/**
 * Fonts that Google replaced or doesn't list anymore, with the font that has the same subsets.
 * If they are not in the list, a site that uses them loses the chosen font on the next save.
 */
define( 'FW', true );
$old_fonts = include dirname( __DIR__ ) . '/framework/helpers/fw-google-fonts.json.php';

foreach ( array(
	'Andada'               => 'Andada Pro',
	'Coda Caption'         => 'Coda',
	'Droid Sans'           => 'Noto Sans',
	'Droid Sans Mono'      => 'Noto Sans Mono',
	'Droid Serif'          => 'Noto Serif',
	'Fredoka One'          => 'Fredoka',
	'Gentium Basic'        => 'Gentium Book Plus',
	'Gentium Book Basic'   => 'Gentium Book Plus',
	'Merienda One'         => 'Merienda',
	'Montserrat Subrayada' => 'Montserrat Underline',
	'Muli'                 => 'Mulish',
	'Open Sans Condensed'  => 'Open Sans',
	'Sansita One'          => 'Sansita',
	'Source Sans Pro'      => 'Source Sans 3',
) as $family => $same_as ) {
	if ( ! isset( $items[ $family ] ) ) {
		$items[ $family ] = array(
			'family'   => $family,
			'variants' => $old_fonts[ $family ]['variants'],
		) + $items[ $same_as ];
	}
}

if ( $missing = array_diff_key( $old_fonts, $items ) ) {
	echo 'Not listed anymore: ' . implode( ', ', array_keys( $missing ) ) . PHP_EOL;
}

ksort( $items, SORT_STRING | SORT_FLAG_CASE );

file_put_contents(
	dirname( __DIR__ ) . '/framework/helpers/google-fonts.json',
	'{"items":[' . "\n" . implode( ",\n", array_map( 'json_encode', array_values( $items ) ) ) . "\n]}\n"
);

echo count( $items ) . ' fonts' . PHP_EOL;
