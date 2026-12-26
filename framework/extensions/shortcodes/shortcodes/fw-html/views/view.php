<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

// The scripts of users without the `unfiltered_html` capability are removed in FW_Shortcode::render()
echo fw_akg( 'html', $atts, '' );
