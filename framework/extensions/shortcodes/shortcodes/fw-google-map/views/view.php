<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$address = trim( (string) fw_akg( 'address', $atts, '' ) );
$embed   = html_entity_decode( trim( (string) fw_akg( 'embed', $atts, '' ) ), ENT_QUOTES, 'UTF-8' );
$height  = fw_akg( 'height', $atts, '400px' );
$button  = fw_akg( 'button', $atts, array() );
$src     = '';

// Use only the link of the map, never the html
if ( preg_match( '~https://(?:www\.)?google\.[a-z]{2,3}(?:\.[a-z]{2})?/maps(?:/d)?/embed\?[^\s"\'<>]+~i', $embed, $match ) ) {
	$src = $match[0];
} elseif ( '' !== $address ) {
	$src = 'https://www.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
}

if ( '' === $src ) {
	return;
}
?>
<div class="fw-google-map">
	<iframe src="<?php echo esc_url( $src ); ?>" style="height:<?php echo esc_attr( $height ? $height : '400px' ); ?>"
		title="<?php echo esc_attr( $address ? $address : __( 'Google Map', 'fw' ) ); ?>"
		loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	<?php if ( ! empty( $button['text'] ) && $attr = fw_option_link_attr( $button ) ) : ?>
		<p class="fw-google-map-button"><?php echo fw_html_tag( 'a', $attr, esc_html( $button['text'] ) ); ?></p>
	<?php endif; ?>
</div>
