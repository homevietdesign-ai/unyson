<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$plans = (array) fw_akg( 'plans', $atts, array() );

if ( ! $plans ) {
	return;
}
?>
<div class="fw-pricing">
	<?php foreach ( $plans as $plan ) :
		$badge       = fw_akg( 'badge', $plan, '' );
		$period      = fw_akg( 'period', $plan, '' );
		$features    = array_filter( array_map( 'trim', explode( "\n", (string) fw_akg( 'features', $plan, '' ) ) ), 'strlen' );
		$button_attr = fw_option_link_attr( fw_akg( 'button', $plan, array() ) );
		$button_text = fw_akg( 'button/text', $plan, '' );
		?>
		<div class="fw-pricing-plan<?php echo fw_akg( 'featured', $plan ) ? ' fw-pricing-featured' : ''; ?>">
			<?php if ( $badge !== '' ) : ?>
				<div class="fw-pricing-badge"><?php echo esc_html( $badge ); ?></div>
			<?php endif; ?>
			<h3 class="fw-pricing-name"><?php echo wp_kses_post( fw_akg( 'name', $plan, '' ) ); ?></h3>
			<div class="fw-pricing-price">
				<span class="fw-pricing-amount"><?php echo esc_html( fw_akg( 'price', $plan, '' ) ); ?></span>
				<?php if ( $period !== '' ) : ?>
					<span class="fw-pricing-period"><?php echo esc_html( $period ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( $features ) : ?>
				<ul class="fw-pricing-features">
					<?php foreach ( $features as $feature ) :
						$included = $feature[0] !== '-';
						?>
						<li class="<?php echo $included ? 'fw-pricing-yes' : 'fw-pricing-no'; ?>">
							<i class="fa <?php echo $included ? 'fa-check' : 'fa-times'; ?>" aria-hidden="true"></i>
							<span><?php echo wp_kses_post( $included ? $feature : ltrim( $feature, '- ' ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $button_attr ) : ?>
				<a class="fw-pricing-button" <?php echo fw_attr_to_html( $button_attr ); ?>><?php
					echo esc_html( $button_text !== '' ? $button_text : __( 'Choose plan', 'fw' ) );
				?></a>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
