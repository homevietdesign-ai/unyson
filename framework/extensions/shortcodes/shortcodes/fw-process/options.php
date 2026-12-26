<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'steps'   => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Steps', 'fw' ),
		'desc'          => __( 'The steps are numbered automatically', 'fw' ),
		'popup-title'   => __( 'Add/Edit Step', 'fw' ),
		'template'      => '{{- title }}',
		'popup-options' => array(
			'title' => array(
				'type'  => 'text',
				'label' => __( 'Title', 'fw' ),
			),
			'text'  => array(
				'type'  => 'textarea',
				'label' => __( 'Description', 'fw' ),
			),
		),
	),
	'layout'  => array(
		'type'    => 'button-group',
		'label'   => __( 'Layout', 'fw' ),
		'desc'    => __( 'On tablet and mobile it is always a list', 'fw' ),
		'value'   => 'zigzag',
		'choices' => array(
			'zigzag' => __( 'Zigzag', 'fw' ),
			'list'   => __( 'List', 'fw' ),
		),
	),
	'columns' => array(
		'type'    => 'button-group',
		'label'   => __( 'Steps per Row', 'fw' ),
		'desc'    => __( 'For the zigzag layout', 'fw' ),
		'value'   => '4',
		'choices' => array( '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
	),
	'color'   => array(
		'type'  => 'color-picker',
		'label' => __( 'Color', 'fw' ),
		'value' => '#2271b1',
	),
);
