<?php
/**
 * Settings: defaults, getter and sanitizing.
 *
 * @package hari2014-chat-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings.
 *
 * @return array
 */
function h2cb_default_settings() {
	$days = array();
	for ( $d = 0; $d < 7; $d++ ) {
		// 0 = Sonntag … 6 = Samstag (wie JavaScript getDay()).
		$days[ $d ] = array(
			'on'   => ( $d >= 1 && $d <= 5 ) ? 1 : 0,
			'from' => '08:00',
			'to'   => '18:00',
		);
	}

	return array(
		'enabled'          => 1,
		// Button.
		'position'         => 'right',
		'offset_bottom'    => 20,
		'offset_side'      => 20,
		'color'            => '#25d366',
		'text_color'       => '#ffffff',
		'size'             => 60,
		'icon_type'        => 'bubble',
		'icon_url'         => '',
		'label'            => '',
		'pulse'            => 1,
		'z_index'          => 99990,
		'show_desktop'     => 1,
		'show_mobile'      => 1,
		'exclude_ids'      => '',
		// Popup.
		'header_title'     => 'Schreib uns auf WhatsApp',
		'sub_online'       => 'Wir antworten meist innerhalb weniger Minuten',
		'sub_offline'      => 'Gerade nicht erreichbar',
		'greeting'         => "Hallo 👋\nWie können wir dir helfen?",
		'button_text'      => 'Chat starten',
		'default_message'  => 'Hallo, ich habe eine Frage zur Seite {title} ({url}).',
		'agents'           => array(),
		// Zeiten.
		'hours_enabled'    => 0,
		'hours'            => $days,
		'offline_mode'     => 'chat',
		// QR.
		'qr_enabled'       => 1,
		// Datenschutz.
		'privacy_notice'   => 1,
		'privacy_text'     => 'Beim Start des Chats wirst du zu WhatsApp (Meta Platforms) weitergeleitet. Dabei gelten deren Datenschutzbestimmungen.',
		'privacy_consent'  => 0,
		'privacy_page'     => (int) get_option( 'wp_page_for_privacy_policy', 0 ),
		// Smarte Begrüßung.
		'greet_trigger'    => 'delay',
		'greet_delay'      => 8,
		'greet_scroll'     => 40,
		'greet_text'       => 'Fragen? Schreib uns einfach auf WhatsApp 😊',
		'greet_mobile'     => 1,
		'greet_once'       => 1,
	);
}

/**
 * Get merged settings.
 *
 * @return array
 */
function h2cb_get_settings() {
	global $h2cb_settings_cache;
	if ( is_array( $h2cb_settings_cache ) ) {
		return $h2cb_settings_cache;
	}
	$saved = get_option( 'h2cb_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$h2cb_settings_cache = array_merge( h2cb_default_settings(), $saved );
	return $h2cb_settings_cache;
}

/**
 * Forget the cached settings after they were saved (same request).
 */
function h2cb_reset_settings_cache() {
	global $h2cb_settings_cache;
	$h2cb_settings_cache = null;
}
add_action( 'add_option_h2cb_settings', 'h2cb_reset_settings_cache' );
add_action( 'update_option_h2cb_settings', 'h2cb_reset_settings_cache' );

/**
 * Normalise a phone number to the wa.me format (digits only, international).
 *
 * @param string $phone Raw number.
 * @return string Digits or empty string when invalid.
 */
function h2cb_clean_phone( $phone ) {
	$phone = trim( (string) $phone );
	$phone = preg_replace( '/[^\d+]/', '', $phone );
	if ( 0 === strpos( $phone, '+' ) ) {
		$phone = substr( $phone, 1 );
	} elseif ( 0 === strpos( $phone, '00' ) ) {
		$phone = substr( $phone, 2 );
	} elseif ( 0 === strpos( $phone, '0' ) ) {
		// Deutsche Nummer ohne Ländervorwahl → 49 ergänzen.
		$phone = '49' . substr( $phone, 1 );
	}
	$phone = preg_replace( '/\D/', '', $phone );
	$len   = strlen( $phone );
	return ( $len >= 8 && $len <= 15 ) ? $phone : '';
}

/**
 * Time value HH:MM.
 *
 * @param string $t Value.
 * @param string $fallback Fallback.
 * @return string
 */
function h2cb_clean_time( $t, $fallback ) {
	$t = (string) $t;
	return preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t ) ? $t : $fallback;
}

/**
 * Sanitize callback for the settings option.
 *
 * @param mixed $in Raw input.
 * @return array
 */
