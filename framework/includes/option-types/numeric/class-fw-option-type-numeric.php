<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Number displayed with thousands separators while typing: 1,200,000 or 1,250.5
 *
 * The value is a number (not a formatted string), or '' if the input is empty.
 *
 * @since 2.8.9
 */
class FW_Option_Type_Numeric extends FW_Option_Type {
	public function get_type() {
		return 'numeric';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		wp_enqueue_script(
			'fw-option-numeric',
			fw_get_framework_directory_uri( '/includes/option-types/numeric/static/js/scripts.js' ),
			array( 'jquery', 'fw-events', 'fw-option-types' ),
			fw()->manifest->get_version(),
			true
		);
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$option['attr']['type']          = 'text';
		// not `decimal`: phones set to Vietnamese can show a comma instead of the point
		$option['attr']['inputmode']     = $option['integer'] && ! $option['negative'] ? 'numeric' : 'text';
		$option['attr']['autocomplete']  = 'off';
		$option['attr']['value']         = self::format( self::parse( $data['value'], $option ) );
		$option['attr']['data-integer']  = $option['integer'] ? '1' : '0';
		$option['attr']['data-negative'] = $option['negative'] ? '1' : '0';
		$option['attr']['data-decimals'] = max( 0, (int) $option['decimals'] );
		$option['attr']['data-error']    = $option['integer']
			? __( 'Enter only whole numbers. The commas are added automatically. Example: 1,246', 'fw' )
			: __( 'Use a point for decimals. The commas are only for thousands and are added automatically. Example: 1,246.98', 'fw' );

		return '<input ' . fw_attr_to_html( $option['attr'] ) . ' />';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return self::parse( is_null( $input_value ) ? $option['value'] : $input_value, $option );
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'    => '',
			'integer'  => true,
			'decimals' => 0, // maximum number of decimals if `integer` is false, 0 is no limit
			'negative' => false,
		);
	}

	/**
	 * `1,5`, `1.250,5` and `1.200.000` can't be entered, see scripts.js, but they can be in values saved by themes or older versions.
	 * The cases are in tests/data/numeric.json
	 *
	 * @param mixed $value 1200, '1200.5', '1,200.5' or '1.200,5'
	 * @param array $option
	 *
	 * @return int|float|string '' if it is not a number
	 */
	private static function parse( $value, $option ) {
		if ( is_string( $value ) ) {
			$value = trim( $value );

			if (
				preg_match( '/^-?\d{1,3}(\.\d{3})+,\d*$/', $value ) // 1.250,5
				|| ( preg_match( '/^-?\d*,\d*$/', $value ) && ! preg_match( '/^-?[1-9]\d{0,2},\d{3}$/', $value ) ) // 1,5 but not 1,250
			) {
				$value = str_replace( array( '.', ',' ), array( '', '.' ), $value );
			}

			$value = str_replace( ',', '', $value );

			// 1.200.000 is a number only with dots as thousands separators
			if ( preg_match( '/^-?\d{1,3}(\.\d{3}){2,}$/', $value ) ) {
				$value = str_replace( '.', '', $value );
			}
		}

		if ( ! is_numeric( $value ) || ! is_finite( (float) $value ) ) {
			return '';
		}

		$value = (float) $value;

		if ( ! $option['negative'] ) {
			$value = abs( $value );
		}

		if ( $option['integer'] ) {
			$value = round( $value );

			return abs( $value ) < PHP_INT_MAX ? (int) $value : $value;
		}

		// + 0.0 makes 0 from -0
		return ( (int) $option['decimals'] > 0 ? round( $value, (int) $option['decimals'] ) : $value ) + 0.0;
	}

	/**
	 * @param int|float|string $value
	 *
	 * @return string
	 */
	private static function format( $value ) {
		if ( '' === $value ) {
			return '';
		}

		// unlike (string), the result does not depend on the locale. Can be 1250.5 or 1.5e-7
		preg_match( '/^-?\d+(?:\.(\d+))?(?:e([+-]\d+))?$/', json_encode( $value ), $match );
		$decimals = strlen( rtrim( isset( $match[1] ) ? $match[1] : '', '0' ) ) - ( isset( $match[2] ) ? (int) $match[2] : 0 );

		return number_format( $value, max( 0, $decimals ), '.', ',' );
	}
}
