<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'media'    => array(
		'type'         => 'media-gallery',
		'label'        => __( 'Images and Videos', 'fw' ),
		'desc'         => __( 'Select a poster for the videos from the Media Library, otherwise the page has to load the video to display its first frame.', 'fw' ),
		'allow_poster' => true,
	),
	'layout'   => array(
		'type'    => 'button-group',
		'label'   => __( 'Layout', 'fw' ),
		'value'   => 'masonry',
		'choices' => array(
			'masonry' => __( 'Masonry', 'fw' ),
			'grid'    => __( 'Grid', 'fw' ),
			'slider'  => __( 'Slider', 'fw' ),
		),
	),
	'columns'  => array(
		'type'    => 'button-group',
		'label'   => __( 'Columns', 'fw' ),
		'value'   => '3',
		'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
	),
	'gap'      => array(
		'type'  => 'unit',
		'label' => __( 'Space Between Items', 'fw' ),
		'value' => '12px',
		'units' => array( 'px', 'em', 'rem' ),
	),
	'ratio'    => array(
		'type'    => 'button-group',
		'label'   => __( 'Aspect Ratio', 'fw' ),
		'desc'    => __( 'For the grid and the slider', 'fw' ),
		'value'   => '4/3',
		'choices' => array( '1/1' => '1:1', '4/3' => '4:3', '16/9' => '16:9', '3/4' => '3:4', '9/16' => '9:16' ),
	),
	'captions' => array(
		'type'    => 'button-group',
		'label'   => __( 'Descriptions', 'fw' ),
		'value'   => 'below',
		'choices' => array(
			'below'   => __( 'Below', 'fw' ),
			'overlay' => __( 'Over the image', 'fw' ),
			'none'    => __( 'Only in lightbox', 'fw' ),
		),
	),
	'per_page' => array(
		'type'  => 'number',
		'label' => __( 'Visible Items', 'fw' ),
		'desc'  => __( 'The others are displayed with the "Load more" button. Set 0 to display all. Not used by the slider.', 'fw' ),
		'value' => '0',
		'attr'  => array( 'min' => 0 ),
	),
);
