<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$post_types = array();

foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $post_type ) {
	if ( $post_type->name !== 'attachment' ) {
		$post_types[ $post_type->name ] = $post_type->labels->name;
	}
}

$options = array(
	'post_type' => array(
		'type'    => 'select',
		'label'   => __( 'Post Type', 'fw' ),
		'value'   => 'post',
		'choices' => $post_types,
	),
	'terms'     => array(
		'type'       => 'multi-select',
		'label'      => __( 'Categories', 'fw' ),
		'desc'       => __( 'Leave empty to display all', 'fw' ),
		'population' => 'taxonomy',
		'source'     => array_values( array_diff(
			get_taxonomies( array( 'public' => true ) ),
			array( 'post_format' )
		) ),
		'show-type'  => true,
	),
	'count'     => array(
		'type'       => 'slider',
		'label'      => __( 'Number of Posts', 'fw' ),
		'value'      => 6,
		'properties' => array( 'min' => 1, 'max' => 24, 'step' => 1 ),
	),
	'columns' => array(
		'type'    => 'button-group',
		'label'   => __( 'Columns', 'fw' ),
		'value'   => '3',
		'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
	),
	'order'     => array(
		'type'    => 'select',
		'label'   => __( 'Order', 'fw' ),
		'value'   => 'newest',
		'choices' => array(
			'newest'   => __( 'Newest first', 'fw' ),
			'oldest'   => __( 'Oldest first', 'fw' ),
			'modified' => __( 'Last modified', 'fw' ),
			'title'    => __( 'Title', 'fw' ),
			'menu'     => __( 'Menu order', 'fw' ),
			'random'   => __( 'Random', 'fw' ),
		),
	),
	'elements'  => array(
		'type'    => 'sortable-checkboxes',
		'label'   => __( 'Elements', 'fw' ),
		'desc'    => __( 'Drag to change the order', 'fw' ),
		'value'   => array(
			'image'   => true,
			'title'   => true,
			'meta'    => true,
			'excerpt' => true,
			'button'  => false,
		),
		'choices' => array(
			'image'   => __( 'Featured Image', 'fw' ),
			'title'   => __( 'Title', 'fw' ),
			'meta'    => __( 'Date', 'fw' ),
			'excerpt' => __( 'Excerpt', 'fw' ),
			'button'  => __( 'Read More Link', 'fw' ),
		),
	),
);
