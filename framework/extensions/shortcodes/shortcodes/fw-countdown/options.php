<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'date'    => array(
		'type'  => 'datetime-picker',
		'label' => __( 'Date', 'fw' ),
		'desc'  => __( 'In the timezone of your site', 'fw' ),
	),
	'expired' => array(
		'type'  => 'textarea',
		'label' => __( 'Expired Message', 'fw' ),
		'desc'  => __( 'Displayed after the date has passed', 'fw' ),
	),
);
