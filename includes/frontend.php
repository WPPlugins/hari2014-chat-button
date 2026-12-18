<?php
/**
 * Frontend: assets, configuration, shortcode.
 *
 * @package hari2014-chat-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Active agents.
 *
 * @return array
 */
function h2cb_active_agents() {
	$s   = h2cb_get_settings();
	$out = array();
	foreach ( (array) $s['agents'] as $i => $a ) {
		if ( ! empty( $a['active'] ) && ! empty( $a['phone'] ) ) {
			$a['idx'] = (int) $i;
			$out[]    = $a;
		}
	}
	return $out;
}

/**
 * Should the floating button be shown on this request?
 *
 * @return bool
 */
function h2cb_should_show() {
	$s = h2cb_get_settings();
	if ( empty( $s['enabled'] ) || is_admin() || is_feed() || is_embed() ) {
		return false;
	}
	if ( ! h2cb_active_agents() ) {
		return false;
	}
	if ( '' !== $s['exclude_ids'] && is_singular() ) {
		$ids = array_map( 'absint', explode( ',', $s['exclude_ids'] ) );
		if ( in_array( (int) get_queried_object_id(), $ids, true ) ) {
			return false;
		}
	}
	return (bool) apply_filters( 'h2cb_should_show', true );
}

/**
 * Register and enqueue frontend assets.
 */
function h2cb_enqueue() {
	$show_float = h2cb_should_show();
	$s          = h2cb_get_settings();

	wp_register_style( 'h2cb-frontend', H2CB_URL . 'assets/css/frontend.css', array(), H2CB_VERSION );
	wp_register_script( 'h2cb-qrcode', H2CB_URL . 'assets/js/qrcode.js', array(), H2CB_VERSION, true );
	wp_register_script( 'h2cb-frontend', H2CB_URL . 'assets/js/frontend.js', array( 'h2cb-qrcode' ), H2CB_VERSION, true );

	if ( ! h2cb_active_agents() || empty( $s['enabled'] ) ) {
		return;
	}

	wp_enqueue_style( 'h2cb-frontend' );
	$side = ( 'left' === $s['position'] ) ? 'left' : 'right';

	// Validate the colors again right where the CSS is built.
	$def        = h2cb_default_settings();
	$color      = sanitize_hex_color( $s['color'] );
	$text_color = sanitize_hex_color( $s['text_color'] );
	$color      = $color ? $color : $def['color'];
	$text_color = $text_color ? $text_color : $def['text_color'];

	$css = 'html body .h2cb-outer{--h2cb-c:' . $color . ';--h2cb-t:' . $text_color . ';--h2cb-s:' . (int) $s['size'] . 'px;--h2cb-off:' . (int) $s['offset_side'] . 'px;}'
		. 'html body .h2cb-outer.h2cb-float{bottom:' . (int) $s['offset_bottom'] . 'px !important;' . $side . ':' . (int) $s['offset_side'] . 'px !important;z-index:' . (int) $s['z_index'] . ' !important;}';
	wp_add_inline_style( 'h2cb-frontend', $css );

	$agents = array();
	foreach ( h2cb_active_agents() as $a ) {
		$agents[] = array(
			'idx'    => $a['idx'],
			'name'   => $a['name'],
			'role'   => $a['role'],
			'phone'  => $a['phone'],
			'avatar' => $a['avatar'],
		);
	}

	$tz      = wp_timezone_string();
	$privacy = $s['privacy_page'] ? get_permalink( (int) $s['privacy_page'] ) : get_privacy_policy_url();

	$cfg = array(
		'ajax'      => admin_url( 'admin-ajax.php' ),
		'float'     => $show_float ? 1 : 0,
		'side'      => $side,
		'iconType'  => $s['icon_type'],
		'iconUrl'   => $s['icon_url'],
		'label'     => $s['label'],
		'pulse'     => (int) $s['pulse'],
		'desktop'   => (int) $s['show_desktop'],
		'mobile'    => (int) $s['show_mobile'],
		'title'     => $s['header_title'],
		'subOn'     => $s['sub_online'],
		'subOff'    => $s['sub_offline'],
		'greeting'  => $s['greeting'],
		'btnText'   => $s['button_text'],
		'defMsg'    => $s['default_message'],
		'agents'    => $agents,
		'hoursOn'   => (int) $s['hours_enabled'],
		'hours'     => array_values( $s['hours'] ),
		'tz'        => $tz,
		'tzOffset'  => (int) round( (float) get_option( 'gmt_offset', 0 ) * 60 ),
		'offline'   => $s['offline_mode'],
		'qr'        => (int) $s['qr_enabled'],
		'pNotice'   => (int) $s['privacy_notice'],
		'pText'     => $s['privacy_text'],
		'pConsent'  => (int) $s['privacy_consent'],
		'pUrl'      => $privacy ? $privacy : '',
		'gTrigger'  => $s['greet_trigger'],
		'gDelay'    => (int) $s['greet_delay'],
		'gScroll'   => (int) $s['greet_scroll'],
		'gText'     => $s['greet_text'],
		'gMobile'   => (int) $s['greet_mobile'],
		'gOnce'     => (int) $s['greet_once'],
		'siteTitle' => wp_strip_all_tags( get_bloginfo( 'name' ) ),
	);

	wp_enqueue_script( 'h2cb-frontend' );
	wp_add_inline_script( 'h2cb-frontend', 'window.H2CB=' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'h2cb_enqueue' );

/**
 * Inline button markup (shortcode).
 *
 * @param string $text Button text.
 * @return string
 */
function h2cb_inline_button( $text ) {
	if ( ! h2cb_active_agents() || empty( h2cb_get_settings()['enabled'] ) ) {
		return '';
	}
	return '<span class="h2cb-outer h2cb-inline-outer"><span class="h2cb-wrap"><button type="button" class="h2cb-inline-btn" data-h2cb-open="1">'
		. '<span class="h2cb-inline-ico" aria-hidden="true"></span><span class="h2cb-inline-txt">' . esc_html( $text ) . '</span></button></span></span>';
}

/**
 * Shortcode [hari2014_chat_button text="…"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function h2cb_shortcode_button( $atts ) {
	$atts = shortcode_atts(
		array(
			'text' => 'Per WhatsApp fragen',
		),
		$atts,
		'hari2014_chat_button'
	);
	return h2cb_inline_button( sanitize_text_field( $atts['text'] ) );
}
add_shortcode( 'hari2014_chat_button', 'h2cb_shortcode_button' );

/**
 * Privacy policy suggestion text (Einstellungen → Datenschutz).
 */
function h2cb_privacy_content() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$txt = '<p>Auf dieser Website bieten wir einen Chat-Button für WhatsApp an. Beim Laden der Seite werden keine Daten an WhatsApp übertragen und keine Cookies gesetzt. Erst wenn du aktiv auf „Chat starten“ klickst bzw. den QR-Code scannst, wirst du zu WhatsApp (WhatsApp Ireland Ltd. / Meta Platforms) weitergeleitet. Dort gelten deren Datenschutzbestimmungen.</p>'
		. '<p>Das Plugin selbst speichert keine Daten über Besucher. Wird die Begrüßung „nur einmal pro Besuch“ gezeigt, merkt sich der Browser dies im aktuellen Tab (sessionStorage); der Eintrag wird beim Schließen des Tabs gelöscht.</p>';
	wp_add_privacy_policy_content( 'Hari2014 Chat Button', wp_kses_post( $txt ) );
}
add_action( 'admin_init', 'h2cb_privacy_content' );
