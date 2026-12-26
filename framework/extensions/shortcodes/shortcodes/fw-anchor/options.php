<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'name'   => array(
		'type'  => 'text',
		'label' => __( 'Name', 'fw' ),
		'desc'  => __( 'Letters, numbers and dashes, unique in the page. If the name is contact, the link is #contact', 'fw' ),
	),
	'offset' => array(
		'type'  => 'number',
		'label' => __( 'Space Above', 'fw' ),
		'desc'  => __( 'In pixels. Use the height of the header if it is always visible.', 'fw' ),
		'value' => '0',
		'attr'  => array( 'min' => 0 ),
	),
);
