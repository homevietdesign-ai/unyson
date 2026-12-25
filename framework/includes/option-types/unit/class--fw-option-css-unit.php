<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Common code of the option types that work with css numbers and units
 *
 * @internal
 * @since 2.8.0
 */
class _FW_Option_Css_Unit {
	/**
	 * @param mixed $number
	 *
	 * @return string Valid css number or ''
	 * @internal
	 */
	public static function sanitize_number( $number ) {
		$number = is_scalar( $number ) ? str_replace( ',', '.', trim( (string) $number ) ) : '';

		return preg_match( '/^-?(\d+(\.\d+)?|\.\d+)$/', $number ) ? $number : '';
	}

	/**
	 * @param string $name
	 * @param string[] $units
	 * @param string $current
	 *
	 * @return string
	 * @internal
	 */
	public static function render_units( $name, array $units, $current ) {
		$html = '';

		foreach ( $units as $unit ) {
			$html .= '<option value="' . esc_attr( $unit ) . '"' . selected( $unit, $current, false ) . '>' .
				esc_html( $unit ) . '</option>';
		}

		return '<select ' . fw_attr_to_html( array(
			'class'      => 'fw-option-unit-select',
			'name'       => $name,
			'aria-label' => __( 'Unit', 'fw' ),
		) ) . '>' . $html . '</select>';
	}
}
