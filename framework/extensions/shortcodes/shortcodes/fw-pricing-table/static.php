<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_pricing_table' );

wp_enqueue_style(
	'fw-shortcode-pricing-table',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array( 'font-awesome' ),
	fw()->manifest->get_version()
);
