<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * The "Landing page" template: only the page content, without the header, footer and sidebar of the theme.
 *
 * It's available in every theme. A theme can replace it with its own fw-landing-page.php,
 * WordPress uses that file instead of the one from the plugin.
 *
 * @internal
 * @since 1.6.24
 */
class _FW_Ext_Page_Builder_Landing_Page {
	/**
	 * Saved in the '_wp_page_template' post meta, do not change it
	 */
	const TEMPLATE = 'fw-landing-page.php';

	public static function init() {
		add_filter( 'theme_page_templates', array( __CLASS__, '_filter_page_templates' ) );
		add_filter( 'template_include', array( __CLASS__, '_filter_template_include' ), 99 );
	}

	/**
	 * @param array $templates { 'file.php': 'Title' }
	 *
	 * @return array
	 */
	public static function _filter_page_templates( $templates ) {
		if ( ! isset( $templates[ self::TEMPLATE ] ) ) { // the theme can have its own title
			$templates[ self::TEMPLATE ] = __( 'Landing page', 'fw' );
		}

		return $templates;
	}

	/**
	 * @param string $template
	 *
	 * @return string
	 */
	public static function _filter_template_include( $template ) {
		if (
			! is_page()
			||
			get_page_template_slug( get_queried_object_id() ) !== self::TEMPLATE
			||
			locate_template( self::TEMPLATE ) // already used by WordPress
		) {
			return $template;
		}

		return dirname( dirname( __FILE__ ) ) . '/views/landing-page.php';
	}
}

_FW_Ext_Page_Builder_Landing_Page::init();
