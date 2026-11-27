/*! Shaban Skeleton Loader - admin dashboard */
(function () {
	'use strict';

	var D = window.SBSL_ADMIN || {};
	var I = D.i18n || {};
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	function post(action) {
		if (!D.ajaxUrl) { return null; }
		var fd = new FormData();
		fd.append('action', 'sbsl_rating_action');
		fd.append('nonce', D.nonce);
		fd.append('do', action);
		return fetch(D.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: fd });
	}

	/* ---------------------------------------------------------------
	 * Review notice (Plugins / Dashboard screens)
	 * ------------------------------------------------------------- */
	var notice = $('.sbsl-notice');
	if (notice) {
		notice.addEventListener('click', function (e) {
			var t = e.target.closest ? e.target.closest('[data-sbsl-do], .notice-dismiss') : null;
			if (!t) { return; }
			var choice = t.getAttribute('data-sbsl-do') || 'later';
			post(choice);
			if (t.tagName !== 'A') { e.preventDefault(); }
			notice.style.display = 'none';
		});
	}

	/* ---------------------------------------------------------------
	 * Dashboard
	 * ------------------------------------------------------------- */
	var app = $('#sbsl-app');
	var form = $('#sbsl-form');
	if (!app || !form) { return; }

	function field(key) { return form.elements.namedItem('sbsl_settings[' + key + ']'); }
	function fire(el) {
		if (!el) { return; }
		el.dispatchEvent(new Event('input', { bubbles: true }));
		el.dispatchEvent(new Event('change', { bubbles: true }));
	}

	/* ----- Tabs ----- */
	var tabs = $$('.sbsl-tab');
	var panels = $$('.sbsl-panel');
	var STORE = 'sbslTab';

	function showTab(slug, focus) {
		var found = false;
		tabs.forEach(function (t) {
			var on = t.getAttribute('data-tab') === slug;
			if (on) { found = true; }
			t.setAttribute('aria-selected', on ? 'true' : 'false');
			t.setAttribute('tabindex', on ? '0' : '-1');
			if (on && focus) { t.focus(); }
		});
		if (!found) { return showTab('general'); }
		panels.forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== slug; });
		try { window.sessionStorage.setItem(STORE, slug); } catch (e) {}
	}

	tabs.forEach(function (t, i) {
		t.addEventListener('click', function () { showTab(t.getAttribute('data-tab')); });
		t.addEventListener('keydown', function (e) {
			var next = null;
			if (e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
			if (e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
			if (next) { e.preventDefault(); showTab(next.getAttribute('data-tab'), true); }
		});
	});

	var startTab = 'general';
	try { startTab = window.sessionStorage.getItem(STORE) || 'general'; } catch (e) {}
	showTab(startTab);

	/* ----- Live preview ----- */
	var pv = $('#sbsl-preview');
	function updatePreview() {
		if (!pv) { return; }
		pv.style.setProperty('--pv-bg', field('bg_color').value);
		pv.style.setProperty('--pv-base', field('base_color').value);
		pv.style.setProperty('--pv-shine', field('shine_color').value);
		pv.style.setProperty('--pv-speed', field('speed').value + 's');
		pv.style.setProperty('--pv-radius', field('radius').value + 'px');
		pv.setAttribute('data-anim', field('animation').value);
	}

	/* ----- Range sliders ----- */
	function updateRange(input) {
		var min = parseFloat(input.min), max = parseFloat(input.max), val = parseFloat(input.value);
		var pct = max > min ? ((val - min) / (max - min)) * 100 : 0;
		input.style.setProperty('--p', pct + '%');
		var out = input.parentNode.querySelector('output');
		if (out) { out.textContent = input.value + ' ' + (out.getAttribute('data-unit') || ''); }
	}
	$$('input[type="range"]', form).forEach(function (r) {
		updateRange(r);
		r.addEventListener('input', function () { updateRange(r); });
	});

	/* ----- Status text ----- */
	var statusText = $('#sbsl-status-text');
	function updateStatus() {
		if (statusText) { statusText.textContent = field('enabled').checked ? I.statusOn : I.statusOff; }
	}

	/* ----- Presets ----- */
	$$('.sbsl-preset').forEach(function (btn) {
		btn.addEventListener('click', function () {
			field('bg_color').value = btn.getAttribute('data-bg');
			field('base_color').value = btn.getAttribute('data-base');
			field('shine_color').value = btn.getAttribute('data-shine');
			fire(field('bg_color'));
			fire(field('base_color'));
			fire(field('shine_color'));
		});
	});

	/* ----- Unsaved changes ----- */
	var bar = $('.sbsl-savebar');
	var msg = $('#sbsl-savemsg');
	var submitting = false;
	function snapshot() { return new URLSearchParams(new FormData(form)).toString(); }
	var initial = snapshot();

	function checkDirty() {
		var dirty = snapshot() !== initial;
		bar.classList.toggle('is-dirty', dirty);
		msg.textContent = dirty ? I.unsaved : I.saved;
		return dirty;
	}

	form.addEventListener('input', function () { updatePreview(); updateStatus(); checkDirty(); });
	form.addEventListener('change', function () { updatePreview(); updateStatus(); checkDirty(); });
	form.addEventListener('submit', function () { submitting = true; });
	window.addEventListener('beforeunload', function (e) {
		if (!submitting && checkDirty()) { e.preventDefault(); e.returnValue = ''; }
	});

	/* ----- Reset to defaults ----- */
	var resetBtn = $('#sbsl-reset');
	if (resetBtn) {
		resetBtn.addEventListener('click', function () {
			if (!window.confirm(I.reset)) { return; }
			var defs = {};
			try { defs = JSON.parse(app.getAttribute('data-defaults')); } catch (e) { return; }
			Object.keys(defs).forEach(function (key) {
				var el = field(key);
				if (!el) { return; }
				if (el.length !== undefined && !el.tagName) { // radio group
					Array.prototype.forEach.call(el, function (r) { r.checked = (r.value === String(defs[key])); });
				} else if (el.type === 'checkbox') {
					el.checked = !!Number(defs[key]);
				} else {
					el.value = defs[key];
				}
			});
			$$('input[type="range"]', form).forEach(updateRange);
			updatePreview();
			updateStatus();
			checkDirty();
		});
	}

	/* ----- Saved toast ----- */
	if (app.getAttribute('data-saved') === '1') {
		var toast = $('#sbsl-toast');
		if (toast) {
			toast.textContent = I.savedToast;
			toast.hidden = false;
			setTimeout(function () { toast.hidden = true; }, 3500);
		}
		try {
			var url = new URL(window.location.href);
			url.searchParams.delete('settings-updated');
			window.history.replaceState({}, '', url.toString());
		} catch (e) {}
	}

	/* ----- Star rating ----- */
	var stars = $$('.sbsl-stars__btn');
	var starWrap = $('.sbsl-stars');
	function paint(n) {
		stars.forEach(function (b, i) { b.classList.toggle('is-on', i < n); });
	}
	stars.forEach(function (b, i) {
		var n = i + 1;
		b.addEventListener('mouseenter', function () { paint(n); });
		b.addEventListener('focus', function () { paint(n); });
		b.addEventListener('click', function () {
			window.open(D.reviewUrl + '?rate=' + n + '#new-post', '_blank', 'noopener');
			post('done');
			var body = $('.sbsl-rate__body');
			if (body) {
				body.textContent = '';
				var p = document.createElement('p');
				p.className = 'sbsl-rate__thanks';
				p.textContent = I.thanks;
				body.appendChild(p);
			}
		});
	});
	if (starWrap) {
		starWrap.addEventListener('mouseleave', function () { paint(0); });
		starWrap.addEventListener('focusout', function () { paint(0); });
	}

	/* ----- Init ----- */
	updatePreview();
	updateStatus();
})();
