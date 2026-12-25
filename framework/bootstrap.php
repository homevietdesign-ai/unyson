<?php if (!defined('ABSPATH')) die('Forbidden');

if ( defined( 'WP_CLI' ) && WP_CLI && ! isset( $_SERVER['HTTP_HOST'] ) ) {
	$_SERVER['HTTP_HOST'] = 'unyson.io';
	$_SERVER['SERVER_NAME'] = 'unyson';
	$_SERVER['SERVER_PORT'] = '80';
}

if (defined('FW')) {
	/**
	 * The framework is already loaded.
	 */
} else {
	define('FW', true);

	/**
	 * Load the framework on 'after_setup_theme' action when the theme information is available
	 * To prevent `undefined constant TEMPLATEPATH` errors when the framework is used as plugin
	 *
	 * A theme can include this file from its own 'after_setup_theme' callback.
	 * A callback added to the priority that is currently executing is skipped by WordPress, so use the next one.
	 */
	add_action(
		'after_setup_theme',
		'_action_init_framework',
		doing_action('after_setup_theme')
			? $GLOBALS['wp_filter']['after_setup_theme']->current_priority() + 1
			: 10
	);

	/**
	 * Load the translations when the framework is embedded in a theme (the plugin does it in unyson.php)
	 *
	 * load_theme_textdomain() can't be used, it expects '{locale}.mo' files instead of 'fw-{locale}.mo'
	 * @internal
	 */
	function _action_fw_embedded_textdomain() {
		$locale = determine_locale();

		// The first loaded translation wins
		load_textdomain('fw', WP_LANG_DIR .'/themes/fw-'. $locale .'.mo', $locale);
		load_textdomain('fw', dirname(__FILE__) .'/languages/fw-'. $locale .'.mo', $locale);
	}

	function _action_init_framework() {
		if (did_action('fw_init')) {
			return;
		}

		do_action('fw_before_init');

		if (!function_exists('_action_fw_textdomain')) { // not loaded by the plugin
			_action_fw_embedded_textdomain();
			add_action('change_locale', '_action_fw_embedded_textdomain');
		}

		$dir = dirname(__FILE__);

		require $dir .'/autoload.php';

		// Load helper functions
		foreach (array('general', 'meta', 'fw-storage', 'database') as $file) {
			require $dir .'/helpers/'. $file .'.php';
		}

		// Load core
		{
			require $dir .'/core/Fw.php';

			fw();
		}

		require $dir .'/includes/hooks.php';

		/**
		 * Init components
		 */
		{
			$components = array(
				/**
				 * Load the theme's hooks.php first, to give users the possibility to add_action()
				 * for `extensions` and `backend` components actions that can happen while their initialization
				 */
				'theme',
				/**
				 * Load extensions before backend, to give extensions the possibility to add_action()
				 * for the `backend` component actions that can happen while its initialization
				 */
				'extensions',
				'backend'
			);

			foreach ($components as $component) {
				fw()->{$component}->_init();
			}

			foreach ($components as $component) {
				fw()->{$component}->_after_components_init();
			}
		}

		/**
		 * The framework is loaded
		 */
		do_action('fw_init');
	}
}
