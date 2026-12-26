<?php

/**
 * The framework must work the same as a plugin and embedded in a theme (UNYSON_MODE=theme).
 */
class TestsUnysonEmbedding extends WP_Unyson_UnitTestCase {
	private function is_embedded() {
		return 'theme' === getenv( 'UNYSON_MODE' );
	}

	public function test_framework_is_loaded_from_the_expected_place() {
		if ( $this->is_embedded() ) {
			$this->assertFalse( function_exists( '_action_fw_plugin_activate' ) );
			$this->assertSame( fw_fix_path( get_template_directory() ) . '/framework', fw_get_framework_directory() );
			$this->assertSame( get_template_directory_uri() . '/framework', fw_get_framework_directory_uri() );
		} else {
			$this->assertSame( fw_fix_path( dirname( __DIR__ ) ) . '/framework', fw_get_framework_directory() );
			$this->assertSame( plugins_url( 'framework', __DIR__ ), fw_get_framework_directory_uri() );
		}
	}

	public function test_extension_path_and_url_match() {
		$ext = fw_ext( 'page-builder' );

		$this->assertStringStartsWith( fw_get_framework_directory_uri( '/extensions/' ), $ext->get_uri() );
		$this->assertSame(
			str_replace( fw_get_framework_directory(), '', $ext->get_path() ),
			str_replace( fw_get_framework_directory_uri(), '', $ext->get_uri() )
		);
	}

	public function test_translations_follow_the_locale() {
		$this->assertSame( 'Add', __( 'Add', 'fw' ) );

		add_filter( 'get_available_languages', $languages = function () {
			return array( 'fr_FR', 'vi' );
		} );
		$GLOBALS['wp_locale_switcher'] = new WP_Locale_Switcher();
		$GLOBALS['wp_locale_switcher']->init();

		switch_to_locale( 'fr_FR' );
		$french = __( 'Add', 'fw' );
		restore_previous_locale();

		switch_to_locale( 'vi' );
		$vietnamese = __( 'Admin Name', 'fw' );
		restore_previous_locale();

		remove_filter( 'get_available_languages', $languages );

		$this->assertSame( 'Ajouter', $french );
		$this->assertSame( 'Tên quản lý', $vietnamese );
		$this->assertSame( 'Add', __( 'Add', 'fw' ) );
	}

	public function test_url_of_a_symlinked_theme() {
		$real = get_temp_dir() . 'unyson-real-theme';
		$link = get_temp_dir() . 'unyson-linked-theme';

		is_dir( $real ) || mkdir( $real );
		is_link( $link ) || symlink( $real, $link );

		$dir = function () use ( $link ) {
			return $link;
		};
		$uri = function () {
			return 'http://example.org/wp-content/themes/linked';
		};

		add_filter( 'template_directory', $dir );
		add_filter( 'template_directory_uri', $uri );
		FW_Cache::del( 'fw:paths_to_urls' );

		$url = fw_get_path_url( realpath( $real ) . '/framework' );

		remove_filter( 'template_directory', $dir );
		remove_filter( 'template_directory_uri', $uri );
		FW_Cache::del( 'fw:paths_to_urls' );
		unlink( $link );
		rmdir( $real );

		$this->assertSame( 'http://example.org/wp-content/themes/linked/framework', $url );
	}

	/**
	 * The first request after a theme switch can come from a visitor.
	 */
	public function test_theme_switch_activates_supported_extensions_without_a_logged_in_user() {
		$option   = fw()->extensions->_get_active_extensions_db_option_name();
		$manifest = new ReflectionProperty( 'FW_Manifest', 'manifest' );
		PHP_VERSION_ID < 80100 && $manifest->setAccessible( true );
		$original = $manifest->getValue( fw()->theme->manifest );

		$manifest->setValue( fw()->theme->manifest, array_merge( $original, array(
			'supported_extensions' => array( 'page-builder' => array(), 'not-installed' => array() ),
		) ) );
		update_option( $option, array() );
		wp_set_current_user( 0 );

		fw()->extensions->manager->_action_theme_switch();

		$manifest->setValue( fw()->theme->manifest, $original );

		$active = array_keys( get_option( $option ) );
		sort( $active );

		$this->assertSame( array( 'builder', 'page-builder', 'shortcodes' ), $active );
		$this->assertWPError( fw()->extensions->manager->activate_extensions( array( 'blog' => array() ) ) );
	}

	public function test_theme_layout_is_loaded_only_if_the_theme_supports_it() {
		wp_dequeue_style( 'fw-layout' );
		_fw_action_enqueue_theme_layout();
		$this->assertFalse( wp_style_is( 'fw-layout' ) );

		add_theme_support( 'unyson-layout' );
		_fw_action_enqueue_theme_layout();
		remove_theme_support( 'unyson-layout' );

		$this->assertTrue( wp_style_is( 'fw-layout' ) );
		$this->assertFileExists( fw_get_framework_directory( '/static/css/layout.css' ) );

		wp_dequeue_style( 'fw-layout' );
	}
}
