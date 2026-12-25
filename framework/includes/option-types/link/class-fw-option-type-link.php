<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Link: url + text + target + nofollow
 *
 * Frontend: <a <?php echo fw_attr_to_html( fw_option_link_attr( $value ) ) ?>><?php echo esc_html( $value['text'] ) ?></a>
 *
 * @since 2.8.0
 */
class FW_Option_Type_Link extends FW_Option_Type {
	public function get_type() {
		return 'link';
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/link/static' );

		wp_enqueue_style( 'fw-option-link', $uri . '/css/styles.css', array(), fw()->manifest->get_version() );
		wp_enqueue_script(
			'fw-option-link',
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
		$value = $this->normalize( $data['value'] );
		$name  = $option['attr']['name'];
		$dom   = $option['attr']['id'];

		unset( $option['attr']['name'], $option['attr']['value'] );

		$html = fw_html_tag( 'input', array(
			'type'        => 'text',
			'inputmode'   => 'url',
			'class'       => 'fw-option-link-url',
			'id'          => $dom . '-url',
			'name'        => $name . '[url]',
			'value'       => $value['url'],
			'placeholder' => 'https://',
			'aria-label'  => __( 'URL', 'fw' ),
		) );

		if ( $option['show-text'] ) {
			$html .= fw_html_tag( 'input', array(
				'type'        => 'text',
				'class'       => 'fw-option-link-text',
				'id'          => $dom . '-text',
				'name'        => $name . '[text]',
				'value'       => $value['text'],
				'placeholder' => __( 'Link text', 'fw' ),
				'aria-label'  => __( 'Link text', 'fw' ),
			) );
		}

		$html .= '<div class="fw-option-link-flags">' .
			$this->render_flag( $name, 'target', '_blank', $value['target'] === '_blank', __( 'Open in new tab', 'fw' ) ) .
			$this->render_flag( $name, 'nofollow', '1', $value['nofollow'], __( 'Nofollow', 'fw' ) ) .
			'</div>';

		return '<div ' . fw_attr_to_html( $option['attr'] ) . '>' . $html . '</div>';
	}

	private function render_flag( $name, $key, $flag_value, $checked, $label ) {
		$attr = array(
			'type'  => 'checkbox',
			'name'  => $name . '[' . $key . ']',
			'value' => $flag_value,
		);

		if ( $checked ) {
			$attr['checked'] = 'checked';
		}

		return '<label>' . fw_html_tag( 'input', $attr ) . ' ' . esc_html( $label ) . '</label>';
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return $this->normalize( is_null( $input_value ) ? $option['value'] : $input_value );
	}

	/**
	 * @param mixed $value Array or a simple url (the option was `text` before)
	 *
	 * @return array
	 */
	private function normalize( $value ) {
		if ( is_string( $value ) ) {
			$value = array( 'url' => $value );
		}

		$value = array_merge(
			array( 'url' => '', 'text' => '', 'target' => '_self', 'nofollow' => false ),
			is_array( $value ) ? $value : array()
		);

		return array(
			'url'      => is_scalar( $value['url'] ) ? esc_url_raw( trim( (string) $value['url'] ) ) : '',
			'text'     => is_scalar( $value['text'] ) ? (string) $value['text'] : '',
			'target'   => $value['target'] === '_blank' ? '_blank' : '_self',
			'nofollow' => filter_var( $value['nofollow'], FILTER_VALIDATE_BOOLEAN ),
		);
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'     => array(
				'url'      => '',
				'text'     => '',
				'target'   => '_self',
				'nofollow' => false,
			),
			/**
			 * Hide the text input if the link has no text (for e.g. it wraps an image)
			 */
			'show-text' => true,
		);
	}
}
