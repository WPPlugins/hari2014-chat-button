/* Hari2014 Chat Button – Frontend */
(function () {
	'use strict';

	var C = window.H2CB;
	if (!C || !C.agents || !C.agents.length) { return; }

	var isMobile = /Android|iPhone|iPad|iPod|Mobile|Silk|Opera Mini/i.test(navigator.userAgent) ||
		(window.matchMedia && window.matchMedia('(max-width: 768px)').matches && window.matchMedia('(pointer: coarse)').matches);
	var deviceOk = isMobile ? !!C.mobile : !!C.desktop;

	var state = { open: false };
	var ui = {};

	var ICON = '<svg viewBox="0 0 32 32" width="100%" height="100%" aria-hidden="true" focusable="false">' +
		'<path d="M7 5h18a4 4 0 0 1 4 4v11a4 4 0 0 1-4 4H14l-6.5 5v-5H7a4 4 0 0 1-4-4V9a4 4 0 0 1 4-4z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>' +
		'<circle cx="10.5" cy="14.5" r="1.9" fill="currentColor"/><circle cx="16" cy="14.5" r="1.9" fill="currentColor"/><circle cx="21.5" cy="14.5" r="1.9" fill="currentColor"/></svg>';

	/* ---------- Helpers ---------- */

	function el(tag, cls, text) {
		var e = document.createElement(tag);
		if (cls) { e.className = cls; }
		if (text !== undefined && text !== null) { e.textContent = String(text); }
		return e;
	}
	function show(e, how) { if (e) { e.style.display = how || 'block'; } }
	function hide(e) { if (e) { e.style.display = 'none'; } }
	function clear(e) { while (e.firstChild) { e.removeChild(e.firstChild); } }

	function safeUrl(u) {
		return (typeof u === 'string' && /^https?:\/\//i.test(u)) ? u : '';
	}

	function iconNode(cls) {
		var wrap = el('span', cls);
		if (C.iconType === 'custom' && safeUrl(C.iconUrl)) {
			var img = el('img', 'h2cb-ico-img');
			img.src = safeUrl(C.iconUrl);
			img.alt = '';
			wrap.appendChild(img);
		} else {
			wrap.innerHTML = ICON; // static constant markup
		}
		return wrap;
	}

	function avatarNode(agent) {
		var a = el('span', 'h2cb-ava');
		if (agent && safeUrl(agent.avatar)) {
			var img = el('img');
			img.src = safeUrl(agent.avatar);
			img.alt = '';
			a.appendChild(img);
		} else {
			var n = (agent && agent.name) ? agent.name.trim().charAt(0).toUpperCase() : '';
			if (n) { a.textContent = n; } else { a.innerHTML = ICON; }
		}
		return a;
	}

	function pageUrl() { return location.href.split('#')[0]; }

	function fill(tpl) {
		var map = { '{title}': document.title || '', '{url}': pageUrl(), '{site}': C.siteTitle || '' };
		var out = String(tpl || '');
		Object.keys(map).forEach(function (k) { out = out.split(k).join(map[k]); });
		return out.replace(/\(\s*\)/g, '').replace(/\s{2,}/g, ' ').trim();
	}

	function waLink(phone, text) {
		return 'https://wa.me/' + String(phone).replace(/\D/g, '') + (text ? '?text=' + encodeURIComponent(text) : '');
	}

	/* ---------- Öffnungszeiten (cache-sicher im Browser berechnet) ---------- */

	function nowInSiteTz() {
		try {
			if (C.tz && C.tz.indexOf('/') > -1) {
				var f = new Intl.DateTimeFormat('en-US', { timeZone: C.tz, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
				var parts = {};
				f.formatToParts(new Date()).forEach(function (x) { parts[x.type] = x.value; });
				var days = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
				var h = parseInt(parts.hour, 10) % 24;
				return { day: days[parts.weekday], min: h * 60 + parseInt(parts.minute, 10) };
			}
		} catch (e) { /* fallback */ }
		var d = new Date(Date.now() + (C.tzOffset || 0) * 60000);
		return { day: d.getUTCDay(), min: d.getUTCHours() * 60 + d.getUTCMinutes() };
	}
	function toMin(t) { var p = String(t).split(':'); return parseInt(p[0], 10) * 60 + parseInt(p[1], 10); }
	function isOnline() {
		if (!C.hoursOn) { return true; }
		var n = nowInSiteTz();
		var today = C.hours[n.day];
		var yesterday = C.hours[(n.day + 6) % 7];
		if (today && today.on) {
			var f = toMin(today.from), t = toMin(today.to);
			if (t > f && n.min >= f && n.min < t) { return true; }
			if (t <= f && n.min >= f) { return true; } // über Mitternacht
		}
		if (yesterday && yesterday.on) {
			var yf = toMin(yesterday.from), yt = toMin(yesterday.to);
			if (yt <= yf && n.min < yt) { return true; }
		}
		return false;
	}

	/* ---------- Aufbau ---------- */

	function build() {
		var online = isOnline();
		if (!online && C.offline === 'hide') { return false; }

		var outer = el('div', 'h2cb-outer h2cb-float h2cb-side-' + (C.side === 'left' ? 'left' : 'right'));
		var wrap = el('div', 'h2cb-wrap');
		outer.appendChild(wrap);

		/* Popup */
		var pop = el('div', 'h2cb-pop');
		pop.setAttribute('role', 'dialog');
		pop.setAttribute('aria-modal', 'false');
		pop.setAttribute('aria-label', C.title || 'Chat');
		hide(pop);

		var head = el('div', 'h2cb-head');
		head.appendChild(avatarNode(C.agents.length === 1 ? C.agents[0] : null));
		var ht = el('div', 'h2cb-head-txt');
		ht.appendChild(el('div', 'h2cb-head-title', C.title));
		var sub = el('div', 'h2cb-head-sub');
		var dot = el('span', 'h2cb-dot ' + (online ? 'h2cb-dot-on' : 'h2cb-dot-off'));
		sub.appendChild(dot);
		sub.appendChild(el('span', 'h2cb-sub-txt', online ? C.subOn : C.subOff));
		ht.appendChild(sub);
		head.appendChild(ht);
		var x = el('button', 'h2cb-x', '×');
		x.type = 'button';
		x.setAttribute('aria-label', 'Schließen');
		x.addEventListener('click', closePop);
		head.appendChild(x);
		pop.appendChild(head);

		var body = el('div', 'h2cb-body');
		pop.appendChild(body);

		var foot = el('div', 'h2cb-foot');
		var consentBox = null;
		if (C.pNotice) {
			if (C.pConsent) {
				var lab = el('label', 'h2cb-consent');
				consentBox = el('input');
				consentBox.type = 'checkbox';
				lab.appendChild(consentBox);
				lab.appendChild(el('span', '', ' ' + C.pText + ' '));
				if (safeUrl(C.pUrl)) {
					var pl = el('a', 'h2cb-plink', 'Datenschutz');
					pl.href = safeUrl(C.pUrl); pl.target = '_blank'; pl.rel = 'noopener';
					lab.appendChild(pl);
				}
				foot.appendChild(lab);
			} else {
				var pt = el('div', 'h2cb-ptext', C.pText + ' ');
				if (safeUrl(C.pUrl)) {
					var pl2 = el('a', 'h2cb-plink', 'Datenschutz');
					pl2.href = safeUrl(C.pUrl); pl2.target = '_blank'; pl2.rel = 'noopener';
					pt.appendChild(pl2);
				}
				foot.appendChild(pt);
			}
			pop.appendChild(foot);
		}

		wrap.appendChild(pop);

		/* Begrüßungs-Sprechblase */
		var greet = el('div', 'h2cb-greet');
		hide(greet);
		var gt = el('span', 'h2cb-greet-txt', C.gText);
		greet.appendChild(gt);
		var gx = el('button', 'h2cb-greet-x', '×');
		gx.type = 'button';
		gx.setAttribute('aria-label', 'Hinweis schließen');
		greet.appendChild(gx);
		wrap.appendChild(greet);
		gx.addEventListener('click', function (e) { e.stopPropagation(); hide(greet); });
		greet.addEventListener('click', function () { hide(greet); openPop(); });

		/* Button */
		var row = el('div', 'h2cb-row');
		if (C.label) {
			var pill = el('button', 'h2cb-pill', C.label);
			pill.type = 'button';
			pill.addEventListener('click', togglePop);
			row.appendChild(pill);
		}
		var btn = el('button', 'h2cb-btn' + (C.pulse ? ' h2cb-pulse' : ''));
		btn.type = 'button';
		btn.setAttribute('aria-label', C.title || 'Chat öffnen');
		btn.appendChild(iconNode('h2cb-btn-ico'));
		btn.addEventListener('click', togglePop);
		row.appendChild(btn);
		wrap.appendChild(row);

		if (!(C.float && deviceOk)) { hide(row); }

		document.body.appendChild(outer);
		ui = { outer: outer, pop: pop, body: body, greet: greet, btn: btn, row: row, consent: consentBox, online: online };
		return true;
	}

	/* ---------- Ansichten ---------- */

	function needConsent() {
		if (ui.consent && !ui.consent.checked) {
			var lab = ui.consent.parentNode;
			lab.className = 'h2cb-consent h2cb-consent-warn';
			ui.consent.focus();
			return true;
		}
		return false;
	}

	function viewHome() {
		var b = ui.body;
		clear(b);
		b.appendChild(el('div', 'h2cb-msg', C.greeting));
		renderAgents(b);
	}

	function renderAgents(b) {
		var list = C.agents;
		if (list.length > 1) {
			b.appendChild(el('div', 'h2cb-lbl', 'Mit wem möchtest du schreiben?'));
			list.forEach(function (a) {
				var card = el('button', 'h2cb-agent');
				card.type = 'button';
				card.appendChild(avatarNode(a));
				var tx = el('span', 'h2cb-agent-txt');
				tx.appendChild(el('span', 'h2cb-agent-name', a.name || 'Team'));
				if (a.role) { tx.appendChild(el('span', 'h2cb-agent-role', a.role)); }
				card.appendChild(tx);
				card.addEventListener('click', function () { startChat(a); });
				b.appendChild(card);
			});
		} else {
			var go = el('button', 'h2cb-go');
			go.type = 'button';
			go.appendChild(iconNode('h2cb-go-ico'));
			go.appendChild(el('span', '', C.btnText || 'Chat starten'));
			go.addEventListener('click', function () { startChat(list[0]); });
			b.appendChild(go);
		}
	}

	function startChat(agent) {
		if (!agent) { return; }
		if (needConsent()) { return; }
		var link = waLink(agent.phone, fill(C.defMsg));

		if (!isMobile && C.qr && window.qrcode) {
			viewQr(link);
			return;
		}
		var w = window.open(link, '_blank', 'noopener');
		if (!w) { location.href = link; }
	}

	function viewQr(link) {
		var b = ui.body;
		clear(b);
		b.appendChild(el('div', 'h2cb-lbl', 'Scanne den Code mit deinem Handy'));
		var box = el('div', 'h2cb-qr');
		try {
			var q = window.qrcode(0, 'M');
			q.addData(link);
			q.make();
			box.innerHTML = q.createSvgTag({ cellSize: 4, margin: 2 }); // generated locally, contains only rects
		} catch (e) { box.textContent = ''; }
		b.appendChild(box);
		b.appendChild(el('div', 'h2cb-qr-hint', 'Der Chat öffnet sich dann direkt in WhatsApp auf deinem Handy – die Nachricht ist schon vorbereitet.'));
		var a = el('a', 'h2cb-go h2cb-go-sec', 'Stattdessen auf diesem PC öffnen');
		a.href = link; a.target = '_blank'; a.rel = 'noopener';
		b.appendChild(a);
		var back = el('button', 'h2cb-back', '‹ Zurück');
		back.type = 'button';
		back.addEventListener('click', viewHome);
		b.appendChild(back);
	}

	/* ---------- Öffnen / Schließen ---------- */

	function openPop() {
		if (!ui.pop) { return; }
		hide(ui.greet);
		show(ui.pop, 'block');
		ui.btn.className = 'h2cb-btn';
		state.open = true;
		viewHome();
	}
	function closePop() {
		hide(ui.pop);
		state.open = false;
	}
	function togglePop() {
		if (state.open) { closePop(); return; }
		openPop();
	}

	/* ---------- Smarte Begrüßung ---------- */

	function greetAllowed() {
		if (!C.gText || C.gTrigger === 'none' || !(C.float && deviceOk)) { return false; }
		if (isMobile && !C.gMobile) { return false; }
		if (C.gOnce) { try { if (window.sessionStorage.getItem('h2cb_greeted')) { return false; } } catch (e) { /* ignore */ } }
		return true;
	}
	function showGreet() {
		if (state.open || !greetAllowed()) { return; }
		show(ui.greet, 'block');
		if (C.gOnce) { try { window.sessionStorage.setItem('h2cb_greeted', '1'); } catch (e) { /* ignore */ } }
	}
	function setupGreet() {
		if (!greetAllowed()) { return; }
		var trig = C.gTrigger;
		if (trig === 'exit' && isMobile) { trig = 'delay'; } // Exit-Intent gibt es nur mit Maus
		if (trig === 'delay') {
			setTimeout(showGreet, Math.max(0, C.gDelay) * 1000);
		} else if (trig === 'scroll') {
			var onScroll = function () {
				var h = document.documentElement.scrollHeight - window.innerHeight;
				var p = h > 0 ? (window.scrollY / h) * 100 : 100;
				if (p >= C.gScroll) { window.removeEventListener('scroll', onScroll); showGreet(); }
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		} else if (trig === 'exit') {
			var onOut = function (e) {
				if (!e.relatedTarget && e.clientY <= 5) { document.removeEventListener('mouseout', onOut); showGreet(); }
			};
			document.addEventListener('mouseout', onOut);
		}
	}

	/* ---------- Inline-Buttons (Shortcode) ---------- */

	function bindInline() {
		document.addEventListener('click', function (e) {
			var t = e.target && e.target.closest ? e.target.closest('[data-h2cb-open]') : null;
			if (!t) { return; }
			e.preventDefault();
			openPop();
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && state.open) { closePop(); } });
	}

	function init() {
		if (!build()) {
			// Offline + "ausblenden": Inline-Buttons ebenfalls ausblenden.
			var nodes = document.querySelectorAll('.h2cb-inline-outer');
			for (var i = 0; i < nodes.length; i++) { hide(nodes[i]); }
			return;
		}
		var icos = document.querySelectorAll('.h2cb-inline-ico');
		for (var j = 0; j < icos.length; j++) { icos[j].innerHTML = ICON; }
		bindInline();
		setupGreet();
	}

	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
