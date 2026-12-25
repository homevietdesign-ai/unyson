<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'networks' => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Social Networks', 'fw' ),
		'popup-title'   => __( 'Add/Edit Social Network', 'fw' ),
		'template'      => '{{- network }}',
		'popup-options' => array(
			'network' => array(
				'type'    => 'select',
				'label'   => __( 'Network', 'fw' ),
				'choices' => array(
					'facebook'  => 'Facebook',
					'zalo'      => 'Zalo',
					'youtube'   => 'YouTube',
					'tiktok'    => 'TikTok',
					'instagram' => 'Instagram',
					'x'         => 'X (Twitter)',
					'linkedin'  => 'LinkedIn',
					'pinterest' => 'Pinterest',
					'telegram'  => 'Telegram',
					'whatsapp'  => 'WhatsApp',
					'github'    => 'GitHub',
					'email'     => __( 'Email', 'fw' ),
					'phone'     => __( 'Phone', 'fw' ),
					'website'   => __( 'Website', 'fw' ),
				),
			),
			'url'     => array(
				'type'  => 'text',
				'label' => __( 'Link', 'fw' ),
				'desc'  => __( 'Page address, email or phone number', 'fw' ),
			),
		),
	),
	'style'    => array(
		'type'    => 'button-group',
		'label'   => __( 'Style', 'fw' ),
		'value'   => 'circle',
		'choices' => array(
			'circle' => __( 'Circle', 'fw' ),
			'square' => __( 'Square', 'fw' ),
			'plain'  => __( 'Icon only', 'fw' ),
		),
	),
	'size'     => array(
		'type'  => 'unit',
		'label' => __( 'Size', 'fw' ),
		'value' => '40px',
		'units' => array( 'px', 'em', 'rem' ),
	),
	'align'    => array(
		'type'    => 'button-group',
		'label'   => __( 'Alignment', 'fw' ),
		'value'   => 'left',
		'choices' => array(
			'left'   => array( 'label' => __( 'Left', 'fw' ), 'icon' => 'dashicons dashicons-editor-alignleft' ),
			'center' => array( 'label' => __( 'Center', 'fw' ), 'icon' => 'dashicons dashicons-editor-aligncenter' ),
			'right'  => array( 'label' => __( 'Right', 'fw' ), 'icon' => 'dashicons dashicons-editor-alignright' ),
		),
	),
	'new_tab'  => array(
		'type'  => 'switch',
		'label' => __( 'Open in New Tab', 'fw' ),
		'value' => true,
	),
);
