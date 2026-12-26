<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$steps = array();

foreach ( (array) fw_akg( 'steps', $atts, array() ) as $step ) {
	$title = trim( (string) fw_akg( 'title', $step, '' ) );
	$text  = trim( (string) fw_akg( 'text', $step, '' ) );

	if ( '' !== $title || '' !== $text ) {
		$steps[] = array( 'title' => $title, 'text' => $text );
	}
}

if ( ! $steps ) {
	return;
}

$zigzag  = 'list' !== fw_akg( 'layout', $atts, 'zigzag' );
$columns = max( 2, min( 6, (int) fw_akg( 'columns', $atts, 4 ) ) );
$color   = sanitize_hex_color( fw_akg( 'color', $atts, '' ) );
$style   = '--fw-process-columns:' . min( $columns, count( $steps ) ) . ';' . ( $color ? '--fw-process-color:' . $color . ';' : '' );
$last    = count( $steps ) - 1;
?>
<ol class="fw-process<?php echo $zigzag ? ' fw-process-zigzag' : ''; ?>" style="<?php echo esc_attr( $style ); ?>">
	<?php foreach ( $steps as $i => $step ) :
		$row     = (int) floor( $i / $columns );
		$reverse = 1 === $row % 2; // the even rows go from the end to the start
		$column  = $reverse ? $columns - $i % $columns : $i % $columns + 1;
		$class   = 'fw-process-step' . ( $reverse ? ' fw-process-reverse' : '' );

		if ( $i !== $last && $columns - 1 === $i % $columns ) {
			$class .= ' fw-process-turn';
		}
		?>
		<li class="<?php echo esc_attr( $class ); ?>" style="<?php echo esc_attr( '--fw-process-row:' . ( $row + 1 ) . ';--fw-process-column:' . $column ); ?>">
			<span class="fw-process-number" aria-hidden="true"><?php echo $i + 1; ?></span>
			<div class="fw-process-content">
				<?php if ( '' !== $step['title'] ) : ?>
					<strong class="fw-process-title"><?php echo esc_html( $step['title'] ); ?></strong>
				<?php endif; ?>
				<?php if ( '' !== $step['text'] ) : ?>
					<div class="fw-process-text"><?php echo nl2br( esc_html( $step['text'] ) ); ?></div>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ol>
