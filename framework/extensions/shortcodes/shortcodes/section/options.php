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
	'no_gutter' => array(
		'label'        => __('Gutter', 'fw'),
		'desc'         => __('No gutter: removes the space on the sides of the content and between the columns.', 'fw'),
		'type'         => 'switch',
		'left-choice'  => array(
			'value' => false,
			'label' => __('With gutter', 'fw'),
		),
		'right-choice' => array(
			'value' => true,
			'label' => __('No gutter', 'fw'),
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
