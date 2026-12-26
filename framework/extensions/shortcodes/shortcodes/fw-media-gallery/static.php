<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_media_gallery' );

wp_enqueue_style(
	'fw-shortcode-media-gallery',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array(),
	fw()->manifest->get_version()
);
wp_enqueue_script(
	'fw-shortcode-media-gallery',
	$shortcode->locate_URI( '/static/js/scripts.js' ),
	array(),
	fw()->manifest->get_version(),
	true
);
