<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	'is_fullwidth' => array(
		'label'        => __('Content Width', 'fw'),
		'desc'         => __('Full-width: the content has the maximum width of the website. Full-content: the content is as wide as the section.', 'fw'),
		'type'         => 'switch',
		// the values must remain boolean, they are saved in the existing pages
		'left-choice'  => array(
			'value' => false,
			'label' => __('Full-width', 'fw'),
		),
		'right-choice' => array(
			'value' => true,
			'label' => __('Full-content', 'fw'),
		),
	),
	'gutter' => array(
		'label'   => __('Gutter', 'fw'),
		'desc'    => __('The space between the columns. None also removes the space on the sides of the content.', 'fw'),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array(
			''      => __('Default', 'fw'),
			'none'  => __('None', 'fw'),
			'small' => __('Small', 'fw'),
			'large' => __('Large', 'fw'),
		),
	),
	'columns_align' => array(
		'label'   => __('Columns Alignment', 'fw'),
		'desc'    => __('The vertical position of the columns from the same row', 'fw'),
		'type'    => 'short-select',
		'value'   => '',
		'choices' => array(
			''        => __('Top', 'fw'),
			'center'  => __('Center', 'fw'),
			'bottom'  => __('Bottom', 'fw'),
			'stretch' => __('Equal height', 'fw'),
		),
	),
	'background_color' => array(
		'label' => __('Background Color', 'fw'),
		'desc'  => __('Please select the background color', 'fw'),
		'type'  => 'color-picker',
	),
	'background_image' => array(
		'label'   => __('Background Image', 'fw'),
		'desc'    => __('Please select the background image', 'fw'),
		'type'    => 'background-image',
		'choices' => array(//	in future may will set predefined images
		)
	),
	'video' => array(
		'label' => __('Background Video', 'fw'),
		'desc'  => __('Insert Video URL to embed this video', 'fw'),
		'type'  => 'text',
	)
);
