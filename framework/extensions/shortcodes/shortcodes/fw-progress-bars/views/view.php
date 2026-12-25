<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$bars         = (array) fw_akg( 'bars', $atts, array() );
$height       = fw_akg( 'height', $atts, '10px' );
$show_percent = fw_akg( 'show_percent', $atts, true );

if ( ! $bars ) {
	return;
}
?>
<div class="fw-progress-bars"<?php if ( $height ) : ?> style="<?php echo esc_attr( '--fw-progress-height:' . $height ); ?>"<?php endif; ?>>
	<?php foreach ( $bars as $bar ) :
		$percent = max( 0, min( 100, (float) fw_akg( 'percent', $bar, 0 ) ) );
		$color   = fw_akg( 'color', $bar, '' );
		$title   = fw_akg( 'title', $bar, '' );
		?>
		<div class="fw-progress-bar">
			<div class="fw-progress-bar-header">
				<span class="fw-progress-bar-title"><?php echo wp_kses_post( $title ); ?></span>
				<?php if ( $show_percent ) : ?>
					<span class="fw-progress-bar-percent"><?php echo esc_html( $percent ); ?>%</span>
				<?php endif; ?>
			</div>
			<div class="fw-progress-bar-track" role="progressbar" aria-valuemin="0" aria-valuemax="100"
				aria-valuenow="<?php echo esc_attr( $percent ); ?>"
				aria-label="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>">
				<div class="fw-progress-bar-fill" style="<?php echo esc_attr( 'width:' . $percent . '%;' . ( $color ? 'background-color:' . $color : '' ) ); ?>"></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
