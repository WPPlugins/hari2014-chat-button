<?php
/**
 * Uninstall: remove all plugin data from the database.
 *
 * @package hari2014-chat-button
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// The Pro edition uses the same settings. If it is still installed, the settings are kept for it.
if ( file_exists( WP_PLUGIN_DIR . '/hari2014-chat-button-pro/hari2014-chat-button-pro.php' ) ) {
	return;
}

if ( is_multisite() ) {
	$h2cb_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $h2cb_sites as $h2cb_site ) {
		switch_to_blog( $h2cb_site );
		delete_option( 'h2cb_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'h2cb_settings' );
}
