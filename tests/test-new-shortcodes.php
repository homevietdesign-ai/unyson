<?php

class TestsUnysonNewShortcodes extends WP_Unyson_UnitTestCase {
	private function render( $tag, $atts ) {
		return fw_ext( 'shortcodes' )->get_shortcode( $tag )->render( $atts );
	}

	public function test_counter() {
		$html = $this->render( 'fw_counter', array( 'number' => '1500.5', 'suffix' => '<b>' ) );

		$this->assertStringContainsString( '1,500.5', $html );
		$this->assertStringContainsString( '&lt;b&gt;', $html );
		$this->assertSame( '', trim( $this->render( 'fw_counter', array( 'number' => 'abc' ) ) ) );
	}

	public function test_countdown_uses_the_site_timezone() {
		update_option( 'timezone_string', 'Asia/Ho_Chi_Minh' );

		$this->assertStringContainsString(
			'data-timestamp="' . gmmktime( 5, 0, 0, 1, 30, 2090 ) . '"',
			$this->render( 'fw_countdown', array( 'date' => '2090/01/30 12:00' ) )
		);
	}

	public function test_pricing_table() {
		$html = $this->render( 'fw_pricing_table', array( 'plans' => array(
			array( 'name' => 'A', 'features' => "one\n- two", 'button' => array( 'url' => 'javascript:alert(1)' ) ),
			array( 'name' => 'B', 'button' => array( 'url' => '/buy', 'text' => 'Buy' ) ),
		) ) );

		$this->assertSame( 1, substr_count( $html, 'fw-pricing-yes' ) );
		$this->assertSame( 1, substr_count( $html, 'fw-pricing-no' ) );
		$this->assertSame( 1, substr_count( $html, 'fw-pricing-button' ) );
		$this->assertStringNotContainsString( 'javascript', $html );
	}

	public function test_social_icons() {
		$html = $this->render( 'fw_social_icons', array( 'networks' => array(
			array( 'network' => 'email', 'url' => 'a@example.com' ),
			array( 'network' => 'phone', 'url' => '0901 234 567' ),
			array( 'network' => 'zalo', 'url' => '' ),
		) ) );

		$this->assertStringContainsString( 'mailto:a@example.com', $html );
		$this->assertStringContainsString( 'tel:0901234567', $html );
		$this->assertStringNotContainsString( 'zalo', $html );
	}

	public function test_posts_grid() {
		$term = self::factory()->category->create();

		self::factory()->post->create( array( 'post_title' => 'Visible post', 'post_category' => array( $term ) ) );
		self::factory()->post->create( array( 'post_title' => 'Other category' ) );
		self::factory()->post->create( array( 'post_title' => 'Draft post', 'post_status' => 'draft', 'post_category' => array( $term ) ) );
		self::factory()->post->create( array( 'post_title' => 'Protected post', 'post_password' => 'x', 'post_category' => array( $term ) ) );

		$html = $this->render( 'fw_posts_grid', array(
			'terms'    => array( $term ),
			'elements' => array( 'button' => true, 'title' => true, 'excerpt' => false ),
		) );

		$this->assertStringContainsString( 'Visible post</a>', $html );
		$this->assertStringNotContainsString( 'Other category', $html );
		$this->assertStringNotContainsString( 'Draft post', $html );
		$this->assertStringNotContainsString( 'Protected post', $html );
		$this->assertStringNotContainsString( 'fw-posts-excerpt', $html );
		$this->assertLessThan( strpos( $html, 'fw-posts-title' ), strpos( $html, 'fw-posts-more' ) );
		$this->assertSame( '', trim( $this->render( 'fw_posts_grid', array( 'post_type' => 'revision' ) ) ) );
	}

	public function test_images() {
		$id    = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$image = array( 'attachment_id' => $id, 'url' => '' );
		$atts  = array( 'images' => array( $image, array( 'attachment_id' => 999999, 'url' => '' ) ) );

		$this->assertSame( 1, substr_count( $this->render( 'fw_image_gallery', $atts ), '<img' ) );
		$this->assertSame( 1, substr_count( $this->render( 'fw_image_carousel', $atts ), '<img' ) );
	}

	public function test_media_gallery() {
		$id   = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$atts = array(
			'media'    => array(
				array( 'type' => 'image', 'attachment_id' => $id, 'caption' => '<i>A</i>' ),
				array( 'type' => 'image', 'attachment_id' => 999999 ),
				array( 'type' => 'link', 'attachment_id' => 0, 'url' => 'https://www.youtube.com/shorts/dQw4w9WgXcQ' ),
				array( 'type' => 'link', 'attachment_id' => 0, 'url' => 'https://example.com/video' ),
			),
			'per_page' => '2',
		);
		$html = $this->render( 'fw_media_gallery', $atts );

		$this->assertSame( 3, substr_count( $html, '<figure' ) );
		$this->assertSame( 1, substr_count( $html, ' hidden>' ) );
		$this->assertStringContainsString( '&lt;i&gt;A', $html );
		$this->assertStringContainsString( 'youtube-nocookie.com/embed/dQw4w9WgXcQ', $html );
		$this->assertStringContainsString( 'data-ratio="9/16"', $html );
		$this->assertStringContainsString( 'data-type="link"', $html );
		$this->assertStringContainsString( 'fw-media-more', $html );
		$this->assertSame( '', trim( $this->render( 'fw_media_gallery', array( 'media' => array() ) ) ) );
	}

