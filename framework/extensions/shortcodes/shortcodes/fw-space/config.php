<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'          => __( 'Responsive Space', 'fw' ),
	'description'    => __( 'Add an empty space that is smaller on mobile', 'fw' ),
	'tab'            => __( 'Content Elements', 'fw' ),
	'popup_size'     => 'small',
	'title_template' => '{{- title }}{{ if (o.desktop) { }} {{- o.mobile }} - {{- o.desktop }}px{{ } }}',
);
