<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Images and videos from the Media Library and links to videos (YouTube, Vimeo, ...) in one sortable list,
 * each with its own description.
 *
 * The value:
 * array(
 *     array( 'type' => 'image', 'attachment_id' => 12, 'url' => 'https://.../a.jpg', 'mime' => 'image/jpeg', 'caption' => '' ),
 *     array( 'type' => 'video', 'attachment_id' => 34, 'url' => 'https://.../b.mp4', 'mime' => 'video/mp4', 'caption' => '' ),
 *     array( 'type' => 'link', 'attachment_id' => 0, 'url' => 'https://youtu.be/...', 'mime' => '', 'caption' => '' ),
 * )
 * With `allow_poster` each item also has 'poster_id': the image displayed instead of the video, 0 if not set.
 * 'caption' is plain text, escape it on output.
 *
 * The value of `multi-upload` is accepted too, so an existing option can be switched to this type.
 *
 * @since 2.8.9
 */
class FW_Option_Type_Media_Gallery extends FW_Option_Type {
	const CAPTION_MAX = 500;

	public function get_type() {
		return 'media-gallery';
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'        => array(),
			'media_types'  => array( 'image', 'video' ), // image, video, audio
			'allow_links'  => true,
			'allow_poster' => false,
			'texts'        => array(), // overwrite the texts from get_texts()
		);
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
	protected function _get_data_for_js( $id, $option, $data = array() ) {
		return false;
	}

	/**
	 * @internal
	 * {@inheritdoc}
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$uri = fw_get_framework_directory_uri( '/includes/option-types/media-gallery/static' );

		wp_enqueue_media();

		wp_enqueue_style(
			'fw-option-media-gallery',
			$uri . '/css/styles.css',
			array( 'dashicons' ),
			fw()->manifest->get_version()
		);
		wp_enqueue_script(
			'fw-option-media-gallery',
			$uri . '/js/scripts.js',
			array( 'jquery', 'underscore', 'fw-events', 'fw-option-types', 'jquery-ui-sortable' ),
			fw()->manifest->get_version(),
			true
		);
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$types        = self::get_media_types( $option );
		$allow_poster = (bool) $option['allow_poster'];
		$items        = $this->get_items( $data['value'], $option );
		$texts        = array_merge( self::get_texts(), (array) $option['texts'] );
		$rows         = array();

		foreach ( $items as $item ) {
			$row = 'link' === $item['type']
				? array( 'url' => $item['url'], 'caption' => $item['caption'] )
				: array( 'id' => $item['id'], 'caption' => $item['caption'] );

			if ( $allow_poster ) {
				$row['poster'] = $item['poster_id'];
			}

			$rows[] = $row;
		}

		$input_attr = array(
			'type'  => 'hidden',
			'name'  => $option['attr']['name'],
			'value' => wp_json_encode( $rows ),
		);

		unset( $option['attr']['name'], $option['attr']['value'] );

		$option['attr']['class']            .= $items ? '' : ' empty';
		$option['attr']['data-media-types']  = wp_json_encode( $types );
		$option['attr']['data-texts']        = wp_json_encode( $texts );
		$option['attr']['data-caption-max']  = self::CAPTION_MAX;
		$option['attr']['data-allow-poster'] = $allow_poster ? '1' : '0';

		return fw_render_view( dirname( __FILE__ ) . '/views/view.php', array(
			'wrapper_attr' => $option['attr'],
			'input_attr'   => $input_attr,
			'items'        => $items,
			'allow_links'  => (bool) $option['allow_links'],
			'allow_poster' => $allow_poster,
			'texts'        => $texts,
			'caption_max'  => self::CAPTION_MAX,
		) );
	}

	/**
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		if ( is_null( $input_value ) || '' === $input_value ) {
			return $option['value'];
		}

		$value = array();

		foreach ( $this->get_items( $input_value, $option ) as $item ) {
			$row = array(
				'type'          => $item['type'],
				'attachment_id' => $item['id'],
				'url'           => $item['url'],
				'mime'          => $item['mime'],
				'caption'       => $item['caption'],
			);

			if ( $option['allow_poster'] ) {
				$row['poster_id'] = $item['poster_id'];
			}

			$value[] = $row;
		}

		return $value;
	}

	/**
	 * @return string[]
	 */
	private static function get_texts() {
		return array(
			'button_add'          => __( 'Add Images / Videos', 'fw' ),
			'button_edit'         => __( 'Edit Images / Videos', 'fw' ),
			'button_clear'        => __( 'Remove All', 'fw' ),
			/* translators: %d: number of images and videos in the list */
			'count'               => __( 'Items: %d', 'fw' ),
			'modal_title'         => __( 'Select Images / Videos', 'fw' ),
			'modal_button'        => __( 'Use Selected Files', 'fw' ),
			'remove'              => __( 'Remove from the list', 'fw' ),
			'link_placeholder'    => __( 'Paste a YouTube, Vimeo, ... link and press Enter', 'fw' ),
			'link_add'            => __( 'Add Link', 'fw' ),
			'link_invalid'        => __( 'Invalid link. It must start with http:// or https://', 'fw' ),
			'link_duplicate'      => __( 'This link is already in the list', 'fw' ),
			'caption_placeholder' => __( 'Description', 'fw' ),
			'poster_set'          => __( 'Select Poster', 'fw' ),
			'poster_change'       => __( 'Change Poster', 'fw' ),
			'poster_remove'       => __( 'Remove Poster', 'fw' ),
			'poster_modal_title'  => __( 'Select Video Poster', 'fw' ),
			'poster_modal_button' => __( 'Use This Image', 'fw' ),
			'poster_missing'      => __( 'No poster: the page has to load the video to display its first frame', 'fw' ),
		);
	}

