<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$image_id = (int) fw_akg( 'image/attachment_id', $atts, 0 );
$src      = wp_get_attachment_image_src( $image_id, 'full' );
$title    = trim( (string) fw_akg( 'title', $atts, '' ) );
$text     = trim( (string) fw_akg( 'text', $atts, '' ) );
$button   = fw_akg( 'button', $atts, array() );
$attr     = empty( $button['text'] ) ? array() : fw_option_link_attr( $button );

if ( ! $src && '' === $title && '' === $text ) {
	return;
}

$tag     = fw_akg( 'tag', $atts, 'h2' );
$tag     = in_array( $tag, array( 'h1', 'h2', 'h3', 'p' ), true ) ? $tag : 'h2';
$height  = fw_akg( 'height', $atts, 'image' );
$height  = in_array( $height, array( 'image', 'half', 'screen' ), true ) ? $height : 'image';
$align   = fw_akg( 'align', $atts, 'center' );
$align   = in_array( $align, array( 'start', 'center', 'end' ), true ) ? $align : 'center';
$overlay = max( 0, min( 90, (int) fw_akg( 'overlay', $atts, 45 ) ) );
$style   = '--fw-banner-overlay:' . $overlay . '%;';

if ( $src && $src[1] && $src[2] ) {
	$style .= '--fw-banner-ratio:' . $src[1] . '/' . $src[2] . ';';
}
?>
<div class="fw-banner fw-banner-height-<?php echo esc_attr( $height ); ?> fw-banner-align-<?php echo esc_attr( $align ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<?php echo wp_get_attachment_image( $image_id, 'full', false, array( 'class' => 'fw-banner-image', 'sizes' => '100vw' ) ); ?>
	<div class="fw-banner-content">
		<?php if ( '' !== $title ) : ?>
			<<?php echo $tag; ?> class="fw-banner-title"><?php echo nl2br( esc_html( $title ) ); ?></<?php echo $tag; ?>>
		<?php endif; ?>
		<?php if ( '' !== $text ) : ?>
			<div class="fw-banner-text"><?php echo nl2br( esc_html( $text ) ); ?></div>
		<?php endif; ?>
		<?php if ( $attr ) : ?>
			<?php echo fw_html_tag( 'a', array_merge( $attr, array( 'class' => 'fw-banner-button' ) ), esc_html( $button['text'] ) ); ?>
		<?php endif; ?>
	</div>
</div>
