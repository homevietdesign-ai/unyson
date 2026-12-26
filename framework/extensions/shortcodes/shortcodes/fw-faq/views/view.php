<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$items = array();

foreach ( (array) fw_akg( 'items', $atts, array() ) as $item ) {
	$question = trim( wp_strip_all_tags( (string) fw_akg( 'question', $item, '' ) ) );

	if ( '' !== $question ) {
		$items[] = array(
			'question' => $question,
			'answer'   => do_shortcode( (string) fw_akg( 'answer', $item, '' ) ),
		);
	}
}

if ( ! $items ) {
	return;
}

$tag    = fw_akg( 'tag', $atts, 'h3' );
$tag    = in_array( $tag, array( 'h2', 'h3', 'h4', 'span' ), true ) ? $tag : 'h3';
$open   = (bool) fw_akg( 'open_first', $atts, true );
$schema = (bool) fw_akg( 'schema', $atts, true );
// <details> with the same name are closed when one of them is opened
$name   = fw_akg( 'single_open', $atts, true ) ? wp_unique_id( 'fw-faq-' ) : '';
?>
<div class="fw-faq">
	<?php foreach ( $items as $i => $item ) :
		if ( $schema ) {
			fw_ext( 'shortcodes' )->get_shortcode( 'fw_faq' )->add_to_schema( $item['question'], $item['answer'] );
		}
		?>
		<details class="fw-faq-item"<?php echo $name ? ' name="' . esc_attr( $name ) . '"' : ''; ?><?php echo $open && 0 === $i ? ' open' : ''; ?>>
			<summary><<?php echo $tag; ?> class="fw-faq-question"><?php echo esc_html( $item['question'] ); ?></<?php echo $tag; ?>></summary>
			<div class="fw-faq-answer"><?php echo $item['answer']; ?></div>
		</details>
	<?php endforeach; ?>
</div>
