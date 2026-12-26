<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_image_banner' );

wp_enqueue_style(
	'fw-shortcode-image-banner',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array(),
	fw()->manifest->get_version()
);
