<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'items'       => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Questions', 'fw' ),
		'popup-title'   => __( 'Add/Edit Question', 'fw' ),
		'template'      => '{{- question }}',
		'size'          => 'large',
		'popup-options' => array(
			'question' => array(
				'type'  => 'text',
				'label' => __( 'Question', 'fw' ),
			),
			'answer'   => array(
				'type'  => 'wp-editor',
				'label' => __( 'Answer', 'fw' ),
			),
		),
	),
	'tag'         => array(
		'type'    => 'button-group',
		'label'   => __( 'Question Tag', 'fw' ),
		'value'   => 'h3',
		'choices' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'span' => __( 'No heading', 'fw' ) ),
	),
	'open_first'  => array(
		'type'  => 'switch',
		'label' => __( 'Open the First Question', 'fw' ),
		'value' => true,
	),
	'single_open' => array(
		'type'  => 'switch',
		'label' => __( 'One Open Question', 'fw' ),
		'desc'  => __( 'Opening a question closes the others', 'fw' ),
		'value' => true,
	),
	'schema'      => array(
		'type'  => 'switch',
		'label' => __( 'Structured Data', 'fw' ),
		'desc'  => __( 'Add the FAQPage data for search engines. Disable it if a SEO plugin already adds it on this page.', 'fw' ),
		'value' => true,
	),
);
