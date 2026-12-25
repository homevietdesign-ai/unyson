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
}
