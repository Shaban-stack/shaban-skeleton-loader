/*! Shaban Skeleton Loader - measures the real page and draws a matching skeleton over it. */
(function () {
	'use strict';

	var root = document.documentElement;
	// The inline early script (printed by PHP) sets this class. No class = plugin disabled for this request.
	if (!root.classList.contains('sbsl-on')) { return; }

	var cfg = window.SBSL || {};
	var MIN_TIME = Number(cfg.minTime) || 0;
	var MAX_TIME = Number(cfg.maxTime) || 6000;
	var RADIUS = (cfg.radius === undefined || cfg.radius === '') ? 4 : Number(cfg.radius);
	var ANIM = cfg.animation || 'shimmer';
	var AUTO_BG = !!Number(cfg.autoBg);
	var PREVIEW = !!Number(cfg.preview); // admin preview: keep the skeleton on screen until dismissed
	var I18N = cfg.i18n || {};
	var MAX_BLOCKS = 5000;
	var MAX_REBUILDS = 15;

	function validSel(sel, fallback) {
		if (!sel) { return fallback; }
		try { document.createDocumentFragment().querySelector(sel); return sel; } catch (e) { return fallback; }
	}
	var BASE_IGNORE = '#wpadminbar,#sbsl-overlay,.sbsl-ignore,[data-sbsl="ignore"]';
	var IGNORE = validSel(BASE_IGNORE + (cfg.skip ? ',' + cfg.skip : ''), BASE_IGNORE);
	var FORCE = validSel(cfg.forceShow || '', '');

	function set(list) {
		var o = {};
		list.split(' ').forEach(function (k) { o[k] = 1; });
		return o;
	}
	var SKIP = set('script style noscript template head meta link title br wbr area map datalist option optgroup source track param defs');
	var MEDIA = set('img video iframe canvas object embed svg');
	var BOX = set('button input select textarea');

	var overlay = null, done = false, rebuilds = 0, rebuildTimer = null, maxTimer = null, ro = null;
	var S; // per-build state

	function now() { return (window.performance && performance.now) ? performance.now() : 0; }

	/* ---------- geometry helpers ---------- */

	// Intersect a viewport rect with a clip rect; returns [x, y, w, h] or null if (almost) empty.
	function clipTo(l, t, r, b, clip) {
		if (l < clip[0]) { l = clip[0]; }
		if (t < clip[1]) { t = clip[1]; }
		if (r > clip[2]) { r = clip[2]; }
		if (b > clip[3]) { b = clip[3]; }
		if (r - l < 2 || b - t < 2) { return null; }
		return [l, t, r - l, b - t];
	}

	function addBlock(box, radius, sc) {
		if (!box || S.count >= MAX_BLOCKS) { return; }
		var d = document.createElement('sbsl-b');
		if (sc.dark) { d.className = 'sbsl-d'; }
		var x = sc.fixed ? box[0] : box[0] + S.sx;
		var y = sc.fixed ? box[1] : box[1] + S.sy;
		var css = 'left:' + x.toFixed(1) + 'px;top:' + y.toFixed(1) + 'px;width:' + box[2].toFixed(1) + 'px;height:' + box[3].toFixed(1) + 'px';
		if (radius && radius !== '0px') { css += ';border-radius:' + radius; }
		d.style.cssText = css;
		(sc.fixed ? S.fix : S.doc).appendChild(d);
		S.count++;
	}

	/* ---------- DOM walk ---------- */

	function textNode(node, sc) {
		if (!sc.visible || !/\S/.test(node.nodeValue)) { return; }
		S.range.selectNodeContents(node);
		var rects = S.range.getClientRects(); // one rect per rendered line
		var h = Math.max(4, Math.round(sc.fs * 0.72));
		for (var i = 0; i < rects.length; i++) {
			var r = rects[i];
			if (r.width < 2 || r.height < 2) { continue; }
			var bh = Math.min(h, r.height);
			var top = r.top + (r.height - bh) / 2;
			addBlock(clipTo(r.left, top, r.right, top + bh, sc.clip), Math.min(RADIUS, bh / 2) + 'px', sc);
		}
	}

	function radiusOf(cs, tag, el) {
		if (tag === 'input' && el.type === 'radio') { return '50%'; }
		return cs.borderRadius;
	}

	function element(el, sc) {
		var tag = el.localName;
		if (SKIP[tag] || el.matches(IGNORE)) { return; }
		var cs = getComputedStyle(el);
		if (cs.display === 'none') { return; }

		var forced = sc.forced || (FORCE ? el.matches(FORCE) : false);
		if (!forced && cs.opacity === '0') { return; }
		var hidden = !forced && cs.visibility === 'hidden';

		// Images, video, iframes, canvas, svg and form controls: one box, don't look inside.
		if (MEDIA[tag] || BOX[tag]) {
			if (hidden || (tag === 'input' && el.type === 'hidden')) { return; }
			var rr = el.getBoundingClientRect();
			addBlock(clipTo(rr.left, rr.top, rr.right, rr.bottom, sc.clip), radiusOf(cs, tag, el), sc);
			return;
		}

		var child = {
			forced: forced,
			visible: !hidden,
			fixed: sc.fixed,
			dark: sc.dark,
			clip: sc.clip,
			fs: parseFloat(cs.fontSize) || 16
		};
		if (!sc.fixed && cs.position === 'fixed') {
			child.fixed = true;
			child.clip = S.fixedClip;
		}

		var hasBgImg = !hidden && cs.backgroundImage.indexOf('url(') !== -1;
		var clips = cs.overflowX !== 'visible' || cs.overflowY !== 'visible';
		if (hasBgImg || clips) {
			var r = el.getBoundingClientRect();
			if (hasBgImg) {
				addBlock(clipTo(r.left, r.top, r.right, r.bottom, child.clip), cs.borderRadius, child);
				child.dark = true; // things drawn on top of a background image use a slightly darker tone
			}
			if (clips) {
				var c = child.clip.slice();
				if (cs.overflowX !== 'visible') { c[0] = Math.max(c[0], r.left); c[2] = Math.min(c[2], r.right); }
				if (cs.overflowY !== 'visible') { c[1] = Math.max(c[1], r.top); c[3] = Math.min(c[3], r.bottom); }
				child.clip = c;
			}
		}
		walk(el, child);
	}

	function walk(el, sc) {
		for (var n = el.firstChild; n; n = n.nextSibling) {
			if (S.count >= MAX_BLOCKS) { return; }
			if (n.nodeType === 3) { textNode(n, sc); }
			else if (n.nodeType === 1) { element(n, sc); }
		}
	}

	/* ---------- colors ---------- */

	function parseColor(s) {
		var m = /^rgba?\(([^)]+)\)$/.exec((s || '').trim());
		if (!m) { return null; }
		var p = m[1].split(/[\s,\/]+/).filter(Boolean).map(parseFloat);
		if (p.length < 3) { return null; }
		return { r: p[0], g: p[1], b: p[2], a: p.length > 3 ? p[3] : 1 };
	}

	function detectLook(body) {
		var look = { bg: '', dark: false };
		if (!AUTO_BG) { return look; }
		var c = parseColor(getComputedStyle(body).backgroundColor);
		if (c && c.a > 0.95) {
			look.bg = 'rgb(' + c.r + ',' + c.g + ',' + c.b + ')';
			look.dark = (0.299 * c.r + 0.587 * c.g + 0.114 * c.b) / 255 < 0.45;
		}
		return look;
	}

	/* ---------- overlay ---------- */

	function makeOverlay(vw, docH, look) {
		var o = document.createElement('div');
		o.id = 'sbsl-overlay';
		o.setAttribute('aria-hidden', 'true');

		var anim = ANIM;
		if (anim === 'shimmer' && S.count > 800) { anim = 'pulse'; } // keep big pages smooth
		o.className = 'sbsl-' + anim;

		o.style.height = docH + 'px';
		o.style.width = vw + 'px';
		if (look.bg) { o.style.setProperty('--sbsl-bg', look.bg); }
		if (look.dark) {
			o.style.setProperty('--sbsl-base', 'rgba(255,255,255,.10)');
			o.style.setProperty('--sbsl-shine', 'rgba(255,255,255,.18)');
		}

		var d = document.createElement('div');
		d.className = 'sbsl-doc';
		d.appendChild(S.doc);
		var f = document.createElement('div');
		f.className = 'sbsl-fixed';
		f.appendChild(S.fix);
		o.appendChild(d);
		o.appendChild(f);
		return o;
	}

	function build() {
		var body = document.body;
		if (done || !body) { return; }
		if (overlay && overlay.parentNode) { overlay.parentNode.removeChild(overlay); }
		rebuilds++;

		var ok = false;
		// The body is normally visibility:hidden. Flip it visible just for the measurement.
		// This all happens inside one task, so the browser never paints the real page.
		root.classList.add('sbsl-measure');
		try {
			var vw = root.clientWidth || window.innerWidth;
			var vh = window.innerHeight;
			var sx = window.pageXOffset || 0;
			var sy = window.pageYOffset || 0;
			var docH = Math.max(root.scrollHeight, body.scrollHeight, vh);

			S = {
				count: 0, sx: sx, sy: sy,
				doc: document.createDocumentFragment(),
				fix: document.createDocumentFragment(),
				range: document.createRange(),
				fixedClip: [0, 0, vw, vh]
			};
			walk(body, {
				forced: false, visible: true, fixed: false, dark: false,
				clip: [0, -sy, vw, docH - sy],
				fs: parseFloat(getComputedStyle(body).fontSize) || 16
			});

			overlay = makeOverlay(vw, docH, detectLook(body));
			root.appendChild(overlay);
			ok = true;
		} catch (e) {
			ok = false;
		}
		root.classList.remove('sbsl-measure');
		if (!ok) { reveal(true); } // never leave visitors staring at a blank page
	}

	/* ---------- reveal ---------- */

	function reveal(instant) {
		if (done) { return; }
		done = true;
		clearTimeout(rebuildTimer);
		clearTimeout(maxTimer);
		if (ro) { try { ro.disconnect(); } catch (e) {} }
		document.removeEventListener('load', onAssetLoad, true);
		window.removeEventListener('resize', schedule);

		var pill = document.getElementById('sbsl-pill');
		if (pill && pill.parentNode) { pill.parentNode.removeChild(pill); }

		root.classList.remove('sbsl-on'); // real page becomes visible underneath
		var o = overlay;
		if (o && o.parentNode) {
			if (instant === true) {
				o.parentNode.removeChild(o);
			} else {
				o.className += ' sbsl-out'; // fade away
				setTimeout(function () { if (o.parentNode) { o.parentNode.removeChild(o); } }, 500);
			}
		}
		try { window.dispatchEvent(new CustomEvent('sbsl:revealed')); } catch (e) {}
	}

	/* ---------- re-measure when layout changes (images load, fonts swap, resize) ---------- */

	function schedule() {
		if (done || rebuilds >= MAX_REBUILDS) { return; }
		clearTimeout(rebuildTimer);
		rebuildTimer = setTimeout(build, 90);
	}

	function onAssetLoad(e) {
		var t = e.target && e.target.localName;
		if (t === 'img' || t === 'iframe' || t === 'video' || t === 'object') { schedule(); }
	}

	function addPill() {
		var pill = document.createElement('div');
		pill.id = 'sbsl-pill';
		var label = document.createElement('span');
		label.textContent = I18N.preview || 'Skeleton preview';
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.textContent = I18N.show || 'Show real page';
		btn.addEventListener('click', function () { reveal(); });
		pill.appendChild(label);
		pill.appendChild(btn);
		root.appendChild(pill);
	}

	function onLoaded() {
		if (PREVIEW) { return; }
		var go = function () { setTimeout(reveal, Math.max(0, MIN_TIME - now())); };
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(go, go); } else { go(); }
	}

	function init() {
		build();
		if (done) { return; }
		if (PREVIEW) { addPill(); }
		document.addEventListener('load', onAssetLoad, true);
		window.addEventListener('resize', schedule);
		if (window.ResizeObserver && document.body) {
			var first = true;
			ro = new ResizeObserver(function () { if (first) { first = false; return; } schedule(); });
			ro.observe(document.body);
		}
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(schedule); }
		if (document.readyState === 'complete') { onLoaded(); } else { window.addEventListener('load', onLoaded); }
	}

	// Hard safety limit, measured from the start of navigation.
	if (!PREVIEW) {
		maxTimer = setTimeout(function () { reveal(); }, Math.max(0, MAX_TIME - now()));
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
