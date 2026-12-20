(function () {
  var css = '.am-w{display:inline-block;overflow:hidden;vertical-align:top;padding:.18em 0 .28em;margin:-.18em 0 -.28em}' +
    '.am-wi{display:inline-block;will-change:transform}' +
    '.am-progress{position:fixed;top:0;right:0;left:0;height:3px;background:#028E40;transform:scaleX(0);transform-origin:right center;z-index:2147483000;pointer-events:none}' +
    '.am-tilt{transform-style:preserve-3d}' +
    '.am-wa{width:1.15em;height:1.15em;flex:none;display:inline-block;vertical-align:-.2em}';
  var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);
  var SVG = '<svg class="am-wa" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.4 11.4 0 0 0 4.5 4c1.7.8 2 .9 2.7.7.4-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg>';
  /* WhatsApp logo on every WhatsApp button or link that lacks one (works with or without motion). */
  window.afnanWaIcons = function (extraSel) {
    var sel = 'a[href*="wa.me"], a[href*="whatsapp"]' + (extraSel ? ',' + extraSel : '');
    Array.prototype.forEach.call(document.querySelectorAll(sel), function (a) {
      if (a.querySelector('svg, img') || a.dataset.amWa) return;
      var txt = (a.textContent || '').trim(); if (!txt) return;
      if (txt.length > 60 || /\n/.test(txt)) {
        // big contact card: put the logo next to its "واتساب" label instead
        var lab = Array.prototype.filter.call(a.querySelectorAll('*'), function (e) { return e.children.length === 0 && /^\s*واتساب/.test(e.textContent); })[0];
        if (lab) { a.dataset.amWa = '1'; lab.insertAdjacentHTML('afterbegin', SVG.replace('class="am-wa"', 'class="am-wa" style="margin-inline-end:.35em"')); }
        return;
      }
      a.dataset.amWa = '1';
      a.insertAdjacentHTML('afterbegin', SVG);
      var cs = getComputedStyle(a);
      if (!/flex|grid/.test(cs.display)) a.style.display = 'inline-flex';
      a.style.alignItems = 'center';
      if (!parseFloat(cs.columnGap)) a.style.columnGap = '.45em';
    });
  };
  function run() { window.afnanWaIcons(window.AFNAN_WA_EXTRA); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
  setTimeout(run, 500); window.addEventListener('load', run);
})();

/*
 * Afnan rep sites — shared motion helpers (GSAP 3 + ScrollTrigger, loaded before this file).
 * Light by design: transforms/opacity/clip-path only, fewer effects on touch screens,
 * nothing at all when the visitor has "reduce motion" on. If GSAP fails to load, pages
 * keep their own simple reveals and nothing here runs.
 */
