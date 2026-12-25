<?php

class TestsUnysonPageBuilder extends WP_Unyson_UnitTestCase {
	public function set_up() {
		parent::set_up();

		add_post_type_support( 'page', 'fw-page-builder' );
	}

	public function tear_down() {
		remove_post_type_support( 'page', 'fw-page-builder' );

		parent::tear_down();
	}

	private function get_builder_json( $text ) {
		return wp_json_encode( array(
			array(
				'type'   => 'column',
				'width'  => '1_2',
				'atts'   => array(),
				'_items' => array(
					array(
						'type'      => 'simple',
						'shortcode' => 'text_block',
						'atts'      => array( 'text' => $text ),
						'_items'    => array(),
					),
				),
			),
		) );
	}

	public function test_saved_builder_content_is_displayed() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );

		fw_set_db_post_option( $page_id, 'page-builder', array(
			'json'           => $this->get_builder_json( '<p>Xin chào "Unyson"</p>' ),
			'builder_active' => true,
		) );

		$this->assertTrue( fw_ext( 'page-builder' )->is_builder_post( $page_id ) );
		$this->assertStringContainsString( 'Xin chào "Unyson"', get_post( $page_id )->post_content );

		$this->go_to( get_permalink( $page_id ) );
		the_post();
		$html = get_echo( 'the_content' );

		$this->assertStringContainsString( 'fw-page-builder-content', $html );
		$this->assertStringContainsString( 'fw-col-sm-6', $html );
		$this->assertStringContainsString( 'Xin chào', $html );
		$this->assertStringNotContainsString( '[text_block', $html );
	}

	public function test_page_without_builder_is_left_alone() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page', 'post_content' => 'Plain' ) );

		$this->assertFalse( fw_ext( 'page-builder' )->is_builder_post( $page_id ) );

		$this->go_to( get_permalink( $page_id ) );
		the_post();

		$this->assertStringNotContainsString( 'fw-page-builder-content', get_echo( 'the_content' ) );
	}
}
