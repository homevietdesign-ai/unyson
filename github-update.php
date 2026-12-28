<?php if ( ! defined( 'ABSPATH' ) ) die( 'Forbidden' );

/**
 * Updates the plugin from the GitHub releases, through the WordPress updates system.
 *
 * WordPress (5.8+) asks for updates here because of the "Update URI" header from unyson.php
 * The release files are created by .github/workflows/release.yml
 *
 * Used only by the plugin. When the framework is embedded in a theme, it's updated together with the theme.
 *
 * @internal
 */
final class _FW_Github_Update {
	const REPO_URL = 'https://github.com/homevietdesign-ai/unyson';
	const SLUG     = 'unyson';

	/**
	 * @var string 'unyson/unyson.php'
	 */
	private static $plugin_basename;

	public static function _init( $plugin_file ) {
		self::$plugin_basename = plugin_basename( $plugin_file );

		add_filter( 'update_plugins_github.com', array( __CLASS__, '_filter_update' ), 10, 3 );
		add_filter( 'plugins_api', array( __CLASS__, '_filter_details' ), 10, 3 );
		add_filter( 'upgrader_source_selection', array( __CLASS__, '_filter_keep_directory_name' ), 10, 4 );
	}

	/**
	 * Information about the latest release.
	 *
	 * This is a release file, not the GitHub API, because the API allows only 60 requests per hour from an IP
	 * and on shared hosting the IP is used by many sites.
	 *
	 * @return array|WP_Error
	 */
	private static function fetch_latest() {
		$response = wp_remote_get(
			self::REPO_URL . '/releases/latest/download/update.json',
			array( 'timeout' => 10 )
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$info = 200 === (int) wp_remote_retrieve_response_code( $response )
			? json_decode( wp_remote_retrieve_body( $response ), true )
			: null;

		// The version is used in the download url
		if (
			! is_array( $info )
			|| empty( $info['version'] )
			|| ! is_string( $info['version'] )
			|| ! preg_match( '/^\d+(\.\d+)+$/', $info['version'] )
		) {
			return new WP_Error( 'fw_github_update', __( 'Cannot get the latest Unyson version from GitHub.', 'fw' ) );
		}

		$info = array_merge(
			array( 'requires' => '', 'requires_php' => '', 'tested' => '', 'changelog' => '' ),
			$info
		);

		$info['package'] = self::REPO_URL . '/releases/download/v' . $info['version'] . '/unyson.zip';

		return $info;
	}

	/**
	 * @param array|false $update
	 * @param array $plugin_data
	 * @param string $plugin_file
	 *
	 * @return array|false
	 */
	public static function _filter_update( $update, $plugin_data, $plugin_file ) {
		// The filter is called for all the plugins that are updated from github.com
		if ( self::$plugin_basename !== $plugin_file ) {
			return $update;
		}

		$info = self::fetch_latest();

		if ( is_wp_error( $info ) ) {
			return $update; // WordPress will check again later
		}

		return array(
			'slug'         => self::SLUG,
			'version'      => $info['version'],
			'url'          => self::REPO_URL,
			'package'      => $info['package'],
			'tested'       => $info['tested'],
			'requires'     => $info['requires'], // checked only by the bulk update
			'requires_php' => $info['requires_php'],
		);
	}

	/**
	 * The "View details" popup. Without this, it shows the ThemeFuse plugin from wordpress.org
	 *
	 * @param false|object|array $result
	 * @param string $action
	 * @param object $args
	 *
	 * @return false|object|array|WP_Error
	 */
	public static function _filter_details( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || self::SLUG !== $args->slug ) {
			return $result;
		}

		$info = self::fetch_latest();

		if ( is_wp_error( $info ) ) {
			return $info;
		}

		return (object) array(
			'name'          => 'Unyson',
			'slug'          => self::SLUG,
			'version'       => $info['version'],
			'homepage'      => self::REPO_URL,
			'requires'      => $info['requires'],
			'requires_php'  => $info['requires_php'],
			'tested'        => $info['tested'],
			'download_link' => $info['package'],
			'external'      => true, // no link to wordpress.org
			'sections'      => array( 'changelog' => $info['changelog'] ),
		);
	}

	/**
	 * WordPress names the updated directory like the one from the zip: "unyson".
	 * If the plugin is in other directory (e.g. "unyson-main", when it was downloaded with the GitHub "Code" button)
	 * it would be moved, and WordPress would deactivate it.
	 *
	 * @param string|WP_Error $source
	 * @param string $remote_source
	 * @param WP_Upgrader $upgrader
	 * @param array $hook_extra
	 *
	 * @return string|WP_Error
	 */
	public static function _filter_keep_directory_name( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		/** @var WP_Filesystem_Base $wp_filesystem */
		global $wp_filesystem;

		if (
			is_wp_error( $source )
			|| ! isset( $hook_extra['plugin'] )
			|| self::$plugin_basename !== $hook_extra['plugin']
		) {
			return $source;
		}

		$directory = dirname( self::$plugin_basename );

		if ( '.' === $directory || basename( $source ) === $directory ) {
			return $source;
		}

		$new_source = trailingslashit( $remote_source ) . $directory;

		if ( ! $wp_filesystem->move( untrailingslashit( $source ), $new_source ) ) {
			return new WP_Error( 'fw_github_update', __( 'Cannot rename the plugin directory.', 'fw' ) );
		}

		return trailingslashit( $new_source );
	}
}
