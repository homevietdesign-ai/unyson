<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Textarea with syntax highlighting (uses the code editor included in WordPress)
 *
 * It is a simple textarea if the user disabled syntax highlighting in profile, or on WordPress < 4.9
 *
 * @since 2.8.0
 */
class FW_Option_Type_Code_Editor extends FW_Option_Type {
	public function get_type() {
		return 'code-editor';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/code-editor/static' );

		wp_enqueue_style( 'fw-option-code-editor', $uri . '/css/styles.css', array(), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-code-editor',
			$uri . '/js/scripts.js',
			array( 'jquery', 'underscore', 'fw-events', 'fw-option-types' ),
			fw()->manifest->get_version(),
			true
		);

		/**
		 * Html includes all other modes.
		 * The mode of each option is set in js because this method is called once.
		 */
		if ( function_exists( 'wp_enqueue_code_editor' ) ) {
			$settings = wp_enqueue_code_editor( array( 'type' => 'text/html' ) );

			wp_localize_script(
				'fw-option-code-editor',
				'_fw_option_type_code_editor',
				array( 'settings' => $settings )
			);
		}
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$modes = array(
			'css'  => 'text/css',
			'js'   => 'text/javascript',
			'html' => 'text/html',
			'json' => 'application/json',
		);

		unset( $option['attr']['value'] );

		$option['attr']['class']     .= ' code';
		$option['attr']['rows']       = max( 1, (int) $option['rows'] );
		$option['attr']['spellcheck'] = 'false';
		$option['attr']['data-mode']  = isset( $modes[ $option['mode'] ] ) ? $modes[ $option['mode'] ] : 'text/html';

		return '<textarea ' . fw_attr_to_html( $option['attr'] ) . '>' .
			htmlspecialchars( is_scalar( $data['value'] ) ? (string) $data['value'] : '', ENT_COMPAT, 'UTF-8' ) .
			'</textarea>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return is_scalar( $input_value ) ? (string) $input_value : (string) $option['value'];
	}

	/**
	 * @internal
	 */
	public function _get_backend_width_type() {
		return 'full';
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value' => '',
			'mode'  => 'css', // css, js, html, json
			'rows'  => 10,
		);
	}
}
