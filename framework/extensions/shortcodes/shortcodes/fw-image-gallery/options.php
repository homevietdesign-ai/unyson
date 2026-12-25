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
		'value'   => 'medium_large',
		'choices' => array(
			'thumbnail'    => __( 'Thumbnail', 'fw' ),
			'medium'       => __( 'Medium', 'fw' ),
			'medium_large' => __( 'Medium Large', 'fw' ),
			'large'        => __( 'Large', 'fw' ),
			'full'         => __( 'Full', 'fw' ),
		),
	),
	'columns' => array(
		'type'    => 'button-group',
		'label'   => __( 'Columns', 'fw' ),
		'value'   => '3',
		'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
	),
	'gap'      => array(
		'type'  => 'unit',
		'label' => __( 'Space Between Images', 'fw' ),
		'value' => '12px',
		'units' => array( 'px', 'em', 'rem' ),
	),
	'ratio'    => array(
		'type'    => 'button-group',
		'label'   => __( 'Aspect Ratio', 'fw' ),
		'value'   => '1/1',
		'choices' => array(
			'1/1'      => '1:1',
			'4/3'      => '4:3',
			'16/9'     => '16:9',
			'3/4'      => '3:4',
			'original' => __( 'Original', 'fw' ),
		),
	),
	'lightbox' => array(
		'type'  => 'switch',
		'label' => __( 'Open in Lightbox', 'fw' ),
		'value' => true,
	),
	'captions' => array(
		'type'  => 'switch',
		'label' => __( 'Show Captions', 'fw' ),
		'value' => false,
	),
);
