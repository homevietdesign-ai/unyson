<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Fw_Faq extends FW_Shortcode {
	/**
	 * @var string[] array( question => answer )
	 */
	private $schema = array();

	/**
	 * A page can have only one FAQPage, so the questions of all the shortcodes are printed together in footer
	 *
	 * @param string $question
	 * @param string $answer Html
	 */
	public function add_to_schema( $question, $answer ) {
		$answer = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $answer ) ) );

		if ( '' === $answer || ! is_singular() ) {
			return;
		}

		if ( ! $this->schema ) {
			add_action( 'wp_footer', array( $this, '_action_print_schema' ) );
		}

		$this->schema[ $question ] = $answer;
	}

	/**
	 * @internal
	 */
	public function _action_print_schema() {
		$entities = array();

		foreach ( $this->schema as $question => $answer ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => (string) $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}

		// JSON_HEX_TAG: the text can't close the script tag
		echo '<script type="application/ld+json">' . wp_json_encode( array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
	}
}
