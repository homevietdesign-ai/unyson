<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * The "Landing page" template
 *
 * To change it, create fw-landing-page.php in the theme, with the "Template Name: Landing page" header.
 */

// In block themes these tags are already printed by wp_head(). has_action() returns the priority, it can be 0
$has_viewport = false !== has_action( 'wp_head', '_block_template_viewport_meta_tag' );
$has_title    = current_theme_supports( 'title-tag' )
	|| false !== has_action( 'wp_head', '_block_template_render_title_tag' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php if ( ! $has_viewport ) : ?>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php endif; ?>
	<?php if ( ! $has_title ) : ?>
	<title><?php wp_title( '|', true, 'right' ); ?></title>
	<?php endif; ?>
	<?php wp_head(); ?>
	<style>body.fw-landing-page { margin: 0; padding: 0; }</style>
</head>
<body <?php body_class( 'fw-landing-page' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) { // WordPress 5.2
	wp_body_open();
}
?>
<main id="fw-landing-page-content">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>
