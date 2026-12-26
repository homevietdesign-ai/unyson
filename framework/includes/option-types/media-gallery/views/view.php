<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * The html of the list items must be the same as in itemHtml() from scripts.js
 *
 * @var array $wrapper_attr
 * @var array $input_attr
 * @var array[] $items
 * @var bool $allow_links
 * @var bool $allow_poster
 * @var string[] $texts
 * @var int $caption_max
 */
?>
<div <?php echo fw_attr_to_html( $wrapper_attr ); ?>>
	<input <?php echo fw_attr_to_html( $input_attr ); ?>/>

	<ul class="fw-mg-items">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$item_label = 'link' === $item['type'] ? $item['url'] : $item['name'];
			$has_poster = $allow_poster && 'image' !== $item['type'];
			?>
			<li class="fw-mg-item fw-mg-<?php echo esc_attr( $item['type'] ); ?><?php echo ( $has_poster && $item['poster_id'] ) ? ' fw-mg-has-poster' : ''; ?>"
				<?php if ( 'link' === $item['type'] ) : ?>
					data-url="<?php echo esc_attr( $item['url'] ); ?>"
				<?php else : ?>
					data-attid="<?php echo esc_attr( $item['id'] ); ?>"
				<?php endif; ?>
				<?php if ( $has_poster ) : ?>
					data-poster="<?php echo esc_attr( $item['poster_id'] ); ?>"
					data-default-thumb="<?php echo esc_attr( $item['default_thumb'] ); ?>"
					data-src="<?php echo esc_attr( $item['url'] ); ?>"
					data-name="<?php echo esc_attr( $item['name'] ); ?>"
				<?php endif; ?>>

				<span class="fw-mg-thumb">
					<?php if ( $item['thumb'] ) : ?>
						<img src="<?php echo esc_url( $item['thumb'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>"/>
					<?php elseif ( 'image' === $item['type'] ) : ?>
						<img src="<?php echo esc_url( $item['url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>"/>
					<?php elseif ( 'link' === $item['type'] ) : ?>
						<span class="fw-mg-host"><?php echo esc_html( $item['name'] ); ?></span>
					<?php else : ?>
						<video src="<?php echo esc_url( $item['url'] ); ?>#t=0.5" preload="metadata" muted playsinline></video>
					<?php endif; ?>

					<?php if ( 'image' !== $item['type'] ) : ?>
						<span class="fw-mg-badge dashicons <?php echo 'link' === $item['type'] ? 'dashicons-admin-links' : 'dashicons-controls-play'; ?>"></span>
					<?php endif; ?>
				</span>

				<div class="fw-mg-fields">
					<span class="fw-mg-name" title="<?php echo esc_attr( $item_label ); ?>"><?php echo esc_html( $item_label ); ?></span>
					<textarea class="fw-mg-caption" rows="3" maxlength="<?php echo esc_attr( $caption_max ); ?>"
						placeholder="<?php echo esc_attr( $texts['caption_placeholder'] ); ?>"><?php echo esc_textarea( $item['caption'] ); ?></textarea>

					<?php if ( $has_poster ) : ?>
						<div class="fw-mg-poster">
							<button type="button" class="button button-small fw-mg-poster-set"><?php echo esc_html( $item['poster_id'] ? $texts['poster_change'] : $texts['poster_set'] ); ?></button>
							<a href="#" class="fw-mg-poster-remove"><?php echo esc_html( $texts['poster_remove'] ); ?></a>
							<?php if ( 'link' !== $item['type'] ) : ?>
								<span class="fw-mg-poster-missing"><?php echo esc_html( $texts['poster_missing'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<a href="#" class="fw-mg-remove dashicons dashicons-no-alt" title="<?php echo esc_attr( $texts['remove'] ); ?>"></a>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="fw-mg-actions">
		<button type="button" class="button fw-mg-add">
			<?php echo esc_html( empty( $items ) ? $texts['button_add'] : $texts['button_edit'] ); ?>
		</button>
		<a href="#" class="fw-mg-clear"><?php echo esc_html( $texts['button_clear'] ); ?></a>
		<span class="fw-mg-count"><?php echo esc_html( sprintf( $texts['count'], count( $items ) ) ); ?></span>
	</div>

	<?php if ( $allow_links ) : ?>
		<?php // no name attribute, it must not be submitted ?>
		<div class="fw-mg-link-row">
			<input type="url" class="fw-mg-link-input" placeholder="<?php echo esc_attr( $texts['link_placeholder'] ); ?>"/>
			<button type="button" class="button fw-mg-link-add"><?php echo esc_html( $texts['link_add'] ); ?></button>
		</div>
		<p class="fw-mg-link-error"></p>
	<?php endif; ?>
</div>