function h2cb_sanitize_settings( $in ) {
	$def = h2cb_default_settings();
	$in  = is_array( $in ) ? $in : array();
	// Only opening hours and team members may be lists, everything else must be a single value.
	foreach ( $in as $k => $v ) {
		if ( ! is_scalar( $v ) && ! in_array( $k, array( 'hours', 'agents' ), true ) ) {
			unset( $in[ $k ] );
		}
	}
	// Keep values that only the Pro edition knows.
	$out = get_option( 'h2cb_settings', array() );
	$out = is_array( $out ) ? array_diff_key( $out, $def ) : array();

	$bools = array( 'enabled', 'pulse', 'show_desktop', 'show_mobile', 'hours_enabled', 'qr_enabled', 'privacy_notice', 'privacy_consent', 'greet_mobile', 'greet_once' );
	foreach ( $bools as $k ) {
		$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
	}

	$ints = array(
		'offset_bottom'   => array( 0, 300 ),
		'offset_side'     => array( 0, 300 ),
		'size'            => array( 40, 90 ),
		'z_index'         => array( 1, 2147483000 ),
		'privacy_page'    => array( 0, PHP_INT_MAX ),
		'greet_delay'     => array( 0, 600 ),
		'greet_scroll'    => array( 1, 100 ),
	);
	foreach ( $ints as $k => $range ) {
		$v         = isset( $in[ $k ] ) ? (int) $in[ $k ] : $def[ $k ];
		$out[ $k ] = max( $range[0], min( $range[1], $v ) );
	}

	$colors = array( 'color', 'text_color' );
	foreach ( $colors as $k ) {
		$c         = isset( $in[ $k ] ) ? sanitize_hex_color( wp_unslash( $in[ $k ] ) ) : '';
		$out[ $k ] = $c ? $c : $def[ $k ];
	}

	$texts = array( 'label', 'header_title', 'sub_online', 'sub_offline', 'button_text', 'greet_text' );
	foreach ( $texts as $k ) {
		$out[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( wp_unslash( $in[ $k ] ) ) : $def[ $k ];
	}

	$areas = array( 'greeting', 'default_message', 'privacy_text' );
	foreach ( $areas as $k ) {
		$out[ $k ] = isset( $in[ $k ] ) ? sanitize_textarea_field( wp_unslash( $in[ $k ] ) ) : $def[ $k ];
	}

	$out['position']      = ( isset( $in['position'] ) && 'left' === $in['position'] ) ? 'left' : 'right';
	$out['icon_type']     = ( isset( $in['icon_type'] ) && 'custom' === $in['icon_type'] ) ? 'custom' : 'bubble';
	$out['icon_url']      = isset( $in['icon_url'] ) ? esc_url_raw( wp_unslash( $in['icon_url'] ) ) : '';
	$out['offline_mode']  = ( isset( $in['offline_mode'] ) && 'hide' === $in['offline_mode'] ) ? 'hide' : 'chat';
	$out['greet_trigger'] = ( isset( $in['greet_trigger'] ) && in_array( $in['greet_trigger'], array( 'none', 'delay', 'scroll', 'exit' ), true ) ) ? $in['greet_trigger'] : 'delay';

	$ids                = isset( $in['exclude_ids'] ) ? sanitize_text_field( wp_unslash( $in['exclude_ids'] ) ) : '';
	$ids                = array_filter( array_map( 'absint', explode( ',', $ids ) ) );
	$out['exclude_ids'] = implode( ',', array_unique( $ids ) );

	// Öffnungszeiten.
	$out['hours'] = array();
	for ( $d = 0; $d < 7; $d++ ) {
		$row                = ( isset( $in['hours'][ $d ] ) && is_array( $in['hours'][ $d ] ) ) ? array_filter( $in['hours'][ $d ], 'is_scalar' ) : array();
		$out['hours'][ $d ] = array(
			'on'   => empty( $row['on'] ) ? 0 : 1,
			'from' => h2cb_clean_time( isset( $row['from'] ) ? $row['from'] : '', $def['hours'][ $d ]['from'] ),
			'to'   => h2cb_clean_time( isset( $row['to'] ) ? $row['to'] : '', $def['hours'][ $d ]['to'] ),
		);
	}

	// Ansprechpartner (max. 20).
	$out['agents'] = array();
	if ( isset( $in['agents'] ) && is_array( $in['agents'] ) ) {
		foreach ( array_slice( array_values( $in['agents'] ), 0, 20 ) as $a ) {
			if ( ! is_array( $a ) ) {
				continue;
			}
			$a     = array_filter( $a, 'is_scalar' );
			$phone = h2cb_clean_phone( isset( $a['phone'] ) ? wp_unslash( $a['phone'] ) : '' );
			if ( '' === $phone ) {
				continue;
			}
			$out['agents'][] = array(
				'name'   => isset( $a['name'] ) ? sanitize_text_field( wp_unslash( $a['name'] ) ) : '',
				'role'   => isset( $a['role'] ) ? sanitize_text_field( wp_unslash( $a['role'] ) ) : '',
				'phone'  => $phone,
				'avatar' => isset( $a['avatar'] ) ? esc_url_raw( wp_unslash( $a['avatar'] ) ) : '',
				'active' => empty( $a['active'] ) ? 0 : 1,
			);
		}
	}

	h2cb_clear_caches();
	return $out;
}

/**
 * Clear common page caches after saving.
 */
function h2cb_clear_caches() {
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache hook.
	}
	if ( isset( $GLOBALS['wp_fastest_cache'] ) && method_exists( $GLOBALS['wp_fastest_cache'], 'deleteCache' ) ) {
		$GLOBALS['wp_fastest_cache']->deleteCache( true );
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
	if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
		autoptimizeCache::clearall();
	}
	wp_cache_flush();
}

/**
 * Register setting.
 */
function h2cb_register_setting() {
	register_setting(
		'h2cb_group',
		'h2cb_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'h2cb_sanitize_settings',
			'default'           => h2cb_default_settings(),
		)
	);
}
add_action( 'init', 'h2cb_register_setting' );

/**
 * Activation: default settings.
 */
function h2cb_activate() {
	if ( false === get_option( 'h2cb_settings', false ) ) {
		add_option( 'h2cb_settings', h2cb_default_settings(), '', false );
	}
}
