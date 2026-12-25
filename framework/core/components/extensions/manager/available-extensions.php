<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Extensions offered for download.
 *
 * The plugin does not offer any: everything it supports is bundled in framework/extensions/.
 * A theme can still register its own extensions,
 * see _FW_Extensions_Manager::get_available_extensions()
 */
$extensions = array();
