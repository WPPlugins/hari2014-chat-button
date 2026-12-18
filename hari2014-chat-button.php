<?php
/**
 * Plugin Name:       Hari2014 Chat Button
 * Plugin URI:        https://haruby.de/
 * Description:       Chat-Button für WhatsApp mit Popup, mehreren Ansprechpartnern, QR-Code am PC, Erreichbarkeitszeiten, smarter Begrüßung und Zwei-Klick-Datenschutz.
 * Version:           1.1.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            hari2014
 * Author URI:        https://profiles.wordpress.org/hari2014/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hari2014-chat-button
 *
 * WhatsApp is a trademark of WhatsApp LLC / Meta Platforms. This plugin is not affiliated with or endorsed by them.
 *
 * @package hari2014-chat-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The Pro edition uses the same settings and functions. If it is active, this plugin stays idle
 * and only shows a hint on the plugins screen. It never activates or deactivates another plugin.
 */
$h2cb_pro        = 'hari2014-chat-button-pro/hari2014-chat-button-pro.php';
$h2cb_pro_active = defined( 'H2CB_VERSION' ) || in_array( $h2cb_pro, (array) get_option( 'active_plugins', array() ), true );
if ( ! $h2cb_pro_active && is_multisite() ) {
	$h2cb_pro_active = array_key_exists( $h2cb_pro, (array) get_site_option( 'active_sitewide_plugins', array() ) );
}
if ( $h2cb_pro_active ) {
	$h2cb_hint = static function () {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'plugins', 'plugins-network' ), true ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p>' . esc_html( 'Hari2014 Chat Button: Die Pro-Version ist aktiv und übernimmt den Chat-Button. Die kostenlose Version pausiert solange. Du kannst sie deaktivieren oder stattdessen Pro deaktivieren, deine Einstellungen gelten für beide.' ) . '</p></div>';
	};
	add_action( 'admin_notices', $h2cb_hint );
	add_action( 'network_admin_notices', $h2cb_hint );
	return;
}

define( 'H2CB_VERSION', '1.1.2' );
define( 'H2CB_FILE', __FILE__ );
define( 'H2CB_DIR', plugin_dir_path( __FILE__ ) );
define( 'H2CB_URL', plugin_dir_url( __FILE__ ) );

require_once H2CB_DIR . 'includes/settings.php';
require_once H2CB_DIR . 'includes/frontend.php';

if ( is_admin() ) {
	require_once H2CB_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'h2cb_activate' );
