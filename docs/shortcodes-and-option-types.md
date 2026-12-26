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
| Gutter | With gutter (default) | 15px on the sides of the content and of every column |
| | No gutter | No space on the sides of the content and between the columns |

The maximum content width is 1170px, including the gutter. Change it for the whole website in the css of the theme:

```css
:root {
	--fw-container-width: 1320px;
}
```

On smaller screens the content is never wider than its parent.

The section is as wide as the element that contains the page content. To have it as wide as the screen, use a page template that doesn't limit the width of `the_content()` and has no sidebar.

The options are saved as `is_fullwidth` (`true` is Full-content) and `no_gutter`. If the theme overwrites `options.php` or `views/view.php` of the section, add them there too. The class of a section without gutter is `fw-main-row-no-gutter`.

## Admin Name

The popup of every Page Builder element (sections, columns and all the shortcodes, including the ones from the theme) starts with an "Admin Name" option. The name is displayed in the builder before the element title, and is copied when the element is duplicated or saved as a template.

It's saved in the builder json as `fw-admin-name`, next to `atts`, so shortcode views don't receive it.

Remove it, or change its label:

```php
add_filter( 'fw:ext:page-builder:admin-name-option', '__return_false' );
```

Builder items with their own script (e.g. when the theme overwrites the `scripts.js` of the section builder item) have a tag icon next to the other controls, that opens a popup only with this option. To have the option in the main popup, use `fwPageBuilderAdminName` like in the original `scripts.js` and set `hasAdminName: true` in the item view.
