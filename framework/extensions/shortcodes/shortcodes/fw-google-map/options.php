<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'address' => array(
		'type'  => 'text',
		'label' => __( 'Address', 'fw' ),
		'desc'  => __( 'An address, a place name or coordinates, e.g. 21.0285, 105.8542', 'fw' ),
	),
	'embed'   => array(
		'type'  => 'textarea',
		'label' => __( 'Embed Code', 'fw' ),
		'desc'  => __( 'Optional, used instead of the address. In Google Maps open the place, press Share > Embed a map and copy the code or only the link from it.', 'fw' ),
	),
	'height'  => array(
		'type'  => 'unit',
		'label' => __( 'Height', 'fw' ),
		'value' => '400px',
		'units' => array( 'px', 'vh', 'em', 'rem' ),
	),
	'button'  => array(
		'type'  => 'link',
		'label' => __( 'Button', 'fw' ),
		'desc'  => __( 'Optional, displayed under the map. For example a link to the directions.', 'fw' ),
	),
);
