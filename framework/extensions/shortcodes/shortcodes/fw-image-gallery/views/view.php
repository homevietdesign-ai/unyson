<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$images   = (array) fw_akg( 'images', $atts, array() );
$size     = fw_akg( 'size', $atts, 'medium_large' );
$columns  = max( 1, min( 6, (int) fw_akg( 'columns', $atts, 3 ) ) );
$gap      = fw_akg( 'gap', $atts, '12px' );
$ratio    = fw_akg( 'ratio', $atts, '1/1' );
$lightbox = fw_akg( 'lightbox', $atts, true );
$captions = fw_akg( 'captions', $atts, false );
$style    = '--fw-gallery-columns:' . $columns . ';--fw-gallery-gap:' . ( $gap ? $gap : '0px' ) . ';';

if ( $ratio !== 'original' ) {
	$style .= '--fw-gallery-ratio:' . $ratio . ';';
}

if ( ! $images ) {
	return;
}
?>
<div class="fw-gallery<?php echo $ratio === 'original' ? '' : ' fw-gallery-cropped'; ?>"
	style="<?php echo esc_attr( $style ); ?>"<?php if ( $lightbox ) : ?> data-lightbox data-l10n="<?php echo esc_attr( wp_json_encode( array(
		'close' => __( 'Close', 'fw' ),
		'prev'  => __( 'Previous', 'fw' ),
		'next'  => __( 'Next', 'fw' ),
	) ) ); ?>"<?php endif; ?>>
	<?php foreach ( $images as $image ) :
		$image_id = (int) fw_akg( 'attachment_id', $image, 0 );
		$html     = wp_get_attachment_image( $image_id, $size );

		if ( ! $html ) { // the image was deleted
			continue;
		}

		$caption = wp_get_attachment_caption( $image_id );
		?>
		<figure class="fw-gallery-item">
			<?php if ( $lightbox ) : ?>
				<a href="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>" data-caption="<?php echo esc_attr( wp_strip_all_tags( $caption ) ); ?>"><?php echo $html; ?></a>
			<?php else : ?>
				<?php echo $html; ?>
			<?php endif; ?>
			<?php if ( $captions && $caption ) : ?>
				<figcaption><?php echo wp_kses_post( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
