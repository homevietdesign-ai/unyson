<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Fw_Media_Gallery extends FW_Shortcode {
	/**
	 * @param array[] $media Value of the `media-gallery` option type
	 *
	 * @return array[] array(
	 *     'type'    => 'image', 'video', 'embed', or 'link' if it can be opened only on its website
	 *     'href'    => '',
	 *     'src'     => what is displayed in lightbox
	 *     'width'   => 0,
	 *     'height'  => 0,
	 *     'thumb'   => attachment id, or image url, or ''
	 *     'title'   => '',
	 *     'caption' => '',
	 * )
	 */
	public function get_items( $media ) {
		$items = array();

		foreach ( (array) $media as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$id     = (int) fw_akg( 'attachment_id', $row, 0 );
			$poster = (int) fw_akg( 'poster_id', $row, 0 );
			$poster = $poster && wp_attachment_is_image( $poster ) ? $poster : 0;
			$item   = array( 'caption' => trim( (string) fw_akg( 'caption', $row, '' ) ) );

			if ( ! $id ) {
				$url = esc_url_raw( (string) fw_akg( 'url', $row, '' ), array( 'http', 'https' ) );

				if ( ! $url ) {
					continue;
				}

				$embed = $this->get_embed( $url );
				$item += array(
					'type'   => $embed['src'] ? 'embed' : 'link',
					'href'   => $url,
					'src'    => $embed['src'],
					'width'  => $embed['width'],
					'height' => $embed['height'],
					'thumb'  => $poster ? $poster : $embed['thumb'],
					'title'  => $embed['title'],
				);
			} elseif ( wp_attachment_is_image( $id ) && ( $src = wp_get_attachment_image_src( $id, 'full' ) ) ) {
				$item += array(
					'type'   => 'image',
					'href'   => $src[0],
					'src'    => $src[0],
					'width'  => (int) $src[1],
					'height' => (int) $src[2],
					'thumb'  => $id,
					'title'  => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
				);
			} elseif ( wp_attachment_is( 'video', $id ) && ( $url = wp_get_attachment_url( $id ) ) ) {
				$meta  = wp_get_attachment_metadata( $id );
				$item += array(
					'type'   => 'video',
					'href'   => $url,
					'src'    => $url,
					'width'  => empty( $meta['width'] ) ? 0 : (int) $meta['width'],
					'height' => empty( $meta['height'] ) ? 0 : (int) $meta['height'],
					'thumb'  => $poster ? $poster : (int) get_post_thumbnail_id( $id ),
					'title'  => get_the_title( $id ),
				);
			} else { // the file was deleted
				continue;
			}

			if ( $item['width'] < 1 || $item['height'] < 1 ) {
				$item['width']  = 16;
				$item['height'] = 9;
			}

			$items[] = $item;
		}

		return $items;
	}

	/**
	 * @param string $url
	 *
	 * @return array
	 */
	private function get_embed( $url ) {
		$default = array( 'src' => '', 'thumb' => '', 'width' => 16, 'height' => 9, 'title' => '' );

		// without a request to YouTube
		if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|(shorts)/|live/)|youtu\.be/)([\w-]{11})~', $url, $match ) ) {
			return array_merge(
				$default,
				array(
					'src'   => 'https://www.youtube-nocookie.com/embed/' . $match[2] . '?rel=0&playsinline=1&autoplay=1',
					'thumb' => 'https://i.ytimg.com/vi/' . $match[2] . '/hqdefault.jpg',
				),
				$match[1] ? array( 'width' => 9, 'height' => 16 ) : array()
			);
		}

		$cache_key = 'fw_media_gallery_' . md5( $url );
		$embed     = get_transient( $cache_key );

		if ( ! is_array( $embed ) ) {
			$embed = array();
			// only the websites trusted by WordPress
			$data  = _wp_oembed_get_object()->get_data( $url, array( 'width' => 1600, 'discover' => false ) );

			if ( $data && ! empty( $data->html ) && preg_match( '~<iframe[^>]+src=["\'](https://[^"\']+)~i', $data->html, $match ) ) {
				$embed['src'] = esc_url_raw( add_query_arg( 'autoplay', '1', html_entity_decode( $match[1] ) ) );
			}

			if ( ! empty( $data->thumbnail_url ) ) {
				$embed['thumb'] = esc_url_raw( $data->thumbnail_url );
			}

			if ( ! empty( $data->width ) && ! empty( $data->height ) ) {
				$embed['width']  = (int) $data->width;
				$embed['height'] = (int) $data->height;
			}

			if ( ! empty( $data->title ) ) {
				$embed['title'] = sanitize_text_field( $data->title );
			}

			set_transient( $cache_key, $embed, $embed ? WEEK_IN_SECONDS : DAY_IN_SECONDS );
		}

		return array_merge( $default, $embed );
	}
}
