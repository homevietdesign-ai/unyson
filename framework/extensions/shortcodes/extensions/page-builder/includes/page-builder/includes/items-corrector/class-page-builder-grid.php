<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Decides which rows are displayed with CSS Grid (frontend-layout.css).
 *
 * Only the rows that use a grid option are changed: gutter, alignment, width on tablet or mobile, order, offset,
 * nested columns. The other ones have the same html as before these options, so the existing pages look the same.
 *
 * @internal
 * @since 1.6.24
 */
class _Page_Builder_Grid {
	/**
	 * The number of grid tracks. It's divisible by all the denominators of the column widths: 2, 3, 4, 5, 6, 12.
	 */
	const TRACKS = 60;

	/**
	 * If the theme has its own view for the row or the column, that html may not work in a css grid.
	 *
	 * @return bool
	 */
	public static function is_supported() {
		$is_supported = true;

		foreach ( array( 'row', 'column' ) as $tag ) {
			$shortcode = fw_ext( 'shortcodes' )->get_shortcode( $tag );

			if (
				! $shortcode
				||
				$shortcode->locate_path( '/views/view.php' ) !== $shortcode->get_declared_path( '/views/view.php' )
			) {
				$is_supported = false;
			}
		}

		return (bool) apply_filters( 'fw:ext:page-builder:grid-is-supported', $is_supported );
	}

	/**
	 * @param string $width '1_3'
	 *
	 * @return int The number of tracks, 0 if the width is not valid
	 */
	public static function get_tracks( $width ) {
		if ( ! is_string( $width ) || ! preg_match( '/^(\d+)[_-](\d+)$/', $width, $matches ) || ! (int) $matches[2] ) {
			return 0;
		}

		return min( self::TRACKS, (int) round( self::TRACKS * $matches[1] / $matches[2] ) );
	}

	/**
	 * @param array $atts Options of the column
	 * @param string $width
	 *
	 * @return int The empty space before the column. The column with its offset is never wider than the row.
	 */
	public static function get_offset_tracks( $atts, $width ) {
		$offset = isset( $atts['offset'] ) ? self::get_tracks( $atts['offset'] ) : 0;

		return min( $offset, self::TRACKS - self::get_tracks( $width ) );
	}

	/**
	 * The width used to calculate how many columns fit in a row
	 *
	 * @param array $column Builder item
	 *
	 * @return string '1_3'
	 */
	public static function get_occupied_width( $column ) {
		$offset = self::is_supported()
			? self::get_offset_tracks( isset( $column['atts'] ) ? $column['atts'] : array(), $column['width'] )
			: 0;

		return $offset
			? ( self::get_tracks( $column['width'] ) + $offset ) . '_' . self::TRACKS
			: $column['width'];
	}

	/**
	 * @param array $atts Options of the column
	 *
	 * @return string css variables, see frontend-layout.css
	 */
	public static function get_column_style( $atts ) {
		$width     = self::get_tracks( $atts['width'] );
		$width     = $width ? $width : self::TRACKS;
		$offset    = self::get_offset_tracks( $atts, $atts['width'] );
		$tablet    = isset( $atts['tablet_width'] ) ? self::get_tracks( $atts['tablet_width'] ) : 0;
		$mobile    = isset( $atts['mobile_width'] ) ? self::get_tracks( $atts['mobile_width'] ) : 0;
		$landscape = isset( $atts['landscape_width'] ) ? self::get_tracks( $atts['landscape_width'] ) : 0;
		$order     = isset( $atts['mobile_order'] ) ? $atts['mobile_order'] : '';
		$style     = '--fw-col:' . ( $width + $offset ) . ';';

		if ( $offset ) {
			$style .= '--fw-col-offset:' . round( 100 * $offset / ( $width + $offset ), 4 ) . '%;';
		}

		foreach ( array( 'large', 'laptop' ) as $screen ) {
			$screen_width = isset( $atts[ $screen . '_width' ] ) ? self::get_tracks( $atts[ $screen . '_width' ] ) : 0;

			if ( $screen_width ) {
				$screen_offset = self::get_offset_tracks( $atts, $atts[ $screen . '_width' ] );

				$style .= '--fw-col-' . $screen . ':' . ( $screen_width + $screen_offset ) . ';'
					. '--fw-col-' . $screen . '-offset:'
					. round( 100 * $screen_offset / ( $screen_width + $screen_offset ), 4 ) . '%;';
			}
		}

		if ( $tablet ) {
			$style .= '--fw-col-tablet:' . $tablet . ';--fw-col-tablet-offset:0%;';
		}

		if ( $landscape ) {
			$style .= '--fw-col-landscape:' . $landscape . ';';
		}

		if ( $mobile ) {
			$style .= '--fw-col-mobile:' . $mobile . ';';
		}

		if ( $order === 'first' || $order === 'last' ) {
			$style .= '--fw-col-mobile-order:' . ( $order === 'first' ? '-1' : '1' ) . ';';
		}

		return $style;
	}

	/**
	 * @param array $items Corrected items
	 *
	 * @return array
	 */
	public function apply( $items ) {
		return self::is_supported() ? $this->apply_recursive( $items, array() ) : $items;
	}

	/**
	 * @param array $items
	 * @param array $section_atts Options of the section that contains the items
	 * @param bool $is_nested If the items are inside a column
	 *
	 * @return array
	 */
	private function apply_recursive( $items, $section_atts, $is_nested = false ) {
		foreach ( $items as &$item ) {
			if ( empty( $item['_items'] ) ) {
				continue;
			}

			switch ( $item['type'] ) {
				case 'section':
					$item['_items'] = $this->apply_recursive(
						$item['_items'],
						isset( $item['atts'] ) && is_array( $item['atts'] ) ? $item['atts'] : array()
					);
					break;
				case 'row':
					$align = empty( $section_atts['columns_align'] ) ? '' : $section_atts['columns_align'];

					if (
						$is_nested
						||
						$align
						||
						! empty( $section_atts['gutter'] )
						||
						$this->has_grid_columns( $item['_items'] )
					) {
						$item['grid'] = true;

						if ( $align ) {
							$item['align'] = $align;
						}

						foreach ( $item['_items'] as &$column ) {
							if ( $column['type'] === 'column' ) {
								$column['grid'] = true;
							}
						}
						unset( $column );
					}

					$item['_items'] = $this->apply_recursive( $item['_items'], $section_atts, $is_nested );
					break;
				case 'column':
					$item['_items'] = $this->apply_recursive( $item['_items'], $section_atts, true );
					break;
			}
		}

		return $items;
	}

	private function has_grid_columns( $items ) {
		foreach ( $items as $item ) {
			if ( $item['type'] !== 'column' ) {
				continue;
			}

			foreach ( array(
				'large_width',
				'laptop_width',
				'tablet_width',
				'landscape_width',
				'mobile_width',
				'mobile_order',
				'offset',
			) as $option_id ) {
				if ( ! empty( $item['atts'][ $option_id ] ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
