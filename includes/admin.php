<?php
/**
 * Admin: menu and settings.
 *
 * @package hari2014-chat-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin menu.
 */
function h2cb_admin_menu() {
	add_menu_page( 'Chat-Button', 'Chat-Button', 'manage_options', 'h2cb-settings', 'h2cb_page_settings', 'dashicons-format-chat', 58 );
}
add_action( 'admin_menu', 'h2cb_admin_menu' );

/**
 * Settings link on the plugins page.
 *
 * @param array $links Links.
 * @return array
 */
function h2cb_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=h2cb-settings' ) ) . '">Einstellungen</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( H2CB_FILE ), 'h2cb_action_links' );

/**
 * Admin assets (only on our pages).
 *
 * @param string $hook Hook.
 */
function h2cb_admin_assets( $hook ) {
	if ( 'toplevel_page_h2cb-settings' !== $hook ) {
		return;
	}
	wp_register_style( 'h2cb-admin', false, array(), H2CB_VERSION );
	wp_enqueue_style( 'h2cb-admin' );
	wp_add_inline_style( 'h2cb-admin', h2cb_admin_css() );
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_script( 'h2cb-admin', H2CB_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), H2CB_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'h2cb_admin_assets' );

/**
 * Admin CSS.
 *
 * @return string
 */
