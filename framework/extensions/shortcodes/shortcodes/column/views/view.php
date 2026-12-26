<?php if (!defined('FW')) die('Forbidden');

$class = fw_ext_builder_get_item_width('page-builder', $atts['width'] . '/frontend_class');
$style = '';

if ( ! empty( $atts['grid'] ) ) { // see _Page_Builder_Grid
	$class .= ' fw-layout-col';
	$style  = ' style="' . esc_attr( _Page_Builder_Grid::get_column_style( $atts ) ) . '"';
}
?>
<div class="<?php echo esc_attr($class); ?>"<?php echo $style; ?>>
	<?php echo do_shortcode($content); ?>
</div>
