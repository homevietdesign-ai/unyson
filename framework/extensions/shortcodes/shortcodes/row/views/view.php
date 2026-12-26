<?php if (!defined('FW')) die('Forbidden');
$row_class = ($row_class  = fw_ext('builder')->get_config('grid.row.class')) ? $row_class : 'fw-row';

if ( ! empty( $atts['grid'] ) ) { // see _Page_Builder_Grid
	$row_class .= ' fw-layout-grid';

	if ( ! empty( $atts['align'] ) && in_array( $atts['align'], array( 'center', 'bottom', 'stretch' ), true ) ) {
		$row_class .= ' fw-layout-align-' . $atts['align'];
	}
}
?>
<div class="<?php echo esc_attr($row_class); ?>">
	<?php echo do_shortcode($content); ?>
</div>

