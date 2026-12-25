<?php

if (! defined('FW')) { die('Forbidden'); }

class FW_Icon_V2_Favorites_Manager
{
	private $key = 'fw-icon-v2-favorites';

	public function attach_ajax_actions()
	{
		add_action(
			'wp_ajax_fw_icon_v2_update_favorites',
			array($this, 'set_favorites_action')
		);

		add_action(
			'wp_ajax_fw_icon_v2_get_favorites',
			array($this, 'get_favorites_action')
		);

		add_action(
			'wp_ajax_fw_icon_v2_get_icons',
			array($this, 'get_icon_packs')
		);
	}

	public function get_icon_packs() {
		if ( ! fw_current_user_can_use_options() ) {
			wp_send_json_error( null, 403 );
		}

		wp_send_json_success(
			fw()->backend->option_type('icon-v2')->packs_loader->get_packs(true)
		);
	}

	public function set_favorites_action()
	{
		if ( ! fw_current_user_can_use_options() ) {
			wp_send_json_error( null, 403 );
		}

		if ( ! check_ajax_referer( 'fw_icon_v2_favorites', 'nonce', false ) ) {
			wp_send_json_error( null, 403 );
		}

		$favorites = json_decode( (string) FW_Request::POST( 'favorites' ), true );

		if ( ! is_array( $favorites ) ) {
			wp_send_json_error( null, 400 );
		}

		// css classes or attachments ids
		$favorites = array_values( array_map( 'sanitize_text_field', array_filter( $favorites, 'is_scalar' ) ) );

		$this->set_favorites($favorites);

		$this->get_favorites_action();
	}

	public function get_favorites_action()
	{
		if ( ! fw_current_user_can_use_options() ) {
			wp_send_json_error( null, 403 );
		}

		wp_send_json(
			$this->get_favorites()
		);
	}

	public function get_favorites()
	{
		return FW_WP_Option::get(
			$this->key,
			null,
			array()
		);
	}

	public function set_favorites($favorites)
	{
		FW_WP_Option::set(
			$this->key,
			null,
			$favorites
		);
	}
}
