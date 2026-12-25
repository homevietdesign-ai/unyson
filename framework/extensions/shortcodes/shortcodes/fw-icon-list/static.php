<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_icon_list' );

wp_enqueue_style(
	'fw-shortcode-icon-list',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array( 'font-awesome' ),
	fw()->manifest->get_version()
);
