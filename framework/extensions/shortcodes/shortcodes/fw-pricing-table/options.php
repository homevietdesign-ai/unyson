<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'plans' => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Plans', 'fw' ),
		'popup-title'   => __( 'Add/Edit Plan', 'fw' ),
		'size'          => 'medium',
		'template'      => '{{- name }}',
		'popup-options' => array(
			'name'     => array(
				'type'  => 'text',
				'label' => __( 'Name', 'fw' ),
			),
			'price'    => array(
				'type'  => 'text',
				'label' => __( 'Price', 'fw' ),
				'desc'  => __( 'With currency, for e.g. $29', 'fw' ),
			),
			'period'   => array(
				'type'  => 'text',
				'label' => __( 'Period', 'fw' ),
				'desc'  => __( 'For e.g. / month', 'fw' ),
			),
			'features' => array(
				'type'  => 'textarea',
				'label' => __( 'Features', 'fw' ),
				'desc'  => __( 'One per line. Start the line with - if the feature is not included', 'fw' ),
			),
			'button'   => array(
				'type'  => 'link',
				'label' => __( 'Button', 'fw' ),
			),
			'featured' => array(
				'type'  => 'switch',
				'label' => __( 'Featured', 'fw' ),
				'desc'  => __( 'Highlight this plan', 'fw' ),
			),
			'badge'    => array(
				'type'  => 'text',
				'label' => __( 'Badge', 'fw' ),
				'desc'  => __( 'For e.g. Best choice', 'fw' ),
			),
		),
	),
);
