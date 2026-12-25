<?php

/**
 * Smoke test for every registered option type: a new option type is covered as soon as it is registered.
 * PHPUnit turns any PHP warning, notice or deprecation into a failure.
 */
class TestsUnysonAllOptionTypes extends WP_Unyson_UnitTestCase {
	/**
	 * Option types which can't work without some parameters
	 */
	private static function get_required_params() {
		$text    = array( 'type' => 'text' );
		$choices = array( 'a' => 'A', 'b' => 'B' );
		$image   = 'data:image/gif;base64,R0lGODlhAQABAAAAACw=';

		return array(
			'select'          => array( 'choices' => $choices ),
			'short-select'    => array( 'choices' => $choices ),
			'select-multiple' => array( 'choices' => $choices ),
			'radio'           => array( 'choices' => $choices ),
			'radio-text'      => array( 'choices' => $choices ),
			'checkboxes'      => array( 'choices' => $choices ),
			'button-group'    => array( 'choices' => $choices ),
			'sortable-checkboxes' => array( 'choices' => $choices ),
			'image-picker'    => array( 'choices' => array( 'a' => $image, 'b' => $image ) ),
			'multi-select'    => array( 'population' => 'array', 'choices' => $choices ),
			'multi'           => array( 'inner-options' => array( 'inner' => $text ) ),
			'popup'           => array( 'popup-options' => array( 'inner' => $text ) ),
			'addable-popup'   => array( 'template' => '{{- inner }}', 'popup-options' => array( 'inner' => $text ) ),
			'addable-popup-full' => array( 'template' => '{{- inner }}', 'popup-options' => array( 'inner' => $text ) ),
			'addable-box'     => array( 'box-options' => array( 'inner' => $text ) ),
			'addable-option'  => array( 'option' => $text ),
			'multi-picker'    => array(
				'picker'  => array( 'gadget' => array( 'type' => 'select', 'choices' => $choices ) ),
				'choices' => array( 'a' => array( 'inner' => $text ) ),
			),
		);
	}

	public function data_option_types() {
		$types = array();

		foreach ( fw()->backend->get_option_types() as $type ) {
			if ( 'test-option-type' !== $type ) {
				$types[ $type ] = array( $type );
			}
		}

		return $types;
	}

	/**
	 * @dataProvider data_option_types
	 */
	public function test_renders_with_the_default_value( $type ) {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_current_screen( 'post' );

		$params = self::get_required_params();
		$option = array_merge(
			array( 'type' => $type ),
			isset( $params[ $type ] ) ? $params[ $type ] : array()
		);

		$option_type = fw()->backend->option_type( $type );
		$value       = $option_type->get_value_from_input( $option, null );

		$option_type->enqueue_static( 'test', $option );

		$html = fw()->backend->render_option( 'test', $option, array( 'value' => $value ) );

		$this->assertIsString( $html );
		$this->assertNotSame( '', $html );
	}

	public function test_the_common_option_types_are_registered() {
		$this->assertEmpty( array_diff(
			array(
				'text', 'textarea', 'select', 'checkbox', 'switch', 'upload', 'multi-picker',
				'addable-popup', 'typography-v2', 'icon-v2', 'wp-editor', 'page-builder',
			),
			fw()->backend->get_option_types()
		) );
	}
}
