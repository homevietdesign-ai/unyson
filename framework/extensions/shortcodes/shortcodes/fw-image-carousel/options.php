<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'images'   => array(
		'type'        => 'multi-upload',
		'label'       => __( 'Images', 'fw' ),
		'images_only' => true,
	),
	'size'     => array(
		'type'    => 'select',
		'label'   => __( 'Image Size', 'fw' ),
		'value'   => 'large',
		'choices' => array(
			'thumbnail'    => __( 'Thumbnail', 'fw' ),
			'medium'       => __( 'Medium', 'fw' ),
			'medium_large' => __( 'Medium Large', 'fw' ),
			'large'        => __( 'Large', 'fw' ),
			'full'         => __( 'Full', 'fw' ),
		),
	),
	'per_view' => array(
		'type'    => 'button-group',
		'label'   => __( 'Images per View', 'fw' ),
		'value'   => '1',
		'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
	),
	'gap'      => array(
		'type'  => 'unit',
		'label' => __( 'Space Between Images', 'fw' ),
		'value' => '12px',
		'units' => array( 'px', 'em', 'rem' ),
	),
	'autoplay' => array(
		'type'       => 'slider',
		'label'      => __( 'Autoplay', 'fw' ),
		'desc'       => __( 'Seconds between slides. Set 0 to disable', 'fw' ),
		'value'      => 0,
		'properties' => array( 'min' => 0, 'max' => 15, 'step' => 1 ),
	),
	'arrows'   => array(
		'type'  => 'switch',
		'label' => __( 'Show Arrows', 'fw' ),
		'value' => true,
	),
	'dots'     => array(
		'type'  => 'switch',
		'label' => __( 'Show Dots', 'fw' ),
		'value' => true,
	),
	'captions' => array(
		'type'  => 'switch',
		'label' => __( 'Show Captions', 'fw' ),
		'value' => false,
	),
);
