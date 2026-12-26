<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$desktop = max( 0, (int) fw_akg( 'desktop', $atts, 80 ) );
$mobile  = max( 0, (int) fw_akg( 'mobile', $atts, 40 ) );

if ( $desktop === $mobile ) {
	$height = $desktop . 'px';
} else {
	// a line from $mobile at 576px to $desktop at 1200px
	$slope  = ( $desktop - $mobile ) / ( 1200 - 576 );
	$height = sprintf(
		'clamp(%dpx,%Fpx + %Fvw,%dpx)',
		min( $desktop, $mobile ),
		$mobile - $slope * 576,
		$slope * 100,
		max( $desktop, $mobile )
	);
}
?>
<div class="fw-space" style="clear:both;height:<?php echo esc_attr( $height ); ?>" aria-hidden="true"></div>
