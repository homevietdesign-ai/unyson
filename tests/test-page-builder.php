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

	private function count_updates( $page_id, $callback ) {
		$count   = 0;
		$counter = function ( $id ) use ( &$count, $page_id ) {
			$count += $id === $page_id ? 1 : 0;
		};

		add_action( 'post_updated', $counter );
		$callback();
		remove_action( 'post_updated', $counter );

		return $count;
	}

	public function test_post_is_updated_only_if_the_content_was_changed() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$save    = function ( $text ) use ( $page_id ) {
			return $this->count_updates( $page_id, function () use ( $page_id, $text ) {
				fw_set_db_post_option( $page_id, 'page-builder', array(
					'json'           => $this->get_builder_json( $text ),
					'builder_active' => true,
				) );
			} );
		};

		foreach ( array( '<p>One</p>', '<p>Xin chào "C:\\dir" \'x\' &amp; 😀</p>' ) as $text ) {
			$this->assertSame( 1, $save( $text ) );
			$content = get_post( $page_id )->post_content;

			$this->assertSame( 0, $save( $text ) );
			clean_post_cache( $page_id );
			$this->assertSame( $content, get_post( $page_id )->post_content );
		}

		$this->assertStringContainsString( 'Xin chào', $content );

		// the same html, but other options
		$json = str_replace( '"atts":[]', '"atts":{"unknown":"1"}', $this->get_builder_json( $text ) );
		$this->assertSame( 1, $this->count_updates( $page_id, function () use ( $page_id, $json ) {
			fw_set_db_post_option( $page_id, 'page-builder', array( 'json' => $json, 'builder_active' => true ) );
		} ) );
	}

	public function test_missing_post_is_not_updated() {
		$this->assertSame( 0, $this->count_updates( 999999, function () {
			fw_ext( 'page-builder' )->_action_fw_post_options_update( 999999, null, array() );
		} ) );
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

		$response = $this->ajax_save( $page_id, array( 'post_title' => 'Trang "mới"' ) + $this->builder_input( 'Text' ) );

		$this->assertTrue( $response['success'] );
		$this->assertSame( 'draft', $response['data']['status'] );
		$this->assertStringContainsString( "post=$page_id&action=edit", $response['data']['edit_url'] );
		$this->assertSame( 'Trang "mới"', get_post( $page_id )->post_title );
		$this->assertStringContainsString( 'Text', fw_get_db_post_option( $page_id, 'page-builder/json' ) );
		$this->assertTrue( fw_get_db_post_option( $page_id, 'page-builder/builder_active' ) );
	}

	private function builder_input( $text ) {
		return array(
			'page-builder-active' => 'true',
			'fw_options'          => array( 'page-builder' => $this->get_builder_json( $text ) ),
		);
	}

	/**
	 * @dataProvider data_not_stored_meta
	 */
	public function test_ajax_save_tells_when_the_builder_is_not_stored( $meta_key ) {
		global $wpdb;

		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$break   = function ( $query ) use ( $meta_key, $wpdb ) {
			return preg_match( "/^\s*(INSERT|UPDATE) .*$wpdb->postmeta.*$meta_key/s", $query ) ? 'SELECT wrong query' : $query;
		};

		add_filter( 'query', $break );
		$suppress = $wpdb->suppress_errors();
		$response = $this->ajax_save( $page_id, array( 'post_title' => 'New' ) + $this->builder_input( 'Text' ) );
		$wpdb->suppress_errors( $suppress );
		remove_filter( 'query', $break );

		$this->assertFalse( $response['success'] );
		$this->assertNotEmpty( $response['data']['message'] );
	}

	public function data_not_stored_meta() {
		return array( array( 'fw:opt:ext:pb:page-builder:json' ), array( 'fw_options' ) );
	}

	public function test_ajax_save_tells_when_the_builder_was_not_received() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertFalse( fw_akg( 'success', $this->ajax_save( $page_id, array( 'post_title' => 'New' ) ) ) );

		foreach ( array( array( 'page-builder' => '[{"type":"col' ), array( 'other' => '1' ) ) as $options ) {
			$page_id  = self::factory()->post->create( array( 'post_type' => 'page' ) );
			$response = $this->ajax_save( $page_id, array( 'post_title' => 'New', 'fw_options' => $options ) );

			$this->assertFalse( $response['success'] );
		}
	}

	public function test_ajax_save_of_an_empty_builder() {
		$page_id  = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$response = $this->ajax_save( $page_id, array( 'post_title' => 'New', 'fw_options' => array( 'page-builder' => '[]' ) ) );

		$this->assertTrue( $response['success'] );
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

	private function column( $width, $atts = array(), $items = array() ) {
		return array(
			'type'   => 'column',
			'width'  => $width,
			'atts'   => $atts,
			'_items' => $items,
		);
	}

	private function text( $text ) {
		return array(
			'type'      => 'simple',
			'shortcode' => 'text_block',
			'atts'      => array( 'text' => $text ),
			'_items'    => array(),
		);
	}

	private function render_items( $items, $section_atts = array() ) {
		return do_shortcode( fw()->backend->option_type( 'page-builder' )->json_to_shortcodes( array(
			array(
				'type'   => 'section',
				'atts'   => $section_atts,
				'_items' => $items,
			),
		) ) );
	}

	public function test_columns_without_grid_options_keep_their_html() {
		$html = $this->render_items( array( $this->column( '1_3' ), $this->column( '2_3' ), $this->column( '1_2' ) ) );

		$this->assertSame( 2, substr_count( $html, '<div class="fw-row">' ) );
		$this->assertStringContainsString( '<div class="fw-col-xs-12 fw-col-sm-4">', $html );
		$this->assertStringNotContainsString( 'fw-layout', $html );
		$this->assertStringNotContainsString( 'style=', $html );
	}

	public function test_column_grid_options() {
		$html = $this->render_items( array(
			$this->column( '1_4', array( 'tablet_width' => '1_2', 'mobile_width' => '1_2', 'mobile_order' => 'last' ) ),
			$this->column( '5_12' ),
			$this->column( '1_1' ),
		) );

		$this->assertStringContainsString(
			'style="--fw-col:15;--fw-col-tablet:30;--fw-col-tablet-offset:0%;--fw-col-mobile:30;--fw-col-mobile-order:1;"',
			$html
		);
		$this->assertStringContainsString( 'style="--fw-col:25;"', $html );

		// the second row doesn't use the options
		$this->assertSame( 1, substr_count( $html, 'fw-layout-grid' ) );
		$this->assertStringContainsString( '<div class="fw-col-xs-12">', $html );
	}

	public function test_column_width_on_every_screen() {
		$html = $this->render_items( array( $this->column( '1_2', array(
			'large_width'     => '1_3',
			'laptop_width'    => '3_4',
			'tablet_width'    => '1_1',
			'landscape_width' => '1_2',
			'offset'          => '1_3',
		) ) ) );

		$this->assertStringContainsString(
			'style="--fw-col:50;--fw-col-offset:40%;--fw-col-large:40;--fw-col-large-offset:50%;'
			. '--fw-col-laptop:60;--fw-col-laptop-offset:25%;--fw-col-tablet:60;--fw-col-tablet-offset:0%;--fw-col-landscape:30;"',
			$html
		);
	}

	public function test_column_offset_takes_space_in_the_row() {
		$html = $this->render_items( array(
			$this->column( '1_2', array( 'offset' => '1_4' ) ),
			$this->column( '1_4' ),
			$this->column( '1_4' ),
		) );

		$this->assertStringContainsString( '--fw-col:45;--fw-col-offset:33.3333%;', $html );
		$this->assertSame( 1, substr_count( $html, 'fw-layout-grid' ) );
		$this->assertSame( 1, substr_count( $html, '<div class="fw-row">' ) );

		// never wider than the row
		$this->assertSame( 15, _Page_Builder_Grid::get_offset_tracks( array( 'offset' => '1_2' ), '3_4' ) );
	}

	public function test_section_gutter_and_alignment() {
		$items = array( $this->column( '1_2' ), $this->column( '1_2' ), $this->column( '1_1' ) );

		$this->assertSame( 2, substr_count( $this->render_items( $items, array( 'gutter' => 'none' ) ), 'fw-row fw-layout-grid' ) );
		$this->assertSame( 2, substr_count(
			$this->render_items( $items, array( 'columns_align' => 'stretch' ) ),
			'fw-row fw-layout-grid fw-layout-align-stretch'
		) );
	}

	public function test_nested_columns() {
		$html = $this->render_items( array(
			$this->column( '1_2', array(), array(
				$this->text( 'Before' ),
				$this->column( '1_2', array(), array( $this->text( 'Inner A' ) ) ),
				$this->column( '1_2', array(), array( $this->text( 'Inner B' ) ) ),
				$this->column( '1_1', array(), array( $this->text( 'Inner C' ) ) ),
			) ),
			$this->column( '1_2', array(), array( $this->text( 'Second' ) ) ),
		) );

		foreach ( array( 'Before', 'Inner A', 'Inner B', 'Inner C', 'Second' ) as $text ) {
			$this->assertSame( 1, substr_count( $html, $text ) );
		}

		$this->assertStringNotContainsString( '[', $html );
		$this->assertStringNotContainsString( '_inner', $html );
		$this->assertSame( 2, substr_count( $html, 'fw-layout-grid' ) );
		$this->assertSame( substr_count( $html, '<div' ), substr_count( $html, '</div>' ) );
	}

	public function test_landing_page_template() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page', 'post_content' => 'Landing content' ) );
		$other   = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertArrayHasKey( 'fw-landing-page.php', wp_get_theme()->get_page_templates() );

		update_post_meta( $page_id, '_wp_page_template', 'fw-landing-page.php' );

		$this->go_to( get_permalink( $other ) );
		$this->assertSame( 'theme.php', apply_filters( 'template_include', 'theme.php' ) );

		$this->go_to( get_permalink( $page_id ) );
		$template = apply_filters( 'template_include', 'theme.php' );
		$this->assertSame( 'landing-page.php', basename( $template ) );

		ob_start();
		include $template;
		$html = ob_get_clean();

		$this->assertStringContainsString( 'Landing content', $html );
		$this->assertStringContainsString( 'fw-landing-page', $html );
		$this->assertStringContainsString( '</html>', $html );
		$this->assertStringNotContainsString( '<header', $html );
	}
}
