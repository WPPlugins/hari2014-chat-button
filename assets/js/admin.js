/* Hari2014 Chat Button – Admin */
jQuery(function ($) {
	'use strict';

	/* Tabs – aktive Farbe live umschalten, Tab merken */
	function openTab(key) {
		var $btn = $('.h2cb-tab[data-tab="' + key + '"]');
		if (!$btn.length) { return; }
		$('.h2cb-tab').removeClass('is-active');
		$btn.addClass('is-active');
		$('.h2cb-panel').css('display', 'none');
		$('.h2cb-panel[data-panel="' + key + '"]').css('display', 'block');
		try { window.sessionStorage.setItem('h2cb_tab', key); } catch (e) { /* ignore */ }
	}
	$(document).on('click', '.h2cb-tab', function () { openTab($(this).data('tab')); });
	try { var last = window.sessionStorage.getItem('h2cb_tab'); if (last) { openTab(last); } } catch (e) { /* ignore */ }

	/* Farbwähler */
	if ($.fn.wpColorPicker) { $('.h2cb-color').wpColorPicker(); }

	/* Wiederholbare Zeilen (Ansprechpartner) */
	var counter = 1000;
	$(document).on('click', '.h2cb-rep-add', function () {
		var rep = $(this).data('rep');
		var tpl = document.getElementById('h2cb-tpl-' + rep);
		if (!tpl) { return; }
		var html = tpl.innerHTML.split('__i__').join(String(counter++));
		$('table[data-rep="' + rep + '"] tbody').append(html);
	});
	$(document).on('click', '.h2cb-rep-del', function () {
		if (window.confirm('Diesen Eintrag löschen? (Wird beim Speichern übernommen)')) {
			$(this).closest('tr').remove();
		}
	});

	/* Mediathek */
	$(document).on('click', '.h2cb-media', function (e) {
		e.preventDefault();
		var $wrap = $(this).parent();
		var frame = wp.media({ title: 'Bild wählen', button: { text: 'Übernehmen' }, library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
			$wrap.find('.h2cb-media-url').val(url);
			$wrap.find('.h2cb-ava-prev').attr('src', url).css('display', 'inline-block');
		});
		frame.open();
	});
	$(document).on('click', '.h2cb-media-clear', function (e) {
		e.preventDefault();
		var $wrap = $(this).parent();
		$wrap.find('.h2cb-media-url').val('');
		$wrap.find('.h2cb-ava-prev').attr('src', '').css('display', 'none');
	});
});
