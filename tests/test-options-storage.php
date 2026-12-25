<?php

/**
 * Options of posts, terms and theme settings: save, read back, and who may save what.
 */
class TestsUnysonOptionsStorage extends WP_Unyson_UnitTestCase {
	public function test_post_option() {
		$post_id = self::factory()->post->create();

		fw_set_db_post_option( $post_id, 'group/title', 'It\'s a "quoted" \ value' );
		fw_set_db_post_option( $post_id, 'group/list', array( 1, 2 ) );

		$this->assertSame( 'It\'s a "quoted" \ value', fw_get_db_post_option( $post_id, 'group/title' ) );
		$this->assertSame( array( 1, 2 ), fw_get_db_post_option( $post_id, 'group/list' ) );
		$this->assertSame( 'fallback', fw_get_db_post_option( $post_id, 'missing', 'fallback' ) );
	}

	public function test_term_option() {
		$term_id = self::factory()->category->create();

		fw_set_db_term_option( $term_id, 'category', 'color', '#ff0000' );

		$this->assertSame( '#ff0000', fw_get_db_term_option( $term_id, 'category', 'color' ) );
	}

	public function test_theme_settings_option() {
		fw_set_db_settings_option( 'logo/width', 120 );

		$this->assertSame( 120, fw_get_db_settings_option( 'logo/width' ) );
	}

	/**
	 * @dataProvider data_protected_meta
	 */
	public function test_stored_values_are_protected_meta( $meta_key, $expected ) {
		$this->assertSame( $expected, is_protected_meta( $meta_key, 'post' ) );
	}

	public function data_protected_meta() {
		return array(
			array( 'fw_options', true ),
			array( 'fw_option:title', true ),
			array( 'fw:opt:ext:pb:page-builder:json', true ),
			array( 'my_field', false ),
		);
	}

	public function test_post_form_saves_options_without_scripts_for_an_author() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$post_id = self::factory()->post->create( array( 'post_author' => get_current_user_id() ) );

		add_filter( 'fw_post_options', array( $this, 'add_post_options' ) );

		$_POST['post_ID'] = $post_id;
		$_POST[ fw()->backend->get_options_name_attr_prefix() ] = array(
			'intro' => 'Hello <strong>you</strong><script>alert(1)</script>',
		);
		wp_update_post( array( 'ID' => $post_id, 'post_title' => 'Changed' ) );

		$intro = fw_get_db_post_option( $post_id, 'intro' );

		$this->assertStringContainsString( 'Hello <strong>you</strong>', $intro );
		$this->assertStringNotContainsString( '<script', $intro );
	}

	public function add_post_options( $options ) {
		$options['intro'] = array( 'type' => 'textarea' );

		return $options;
	}
}
