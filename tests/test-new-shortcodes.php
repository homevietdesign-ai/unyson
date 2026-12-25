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
