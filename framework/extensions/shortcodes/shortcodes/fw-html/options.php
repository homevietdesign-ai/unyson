<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'html' => array(
		'type'  => 'code-editor',
		'mode'  => 'html',
		'rows'  => 16,
		'label' => __( 'HTML Code', 'fw' ),
		'desc'  => __( 'Scripts and iframes are kept only if they are saved by a user who is allowed to use them.', 'fw' ),
	),
);
