<?php

/**
 * Smoke test for every shortcode: a new shortcode is covered as soon as its directory is added.
 */
class TestsUnysonShortcodes extends WP_Unyson_UnitTestCase {
	public function data_shortcodes() {
		$tags = array();

		foreach ( array_keys( fw_ext( 'shortcodes' )->get_shortcodes() ) as $tag ) {
			$tags[ $tag ] = array( $tag );
		}

		return $tags;
	}

	/**
	 * @dataProvider data_shortcodes
	 */
	public function test_renders_with_default_attributes( $tag ) {
		$shortcode = fw_ext( 'shortcodes' )->get_shortcode( $tag );
		$atts      = fw_get_options_values_from_input( (array) $shortcode->get_options(), array() );

		if ( 'column' === $tag ) {
			$atts['width'] = '1_2'; // always set by the page builder
		}

		$coder = fw_ext( 'shortcodes' )->get_attr_coder( 'json' );

		$this->assertTrue( shortcode_exists( $tag ) );
		$this->assertIsString( $shortcode->render( $coder->encode( $atts, $tag, 0 ), 'Content' ) );
	}

	public function test_the_default_shortcodes_are_loaded() {
		$this->assertEmpty( array_diff(
			array( 'section', 'row', 'column', 'button', 'text_block', 'tabs', 'accordion' ),
			array_keys( fw_ext( 'shortcodes' )->get_shortcodes() )
		) );
	}
}