function h2cb_admin_css() {
	return '
html body .h2cb-admin .h2cb-a-wrap{max-width:1180px !important;}
html body .h2cb-admin .h2cb-a-head{display:flex;align-items:center;gap:14px;margin:18px 0 16px;}
html body .h2cb-admin .h2cb-a-logo{width:44px;height:44px;border-radius:12px;background:#25d366 !important;background-color:#25d366 !important;color:#fff !important;-webkit-text-fill-color:#fff !important;display:inline-flex;align-items:center;justify-content:center;font-size:24px;}
html body .h2cb-admin .h2cb-a-head h1{margin:0 !important;padding:0 !important;font-size:23px !important;}
html body .h2cb-admin .h2cb-a-head p{margin:2px 0 0 !important;color:#646970 !important;-webkit-text-fill-color:#646970 !important;}
html body .h2cb-admin .h2cb-tabs{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 0 !important;padding:0 !important;border-bottom:2px solid #dcdcde !important;}
html body .h2cb-admin .h2cb-tabs .h2cb-tab{appearance:none !important;-webkit-appearance:none !important;margin:0 0 -2px !important;padding:10px 16px !important;border:2px solid #dcdcde !important;border-bottom-color:transparent !important;border-radius:8px 8px 0 0 !important;background:#f6f7f7 !important;background-color:#f6f7f7 !important;color:#1d2327 !important;-webkit-text-fill-color:#1d2327 !important;font-weight:600 !important;cursor:pointer !important;font-size:13.5px !important;}
html body .h2cb-admin .h2cb-tabs .h2cb-tab.is-active{background:#25d366 !important;background-color:#25d366 !important;border-color:#25d366 !important;color:#fff !important;-webkit-text-fill-color:#fff !important;}
html body .h2cb-admin .h2cb-panel{background:#fff !important;background-color:#fff !important;border:1px solid #dcdcde !important;border-top:0 !important;padding:8px 22px 20px !important;border-radius:0 0 10px 10px !important;}
html body .h2cb-admin .h2cb-panel h2{font-size:16px !important;margin:18px 0 6px !important;}
html body .h2cb-admin .h2cb-help{color:#646970 !important;-webkit-text-fill-color:#646970 !important;margin:0 0 10px !important;}
html body .h2cb-admin .h2cb-admin-table{width:100% !important;border-collapse:collapse !important;background:#fff !important;background-color:#fff !important;margin:8px 0 !important;}
html body .h2cb-admin .h2cb-admin-table th,html body .h2cb-admin .h2cb-admin-table td{border:1px solid #e2e4e7 !important;padding:8px 9px !important;background:#fff !important;background-color:#fff !important;color:#1d2327 !important;-webkit-text-fill-color:#1d2327 !important;vertical-align:top !important;text-align:left !important;}
html body .h2cb-admin .h2cb-admin-table th{background:#f6f7f7 !important;background-color:#f6f7f7 !important;font-weight:600 !important;}
html body .h2cb-admin .h2cb-admin-table input[type=text],html body .h2cb-admin .h2cb-admin-table input[type=url],html body .h2cb-admin .h2cb-admin-table textarea,html body .h2cb-admin .h2cb-admin-table select{width:100% !important;max-width:100% !important;}
html body .h2cb-admin .h2cb-admin-table tr.is-flagged td{background:#fff4e5 !important;background-color:#fff4e5 !important;}
html body .h2cb-admin .h2cb-admin-table tr.is-done td{opacity:.65;}
html body .h2cb-admin .h2cb-ava-prev{width:36px;height:36px;border-radius:50%;object-fit:cover;vertical-align:middle;margin-right:6px;background:#eee;}
html body .h2cb-admin .h2cb-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin:0 0 18px;}
html body .h2cb-admin .h2cb-card{background:#fff !important;background-color:#fff !important;border:1px solid #dcdcde !important;border-radius:12px !important;padding:14px 16px !important;}
html body .h2cb-admin .h2cb-card b{display:block;font-size:26px;line-height:1.2;color:#1d2327 !important;-webkit-text-fill-color:#1d2327 !important;}
html body .h2cb-admin .h2cb-card span{color:#646970 !important;-webkit-text-fill-color:#646970 !important;}
html body .h2cb-admin .h2cb-box{background:#fff !important;background-color:#fff !important;border:1px solid #dcdcde !important;border-radius:12px !important;padding:12px 18px 16px !important;margin:0 0 16px !important;}
html body .h2cb-admin .h2cb-grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
html body .h2cb-admin .h2cb-bars{display:flex;align-items:flex-end;gap:3px;height:150px;padding:6px 0;border-bottom:1px solid #dcdcde;}
html body .h2cb-admin .h2cb-bar{flex:1 1 0;background:#25d366 !important;background-color:#25d366 !important;border-radius:3px 3px 0 0;min-height:2px;position:relative;}
html body .h2cb-admin .h2cb-hbar{height:8px;border-radius:4px;background:#25d366 !important;background-color:#25d366 !important;margin-top:3px;}
html body .h2cb-admin .h2cb-range a{margin-right:6px;}
html body .h2cb-admin .h2cb-range a.is-active{background:#25d366 !important;background-color:#25d366 !important;color:#fff !important;-webkit-text-fill-color:#fff !important;border-color:#25d366 !important;}
html body .h2cb-admin .h2cb-hours-row td{vertical-align:middle !important;}
html body .h2cb-admin .h2cb-sticky{position:sticky;bottom:0;background:#f0f0f1 !important;background-color:#f0f0f1 !important;padding:10px 0 !important;margin-top:10px;}
@media (max-width:768px){
html body .h2cb-admin .h2cb-grid2{grid-template-columns:1fr;}
html body .h2cb-admin .h2cb-admin-table,html body .h2cb-admin .h2cb-admin-table tbody,html body .h2cb-admin .h2cb-admin-table tr,html body .h2cb-admin .h2cb-admin-table td{display:block !important;width:100% !important;}
html body .h2cb-admin .h2cb-admin-table thead{position:absolute !important;left:-9999px !important;}
html body .h2cb-admin .h2cb-admin-table tr{border:1px solid #dcdcde !important;border-radius:10px !important;margin:0 0 12px !important;overflow:hidden;}
html body .h2cb-admin .h2cb-admin-table td{border:0 !important;border-bottom:1px solid #f0f0f1 !important;}
html body .h2cb-admin .h2cb-admin-table td[data-l]::before{content:attr(data-l);display:block;font-weight:600;font-size:12px;color:#646970;margin-bottom:3px;}
}';
}

/**
 * Page header.
 *
 * @param string $title Title.
 * @param string $sub   Subtitle.
 */
function h2cb_page_head( $title, $sub ) {
	echo '<div class="h2cb-a-head"><span class="h2cb-a-logo dashicons dashicons-format-chat"></span><div><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $sub ) . '</p></div></div>';
}

/* ======================================================================
 * Einstellungen
 * ==================================================================== */

/**
 * Field helpers.
 *
 * @param string $key Key.
 * @return string
 */
function h2cb_n( $key ) {
	return 'h2cb_settings[' . $key . ']';
}

/**
 * Checkbox row.
 *
 * @param array  $s     Settings.
 * @param string $key   Key.
 * @param string $label Label.
 * @param string $help  Help.
 */
function h2cb_row_check( $s, $key, $label, $help = '' ) {
	echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td><label><input type="checkbox" name="' . esc_attr( h2cb_n( $key ) ) . '" value="1" ' . checked( ! empty( $s[ $key ] ), true, false ) . '> aktiv</label>';
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Text row.
 *
 * @param array  $s     Settings.
 * @param string $key   Key.
 * @param string $label Label.
 * @param string $help  Help.
 * @param string $type  Input type.
 */
function h2cb_row_text( $s, $key, $label, $help = '', $type = 'text' ) {
	$cls = ( 'number' === $type ) ? 'small-text' : 'regular-text';
	echo '<tr><th scope="row"><label for="h2cb-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><input id="h2cb-' . esc_attr( $key ) . '" class="' . esc_attr( $cls ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( h2cb_n( $key ) ) . '" value="' . esc_attr( $s[ $key ] ) . '">';
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Textarea row.
 *
 * @param array  $s     Settings.
 * @param string $key   Key.
 * @param string $label Label.
 * @param string $help  Help.
 */
function h2cb_row_area( $s, $key, $label, $help = '' ) {
	echo '<tr><th scope="row"><label for="h2cb-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><textarea id="h2cb-' . esc_attr( $key ) . '" class="large-text" rows="3" name="' . esc_attr( h2cb_n( $key ) ) . '">' . esc_textarea( $s[ $key ] ) . '</textarea>';
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Select row.
 *
 * @param array  $s       Settings.
 * @param string $key     Key.
 * @param string $label   Label.
 * @param array  $options Options.
 * @param string $help    Help.
 */
function h2cb_row_select( $s, $key, $label, $options, $help = '' ) {
	echo '<tr><th scope="row"><label for="h2cb-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><select id="h2cb-' . esc_attr( $key ) . '" name="' . esc_attr( h2cb_n( $key ) ) . '">';
	foreach ( $options as $v => $l ) {
		echo '<option value="' . esc_attr( $v ) . '" ' . selected( (string) $s[ $key ], (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select>';
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Print one agent row.
 *
 * @param string $i Index.
 * @param array  $a Agent.
 */
function h2cb_agent_row( $i, $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'name'   => '',
			'role'   => '',
			'phone'  => '',
			'avatar' => '',
			'active' => 1,
		)
	);
	$n = 'h2cb_settings[agents][' . $i . ']';
	?>
	<tr class="h2cb-rep-row">
		<td data-l="Name"><input type="text" name="<?php echo esc_attr( $n . '[name]' ); ?>" value="<?php echo esc_attr( $a['name'] ); ?>" placeholder="z. B. Hari"></td>
		<td data-l="Rolle"><input type="text" name="<?php echo esc_attr( $n . '[role]' ); ?>" value="<?php echo esc_attr( $a['role'] ); ?>" placeholder="z. B. Support"></td>
		<td data-l="WhatsApp-Nummer"><input type="text" name="<?php echo esc_attr( $n . '[phone]' ); ?>" value="<?php echo esc_attr( $a['phone'] ? '+' . $a['phone'] : '' ); ?>" placeholder="+49 170 1234567"></td>
		<td data-l="Bild"><?php if ( $a['avatar'] ) : ?><img class="h2cb-ava-prev" src="<?php echo esc_url( $a['avatar'] ); ?>" alt=""><?php else : ?><img class="h2cb-ava-prev" alt="" style="display:none"><?php endif; ?><input type="hidden" class="h2cb-media-url" name="<?php echo esc_attr( $n . '[avatar]' ); ?>" value="<?php echo esc_attr( $a['avatar'] ); ?>"> <button type="button" class="button h2cb-media">Bild wählen</button> <button type="button" class="button-link h2cb-media-clear">entfernen</button></td>
		<td data-l="Aktiv"><label><input type="checkbox" name="<?php echo esc_attr( $n . '[active]' ); ?>" value="1" <?php checked( ! empty( $a['active'] ) ); ?>> aktiv</label></td>
		<td data-l="Löschen"><button type="button" class="button button-link-delete h2cb-rep-del">Löschen</button></td>
	</tr>
	<?php
}

/**
 * Settings page.
 */
function h2cb_page_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s    = h2cb_get_settings();
	$tabs = array(
		'general' => 'Button',
		'agents'  => 'Ansprechpartner',
		'popup'   => 'Popup & Texte',
		'hours'   => 'Zeiten',
		'greet'   => 'Smarte Begrüßung',
		'privacy' => 'Datenschutz',
		'pro'     => 'Pro',
	);
	echo '<div class="wrap h2cb-admin"><div class="h2cb-a-wrap">';
	h2cb_page_head( 'Chat-Button – Einstellungen', 'Dein eigener Chat-Button für WhatsApp' );
	settings_errors();

	if ( ! h2cb_active_agents() ) {
		echo '<div class="notice notice-warning inline"><p><strong>Noch kein aktiver Ansprechpartner:</strong> Lege im Tab „Ansprechpartner“ mindestens eine WhatsApp-Nummer an – erst dann erscheint der Button.</p></div>';
	}

	echo '<form method="post" action="options.php" id="h2cb-form">';
	settings_fields( 'h2cb_group' );

	echo '<div class="h2cb-tabs" role="tablist">';
	$first = true;
	foreach ( $tabs as $k => $l ) {
		echo '<button type="button" class="h2cb-tab' . ( $first ? ' is-active' : '' ) . '" data-tab="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</button>';
		$first = false;
	}
	echo '</div>';

	/* --- Button --- */
	echo '<div class="h2cb-panel" data-panel="general">';
	echo '<table class="form-table" role="presentation">';
	h2cb_row_check( $s, 'enabled', 'Chat-Button anzeigen' );
	h2cb_row_select(
		$s,
		'position',
		'Position',
		array(
			'right' => 'Unten rechts',
			'left'  => 'Unten links',
		)
	);
	h2cb_row_text( $s, 'offset_bottom', 'Abstand unten (px)', '', 'number' );
	h2cb_row_text( $s, 'offset_side', 'Abstand seitlich (px)', '', 'number' );
	h2cb_row_text( $s, 'size', 'Größe (px)', '40–90 px', 'number' );
	echo '<tr><th scope="row">Farben</th><td><input type="text" class="h2cb-color" name="' . esc_attr( h2cb_n( 'color' ) ) . '" value="' . esc_attr( $s['color'] ) . '" data-default-color="#25d366"> <span class="description">Hauptfarbe</span><br><input type="text" class="h2cb-color" name="' . esc_attr( h2cb_n( 'text_color' ) ) . '" value="' . esc_attr( $s['text_color'] ) . '" data-default-color="#ffffff"> <span class="description">Symbol- und Textfarbe</span></td></tr>';
	echo '<tr><th scope="row">Symbol</th><td><label><input type="radio" name="' . esc_attr( h2cb_n( 'icon_type' ) ) . '" value="bubble" ' . checked( $s['icon_type'], 'bubble', false ) . '> Chat-Sprechblase (eingebaut)</label><br><label><input type="radio" name="' . esc_attr( h2cb_n( 'icon_type' ) ) . '" value="custom" ' . checked( $s['icon_type'], 'custom', false ) . '> Eigenes Bild:</label> <span class="h2cb-media-wrap"><img class="h2cb-ava-prev" src="' . esc_url( $s['icon_url'] ) . '" alt=""' . ( $s['icon_url'] ? '' : ' style="display:none"' ) . '><input type="hidden" class="h2cb-media-url" name="' . esc_attr( h2cb_n( 'icon_url' ) ) . '" value="' . esc_attr( $s['icon_url'] ) . '"> <button type="button" class="button h2cb-media">Bild wählen</button> <button type="button" class="button-link h2cb-media-clear">entfernen</button></span><p class="description">Am besten ein quadratisches PNG oder SVG mit transparentem Hintergrund.</p></td></tr>';
	h2cb_row_text( $s, 'label', 'Text neben dem Button', 'Optional, z. B. „Fragen? Schreib uns!“ – leer lassen für nur das Symbol.' );
	h2cb_row_check( $s, 'pulse', 'Puls-Animation', 'Dezenter Ring um den Button, bis der Besucher ihn öffnet.' );
	h2cb_row_check( $s, 'show_desktop', 'Am PC anzeigen' );
	h2cb_row_check( $s, 'show_mobile', 'Am Handy anzeigen' );
	h2cb_row_text( $s, 'exclude_ids', 'Auf diesen Seiten ausblenden', 'Seiten-/Beitrags-IDs, mit Komma getrennt, z. B. 12,45' );
	h2cb_row_text( $s, 'z_index', 'Ebene (z-index)', 'Nur ändern, wenn der Button von etwas verdeckt wird.', 'number' );
	echo '</table></div>';

	/* --- Ansprechpartner --- */
	echo '<div class="h2cb-panel" data-panel="agents" style="display:none">';
	echo '<h2>Ansprechpartner</h2><p class="h2cb-help">Mit einem Ansprechpartner startet der Chat direkt. Mit mehreren wählt der Besucher, mit wem er schreiben möchte. Nummer mit Ländervorwahl eingeben (z. B. +49 …). Eine 0 am Anfang wird automatisch zu +49.</p>';
	echo '<table class="h2cb-admin-table" data-rep="agents"><thead><tr><th>Name</th><th>Rolle</th><th>WhatsApp-Nummer</th><th>Bild</th><th>Aktiv</th><th></th></tr></thead><tbody>';
	foreach ( (array) $s['agents'] as $i => $a ) {
		h2cb_agent_row( (string) $i, $a );
	}
	echo '</tbody></table>';
	echo '<template id="h2cb-tpl-agents">';
	h2cb_agent_row( '__i__', array() );
	echo '</template>';
	echo '<p><button type="button" class="button button-secondary h2cb-rep-add" data-rep="agents">+ Ansprechpartner hinzufügen</button></p>';
	echo '</div>';

	/* --- Popup --- */
	echo '<div class="h2cb-panel" data-panel="popup" style="display:none"><table class="form-table" role="presentation">';
	h2cb_row_text( $s, 'header_title', 'Überschrift' );
	h2cb_row_text( $s, 'sub_online', 'Untertitel (erreichbar)' );
	h2cb_row_text( $s, 'sub_offline', 'Untertitel (nicht erreichbar)' );
	h2cb_row_area( $s, 'greeting', 'Begrüßungsnachricht im Popup' );
	h2cb_row_text( $s, 'button_text', 'Text des Start-Buttons' );
	h2cb_row_area( $s, 'default_message', 'Vorausgefüllte Nachricht (Standard)', 'Platzhalter: {title} = Seitentitel, {url} = Seitenadresse, {site} = Name der Website' );
	h2cb_row_check( $s, 'qr_enabled', 'QR-Code am PC', 'Am Computer erscheint ein QR-Code. Besucher scannen ihn mit dem Handy und landen direkt im Chat. Wird im Browser erzeugt – kein externer Dienst.' );
	echo '</table></div>';

	/* --- Zeiten --- */
	$days = array( 1 => 'Montag', 2 => 'Dienstag', 3 => 'Mittwoch', 4 => 'Donnerstag', 5 => 'Freitag', 6 => 'Samstag', 0 => 'Sonntag' );
	echo '<div class="h2cb-panel" data-panel="hours" style="display:none"><table class="form-table" role="presentation">';
	h2cb_row_check( $s, 'hours_enabled', 'Erreichbarkeitszeiten nutzen', 'Zeitzone der Website: ' . wp_timezone_string() . ' (Einstellungen → Allgemein). Wird im Browser berechnet und funktioniert auch mit Seiten-Cache.' );
	echo '<tr><th scope="row">Zeiten</th><td><table class="h2cb-admin-table" style="max-width:520px"><tbody>';
	foreach ( $days as $d => $l ) {
		$h = $s['hours'][ $d ];
		echo '<tr class="h2cb-hours-row"><td data-l="Tag"><label><input type="checkbox" name="' . esc_attr( 'h2cb_settings[hours][' . $d . '][on]' ) . '" value="1" ' . checked( ! empty( $h['on'] ), true, false ) . '> ' . esc_html( $l ) . '</label></td>'
			. '<td data-l="Von"><input type="time" name="' . esc_attr( 'h2cb_settings[hours][' . $d . '][from]' ) . '" value="' . esc_attr( $h['from'] ) . '"></td>'
			. '<td data-l="Bis"><input type="time" name="' . esc_attr( 'h2cb_settings[hours][' . $d . '][to]' ) . '" value="' . esc_attr( $h['to'] ) . '"></td></tr>';
	}
	echo '</tbody></table><p class="description">„Bis“ kleiner als „Von“ = über Mitternacht (z. B. 18:00–02:00).</p></td></tr>';
	h2cb_row_select(
		$s,
		'offline_mode',
		'Außerhalb der Zeiten',
		array(
			'chat' => 'Chat trotzdem erlauben (Hinweis „Gerade nicht erreichbar“)',
			'hide' => 'Button ausblenden',
		)
	);
	echo '</table></div>';

	/* --- Begrüßung --- */
	echo '<div class="h2cb-panel" data-panel="greet" style="display:none"><table class="form-table" role="presentation">';
	h2cb_row_select(
		$s,
		'greet_trigger',
		'Sprechblase zeigen',
		array(
			'none'   => 'Nie',
			'delay'  => 'Nach Verweildauer',
			'scroll' => 'Nach Scrollen',
			'exit'   => 'Wenn der Besucher gehen will (Exit-Intent)',
		),
		'Exit-Intent funktioniert nur mit Maus. Am Handy wird stattdessen die Verweildauer genutzt.'
	);
	h2cb_row_text( $s, 'greet_text', 'Text der Sprechblase' );
	h2cb_row_text( $s, 'greet_delay', 'Verweildauer (Sekunden)', '', 'number' );
	h2cb_row_text( $s, 'greet_scroll', 'Scroll-Tiefe (%)', '', 'number' );
	h2cb_row_check( $s, 'greet_mobile', 'Auch am Handy zeigen' );
	h2cb_row_check( $s, 'greet_once', 'Nur einmal pro Besuch', 'Merkt sich nur im aktuellen Browser-Tab (sessionStorage), dass die Blase schon kam. Kein Cookie, keine Weitergabe, wird beim Schließen des Tabs gelöscht.' );
	echo '</table></div>';

	/* --- Datenschutz --- */
	echo '<div class="h2cb-panel" data-panel="privacy" style="display:none"><table class="form-table" role="presentation">';
	h2cb_row_check( $s, 'privacy_notice', 'Datenschutz-Hinweis im Popup' );
	h2cb_row_area( $s, 'privacy_text', 'Hinweistext' );
	h2cb_row_check( $s, 'privacy_consent', 'Häkchen vor dem Chat-Start verlangen', 'Zwei-Klick-Lösung: Der Chat startet erst, wenn der Besucher den Hinweis bestätigt hat.' );
	echo '<tr><th scope="row">Datenschutzseite</th><td>';
	wp_dropdown_pages(
		array(
			'name'              => esc_attr( h2cb_n( 'privacy_page' ) ),
			'selected'          => (int) $s['privacy_page'],
			'show_option_none'  => '— automatisch (WordPress-Datenschutzseite) —',
			'option_none_value' => '0',
		)
	);
	echo '<p class="description">Einen Textvorschlag für deine Datenschutzerklärung findest du unter Einstellungen → Datenschutz → Anleitung.</p></td></tr>';
	echo '</table></div>';

	/* --- Pro --- */
	echo '<div class="h2cb-panel" data-panel="pro" style="display:none"><h2>Mehr Funktionen mit der Pro-Version</h2>';
	echo '<p class="h2cb-help">Die kostenlose Version ist voll nutzbar. Wer mehr braucht, bekommt mit Pro zusätzlich:</p><ul style="list-style:disc;margin-left:20px">';
	foreach ( array( 'Anliegen-Auswahl mit eigener Nachricht und Ansprechpartner je Anliegen', 'Rückruf-Wunsch außerhalb der Zeiten mit E-Mail und Verwaltungsliste', 'Produktfrage und Produktauswahl für Shops', 'Statistik ohne Cookies: Top-Seiten, Anliegen, Tagesverlauf' ) as $h2cb_f ) {
		echo '<li>' . esc_html( $h2cb_f ) . '</li>';
	}
	echo '</ul><p class="h2cb-help">Beim Wechsel zu Pro bleiben alle Einstellungen erhalten.</p><p><a class="button button-primary" href="' . esc_url( 'https://haruby.de/' ) . '" target="_blank" rel="noopener">Pro-Version ansehen</a></p></div>';

	echo '<div class="h2cb-sticky">';
	submit_button( 'Einstellungen speichern', 'primary', 'submit', false );
	echo '</div></form></div></div>';
}
