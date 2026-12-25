<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$items = (array) fw_akg( 'items', $atts, array() );
$color = fw_akg( 'icon_color', $atts, '' );

if ( ! $items ) {
	return;
}
?>
<ul class="fw-icon-list fw-icon-list-<?php echo esc_attr( fw_akg( 'layout', $atts, 'vertical' ) ); ?>"<?php if ( $color ) : ?> style="<?php echo esc_attr( '--fw-icon-list-color:' . $color ); ?>"<?php endif; ?>>
	<?php foreach ( $items as $item ) :
		$icon = fw_akg( 'icon', $item, '' );
		$text = wp_kses_post( fw_akg( 'text', $item, '' ) );
		$link = fw_option_link_attr( fw_akg( 'link', $item, array() ) );
		?>
		<li>
			<?php if ( $icon ) : ?>
				<i class="<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></i>
			<?php endif; ?>
			<?php echo $link ? fw_html_tag( 'a', $link, $text ) : '<span>' . $text . '</span>'; ?>
		</li>
	<?php endforeach; ?>
</ul>
