<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$date      = str_replace( '/', '-', trim( (string) fw_akg( 'date', $atts, '' ) ) );
$timestamp = preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $date ) ? (int) get_gmt_from_date( $date . ':00', 'U' ) : 0;

if ( ! $timestamp ) {
	return;
}

$left    = max( 0, $timestamp - time() );
$expired = fw_akg( 'expired', $atts, '' );
$parts   = array(
	'days'    => array( __( 'Days', 'fw' ), floor( $left / DAY_IN_SECONDS ) ),
	'hours'   => array( __( 'Hours', 'fw' ), floor( $left % DAY_IN_SECONDS / HOUR_IN_SECONDS ) ),
	'minutes' => array( __( 'Minutes', 'fw' ), floor( $left % HOUR_IN_SECONDS / MINUTE_IN_SECONDS ) ),
	'seconds' => array( __( 'Seconds', 'fw' ), $left % MINUTE_IN_SECONDS ),
);
?>
<div class="fw-countdown" data-timestamp="<?php echo esc_attr( $timestamp ); ?>">
	<div class="fw-countdown-parts" role="timer"<?php if ( ! $left && $expired !== '' ) : ?> hidden<?php endif; ?>>
		<?php foreach ( $parts as $part => $data ) : ?>
			<div class="fw-countdown-part">
				<span class="fw-countdown-number" data-part="<?php echo esc_attr( $part ); ?>"><?php echo esc_html( sprintf( '%02d', $data[1] ) ); ?></span>
				<span class="fw-countdown-label"><?php echo esc_html( $data[0] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $expired !== '' ) : ?>
		<div class="fw-countdown-expired"<?php if ( $left ) : ?> hidden<?php endif; ?>><?php echo wp_kses_post( $expired ); ?></div>
	<?php endif; ?>
</div>
