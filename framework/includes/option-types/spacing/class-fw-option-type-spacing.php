<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Four sides (padding, margin, border-radius, ...) with a common unit
 *
 * Frontend: <div style="<?php echo esc_attr( fw_option_spacing_css( $value, 'padding' ) ) ?>">
 *
 * @since 2.8.0
 */
class FW_Option_Type_Spacing extends FW_Option_Type {
	private static $sides = array( 'top', 'right', 'bottom', 'left' );

	public function get_type() {
		return 'spacing';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/spacing/static' );

		wp_enqueue_style( 'fw-option-spacing', $uri . '/css/styles.css', array( 'dashicons' ), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-spacing',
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
		$value  = $this->normalize( $data['value'], $option );
		$name   = $option['attr']['name'];
		$dom    = $option['attr']['id'];
		$labels = array(
			'top'    => __( 'Top', 'fw' ),
			'right'  => __( 'Right', 'fw' ),
			'bottom' => __( 'Bottom', 'fw' ),
			'left'   => __( 'Left', 'fw' ),
		);

		// start linked when all sides are the same
		$linked = count( array_unique( array_intersect_key( $value, $labels ) ) ) === 1;

		unset( $option['attr']['name'], $option['attr']['value'] );

		$html = '';

		foreach ( self::$sides as $side ) {
			$html .= '<div class="fw-option-spacing-side">' .
				fw_html_tag( 'input', array(
					'type'      => 'number',
					'step'      => 'any',
					'id'        => $dom . '-' . $side,
					'name'      => $name . '[' . $side . ']',
					'value'     => $value[ $side ],
					'data-side' => $side,
				) ) .
				'<label for="' . esc_attr( $dom . '-' . $side ) . '">' . esc_html( $labels[ $side ] ) . '</label>' .
				'</div>';
		}

		return '<div ' . fw_attr_to_html( $option['attr'] ) . '>' .
			$html .
			_FW_Option_Css_Unit::render_units( $name . '[unit]', array_values( $option['units'] ), $value['unit'] ) .
			'<button type="button" class="button fw-option-spacing-link' . ( $linked ? ' is-linked' : '' ) . '"' .
				' aria-pressed="' . ( $linked ? 'true' : 'false' ) . '"' .
				' title="' . esc_attr__( 'Same value for all sides', 'fw' ) . '"' .
				' aria-label="' . esc_attr__( 'Same value for all sides', 'fw' ) . '">' .
				'<span class="dashicons dashicons-admin-links"></span>' .
			'</button>' .
			'</div>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return $this->normalize( is_null( $input_value ) ? $option['value'] : $input_value, $option );
	}

	private function normalize( $value, $option ) {
		$value  = is_array( $value ) ? $value : array();
		$units  = array_values( $option['units'] );
		$result = array();

		foreach ( self::$sides as $side ) {
			$result[ $side ] = _FW_Option_Css_Unit::sanitize_number( isset( $value[ $side ] ) ? $value[ $side ] : '' );
		}

		$result['unit'] = isset( $value['unit'] ) && in_array( $value['unit'], $units, true )
			? $value['unit']
			: (string) reset( $units );

		return $result;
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
			'value' => array(
				'top'    => '',
				'right'  => '',
				'bottom' => '',
				'left'   => '',
				'unit'   => 'px',
			),
			'units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh' ),
		);
	}
}
