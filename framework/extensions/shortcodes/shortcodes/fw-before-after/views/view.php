<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$before_id = (int) fw_akg( 'before/attachment_id', $atts, 0 );
$after_id  = (int) fw_akg( 'after/attachment_id', $atts, 0 );
$before    = wp_get_attachment_image_src( $before_id, 'full' );
$after     = wp_get_attachment_image( $after_id, 'large', false, array( 'sizes' => '100vw', 'draggable' => 'false' ) );

if ( ! $before || ! $after ) {
	return;
}

$start   = max( 0, min( 100, (int) fw_akg( 'start', $atts, 50 ) ) );
$ratio   = fw_akg( 'ratio', $atts, 'original' );
$caption = trim( (string) fw_akg( 'caption', $atts, '' ) );
$labels  = array(
	'before' => trim( (string) fw_akg( 'before_label', $atts, '' ) ),
	'after'  => trim( (string) fw_akg( 'after_label', $atts, '' ) ),
);

if ( ! preg_match( '~^\d+/\d+$~', (string) $ratio ) ) {
	$ratio = $before[1] && $before[2] ? $before[1] . '/' . $before[2] : '16/9';
}
?>
<figure class="fw-before-after">
	<div class="fw-before-after-images" dir="ltr" style="<?php echo esc_attr( '--fw-before-after:' . $start . '%;aspect-ratio:' . $ratio ); ?>">
		<?php echo $after; ?>
		<div class="fw-before-after-top"><?php
			echo wp_get_attachment_image( $before_id, 'large', false, array( 'sizes' => '100vw', 'draggable' => 'false' ) );
		?></div>
		<?php foreach ( $labels as $side => $label ) : if ( '' !== $label ) : ?>
			<span class="fw-before-after-label fw-before-after-label-<?php echo esc_attr( $side ); ?>"><?php echo esc_html( $label ); ?></span>
		<?php endif; endforeach; ?>
		<span class="fw-before-after-handle" aria-hidden="true"></span>
		<input type="range" min="0" max="100" step="0.1" value="<?php echo esc_attr( $start ); ?>" aria-label="<?php esc_attr_e( 'Compare the images', 'fw' ); ?>">
	</div>
	<?php if ( '' !== $caption ) : ?>
		<figcaption><?php echo esc_html( $caption ); ?></figcaption>
	<?php endif; ?>
</figure>
