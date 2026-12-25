<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_social_icons' );

wp_enqueue_style(
	'fw-shortcode-social-icons',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array( 'font-awesome' ),
	fw()->manifest->get_version()
);
