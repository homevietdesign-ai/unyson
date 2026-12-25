<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Enable/disable and reorder a fixed list of elements (post meta, header elements, page sections, ...)
 *
 * The value contains all choices, in the order chosen by user: array('title' => true, 'date' => false, ...)
 * Frontend: foreach ( array_keys( array_filter( $value ) ) as $element ) { ... }
 *
 * Note: Use strings as choice keys. JavaScript doesn't preserve the order of numeric keys.
 *
 * @since 2.8.0
 */
class FW_Option_Type_Sortable_Checkboxes extends FW_Option_Type {
	public function get_type() {
		return 'sortable-checkboxes';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/sortable-checkboxes/static' );

		wp_enqueue_style( 'fw-option-sortable-checkboxes', $uri . '/css/styles.css', array( 'dashicons' ), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-sortable-checkboxes',
			$uri . '/js/scripts.js',
			array( 'jquery', 'jquery-ui-sortable', 'fw-events', 'fw-option-types' ),
			fw()->manifest->get_version(),
			true
		);
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$value = $this->normalize( $data['value'], $option );
		$name  = $option['attr']['name'];

		unset( $option['attr']['name'], $option['attr']['value'] );

		$html = '';

		foreach ( $value as $choice => $enabled ) {
			$input_name = $name . '[' . $choice . ']';
			$attr       = array(
				'type'        => 'checkbox',
				'name'        => $input_name,
				'value'       => '1',
				'data-choice' => $choice,
			);

			if ( $enabled ) {
				$attr['checked'] = 'checked';
			}

			$html .= '<li>' .
				'<span class="dashicons dashicons-menu fw-option-sortable-handle" aria-hidden="true"></span>' .
				// sent when the checkbox is not checked, to not lose the position
				fw_html_tag( 'input', array( 'type' => 'hidden', 'name' => $input_name, 'value' => '0' ) ) .
				'<label>' . fw_html_tag( 'input', $attr ) . ' ' . esc_html( $option['choices'][ $choice ] ) . '</label>' .
				'<button type="button" class="button-link fw-option-sortable-up" aria-label="' . esc_attr__( 'Move up', 'fw' ) . '"><span class="dashicons dashicons-arrow-up-alt2"></span></button>' .
				'<button type="button" class="button-link fw-option-sortable-down" aria-label="' . esc_attr__( 'Move down', 'fw' ) . '"><span class="dashicons dashicons-arrow-down-alt2"></span></button>' .
				'</li>';
		}

		return '<ul ' . fw_attr_to_html( $option['attr'] ) . '>' . $html . '</ul>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return $this->normalize( is_null( $input_value ) ? $option['value'] : $input_value, $option );
	}

	/**
	 * Remove unknown choices and append the ones that were added after the value was saved
	 */
	private function normalize( $value, $option ) {
		$result = array();

		foreach ( array( $value, $option['value'], array_fill_keys( array_keys( $option['choices'] ), false ) ) as $source ) {
			foreach ( is_array( $source ) ? $source : array() as $choice => $enabled ) {
				if ( isset( $option['choices'][ $choice ] ) && ! isset( $result[ $choice ] ) ) {
					$result[ $choice ] = filter_var( $enabled, FILTER_VALIDATE_BOOLEAN );
				}
			}
		}

		return $result;
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'   => array( /* 'choice' => true */ ),
			'choices' => array( /* 'choice' => 'Label' */ ),
		);
	}
}