(function () {
  var AM = (window.AfnanMotion = {});
  var g = window.gsap;
  AM.ok = !!(g && window.ScrollTrigger) && !matchMedia('(prefers-reduced-motion: reduce)').matches;
  AM.fine = matchMedia('(hover: hover) and (pointer: fine)').matches; // mouse/trackpad
  AM.mobile = matchMedia('(max-width: 760px)').matches;
  if (!AM.ok) return;
  g.registerPlugin(ScrollTrigger);
  g.defaults({ ease: 'power3.out', duration: 0.9 });
  var $$ = function (s, root) { return Array.prototype.slice.call((root || document).querySelectorAll(s)); };
  AM.$$ = $$;

  /* Wrap each word of an element in a mask so it can rise into place. Keeps inline
     children (spans, svg, br) intact; splits only text nodes, on spaces, so Arabic
     letters stay joined. */
  AM.words = function (el) {
    if (!el || el.dataset.split) return [];
    el.dataset.split = '1';
    var out = [];
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var parts = n.textContent.split(/(\s+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (p) {
            if (!p) return;
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(p)); return; }
            var m = document.createElement('span'); m.className = 'am-w';
            var i = document.createElement('span'); i.className = 'am-wi'; i.textContent = p;
            m.appendChild(i); frag.appendChild(m); out.push(i);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1 && n.tagName !== 'svg' && n.tagName !== 'BR') walk(n);
      });
    })(el);
    return out;
  };

  /* Headline: words rise out of their masks one after another. */
  AM.headline = function (el, opt) {
    var w = AM.words(el); if (!w.length) return null;
    opt = opt || {};
    var tl = g.timeline({ delay: opt.delay || 0, scrollTrigger: opt.scroll ? { trigger: el, start: 'top 85%', once: true } : null });
    tl.from(w, { yPercent: 110, rotate: AM.mobile ? 0 : 4, opacity: 0, duration: 0.8, stagger: AM.mobile ? 0.035 : 0.055 });
    return tl;
  };

  /* Draw an SVG stroke (underline, ECG line…). */
  AM.draw = function (path, opt) {
    if (!path || !path.getTotalLength) return;
    var L = path.getTotalLength();
    g.set(path, { strokeDasharray: L, strokeDashoffset: L });
    return g.to(path, Object.assign({ strokeDashoffset: 0, duration: 1.1, ease: 'power2.inOut' }, opt || {}));
  };

  /* Picture opens from a clip and settles from a slight zoom; then drifts with scroll. */
  AM.photo = function (fig, opt) {
    if (!fig) return;
    opt = opt || {};
    var img = fig.querySelector('img');
    g.fromTo(fig, { clipPath: opt.from || 'inset(12% 8% 12% 8% round 28px)' },
      { clipPath: 'inset(0% 0% 0% 0% round 0px)', duration: 1.4, ease: 'expo.out',
        scrollTrigger: opt.now ? null : { trigger: fig, start: 'top 88%', once: true }, delay: opt.delay || 0,
        clearProps: 'clipPath' });
    if (img) {
      var d = opt.drift == null ? (AM.mobile ? 6 : 10) : opt.drift, rest = 1 + d / 100 + 0.02; // enough zoom that drifting never shows an edge
      g.fromTo(img, { scale: rest + 0.14 }, { scale: rest, duration: 1.8, ease: 'expo.out', delay: opt.delay || 0,
        scrollTrigger: opt.now ? null : { trigger: fig, start: 'top 88%', once: true } });
      AM.drift(img, fig, opt.drift);
    }
  };

  /* Image drifts a little inside its frame while the frame crosses the screen. */
  AM.drift = function (img, frame, amount) {
    if (!img) return;
    var a = amount == null ? (AM.mobile ? 6 : 10) : amount;
    g.set(img, { willChange: 'transform' });
    g.fromTo(img, { yPercent: -a / 2 }, { yPercent: a / 2, ease: 'none',
      scrollTrigger: { trigger: frame || img, start: 'top bottom', end: 'bottom top', scrub: true } });
    if (img.style) img.style.transformOrigin = 'center';
  };

  /* Cards/blocks come in as a group when they reach the screen. */
  AM.batch = function (sel, opt) {
    var els = typeof sel === 'string' ? $$(sel) : sel;
    if (!els.length) return;
    opt = opt || {};
    els.forEach(function (e) { e.classList.add('in'); });           // neutralise the page's own CSS reveal
    g.set(els, { opacity: 0, y: opt.y == null ? 34 : opt.y, scale: opt.scale || 1 });
    ScrollTrigger.batch(els, { start: 'top 90%', once: true,
      onEnter: function (b) { g.to(b, { opacity: 1, y: 0, scale: 1, duration: 0.8, stagger: opt.stagger || 0.09, overwrite: true }); } });
  };

  /* Numbers count up when seen. Keeps the element's final text if something fails. */
  AM.count = function (sel) {
    $$(sel).forEach(function (el) {
      var n = +el.dataset.n; if (!n && n !== 0) return;
      var o = { v: 0 }; el.textContent = '0';
      g.to(o, { v: n, duration: 1.6, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 92%', once: true },
        onUpdate: function () { el.textContent = Math.round(o.v); }, onComplete: function () { el.textContent = n; } });
    });
  };

  /* Buttons lean toward the pointer (mouse only). */
  AM.magnetic = function (sel, strength) {
    if (!AM.fine) return;
    var k = strength || 0.28;
    (typeof sel === 'string' ? $$(sel) : sel).forEach(function (b) {
      var x, y; // created on first hover, so they never capture a theme's own entrance transform
      b.addEventListener('pointerenter', function () { if (!x) { x = g.quickTo(b, 'x', { duration: 0.5, ease: 'power3' }); y = g.quickTo(b, 'y', { duration: 0.5, ease: 'power3' }); } });
      b.addEventListener('pointermove', function (e) {
        if (!x) return;
        var r = b.getBoundingClientRect();
        x((e.clientX - r.left - r.width / 2) * k); y((e.clientY - r.top - r.height / 2) * k);
      });
      b.addEventListener('pointerleave', function () { if (x) { x(0); y(0); } });
    });
  };

  /* Cards tilt in 3D under the pointer, with a soft light following it (mouse only). */
  AM.tilt = function (sel, max) {
    if (!AM.fine) return;
    var m = max || 7;
    (typeof sel === 'string' ? $$(sel) : sel).forEach(function (c) {
      c.classList.add('am-tilt');
      var rx, ry;
      c.addEventListener('pointerenter', function () {
        if (rx) return;
        g.set(c, { transformPerspective: 900, y: 0, x: 0 });
        rx = g.quickTo(c, 'rotationX', { duration: 0.6, ease: 'power3' }); ry = g.quickTo(c, 'rotationY', { duration: 0.6, ease: 'power3' });
      });
      c.addEventListener('pointermove', function (e) {
        if (!rx) return;
        var r = c.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        ry((px - 0.5) * m * 2); rx((0.5 - py) * m * 2);
        c.style.setProperty('--mx', (px * 100) + '%'); c.style.setProperty('--my', (py * 100) + '%');
      });
      c.addEventListener('pointerleave', function () { if (rx) { rx(0); ry(0); } });
    });
  };

  /* Touch feedback: a quick press on phones, where hover effects do not exist. */
  AM.press = function (sel) {
    if (AM.fine) return;
    (typeof sel === 'string' ? $$(sel) : sel).forEach(function (b) {
      b.addEventListener('touchstart', function () { g.to(b, { scale: 0.96, duration: 0.12 }); }, { passive: true });
      ['touchend', 'touchcancel'].forEach(function (ev) { b.addEventListener(ev, function () { g.to(b, { scale: 1, duration: 0.35, ease: 'back.out(3)' }); }, { passive: true }); });
    });
  };

  /* Thin progress bar at the top of the page. */
  AM.progress = function (color) {
    var bar = document.createElement('div'); bar.className = 'am-progress';
    if (color) bar.style.background = color;
    document.body.appendChild(bar);
    g.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });
  };

  /* The page's bottom bar on phones slides up once the hero is passed. */
  AM.stickyAfter = function (bar, after) {
    if (!bar || !after) return;
    g.set(bar, { yPercent: 160 });
    ScrollTrigger.create({ trigger: after, start: 'bottom 70%',
      onEnter: function () { g.to(bar, { yPercent: 0, duration: 0.6, ease: 'back.out(1.6)' }); },
      onLeaveBack: function () { g.to(bar, { yPercent: 160, duration: 0.4, ease: 'power2.in' }); } });
  };


  /* Leave CSS transitions on everything except transform, so GSAP and CSS do not fight. */
  AM.noT = function (el) {
    var cs = getComputedStyle(el), tp = cs.transitionProperty;
    if (!tp || tp === 'none') return;
    if (/\ball\b|transform/.test(tp)) {
      el.style.transitionProperty = tp.split(',').map(function (x) { return x.trim(); })
        .map(function (x) { return x === 'all' ? 'opacity, color, background-color, border-color, box-shadow, filter' : x; })
        .filter(function (x) { return x !== 'transform' && x !== 'translate' && x !== 'scale' && x !== 'rotate'; }).join(', ') || 'none';
    }
  };



  /* Whole-page motion for a theme, on top of the theme's own reveals (never replacing them).
     cfg: accent colour, cards (selector to tilt), photos (selector of framed images),
     hero (selector of hero headline), skipWords (selector of headings to leave alone). */
  AM.auto = function (cfg) {
    cfg = cfg || {};
    if (cfg.accent !== false) AM.progress(cfg.accent);

    /* hero headline */
    var h1 = document.querySelector(cfg.hero || 'h1');
    var fancy = function (e) { // gradient-clipped text or its own CSS animation: splitting would break it
      var cs = getComputedStyle(e);
      return /text/.test(cs.webkitBackgroundClip || cs.backgroundClip || '') || /transparent|rgba\(0, 0, 0, 0\)/.test(cs.webkitTextFillColor || '') || (cs.animationName && cs.animationName !== 'none');
    };
    var dynamic = function (h) {
      if (!h || h.id || /typ|rot/i.test(h.className) || h.querySelector('[id],[data-words],[class*="word"],[class*="char"],[class*="line"],[class*="type"]')) return true;
      return fancy(h) || Array.prototype.some.call(h.querySelectorAll('*'), fancy);
    };
    if (h1 && !dynamic(h1)) {
      var w = AM.words(h1);
      g.from(w, { yPercent: 115, opacity: 0, rotate: AM.mobile ? 0 : 3, duration: 0.75, stagger: AM.mobile ? 0.035 : 0.05, delay: 0.15 });
    }
    /* section titles rise word by word when reached */
    $$(cfg.titles || 'main h2, section h2').forEach(function (h) {
      if (h.closest('header,footer,form,[role=dialog]') || dynamic(h) || (cfg.skipWords && h.matches(cfg.skipWords))) return;
      var ws = AM.words(h); if (!ws.length || ws.length > 22) return;
      g.from(ws, { yPercent: 110, opacity: 0, duration: 0.7, stagger: 0.04, scrollTrigger: { trigger: h, start: 'top 88%', once: true } });
    });

    /* framed photos: settle from a zoom, then drift while scrolling */
    var imgs = cfg.photos ? $$(cfg.photos) : $$('main img, section img, .hero img, header ~ * img').filter(function (im) {
      var r = im.getBoundingClientRect(); if (r.width < 260 || r.height < 180) return false;
      if (/logo|vision|mark|icon|sign|png$/i.test(im.getAttribute('src') || '')) return false;
      var p = im.parentElement, cs = p && getComputedStyle(p);
      return cs && (cs.overflow === 'hidden' || cs.overflow === 'clip' || cs.overflowY === 'hidden' || cs.overflowY === 'clip');
    });
    imgs = imgs.filter(function (im, i, a) { return a.indexOf(im) === i && !(cfg.skipImgs && im.matches(cfg.skipImgs)); }).slice(0, 14);
    imgs.forEach(function (im) {
      AM.noT(im);
      var frame = im.parentElement, d = AM.mobile ? 5 : 8, rest = 1 + d / 100 + 0.02;
      g.fromTo(im, { scale: rest + 0.12 }, { scale: rest, duration: 1.6, ease: 'expo.out', scrollTrigger: { trigger: frame, start: 'top 92%', once: true } });
      g.fromTo(im, { yPercent: -d / 2 }, { yPercent: d / 2, ease: 'none', scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    /* WhatsApp logo on every WhatsApp button or link that lacks one */

    /* cards tilt under the mouse; buttons lean toward it; presses on phones */
    var cards = cfg.cards ? $$(cfg.cards) : [];
    cards.forEach(AM.noT);
    if (cards.length) AM.tilt(cards, cfg.tiltMax || 6);
    var btns = $$(cfg.buttons || 'a[class*="btn"], button[class*="btn"], a[href^="tel:"][class], a[href*="wa.me"][class]').filter(function (b) {
      var r = b.getBoundingClientRect(); return r.width > 0 && r.width < 420 && !b.closest('nav');
    });
    btns.forEach(AM.noT);
    AM.magnetic(btns, 0.22);
    AM.press(btns);
    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
  };

  AM.refresh = function () { ScrollTrigger.refresh(); };
  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
