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
    $$(sel).forEach(function (b) {
      var x = g.quickTo(b, 'x', { duration: 0.5, ease: 'power3' }), y = g.quickTo(b, 'y', { duration: 0.5, ease: 'power3' });
      b.addEventListener('pointermove', function (e) {
        var r = b.getBoundingClientRect();
        x((e.clientX - r.left - r.width / 2) * k); y((e.clientY - r.top - r.height / 2) * k);
      });
      b.addEventListener('pointerleave', function () { x(0); y(0); });
    });
  };

  /* Cards tilt in 3D under the pointer, with a soft light following it (mouse only). */
  AM.tilt = function (sel, max) {
    if (!AM.fine) return;
    var m = max || 7;
    $$(sel).forEach(function (c) {
      c.classList.add('am-tilt');
      var rx = g.quickTo(c, 'rotationX', { duration: 0.6, ease: 'power3' }), ry = g.quickTo(c, 'rotationY', { duration: 0.6, ease: 'power3' });
      g.set(c, { transformPerspective: 900 });
      c.addEventListener('pointermove', function (e) {
        var r = c.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        ry((px - 0.5) * m * 2); rx((0.5 - py) * m * 2);
        c.style.setProperty('--mx', (px * 100) + '%'); c.style.setProperty('--my', (py * 100) + '%');
      });
      c.addEventListener('pointerleave', function () { rx(0); ry(0); });
    });
  };

  /* Touch feedback: a quick press on phones, where hover effects do not exist. */
  AM.press = function (sel) {
    if (AM.fine) return;
    $$(sel).forEach(function (b) {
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

  AM.refresh = function () { ScrollTrigger.refresh(); };
  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
