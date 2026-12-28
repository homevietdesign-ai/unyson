# Shortcodes and option types added in the core

## Option types

Use them like any other option type in post, taxonomy, theme settings and shortcode options.

| Type | Saved value | Parameters |
| --- | --- | --- |
| `link` | `array('url' => '', 'text' => '', 'target' => '_self', 'nofollow' => false)` | `show-text` |
| `unit` | `'20px'`, `''` if not set | `units` |
| `spacing` | `array('top' => '', 'right' => '', 'bottom' => '', 'left' => '', 'unit' => 'px')` | `units` |
| `border` | `array('width' => '', 'style' => 'none', 'color' => '', 'radius' => '')` | `radius` (show the radius input) |
| `button-group` | choice key | `choices`: `'key' => 'Label'` or `'key' => array('label' => '', 'icon' => 'dashicons ...')` |
| `sortable-checkboxes` | all choices in the chosen order: `array('title' => true, 'date' => false)` | `choices` (use strings as keys) |
| `code-editor` | string | `mode` (`css`, `js`, `html`, `json`), `rows` |
| `numeric` | number, `''` if not set. Displayed with thousands separators: 1,246.98. The comma is always for thousands and the point for decimals, so `1,5` and `1.250,5` can't be typed or pasted. Values already saved like this are still read, as 1.5 and 1250.5 | `integer` (default `true`), `decimals` (the maximum if `integer` is `false`, `0` is no limit), `negative` |
| `media-gallery` | list of images, videos and links, see below | `media_types` (`image`, `video`, `audio`), `allow_links`, `allow_poster` |

```php
$options = array(
	'button'  => array( 'type' => 'link', 'label' => __( 'Button', 'my-theme' ) ),
	'padding' => array( 'type' => 'spacing', 'label' => __( 'Padding', 'my-theme' ) ),
	'frame'   => array( 'type' => 'border', 'label' => __( 'Border', 'my-theme' ) ),
);
```

Helpers for the frontend:

```php
$link  = fw_get_db_post_option( get_the_ID(), 'button' );
$style = fw_option_spacing_css( fw_get_db_post_option( get_the_ID(), 'padding' ), 'padding' ) // or 'margin', 'border-radius'
	. fw_option_border_css( fw_get_db_post_option( get_the_ID(), 'frame' ) );

echo '<div style="' . esc_attr( $style ) . '">';

if ( $attr = fw_option_link_attr( $link ) ) { // empty if the url is not set
	echo fw_html_tag( 'a', $attr, esc_html( $link['text'] ) );
}

echo '</div>';
```

If the theme registers an option type with one of these names, the theme's option type is used.

### Media gallery

Each item is `array('type' => 'image', 'attachment_id' => 12, 'url' => '', 'mime' => '', 'caption' => '')`. The type is `image`, `video`, `audio` or `link`; a link has `attachment_id` 0. With `allow_poster` there is also `poster_id`, the image to display instead of a video. The caption is plain text:

```php
foreach ( fw_get_db_post_option( get_the_ID(), 'media' ) as $item ) {
	if ( 'image' === $item['type'] ) {
		echo wp_get_attachment_image( $item['attachment_id'], 'large' );
	} elseif ( 'video' === $item['type'] ) {
		echo wp_video_shortcode( array( 'src' => $item['url'] ) );
	} else {
		echo wp_oembed_get( $item['url'] );
	}

	echo esc_html( $item['caption'] );
}
```

An option of the type `multi-upload` can be changed to `media-gallery`, the saved files are kept.

## Shortcodes

| Directory | Tag | Page Builder title |
| --- | --- | --- |
| `fw-counter` | `fw_counter` | Counter |
| `fw-progress-bars` | `fw_progress_bars` | Progress Bars |
| `fw-countdown` | `fw_countdown` | Countdown |
| `fw-pricing-table` | `fw_pricing_table` | Pricing Table |
| `fw-icon-list` | `fw_icon_list` | Icon List |
| `fw-social-icons` | `fw_social_icons` | Social Icons |
| `fw-posts-grid` | `fw_posts_grid` | Posts Grid (any public post type) |
| `fw-image-gallery` | `fw_image_gallery` | Image Gallery |
| `fw-image-carousel` | `fw_image_carousel` | Image Carousel |
| `fw-media-gallery` | `fw_media_gallery` | Media Gallery (images and videos: masonry, grid or slider) |
| `fw-before-after` | `fw_before_after` | Before / After |
| `fw-image-banner` | `fw_image_banner` | Image Banner |
| `fw-google-map` | `fw_google_map` | Google Map (without an API key) |
| `fw-faq` | `fw_faq` | FAQ (with FAQPage structured data) |
| `fw-process` | `fw_process` | Process Steps |
| `fw-html` | `fw_html` | HTML Code |
| `fw-anchor` | `fw_anchor` | Anchor |
| `fw-space` | `fw_space` | Responsive Space |

