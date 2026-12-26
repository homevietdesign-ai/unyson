<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'before'       => array(
		'type'        => 'upload',
		'label'       => __( 'Image Before', 'fw' ),
		'desc'        => __( 'Displayed on the left. Use two images with the same size and angle.', 'fw' ),
		'images_only' => true,
	),
	'before_label' => array(
		'type'  => 'text',
		'label' => __( 'Label Before', 'fw' ),
		'value' => __( 'Before', 'fw' ),
	),
	'after'        => array(
		'type'        => 'upload',
		'label'       => __( 'Image After', 'fw' ),
		'images_only' => true,
	),
	'after_label'  => array(
		'type'  => 'text',
		'label' => __( 'Label After', 'fw' ),
		'value' => __( 'After', 'fw' ),
	),
	'start'        => array(
		'type'       => 'slider',
		'label'      => __( 'Start Position', 'fw' ),
		'desc'       => __( 'In percent, from the left', 'fw' ),
		'value'      => 50,
		'properties' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
	),
	'ratio'        => array(
		'type'    => 'button-group',
		'label'   => __( 'Aspect Ratio', 'fw' ),
		'value'   => 'original',
		'choices' => array(
			'original' => __( 'Original', 'fw' ),
			'16/9'     => '16:9',
			'3/2'      => '3:2',
			'4/3'      => '4:3',
			'1/1'      => '1:1',
			'4/5'      => '4:5',
		),
	),
	'caption'      => array(
		'type'  => 'text',
		'label' => __( 'Caption', 'fw' ),
	),
);
