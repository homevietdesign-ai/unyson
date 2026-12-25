<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$number = str_replace( ',', '.', trim( (string) fw_akg( 'number', $atts, '' ) ) );

if ( ! is_numeric( $number ) ) {
	return;
}

$dot      = strpos( $number, '.' );
$decimals = $dot === false ? 0 : strlen( $number ) - $dot - 1;
$align    = fw_akg( 'align', $atts, 'center' );
$icon     = fw_akg( 'icon', $atts, '' );
$title    = fw_akg( 'title', $atts, '' );
?>
<div class="fw-counter fw-counter-<?php echo esc_attr( $align ); ?>">
	<?php if ( $icon ) : ?>
		<div class="fw-counter-icon"><i class="<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></i></div>
	<?php endif; ?>
	<div class="fw-counter-number">
		<span class="fw-counter-prefix"><?php echo esc_html( fw_akg( 'prefix', $atts, '' ) ); ?></span><span
			class="fw-counter-value"
			data-number="<?php echo esc_attr( $number ); ?>"
			data-decimals="<?php echo esc_attr( $decimals ); ?>"
			data-duration="<?php echo esc_attr( (float) fw_akg( 'duration', $atts, 2 ) ); ?>"
		><?php echo esc_html( number_format_i18n( (float) $number, $decimals ) ); ?></span><span class="fw-counter-suffix"><?php echo esc_html( fw_akg( 'suffix', $atts, '' ) ); ?></span>
	</div>
	<?php if ( $title !== '' ) : ?>
		<div class="fw-counter-title"><?php echo wp_kses_post( $title ); ?></div>
	<?php endif; ?>
</div>
