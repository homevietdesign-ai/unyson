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

	private function render_section( $atts ) {
		$coder = fw_ext( 'shortcodes' )->get_attr_coder( 'json' );

		return fw_ext( 'shortcodes' )->get_shortcode( 'section' )->render(
			$coder->encode( $atts, 'section', 0 ),
			'Content'
		);
	}

	public function test_section_width_and_gutter() {
		$this->assertStringContainsString( 'class="fw-container"', $this->render_section( array( 'is_fullwidth' => false ) ) );
		$this->assertStringContainsString( 'class="fw-container-fluid"', $this->render_section( array( 'is_fullwidth' => true ) ) );

		// sections saved before the "Gutter" option was added
		$this->assertStringNotContainsString( 'fw-gutter', $this->render_section( array( 'is_fullwidth' => true ) ) );

		$this->assertStringNotContainsString( 'fw-gutter', $this->render_section( array( 'gutter' => '' ) ) );
		$this->assertStringContainsString( 'fw-gutter-none', $this->render_section( array( 'gutter' => 'none' ) ) );
		$this->assertStringContainsString( 'fw-gutter-large', $this->render_section( array( 'gutter' => 'large' ) ) );
	}

	public function test_section_options_keep_the_saved_values() {
		$options = fw_ext( 'shortcodes' )->get_shortcode( 'section' )->get_options();
		$values  = fw_get_options_values_from_input( $options, array() );

		$this->assertFalse( $values['is_fullwidth'] );
		$this->assertSame( '', $values['gutter'] );
		$this->assertSame( '', $values['columns_align'] );

		$options['is_fullwidth']['value'] = true;
		$options['gutter']['value']       = 'small';
		$values = fw_get_options_values_from_input( $options, array() );

		$this->assertTrue( $values['is_fullwidth'] );
		$this->assertSame( 'small', $values['gutter'] );
	}

	public function test_the_default_shortcodes_are_loaded() {
		$this->assertEmpty( array_diff(
			array( 'section', 'row', 'column', 'button', 'text_block', 'tabs', 'accordion' ),
			array_keys( fw_ext( 'shortcodes' )->get_shortcodes() )
		) );
	}
}
