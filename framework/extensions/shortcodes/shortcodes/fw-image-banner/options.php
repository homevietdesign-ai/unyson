<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'image'   => array(
		'type'        => 'upload',
		'label'       => __( 'Image', 'fw' ),
		'images_only' => true,
	),
	'title'   => array(
		'type'  => 'textarea',
		'label' => __( 'Title', 'fw' ),
		'attr'  => array( 'rows' => 2 ),
	),
	'tag'     => array(
		'type'    => 'button-group',
		'label'   => __( 'Title Tag', 'fw' ),
		'value'   => 'h2',
		'choices' => array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'p' => __( 'No heading', 'fw' ) ),
	),
	'text'    => array(
		'type'  => 'textarea',
		'label' => __( 'Text', 'fw' ),
	),
	'button'  => array(
		'type'  => 'link',
		'label' => __( 'Button', 'fw' ),
	),
	'height'  => array(
		'type'    => 'button-group',
		'label'   => __( 'Height', 'fw' ),
		'desc'    => __( 'The banner is higher if the text does not fit', 'fw' ),
		'value'   => 'image',
		'choices' => array(
			'image'  => __( 'Same as the image', 'fw' ),
			'half'   => __( 'Half of the screen', 'fw' ),
			'screen' => __( 'Full screen', 'fw' ),
		),
	),
	'align'   => array(
		'type'    => 'button-group',
		'label'   => __( 'Alignment', 'fw' ),
		'value'   => 'center',
		'choices' => array(
			'start'  => __( 'Left', 'fw' ),
			'center' => __( 'Center', 'fw' ),
			'end'    => __( 'Right', 'fw' ),
		),
	),
	'overlay' => array(
		'type'       => 'slider',
		'label'      => __( 'Overlay', 'fw' ),
		'desc'       => __( 'How dark the image is, in percent. A darker image makes the text easier to read.', 'fw' ),
		'value'      => 45,
		'properties' => array( 'min' => 0, 'max' => 90, 'step' => 5 ),
	),
);
