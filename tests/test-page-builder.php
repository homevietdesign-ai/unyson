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

	public function test_admin_name_is_saved_but_not_sent_to_the_frontend() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$items   = json_decode( $this->get_builder_json( 'Text' ), true );

		$items[0]['fw-admin-name']              = 'Name of column';
		$items[0]['_items'][0]['fw-admin-name'] = 'Name of "text" <b>';

		$items = array( array(
			'type'          => 'section',
			'atts'          => array(),
			'fw-admin-name' => 'Name of section',
			'_items'        => $items,
		) );

		// what the builder does with the submitted value
		$items = fw()->backend->option_type( 'page-builder' )->get_value_from_items( $items );

		fw_set_db_post_option( $page_id, 'page-builder', array(
			'json'           => wp_json_encode( $items ),
			'builder_active' => true,
		) );

		$value   = fw_get_db_post_option( $page_id, 'page-builder' );
		$section = json_decode( $value['json'], true )[0];

		$this->assertSame( 'Name of section', $section['fw-admin-name'] );
		$this->assertSame( 'Name of column', $section['_items'][0]['fw-admin-name'] );
		$this->assertSame( 'Name of "text" <b>', $section['_items'][0]['_items'][0]['fw-admin-name'] );

		$shortcodes = fw()->backend->option_type( 'page-builder' )->json_to_shortcodes( $value['json'] );

		$this->assertStringContainsString( '[text_block', $shortcodes );

		foreach ( array( $shortcodes, get_post( $page_id )->post_content ) as $content ) {
			$this->assertStringNotContainsString( 'Name of', $content );
			$this->assertStringNotContainsString( 'admin-name', $content );
		}
	}

	/**
	 * Does the same as wp-admin/post.php when the "Save" button from the builder header is pressed
	 */
	private function ajax_save( $post_id, array $post_data ) {
		require_once ABSPATH . 'wp-admin/includes/admin.php';

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		add_filter( 'wp_doing_ajax', '__return_true' ); // makes wp_send_json() call wp_die() instead of die
		add_filter( 'wp_die_ajax_handler', array( $this, 'get_wp_die_handler' ) );

		$_POST = wp_slash( array_merge( array(
			'post_ID'                                => $post_id,
			'post_type'                              => get_post_type( $post_id ),
			'post_title'                             => '',
			'content'                                => '',
			'save'                                   => '1',
			FW_Extension_Page_Builder::AJAX_SAVE_KEY => '1',
		), $post_data ) );
		$_REQUEST = $_POST;

		ob_start();

		try {
			edit_post();
			apply_filters( 'redirect_post_location', 'http://example.org/', $post_id );
			$this->fail( 'The redirect was not replaced with a json' );
		} catch ( WPDieException $e ) {
			return json_decode( ob_get_contents(), true );
		} finally {
			ob_end_clean();
			$_POST = $_REQUEST = array();
		}
	}

	public function test_ajax_save() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page', 'post_status' => 'draft' ) );

		$response = $this->ajax_save( $page_id, array( 'post_title' => 'Trang "mới"' ) );

		$this->assertTrue( $response['success'] );
		$this->assertSame( 'draft', $response['data']['status'] );
		$this->assertStringContainsString( "post=$page_id&action=edit", $response['data']['edit_url'] );
		$this->assertSame( 'Trang "mới"', get_post( $page_id )->post_title );
	}

	public function test_ajax_save_tells_when_wordpress_refuses_an_empty_post() {
		// unlike pages, posts support the excerpt, so WordPress doesn't save them without title and content
		$post_id = self::factory()->post->create( array( 'post_title' => 'Old' ) );

		$response = $this->ajax_save( $post_id, array( 'excerpt' => '' ) );

		$this->assertFalse( $response['success'] );
		$this->assertNotEmpty( $response['data']['message'] );
		$this->assertSame( 'Old', get_post( $post_id )->post_title );
	}

	public function test_normal_save_still_redirects() {
		$this->assertSame( 'http://example.org/', apply_filters( 'redirect_post_location', 'http://example.org/', 1 ) );
	}

	public function test_page_without_builder_is_left_alone() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page', 'post_content' => 'Plain' ) );

		$this->assertFalse( fw_ext( 'page-builder' )->is_builder_post( $page_id ) );

		$this->go_to( get_permalink( $page_id ) );
		the_post();

		$this->assertStringNotContainsString( 'fw-page-builder-content', get_echo( 'the_content' ) );
	}
}
