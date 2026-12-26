<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'desktop' => array(
		'type'  => 'number',
		'label' => __( 'Height on Desktop', 'fw' ),
		'desc'  => __( 'In pixels, on screens from 1200px', 'fw' ),
		'value' => '80',
		'attr'  => array( 'min' => 0 ),
	),
	'mobile'  => array(
		'type'  => 'number',
		'label' => __( 'Height on Mobile', 'fw' ),
		'desc'  => __( 'In pixels, on screens up to 576px. Between them the height changes gradually.', 'fw' ),
		'value' => '40',
		'attr'  => array( 'min' => 0 ),
	),
);