The `fw` prefix prevents conflicts with the shortcodes of existing themes and plugins.

- Overwrite any file (`config.php`, `options.php`, `static.php`, `views/view.php`, `static/css/styles.css`, ...) from
  `{theme}/framework-customizations/extensions/shortcodes/shortcodes/{directory}/`.
- Change the posts query with the `fw_shortcode_posts_grid_query_args` filter (`$args`, `$atts`).
- Hide the shortcodes you don't need:

```php
add_filter( 'fw_ext_shortcodes_disable_shortcodes', function ( $tags ) {
	return array_merge( $tags, array( 'fw_countdown' ) );
} );
```

## Section width and gutter

| Option | Choice | Result |
| --- | --- | --- |
| Content Width | Full-width (default) | The content has the maximum width of the website |
| | Full-content | The content is as wide as the section |
| Gutter | Default | 15px on the sides of the content and of every column |
| | None | No space on the sides of the content and between the columns |
| | Small, Large | 16px or 48px between the columns, and between the rows |
| Columns Alignment | Top (default), Center, Bottom, Equal height | The vertical position of the columns from the same row |

The maximum content width is 1170px, including the gutter. Change it for the whole website in the css of the theme:

```css
:root {
	--fw-container-width: 1320px;
}
```

On smaller screens the content is never wider than its parent.

The section is as wide as the element that contains the page content. To have it as wide as the screen, use a page template that doesn't limit the width of `the_content()` and has no sidebar.

Change the gutters with `--fw-gutter-small` and `--fw-gutter-large`.

The options are saved as `is_fullwidth` (`true` is Full-content), `gutter` and `columns_align`. If the theme overwrites `options.php` or `views/view.php` of the section, add them there too. The class of a section with a gutter choice is `fw-gutter-none`, `fw-gutter-small` or `fw-gutter-large`.

## Columns

| Option | Saved as | Result |
| --- | --- | --- |
| Width on Large Screens | `large_width` | The width from 1400px |
| Width on Laptop | `laptop_width` | The width between 992px and 1199px |
| Width on Tablet | `tablet_width` | The width between 768px and 991px |
| Width on Mobile Landscape | `landscape_width` | The width between 576px and 767px, same as on mobile by default |
| Width on Mobile | `mobile_width` | The width up to 575px, full width by default |
| Order on Mobile | `mobile_order` | `first` or `last` in the row, up to 767px |
| Empty Space Before | `offset` | Moves the column away from the start of the row. Not used on tablet if the column has a tablet width, nor on mobile |

A column can contain other columns, on one level.

The rows that use these options, a gutter or an alignment are displayed with CSS Grid, see `frontend-layout.css` of the Builder extension. They have the class `fw-layout-grid` in addition to `fw-row`. The html of the other rows is the same as before, so the existing pages are displayed as before.

If the theme overwrites `views/view.php` of the row or column, CSS Grid is not used and these options have no effect. If the view of the theme works with them, enable it:

```php
add_filter( 'fw:ext:page-builder:grid-is-supported', '__return_true' );
```

## Landing page template

Pages have a "Landing page" template in every theme. It displays only the content of the page, without the header, footer and sidebar of the theme. The styles of the theme and the code added by plugins in `wp_head` and `wp_footer` are kept.

To change it, create `fw-landing-page.php` in the theme with the `Template Name: Landing page` header.

## Admin Name

The popup of every Page Builder element (sections, columns and all the shortcodes, including the ones from the theme) starts with an "Admin Name" option. The name is displayed in the builder before the element title, and is copied when the element is duplicated or saved as a template.

It's saved in the builder json as `fw-admin-name`, next to `atts`, so shortcode views don't receive it.

Remove it, or change its label:

```php
add_filter( 'fw:ext:page-builder:admin-name-option', '__return_false' );
```

Builder items with their own script (e.g. when the theme overwrites the `scripts.js` of the section builder item) have a tag icon next to the other controls, that opens a popup only with this option. To have the option in the main popup, use `fwPageBuilderAdminName` like in the original `scripts.js` and set `hasAdminName: true` in the item view.
