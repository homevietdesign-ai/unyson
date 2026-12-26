<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$widths = array();

foreach ( fw_ext( 'builder' ) ? fw_ext_builder_get_item_width( 'page-builder' ) : array() as $id => $width ) {
	$widths[ $id ] = $width['title'];
}

$options = array(
	'tablet_width' => array(
		'label'   => __( 'Width on Tablet', 'fw' ),
		'desc'    => __( 'Screens between 768px and 991px', 'fw' ),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array( '' => __( 'Same as desktop', 'fw' ) ) + $widths,
	),
	'mobile_width' => array(
		'label'   => __( 'Width on Mobile', 'fw' ),
		'desc'    => __( 'Screens up to 767px', 'fw' ),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array( '' => __( 'Full width', 'fw' ) ) + $widths,
	),
	'mobile_order' => array(
		'label'   => __( 'Order on Mobile', 'fw' ),
		'desc'    => __( 'The position in the row on screens up to 767px', 'fw' ),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array(
			''      => __( 'Same as desktop', 'fw' ),
			'first' => __( 'First', 'fw' ),
			'last'  => __( 'Last', 'fw' ),
		),
	),
	'offset'       => array(
		'label'   => __( 'Empty Space Before', 'fw' ),
		'desc'    => __( 'Moves the column away from the start of the row', 'fw' ),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array(
			''     => __( 'None', 'fw' ),
			'1_12' => '1/12',
			'1_6'  => '1/6',
			'1_5'  => '1/5',
			'1_4'  => '1/4',
			'1_3'  => '1/3',
			'5_12' => '5/12',
			'1_2'  => '1/2',
			'2_3'  => '2/3',
			'3_4'  => '3/4',
		),
	),
);
