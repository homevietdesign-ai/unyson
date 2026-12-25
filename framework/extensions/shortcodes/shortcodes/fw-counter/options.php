<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'number'   => array(
		'type'  => 'text',
		'label' => __( 'Number', 'fw' ),
		'desc'  => __( 'For e.g. 1500 or 99.5', 'fw' ),
		'value' => '100',
	),
	'prefix'   => array(
		'type'  => 'short-text',
		'label' => __( 'Prefix', 'fw' ),
		'desc'  => __( 'Text before the number', 'fw' ),
	),
	'suffix'   => array(
		'type'  => 'short-text',
		'label' => __( 'Suffix', 'fw' ),
		'desc'  => __( 'Text after the number, for e.g. + or %', 'fw' ),
	),
	'title'    => array(
		'type'  => 'text',
		'label' => __( 'Title', 'fw' ),
	),
	'icon'     => array(
		'type'  => 'icon',
		'label' => __( 'Icon', 'fw' ),
	),
	'align'    => array(
		'type'    => 'button-group',
		'label'   => __( 'Alignment', 'fw' ),
		'value'   => 'center',
		'choices' => array(
			'left'   => array( 'label' => __( 'Left', 'fw' ), 'icon' => 'dashicons dashicons-editor-alignleft' ),
			'center' => array( 'label' => __( 'Center', 'fw' ), 'icon' => 'dashicons dashicons-editor-aligncenter' ),
			'right'  => array( 'label' => __( 'Right', 'fw' ), 'icon' => 'dashicons dashicons-editor-alignright' ),
		),
	),
	'duration' => array(
		'type'       => 'slider',
		'label'      => __( 'Animation Duration', 'fw' ),
		'desc'       => __( 'In seconds. Set 0 to disable the animation', 'fw' ),
		'value'      => 2,
		'properties' => array( 'min' => 0, 'max' => 10, 'step' => 0.5 ),
	),
);
