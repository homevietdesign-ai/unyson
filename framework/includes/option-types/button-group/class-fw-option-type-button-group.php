<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Single choice displayed as a row of buttons (alignment, size, columns, ...)
 *
 * 'choices' => array(
 *     'left' => __('Left'),
 *     'center' => array(
 *         'label' => __('Center'),
 *         'icon'  => 'dashicons dashicons-editor-aligncenter', // the label becomes a tooltip
 *     ),
 * )
 *
 * @since 2.8.0
 */
class FW_Option_Type_Button_Group extends FW_Option_Type {
	public function get_type() {
		return 'button-group';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/button-group/static' );

		wp_enqueue_style( 'fw-option-button-group', $uri . '/css/styles.css', array( 'dashicons' ), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-button-group',
			$uri . '/js/scripts.js',
			array( 'jquery', 'fw-events', 'fw-option-types' ),
			fw()->manifest->get_version(),
			true
		);
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$value = $this->validate( $option, $data['value'] );
		$name  = $option['attr']['name'];
		$dom   = $option['attr']['id'];

		unset( $option['attr']['name'], $option['attr']['value'] );
		$option['attr']['role'] = 'radiogroup';

		$html = '';

		foreach ( $option['choices'] as $choice_value => $choice ) {
			$choice = array_merge(
				array( 'label' => '', 'icon' => '' ),
				is_array( $choice ) ? $choice : array( 'label' => $choice )
			);

			$attr = array(
				'type'  => 'radio',
				'name'  => $name,
				'id'    => $dom . '-' . $choice_value,
				'value' => $choice_value,
			);

			if ( (string) $choice_value === $value ) {
				$attr['checked'] = 'checked';
			}

			$html .= fw_html_tag( 'input', $attr ) .
				'<label for="' . esc_attr( $attr['id'] ) . '"' . ( $choice['icon'] ? ' title="' . esc_attr( $choice['label'] ) . '"' : '' ) . '>' .
				( $choice['icon']
					? '<span class="' . esc_attr( $choice['icon'] ) . '" aria-hidden="true"></span>' .
						'<span class="screen-reader-text">' . esc_html( $choice['label'] ) . '</span>'
					: esc_html( $choice['label'] )
				) .
				'</label>';
		}

		return '<div ' . fw_attr_to_html( $option['attr'] ) . '>' . $html . '</div>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return $this->validate( $option, is_null( $input_value ) ? $option['value'] : $input_value );
	}

	private function validate( $option, $value ) {
		foreach ( array( $value, $option['value'] ) as $candidate ) {
			if ( is_scalar( $candidate ) && isset( $option['choices'][ (string) $candidate ] ) ) {
				return (string) $candidate;
			}
		}

		return $option['choices'] ? (string) key( $option['choices'] ) : '';
	}

	/**
	 * @internal
	 */
	public function _get_backend_width_type() {
		return 'auto';
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'   => '',
			'choices' => array(),
		);
	}
}
