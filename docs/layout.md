# Theme layout

The container, grid and spacing for the templates of the theme (header, footer, archives, sidebar). They have the same width, gutter and breakpoints as the Page Builder, so the theme doesn't need another css framework.

It contains only the layout. Buttons, forms, menus, colors and fonts are up to the theme.

## Enable

In `functions.php`:

```php
add_action( 'after_setup_theme', function () {
	add_theme_support( 'unyson-layout' );
} );
```

The css is loaded on all pages, before the styles of the theme, also if the Page Builder extension is not active. Nothing changes in the themes that don't enable it.

Open [the example page](examples/layout.html) in a browser to see it.

## Change the sizes in one place

In the css of the theme:

```css
:root {
	--fw-container-width: 1320px;
	--fw-gutter: 24px;
}
```

| Variable | Default | |
| --- | --- | --- |
| `--fw-container-width` | 1170px | Maximum content width, including the space on the sides |
| `--fw-container-narrow` | 760px | Width of the narrow container |
| `--fw-container-padding` | 15px | Space on the sides of the content, at least half of the gutter |
| `--fw-gutter` | 30px | Space between columns |
| `--fw-gutter-small`, `--fw-gutter-large` | 16px, 48px | The other two gutters |
| `--fw-sidebar-width` | 300px | |
| `--fw-space-1` ... `--fw-space-5` | 8, 16, 24, 48, 80px | Used by the spacing classes |

The Page Builder uses the container and gutter variables too.

## Breakpoints

| In the class | Applied from |
| --- | --- |
| (none) | all screens |
| `xs` | 576px, phone in landscape |
| `sm` | 768px, tablet |
| `md` | 992px, laptop |
| `lg` | 1200px, desktop |
| `xl` | 1400px, large screen |

## Container

| Class | |
| --- | --- |
| `fw-container` | Maximum content width |
| `fw-container fw-container-narrow` | For articles |
| `fw-container-fluid` | As wide as the screen |

## Grid

Equal columns, from 1 to 6: `fw-grid-{n}`, `fw-grid-{breakpoint}-{n}`.

```php
<div class="fw-container">
	<div class="fw-grid fw-grid-1 fw-grid-xs-2 fw-grid-lg-3">
		<?php while ( have_posts() ) : the_post(); ?>
			<article><?php the_title(); ?></article>
		<?php endwhile; ?>
	</div>
</div>
```

12 columns with different widths: `fw-span-{n}`, `fw-span-{breakpoint}-{n}`. Without a class the element takes the entire row.

```html
<div class="fw-grid">
	<div class="fw-span-md-8">...</div>
	<div class="fw-span-md-4">...</div>
</div>
```

The gap is `--fw-gutter`. Change it with `fw-grid-gap-none`, `fw-grid-gap-small` or `fw-grid-gap-large`.

## Sidebar

The content is first in the html. The sidebar goes under the content on screens smaller than 992px. Add `fw-sidebar-left` to have it on the left.

```php
<div class="fw-container fw-with-sidebar">
	<main>...</main>
	<aside><?php dynamic_sidebar( 'main' ); ?></aside>
</div>
```

## Helpers

| Class | |
| --- | --- |
| `fw-flex`, `fw-flex-nowrap` | Elements on one line, with a gap. They wrap by default |
| `fw-grow` | Takes the remaining space in `fw-flex` |
| `fw-items-start`, `-center`, `-end`, `-stretch` | Vertical alignment in `fw-flex` and `fw-grid` |
| `fw-justify-start`, `-center`, `-end`, `-between` | Horizontal alignment in `fw-flex` |
| `fw-mt-0` ... `fw-mt-5`, `fw-mb-*` | Margin top, bottom |
| `fw-pt-0` ... `fw-pt-5`, `fw-pb-*` | Padding top, bottom |
| `fw-gap-0` ... `fw-gap-5` | Gap of `fw-flex` and `fw-with-sidebar` |
| `fw-hidden-below-{breakpoint}` | Hidden on smaller screens. `fw-hidden-below-sm`: hidden on phones |
| `fw-hidden-from-{breakpoint}` | Hidden from that width up. `fw-hidden-from-sm`: visible only on phones |
