<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'text' => array(
		'type'          => 'wp-editor',
		'size'          => 'large',
		'editor_height' => 360,
		'label'         => __( 'Content', 'fw' ),
		'desc'          => __( 'Enter some content for this texblock', 'fw' ),
	),
);
