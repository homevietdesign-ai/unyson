<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'items'      => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Items', 'fw' ),
		'popup-title'   => __( 'Add/Edit Item', 'fw' ),
		'template'      => '{{- text }}',
		'popup-options' => array(
			'text' => array(
				'type'  => 'text',
				'label' => __( 'Text', 'fw' ),
			),
			'icon' => array(
				'type'  => 'icon',
				'label' => __( 'Icon', 'fw' ),
				'value' => 'fa fa-check',
			),
			'link' => array(
				'type'      => 'link',
				'label'     => __( 'Link', 'fw' ),
				'show-text' => false,
			),
		),
	),
	'layout'     => array(
		'type'    => 'button-group',
		'label'   => __( 'Layout', 'fw' ),
		'value'   => 'vertical',
		'choices' => array(
			'vertical'   => __( 'Vertical', 'fw' ),
			'horizontal' => __( 'Horizontal', 'fw' ),
		),
	),
	'icon_color' => array(
		'type'  => 'color-picker',
		'label' => __( 'Icon Color', 'fw' ),
	),
);