	/**
	 * @param array $option
	 *
	 * @return string[]
	 */
	private static function get_media_types( $option ) {
		$types = array_values( array_intersect( (array) $option['media_types'], array( 'image', 'video', 'audio' ) ) );

		return $types ? $types : array( 'image', 'video' );
	}

	/**
	 * @param mixed $value The json from the input, a saved value (also of `multi-upload`), or a list of attachment ids
	 *
	 * @return array[] array( 'id' => 0, 'url' => '', 'caption' => '', 'poster' => 0 )
	 */
	private static function get_rows( $value ) {
		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : json_decode( wp_unslash( $value ), true );
		}

		$rows = array();

		foreach ( is_array( $value ) ? $value : array() as $row ) {
			if ( is_numeric( $row ) ) {
				$row = array( 'id' => $row );
			}

			if ( ! is_array( $row ) ) {
				continue;
			}

			$row = array_filter( $row, 'is_scalar' );

			$rows[] = array(
				'id'      => absint( fw_akg( 'attachment_id', $row, fw_akg( 'id', $row, 0 ) ) ),
				'url'     => (string) fw_akg( 'url', $row, '' ),
				'caption' => mb_substr( sanitize_textarea_field( (string) fw_akg( 'caption', $row, '' ) ), 0, self::CAPTION_MAX ),
				'poster'  => absint( fw_akg( 'poster_id', $row, fw_akg( 'poster', $row, 0 ) ) ),
			);
		}

		return $rows;
	}

	/**
	 * Skips the deleted files, the wrong file types and links, and the duplicates
	 *
	 * @param mixed $value
	 * @param array $option
	 *
	 * @return array[]
	 */
	private function get_items( $value, $option ) {
		$types = self::get_media_types( $option );
		$items = array();

		foreach ( self::get_rows( $value ) as $row ) {
			$poster_id = $option['allow_poster'] && $row['poster'] && wp_attachment_is_image( $row['poster'] ) ? $row['poster'] : 0;

			if ( $row['id'] ) {
				$mime = 'attachment' === get_post_type( $row['id'] ) ? (string) get_post_mime_type( $row['id'] ) : '';
				$type = strtok( $mime, '/' );
				$url  = in_array( $type, $types, true ) ? wp_get_attachment_url( $row['id'] ) : '';

				if ( ! $url ) {
					continue;
				}

				if ( 'image' === $type ) {
					$poster_id = 0;
					$default   = $row['id'];
				} else {
					$default = (int) get_post_thumbnail_id( $row['id'] );
				}

				$default_thumb = $default ? (string) wp_get_attachment_image_url( $default, 'thumbnail' ) : '';
				$name          = wp_basename( $url );
			} else {
				$mime = '';
				$type = 'link';
				$url  = esc_url_raw( trim( $row['url'] ), array( 'http', 'https' ) );

				if ( ! $option['allow_links'] || ! $url || ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
					continue;
				}

				// the same as in scripts.js
				$default_thumb = preg_match(
					'~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})~',
					$url,
					$match
				) ? 'https://i.ytimg.com/vi/' . $match[1] . '/hqdefault.jpg' : '';
				$name          = (string) wp_parse_url( $url, PHP_URL_HOST );
			}

			$key = $row['id'] ? $row['id'] : $url;

			if ( isset( $items[ $key ] ) ) {
				continue;
			}

			$items[ $key ] = array(
				'id'            => $row['id'],
				'url'           => $url,
				'type'          => $type,
				'mime'          => $mime,
				'thumb'         => $poster_id ? (string) wp_get_attachment_image_url( $poster_id, 'thumbnail' ) : $default_thumb,
				'default_thumb' => $default_thumb,
				'poster_id'     => $poster_id,
				'name'          => $name,
				'caption'       => $row['caption'],
			);
		}

		return array_values( $items );
	}
}
