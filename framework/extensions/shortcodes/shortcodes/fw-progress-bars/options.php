<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'bars'         => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Progress Bars', 'fw' ),
		'popup-title'   => __( 'Add/Edit Progress Bar', 'fw' ),
		'template'      => '{{- title }}: {{- percent }}%',
		'popup-options' => array(
			'title'   => array(
				'type'  => 'text',
				'label' => __( 'Title', 'fw' ),
			),
			'percent' => array(
				'type'       => 'slider',
				'label'      => __( 'Percent', 'fw' ),
				'value'      => 80,
				'properties' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
			),
			'color'   => array(
				'type'  => 'color-picker',
				'label' => __( 'Color', 'fw' ),
			),
		),
	),
	'height'       => array(
		'type'  => 'unit',
		'label' => __( 'Bar Height', 'fw' ),
		'value' => '10px',
		'units' => array( 'px', 'em', 'rem' ),
	),
	'show_percent' => array(
		'type'  => 'switch',
		'label' => __( 'Show Percent', 'fw' ),
		'value' => true,
	),
);
