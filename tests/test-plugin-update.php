<?php

class TestsUnysonPluginUpdate extends WP_Unyson_UnitTestCase {
	private $requested = array();

	public function set_up() {
		parent::set_up();

		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';

		if ( 'theme' === getenv( 'UNYSON_MODE' ) && 'test_update_keeps_only_the_extensions_missing_from_the_new_version' !== $this->getName() ) {
			$this->assertFalse( class_exists( '_FW_Github_Update' ) );
			$this->markTestSkipped( 'Only the plugin is updated from GitHub.' );
		}
	}

	private function mock_release( $body, $code = 200 ) {
		add_filter( 'pre_http_request', function ( $response, $args, $url ) use ( $body, $code ) {
			$this->requested[] = $url;

			return array(
				'headers'  => array(),
				'cookies'  => array(),
				'filename' => null,
				'response' => array( 'code' => $code, 'message' => '' ),
				'body'     => is_string( $body ) ? $body : json_encode( $body ),
			);
		}, 20, 3 );
	}

	private function get_update( $file = null ) {
		return apply_filters(
			'update_plugins_github.com', false, array(), $file ? $file : plugin_basename( dirname( __DIR__ ) . '/unyson.php' ), array()
		);
	}

	public function test_header_makes_wordpress_ask_github() {
		$data = get_plugin_data( dirname( __DIR__ ) . '/unyson.php', false, false );

		$this->assertSame( _FW_Github_Update::REPO_URL, $data['UpdateURI'] );
		$this->assertSame( fw()->manifest->get_version(), $data['Version'] );
	}

	public function test_update_is_offered() {
		$this->mock_release( array( 'version' => '99.1', 'tested' => '7.2', 'requires' => '6.0', 'requires_php' => '7.4' ) );

		$update = $this->get_update();

		$this->assertSame( '99.1', $update['version'] );
		$this->assertSame( '7.4', $update['requires_php'] );
		$this->assertSame( '6.0', $update['requires'] );
		$this->assertSame( _FW_Github_Update::REPO_URL . '/releases/download/v99.1/unyson.zip', $update['package'] );
		$this->assertSame( array( _FW_Github_Update::REPO_URL . '/releases/latest/download/update.json' ), $this->requested );
	}

	public function test_other_plugins_are_ignored() {
		$this->mock_release( array( 'version' => '99.1' ) );

		$this->assertFalse( $this->get_update( 'other/other.php' ) );
		$this->assertSame( array(), $this->requested );
	}

	/**
	 * @dataProvider data_bad_releases
	 */
	public function test_bad_release_is_ignored( $body, $code ) {
		$this->mock_release( $body, $code );

		$this->assertFalse( $this->get_update() );
		$this->assertWPError( plugins_api( 'plugin_information', array( 'slug' => 'unyson' ) ) );
	}

	public function data_bad_releases() {
		return array(
			'no release'   => array( 'Not Found', 404 ),
			'not json'     => array( '<html>', 200 ),
			'no version'   => array( array( 'tested' => '7.2' ), 200 ),
			'path version' => array( array( 'version' => '1.0/../../evil' ), 200 ),
		);
	}

	public function test_details_popup() {
		$this->mock_release( array( 'version' => '99.1', 'changelog' => '<h4>99.1</h4>' ) );

		$details = plugins_api( 'plugin_information', array( 'slug' => 'unyson' ) );

		$this->assertSame( '99.1', $details->version );
		$this->assertSame( '<h4>99.1</h4>', $details->sections['changelog'] );
	}

	public function test_update_keeps_only_the_extensions_missing_from_the_new_version() {
		WP_Filesystem();

		$dir = WP_CONTENT_DIR . '/fw-update-' . wp_generate_password( 8, false );

		foreach ( array(
			'old/builder/version'                              => 'old',
			'old/builder/removed-file'                         => 'old',
			'old/custom/version'                               => 'custom',
			'old/shortcodes/extensions/page-builder/version'   => 'old',
			'old/shortcodes/extensions/custom-child/version'   => 'custom',
			'new/builder/version'                              => 'new',
			'new/shortcodes/extensions/page-builder/version'   => 'new',
		) as $file => $content ) {
			wp_mkdir_p( dirname( "$dir/$file" ) );
			file_put_contents( "$dir/$file", $content );
		}

		$method = new ReflectionMethod( fw()->extensions->manager, 'restore_missing_extensions' );
		if ( PHP_VERSION_ID < 80100 ) {
			$method->setAccessible( true );
		}

		$this->assertTrue( $method->invoke( fw()->extensions->manager, "$dir/old", "$dir/new" ) );

		$this->assertStringEqualsFile( "$dir/new/builder/version", 'new' );
		$this->assertFileDoesNotExist( "$dir/new/builder/removed-file" );
		$this->assertStringEqualsFile( "$dir/new/custom/version", 'custom' );
		$this->assertStringEqualsFile( "$dir/new/shortcodes/extensions/page-builder/version", 'new' );
		$this->assertStringEqualsFile( "$dir/new/shortcodes/extensions/custom-child/version", 'custom' );

		$GLOBALS['wp_filesystem']->delete( $dir, true );
	}
}
