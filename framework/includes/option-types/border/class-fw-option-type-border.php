<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Border: width, style, color and radius
 *
 * Frontend: <div style="<?php echo esc_attr( fw_option_border_css( $value ) ) ?>">
 *
 * @since 2.8.0
 */
class FW_Option_Type_Border extends FW_Option_Type {
	public function get_type() {
		return 'border';
	}

	private function get_styles() {
		return array(
			'none'   => __( 'None', 'fw' ),
			'solid'  => __( 'Solid', 'fw' ),
			'dashed' => __( 'Dashed', 'fw' ),
			'dotted' => __( 'Dotted', 'fw' ),
			'double' => __( 'Double', 'fw' ),
		);
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		wp_enqueue_style(
			'fw-option-border',
			fw_get_framework_directory_uri( '/includes/option-types/border/static/css/styles.css' ),
			array(),
			fw()->manifest->get_version()
		);
		wp_enqueue_script(
			'fw-option-border',
			fw_get_framework_directory_uri( '/includes/option-types/border/static/js/scripts.js' ),
			array( 'jquery', 'fw-events', 'fw-option-types' ),
			fw()->manifest->get_version(),
			true
		);

		fw()->backend->option_type( 'color-picker' )->enqueue_static();
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$value = $this->normalize( $data['value'], $option );
		$name  = $option['attr']['name'];
		$dom   = $option['attr']['id'];

		unset( $option['attr']['name'], $option['attr']['value'] );

		$styles = '';

		foreach ( $this->get_styles() as $style => $label ) {
			$styles .= '<option value="' . esc_attr( $style ) . '"' . selected( $style, $value['style'], false ) . '>' .
				esc_html( $label ) . '</option>';
		}

		$html = $this->render_field(
			$dom . '-style',
			__( 'Style', 'fw' ),
			'<select id="' . esc_attr( $dom . '-style' ) . '" name="' . esc_attr( $name . '[style]' ) . '" data-key="style">' . $styles . '</select>'
		);

		$html .= $this->render_field( $dom . '-width', __( 'Width (px)', 'fw' ), $this->render_number( $dom, $name, 'width', $value['width'] ) );

		$html .= $this->render_field(
			$dom . '-color',
			__( 'Color', 'fw' ),
			fw()->backend->option_type( 'color-picker' )->render(
				'color',
				array( 'value' => '', 'attr' => array( 'data-key' => 'color' ) ),
				array(
					'value'       => $value['color'],
					'id_prefix'   => $dom . '-',
					'name_prefix' => $name,
				)
			)
		);

		if ( $option['radius'] ) {
			$html .= $this->render_field( $dom . '-radius', __( 'Radius (px)', 'fw' ), $this->render_number( $dom, $name, 'radius', $value['radius'] ) );
		}

		return '<div ' . fw_attr_to_html( $option['attr'] ) . '>' . $html . '</div>';
	}

	private function render_field( $for, $label, $input ) {
		return '<div class="fw-option-border-field">' . $input .
			'<label for="' . esc_attr( $for ) . '">' . esc_html( $label ) . '</label></div>';
	}

	private function render_number( $dom, $name, $key, $value ) {
		return fw_html_tag( 'input', array(
			'type'     => 'number',
			'min'      => '0',
			'step'     => 'any',
			'id'       => $dom . '-' . $key,
			'name'     => $name . '[' . $key . ']',
			'value'    => $value,
			'data-key' => $key,
		) );
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return $this->normalize( is_null( $input_value ) ? $option['value'] : $input_value, $option );
	}

	private function normalize( $value, $option ) {
		$value  = array_merge(
			array( 'width' => '', 'style' => 'none', 'color' => '', 'radius' => '' ),
			is_array( $value ) ? $value : array()
		);
		$styles = $this->get_styles();

		return array(
			'width'  => ltrim( _FW_Option_Css_Unit::sanitize_number( $value['width'] ), '-' ),
			'style'  => is_string( $value['style'] ) && isset( $styles[ $value['style'] ] ) ? $value['style'] : 'none',
			'color'  => is_string( $value['color'] ) && preg_match( '/^#([a-f0-9]{3}){1,2}$/i', $value['color'] ) ? $value['color'] : '',
			'radius' => $option['radius'] ? ltrim( _FW_Option_Css_Unit::sanitize_number( $value['radius'] ), '-' ) : '',
		);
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
			'value'  => array(
				'width'  => '',
				'style'  => 'none',
				'color'  => '',
				'radius' => '',
			),
			/**
			 * Show the radius input
			 */
			'radius' => true,
		);
	}
}
