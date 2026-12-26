<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'          => __( 'Anchor', 'fw' ),
	'description'    => __( 'Add a place in the page that a link or a menu can go to', 'fw' ),
	'tab'            => __( 'Content Elements', 'fw' ),
	'popup_size'     => 'small',
	'title_template' => '{{- title }}{{ if (o.name) { }}: #{{- o.name }}{{ } }}',
);
