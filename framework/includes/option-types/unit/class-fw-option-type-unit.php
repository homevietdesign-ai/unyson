<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Number with a css unit. The value is a string ready to be used in css: '20px', '1.5em', '' (not set)
 *
 * @since 2.8.0
 */
class FW_Option_Type_Unit extends FW_Option_Type {
	public function get_type() {
		return 'unit';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/unit/static' );

		wp_enqueue_style( 'fw-option-unit', $uri . '/css/styles.css', array(), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-unit',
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
		$units = array_values( $option['units'] );
		$value = self::parse( $data['value'], $units );
		$name  = $option['attr']['name'];
		$dom   = $option['attr']['id'];

		unset( $option['attr']['name'], $option['attr']['value'] );

		return '<div ' . fw_attr_to_html( $option['attr'] ) . '>' .
			fw_html_tag( 'input', array(
				'type'       => 'number',
				'step'       => 'any',
				'class'      => 'fw-option-unit-number',
				'id'         => $dom . '-number',
				'name'       => $name . '[number]',
				'value'      => $value['number'],
				'aria-label' => __( 'Value', 'fw' ),
			) ) .
			_FW_Option_Css_Unit::render_units( $name . '[unit]', $units, $value['unit'] ) .
			'</div>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		$value = self::parse(
			is_null( $input_value ) ? $option['value'] : $input_value,
			array_values( $option['units'] )
		);

		return $value['number'] === '' ? '' : $value['number'] . $value['unit'];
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
			'value' => '',
			'units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh' ),
		);
	}

	/**
	 * @param mixed $value '20px', 20 or array('number' => '20', 'unit' => 'px')
	 * @param string[] $units
	 *
	 * @return array
	 */
	private static function parse( $value, array $units ) {
		if ( ! is_array( $value ) ) {
			$value = is_scalar( $value ) && preg_match( '/^\s*(-?[\d.,]+)\s*([a-z%]*)\s*$/i', (string) $value, $match )
				? array( 'number' => $match[1], 'unit' => $match[2] )
				: array();
		}

		$value = array_merge( array( 'number' => '', 'unit' => '' ), $value );

		return array(
			'number' => _FW_Option_Css_Unit::sanitize_number( $value['number'] ),
			'unit'   => in_array( $value['unit'], $units, true ) ? $value['unit'] : (string) reset( $units ),
		);
	}
}
