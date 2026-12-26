<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_faq' );

wp_enqueue_style(
	'fw-shortcode-faq',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array(),
	fw()->manifest->get_version()
);
