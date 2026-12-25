<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$post_type = fw_akg( 'post_type', $atts, 'post' );
$columns   = max( 1, min( 6, (int) fw_akg( 'columns', $atts, 3 ) ) );
$elements  = array_keys( array_filter( (array) fw_akg( 'elements', $atts, array(
	'image'   => true,
	'title'   => true,
	'meta'    => true,
	'excerpt' => true,
) ) ) );
$orders    = array(
	'newest'   => array( 'date', 'DESC' ),
	'oldest'   => array( 'date', 'ASC' ),
	'modified' => array( 'modified', 'DESC' ),
	'title'    => array( 'title', 'ASC' ),
	'menu'     => array( 'menu_order', 'ASC' ),
	'random'   => array( 'rand', 'ASC' ),
);
$order     = fw_akg( 'order', $atts, 'newest' );
$order     = isset( $orders[ $order ] ) ? $orders[ $order ] : $orders['newest'];

// do not display posts from private post types
if ( ! is_string( $post_type ) || ! in_array( $post_type, get_post_types( array( 'public' => true ) ), true ) ) {
	return;
}

$args = array(
	'post_type'           => $post_type,
	'post_status'         => 'publish',
	'has_password'        => false,
	'posts_per_page'      => max( 1, min( 24, (int) fw_akg( 'count', $atts, 6 ) ) ),
	'orderby'             => $order[0],
	'order'               => $order[1],
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( is_singular() ) {
	$args['post__not_in'] = array( get_queried_object_id() );
}

$taxonomies = array();

foreach ( (array) fw_akg( 'terms', $atts, array() ) as $term_id ) {
	$term = get_term( (int) $term_id );

	if ( $term instanceof WP_Term ) {
		$taxonomies[ $term->taxonomy ][] = $term->term_id;
	}
}

if ( $taxonomies ) {
	$args['tax_query'] = array( 'relation' => 'AND' );

	foreach ( $taxonomies as $taxonomy => $term_ids ) {
		$args['tax_query'][] = array( 'taxonomy' => $taxonomy, 'terms' => $term_ids );
	}
}

$query = new WP_Query( apply_filters( 'fw_shortcode_posts_grid_query_args', $args, $atts ) );

if ( ! $query->posts ) {
	return;
}
?>
<div class="fw-posts-grid" style="<?php echo esc_attr( '--fw-posts-columns:' . $columns ); ?>">
	<?php
	/**
	 * Do not use the_post() because it changes the global $post,
	 * on its author depends if the next shortcodes from page are allowed to output html
	 */
	foreach ( $query->posts as $item ) :
		$url = get_permalink( $item );
		?>
		<article class="fw-posts-item">
			<?php foreach ( $elements as $element ) : ?>
				<?php if ( $element === 'image' && has_post_thumbnail( $item ) ) : ?>
					<a class="fw-posts-image" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $item, 'medium_large' ); ?></a>
				<?php elseif ( $element === 'title' ) : ?>
					<h3 class="fw-posts-title"><a href="<?php echo esc_url( $url ); ?>"><?php echo wp_kses_post( get_the_title( $item ) ); ?></a></h3>
				<?php elseif ( $element === 'meta' ) : ?>
					<time class="fw-posts-date" datetime="<?php echo esc_attr( get_the_date( 'c', $item ) ); ?>"><?php echo esc_html( get_the_date( '', $item ) ); ?></time>
				<?php elseif ( $element === 'excerpt' ) :
					/**
					 * get_the_excerpt() renders the entire content when there is no manual excerpt,
					 * that would be an infinite loop if two pages display each other
					 */
					$excerpt = $item->post_excerpt !== '' ? $item->post_excerpt : strip_shortcodes( $item->post_content );
					$excerpt = wp_trim_words( $excerpt, 25 );

					if ( $excerpt !== '' ) : ?>
						<p class="fw-posts-excerpt"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>
				<?php elseif ( $element === 'button' ) : ?>
					<a class="fw-posts-more" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read more: %s', 'fw' ), wp_strip_all_tags( get_the_title( $item ) ) ) ); ?>"><?php esc_html_e( 'Read more', 'fw' ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</article>
	<?php endforeach; ?>
</div>
