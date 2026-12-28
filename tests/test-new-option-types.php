<?php

class TestsUnysonNewOptionTypes extends WP_Unyson_UnitTestCase {
	private function value( $type, $input, $option = array() ) {
		return fw()->backend->option_type( $type )->get_value_from_input( $option, $input );
	}

	public function test_link() {
		$this->assertSame(
			array( 'url' => 'https://example.com/?a=1&b=2', 'text' => 'Hi', 'target' => '_blank', 'nofollow' => true ),
			$this->value( 'link', array( 'url' => ' https://example.com/?a=1&b=2 ', 'text' => 'Hi', 'target' => '_blank', 'nofollow' => '1' ) )
		);
		$this->assertSame( '', fw_akg( 'url', $this->value( 'link', array( 'url' => 'javascript:alert(1)' ) ) ) );
		$this->assertSame( '/old', fw_akg( 'url', $this->value( 'link', '/old' ) ) );
	}

	public function test_link_attr() {
		$this->assertSame( array(), fw_option_link_attr( array( 'url' => '' ) ) );
		$this->assertSame( array(), fw_option_link_attr( 'javascript:alert(1)' ) );
		$this->assertSame(
			array( 'href' => '#a', 'target' => '_blank', 'rel' => 'noopener nofollow' ),
			fw_option_link_attr( array( 'url' => '#a', 'target' => '_blank', 'nofollow' => true ) )
		);
	}

	public function test_unit() {
		$this->assertSame( '1.5em', $this->value( 'unit', array( 'number' => '1,5', 'unit' => 'em' ) ) );
		$this->assertSame( '0px', $this->value( 'unit', array( 'number' => '0', 'unit' => 'px' ) ) );
		$this->assertSame( '', $this->value( 'unit', array( 'number' => '', 'unit' => 'px' ) ) );
		$this->assertSame( '5px', $this->value( 'unit', array( 'number' => '5', 'unit' => 'px;color:red' ) ) );
		$this->assertSame( '20rem', $this->value( 'unit', null, array( 'value' => '20rem' ) ) );
	}

	public function test_spacing() {
		$value = $this->value( 'spacing', array( 'top' => '10', 'right' => 'x', 'left' => '-5', 'unit' => '%' ) );

		$this->assertSame( array( 'top' => '10', 'right' => '', 'bottom' => '', 'left' => '-5', 'unit' => '%' ), $value );
		$this->assertSame( 'margin-top:10%;margin-left:-5%;', fw_option_spacing_css( $value, 'margin' ) );
		$this->assertSame( 'border-top-left-radius:10%;border-bottom-left-radius:-5%;', fw_option_spacing_css( $value, 'border-radius' ) );
		$this->assertSame( '', fw_option_spacing_css( null ) );
	}

	public function test_border() {
		$value = $this->value( 'border', array( 'width' => '2', 'style' => 'solid', 'color' => 'red;}', 'radius' => '4' ) );

		$this->assertSame( array( 'width' => '2', 'style' => 'solid', 'color' => '', 'radius' => '4' ), $value );
		$this->assertSame( 'border:2px solid currentColor;border-radius:4px;', fw_option_border_css( $value ) );
		$this->assertSame( '', fw_option_border_css( $this->value( 'border', null ) ) );
	}

	public function test_button_group() {
		$option = array( 'choices' => array( '1' => 'One', '2' => 'Two' ), 'value' => '2' );

		$this->assertSame( '1', $this->value( 'button-group', '1', $option ) );
		$this->assertSame( '2', $this->value( 'button-group', 'wrong', $option ) );
	}

	public function test_sortable_checkboxes() {
		$option = array( 'choices' => array( 'a' => 'A', 'b' => 'B', 'c' => 'C' ), 'value' => array( 'c' => true ) );

		$this->assertSame(
			array( 'b' => true, 'a' => false, 'c' => true ),
			$this->value( 'sortable-checkboxes', array( 'b' => '1', 'removed' => '1', 'a' => '0' ), $option )
		);
	}

	public function test_code_editor() {
		$this->assertSame( 'a > b {}', $this->value( 'code-editor', 'a > b {}' ) );
		$this->assertSame( '', $this->value( 'code-editor', '', array( 'value' => 'default' ) ) );
	}

