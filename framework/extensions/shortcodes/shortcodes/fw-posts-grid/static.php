<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode( 'fw_posts_grid' );

wp_enqueue_style(
	'fw-shortcode-posts-grid',
	$shortcode->locate_URI( '/static/css/styles.css' ),
	array(),
	fw()->manifest->get_version()
);
