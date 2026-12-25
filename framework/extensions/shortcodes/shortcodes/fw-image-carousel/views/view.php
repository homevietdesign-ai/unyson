<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$images   = (array) fw_akg( 'images', $atts, array() );
$size     = fw_akg( 'size', $atts, 'large' );
$per_view = max( 1, min( 6, (int) fw_akg( 'per_view', $atts, 1 ) ) );
$gap      = fw_akg( 'gap', $atts, '12px' );
$captions = fw_akg( 'captions', $atts, false );

if ( ! $images ) {
	return;
}
?>
<div class="fw-carousel" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Image Carousel', 'fw' ); ?>"
	style="<?php echo esc_attr( '--fw-carousel-per-view:' . $per_view . ';--fw-carousel-gap:' . ( $gap ? $gap : '0px' ) ); ?>"
	data-autoplay="<?php echo esc_attr( (float) fw_akg( 'autoplay', $atts, 0 ) ); ?>"
	data-dot-label="<?php /* translators: %d: slide number */ esc_attr_e( 'Go to slide %d', 'fw' ); ?>">
	<div class="fw-carousel-track" tabindex="0">
		<?php foreach ( $images as $image ) :
			$image_id = (int) fw_akg( 'attachment_id', $image, 0 );
			$html     = wp_get_attachment_image( $image_id, $size );

			if ( ! $html ) { // the image was deleted
				continue;
			}

			$caption = wp_get_attachment_caption( $image_id );
			?>
			<figure class="fw-carousel-slide">
				<?php echo $html; ?>
				<?php if ( $captions && $caption ) : ?>
					<figcaption><?php echo wp_kses_post( $caption ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endforeach; ?>
	</div>
	<?php if ( fw_akg( 'arrows', $atts, true ) ) : ?>
		<button type="button" class="fw-carousel-arrow fw-carousel-prev" aria-label="<?php esc_attr_e( 'Previous', 'fw' ); ?>">&#8249;</button>
		<button type="button" class="fw-carousel-arrow fw-carousel-next" aria-label="<?php esc_attr_e( 'Next', 'fw' ); ?>">&#8250;</button>
	<?php endif; ?>
	<?php if ( fw_akg( 'dots', $atts, true ) ) : ?>
		<div class="fw-carousel-dots"></div>
	<?php endif; ?>
</div>
