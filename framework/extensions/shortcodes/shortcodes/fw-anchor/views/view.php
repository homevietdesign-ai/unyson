<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$name = sanitize_title( ltrim( trim( (string) fw_akg( 'name', $atts, '' ) ), '#' ) );

if ( '' === $name ) {
	return;
}
?>
<div id="<?php echo esc_attr( $name ); ?>" class="fw-anchor" style="scroll-margin-top:<?php echo max( 0, (int) fw_akg( 'offset', $atts, 0 ) ); ?>px"></div>