	public function test_before_after() {
		$id    = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$image = array( 'attachment_id' => $id, 'url' => '' );

		$this->assertSame( 2, substr_count( $this->render( 'fw_before_after', array( 'before' => $image, 'after' => $image ) ), '<img' ) );
		$this->assertSame( '', trim( $this->render( 'fw_before_after', array( 'before' => $image ) ) ) );
	}

	public function test_faq() {
		$this->go_to( get_permalink( self::factory()->post->create() ) );

		$html = $this->render( 'fw_faq', array( 'items' => array(
			array( 'question' => 'One?', 'answer' => '<p>First </script> answer</p>' ),
			array( 'question' => '', 'answer' => 'skipped' ),
			array( 'question' => 'Two?', 'answer' => 'Second' ),
		) ) );
		$this->render( 'fw_faq', array( 'schema' => false, 'items' => array( array( 'question' => 'Three?', 'answer' => 'Third' ) ) ) );

		ob_start();
		fw_ext( 'shortcodes' )->get_shortcode( 'fw_faq' )->_action_print_schema();
		$schema = json_decode( wp_strip_all_tags( str_replace( array( '<script type="application/ld+json">', '</script>' ), '', ob_get_clean() ) ), true );

		$this->assertSame( 2, substr_count( $html, '<details' ) );
		$this->assertSame( 1, substr_count( $html, ' open>' ) );
		$this->assertSame( array( 'One?', 'Two?' ), wp_list_pluck( $schema['mainEntity'], 'name' ) );
	}

	public function test_process() {
		$steps = array_fill( 0, 5, array( 'title' => 'Step', 'text' => '<b>' ) );
		$html  = $this->render( 'fw_process', array( 'steps' => $steps, 'columns' => '3' ) );

		$this->assertSame( 5, substr_count( $html, '<li' ) );
		$this->assertSame( 1, substr_count( $html, 'fw-process-turn' ) );
		$this->assertSame( 2, substr_count( $html, 'fw-process-reverse' ) );
		$this->assertStringContainsString( '--fw-process-row:2;--fw-process-column:3', $html );
		$this->assertStringNotContainsString( '<b>', $html );
	}

	public function test_image_banner() {
		$html = $this->render( 'fw_image_banner', array(
			'title'  => "A\n<b>",
			'button' => array( 'url' => 'javascript:alert(1)', 'text' => 'Go' ),
		) );

		$this->assertStringContainsString( '&lt;b&gt;</h2>', $html );
		$this->assertStringNotContainsString( 'fw-banner-button', $html );
		$this->assertSame( '', trim( $this->render( 'fw_image_banner', array( 'title' => '' ) ) ) );
	}

	public function test_google_map() {
		$this->assertStringContainsString(
			'src="https://www.google.com/maps?q=21.02%2C%20105.85',
			$this->render( 'fw_google_map', array( 'address' => '21.02, 105.85' ) )
		);

		$html = $this->render( 'fw_google_map', array(
			'embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!2sA%20B" onload="alert(1)"></iframe>',
		) );

		$this->assertStringContainsString( 'src="https://www.google.com/maps/embed?pb=!1m18!2sA%20B"', $html );
		$this->assertStringNotContainsString( 'onload', $html );
		$this->assertSame( '', trim( $this->render( 'fw_google_map', array( 'embed' => '<iframe src="https://example.com/maps/embed?pb=1"></iframe>' ) ) ) );
	}

	public function test_space_anchor_and_html() {
		$this->assertStringContainsString( 'height:50px"', $this->render( 'fw_space', array( 'desktop' => '50', 'mobile' => '50' ) ) );
		$this->assertStringContainsString( 'height:clamp(20px,', $this->render( 'fw_space', array( 'desktop' => '80', 'mobile' => '20' ) ) );
		$this->assertStringContainsString( 'id="lien-he"', $this->render( 'fw_anchor', array( 'name' => '#Lien He' ) ) );
		$this->assertSame( '', trim( $this->render( 'fw_anchor', array( 'name' => '' ) ) ) );
		$this->assertStringContainsString( '<script>', $this->render( 'fw_html', array( 'html' => '<script>a</script>' ) ) );

		$author = self::factory()->user->create( array( 'role' => 'author' ) );

		$GLOBALS['post'] = get_post( self::factory()->post->create( array( 'post_author' => $author ) ) );
		$this->assertStringNotContainsString( '<script>', $this->render( 'fw_html', array( 'html' => '<script>a</script>' ) ) );
	}

	public function test_lists() {
		$this->assertStringContainsString(
			'width:100%',
			$this->render( 'fw_progress_bars', array( 'bars' => array( array( 'title' => 'A', 'percent' => 150 ) ) ) )
		);
		$this->assertStringContainsString(
			'href="/a"',
			$this->render( 'fw_icon_list', array( 'items' => array( array( 'text' => 'A', 'link' => array( 'url' => '/a' ) ) ) ) )
		);
	}
}