	public function test_numeric() {
		$decimal = array( 'integer' => false );

		$this->assertSame( 120000000, $this->value( 'numeric', '120,000,000' ) );
		$this->assertSame( 1200000, $this->value( 'numeric', '1.200.000' ) );
		$this->assertSame( 0, $this->value( 'numeric', '0' ) );
		$this->assertSame( '', $this->value( 'numeric', '' ) );
		$this->assertSame( '', $this->value( 'numeric', 'abc' ) );
		$this->assertSame( 5, $this->value( 'numeric', '-5' ) );
		$this->assertSame( -5, $this->value( 'numeric', '-5', array( 'negative' => true ) ) );
		$this->assertSame( 1250.55, $this->value( 'numeric', '1,250.55', $decimal ) );
		$this->assertSame( 1250.6, $this->value( 'numeric', '1,250.55', $decimal + array( 'decimals' => 1 ) ) );
		$this->assertSame( 7, $this->value( 'numeric', null, array( 'value' => '7' ) ) );
	}

	/**
	 * Values already saved, in any format. tests/js/numeric.test.js uses the same cases
	 */
	public function test_numeric_separators_and_rounding() {
		foreach ( json_decode( file_get_contents( __DIR__ . '/data/numeric.json' ), true ) as $case ) {
			list( $input, $option, $expected ) = $case;

			$value = $this->value( 'numeric', $input, $option );

			$this->assertTrue(
				'' === $expected ? '' === $value : ( '' !== $value && (float) $expected === (float) $value ),
				wp_json_encode( $case ) . ' is ' . var_export( $value, true )
			);
		}
	}

	/**
	 * @dataProvider data_numeric_round_trip
	 */
	public function test_numeric_is_not_changed_by_open_and_save( $value, $displayed ) {
		$option = array( 'type' => 'numeric', 'integer' => false, 'negative' => true );

		foreach ( array( $value, (string) $value ) as $saved ) { // from options, from post meta
			$html = fw()->backend->render_option( 'test', $option, array( 'value' => $saved ) );

			$this->assertStringContainsString( 'value="' . $displayed . '"', $html );
			$this->assertSame( $value, $this->value( 'numeric', $displayed, $option ) );
		}
	}

	public function data_numeric_round_trip() {
		return array(
			array( 0.00001, '0.00001' ),
			array( -0.00001, '-0.00001' ),
			array( 1.234e-7, '0.0000001234' ),
			array( 0.0, '0' ),
			array( 1250.05, '1,250.05' ),
			array( 120000000.0, '120,000,000' ),
			array( 1.0e25, '10,000,000,000,000,000,905,969,664' ),
		);
	}

	public function test_numeric_displays_the_saved_value() {
		$render = function ( $value, $option = array() ) {
			return fw()->backend->render_option( 'test', array( 'type' => 'numeric' ) + $option, array( 'value' => $value ) );
		};

		$this->assertStringContainsString( 'value="120,000,000"', $render( '120000000' ) ); // from post meta
		$this->assertStringContainsString( 'value="120,000,000"', $render( '120,000,000' ) );
		$this->assertStringContainsString( 'value="1,250.5"', $render( '1.250,5', array( 'integer' => false ) ) );
		$this->assertStringContainsString( 'value="1,234.5"', $render( 1234.5, array( 'integer' => false ) ) );
		$this->assertStringContainsString( 'value="0"', $render( 0 ) );
		$this->assertStringContainsString( 'value=""', $render( '' ) );
	}

	public function test_media_gallery() {
		$id    = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$input = wp_json_encode( array(
			array( 'id' => $id, 'caption' => "<b>One</b>\n\"two\"" ),
			array( 'id' => $id ),
			array( 'id' => 999999 ),
			array( 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'poster' => $id ),
			array( 'url' => 'javascript:alert(1)' ),
		) );
		$value = $this->value( 'media-gallery', $input, array( 'allow_poster' => true ) );

		$this->assertSame( array( 'image', 'link' ), wp_list_pluck( $value, 'type' ) );
		$this->assertSame( "One\n\"two\"", $value[0]['caption'] );
		$this->assertSame( array( 0, $id ), wp_list_pluck( $value, 'poster_id' ) );
		$this->assertSame( $value, $this->value( 'media-gallery', $value, array( 'allow_poster' => true ) ) );

		$this->assertSame( array(), $this->value( 'media-gallery', '[]', array( 'value' => $value ) ) );
		$this->assertCount( 1, $this->value( 'media-gallery', $input, array( 'allow_links' => false ) ) );
		$this->assertCount( 1, $this->value( 'media-gallery', $input, array( 'media_types' => array( 'video' ) ) ) );

		// the value of the multi-upload option type
		$this->assertCount( 1, $this->value( 'media-gallery', array( array( 'attachment_id' => (string) $id, 'url' => '//example.com/a.jpg' ) ) ) );
	}
}
