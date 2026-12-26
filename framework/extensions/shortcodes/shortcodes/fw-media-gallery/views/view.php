<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$items = fw_ext( 'shortcodes' )->get_shortcode( 'fw_media_gallery' )->get_items( fw_akg( 'media', $atts, array() ) );

if ( ! $items ) {
	return;
}

$layout   = fw_akg( 'layout', $atts, 'masonry' );
$layout   = in_array( $layout, array( 'masonry', 'grid', 'slider' ), true ) ? $layout : 'masonry';
$columns  = max( 1, min( 6, (int) fw_akg( 'columns', $atts, 3 ) ) );
$gap      = fw_akg( 'gap', $atts, '12px' );
$ratio    = fw_akg( 'ratio', $atts, '4/3' );
$captions = fw_akg( 'captions', $atts, 'below' );
$per_page = 'slider' === $layout ? 0 : max( 0, (int) fw_akg( 'per_page', $atts, 0 ) );
$sizes    = sprintf( '(min-width: 768px) %dvw, %dvw', ceil( 100 / $columns ), 1 === $columns || 'slider' === $layout ? 100 : 50 );
$style    = '--fw-media-columns:' . $columns . ';--fw-media-gap:' . ( $gap ? $gap : '0px' ) . ';--fw-media-ratio:' . $ratio;
$l10n     = array(
	'close' => __( 'Close', 'fw' ),
	'prev'  => __( 'Previous', 'fw' ),
	'next'  => __( 'Next', 'fw' ),
);
?>
<div class="fw-media fw-media-<?php echo esc_attr( $layout ); ?>" style="<?php echo esc_attr( $style ); ?>"
	data-per-page="<?php echo esc_attr( $per_page ); ?>" data-l10n="<?php echo esc_attr( wp_json_encode( $l10n ) ); ?>">
	<div class="fw-media-items"<?php echo 'slider' === $layout ? ' tabindex="0"' : ''; ?>>
		<?php foreach ( $items as $i => $item ) :
			$label = $item['title'] ? $item['title'] : $item['caption'];
			$attr  = array(
				'href'         => $item['href'],
				'class'        => 'fw-media-link',
				'data-type'    => $item['type'],
				'data-src'     => $item['src'],
				'data-ratio'   => $item['width'] . '/' . $item['height'],
				'data-caption' => $item['caption'],
				'aria-label'   => $label ? $label : ( 'image' === $item['type'] ? __( 'View image', 'fw' ) : __( 'Play video', 'fw' ) ),
			);

			if ( 'link' === $item['type'] ) {
				$attr['target'] = '_blank';
				$attr['rel']    = 'noopener';
			}

			if ( is_int( $item['thumb'] ) && $item['thumb'] ) {
				$thumb = wp_get_attachment_image( $item['thumb'], 'large', false, array( 'sizes' => $sizes ) );
			} elseif ( $item['thumb'] ) {
				$thumb = '<img src="' . esc_url( $item['thumb'] ) . '" alt="' . esc_attr( $item['title'] ) . '" loading="lazy">';
			} elseif ( 'video' === $item['type'] ) {
				// the src is set by js when the video is near the screen
				$thumb = '<video data-src="' . esc_url( $item['src'] ) . '#t=0.5" preload="metadata" muted playsinline tabindex="-1"></video>';
			} else {
				$thumb = '<span class="fw-media-host">' . esc_html( (string) wp_parse_url( $item['href'], PHP_URL_HOST ) ) . '</span>';
			}
			?>
			<figure class="fw-media-item"<?php echo $per_page && $i >= $per_page ? ' hidden' : ''; ?>>
				<a <?php echo fw_attr_to_html( $attr ); ?>>
					<span class="fw-media-thumb"<?php if ( 'masonry' === $layout ) : ?> style="aspect-ratio:<?php echo esc_attr( $attr['data-ratio'] ); ?>"<?php endif; ?>><?php echo $thumb; ?></span>
					<?php if ( 'image' !== $item['type'] ) : ?>
						<span class="fw-media-play" aria-hidden="true"></span>
					<?php endif; ?>
				</a>
				<?php if ( 'none' !== $captions && '' !== $item['caption'] ) : ?>
					<figcaption class="fw-media-caption<?php echo 'overlay' === $captions ? ' fw-media-caption-overlay' : ''; ?>"><?php echo nl2br( esc_html( $item['caption'] ) ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endforeach; ?>
	</div>
	<?php if ( 'slider' === $layout && count( $items ) > 1 ) : ?>
		<button type="button" class="fw-media-arrow fw-media-prev" aria-label="<?php echo esc_attr( $l10n['prev'] ); ?>">&#8249;</button>
		<button type="button" class="fw-media-arrow fw-media-next" aria-label="<?php echo esc_attr( $l10n['next'] ); ?>">&#8250;</button>
	<?php elseif ( $per_page && count( $items ) > $per_page ) : ?>
		<p class="fw-media-more"><button type="button"><?php esc_html_e( 'Load more', 'fw' ); ?></button></p>
	<?php endif; ?>
</div>
