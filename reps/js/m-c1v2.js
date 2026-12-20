/* care1 (theme c1v2) — motion: a care file that opens and a report that writes itself. */
(function () {
  var AM = window.AfnanMotion;
  if (!AM || !AM.ok) return;
  var g = gsap, $$ = AM.$$, q = function (s) { return document.querySelector(s); };

  AM.progress();

  /* ---------- hero: the file opens ---------- */
  var tl = g.timeline({ defaults: { ease: 'power3.out' } });
  tl.from('.file-tag', { y: 18, opacity: 0, duration: 0.45 })
    .from('.hero-card', { y: 24, duration: 0.7 }, '<');
  var h1 = q('.hero h1');
  var words = AM.words(h1);
  tl.from(words, { yPercent: 115, opacity: 0, rotate: AM.mobile ? 0 : 3, duration: 0.7, stagger: AM.mobile ? 0.035 : 0.05 }, 0.1);
  var ul = q('.hero h1 .g svg path');
  if (ul) { var L = ul.getTotalLength(); g.set(ul, { strokeDasharray: L, strokeDashoffset: L }); tl.to(ul, { strokeDashoffset: 0, duration: 0.9, ease: 'power2.inOut' }, '-=0.2'); }
  if (getComputedStyle(q('.stamp') || document.body).display !== 'none')
    tl.from('.stamp', { scale: 0.3, rotate: -160, opacity: 0, duration: 1, ease: 'back.out(1.8)' }, '-=0.9');
  tl.from('.hero-sub', { y: 18, opacity: 0, duration: 0.7 }, '-=0.6')
    .from('.hero-cta > *', { y: 22, opacity: 0, duration: 0.6, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.45');

  var photo = q('.hero-photo');
  if (photo) {
    var img = photo.querySelector('img');
    tl.fromTo(photo, { clipPath: 'inset(10% 6% 14% 6% round 34px)' }, { clipPath: 'inset(0% 0% 0% 0% round 0px)', duration: 1.5, ease: 'expo.out', clearProps: 'clipPath' }, '-=0.9')
      .fromTo(img, { scale: 1.26 }, { scale: 1.12, duration: 1.8, ease: 'expo.out' }, '<')
      .from('.hero-photo figcaption', { x: 40, opacity: 0, duration: 0.6 }, '-=1')
      .from('.ecg', { x: -40, opacity: 0, duration: 0.6 }, '<');
    // scroll: the photo drifts inside its frame
    g.to(img, { yPercent: AM.mobile ? 4 : 5, ease: 'none', scrollTrigger: { trigger: photo, start: 'top 60%', end: 'bottom top', scrub: true } });
    // mouse: a slow look-around
    if (AM.fine) {
      var px = g.quickTo(img, 'x', { duration: 1.2, ease: 'power3' });
      photo.addEventListener('pointermove', function (e) {
        var r = photo.getBoundingClientRect();
        px((e.clientX - r.left - r.width / 2) / r.width * -26);
      });
      photo.addEventListener('pointerleave', function () { px(0); });
    }
  }

  /* stats strip */
  AM.batch('.stats > div', { y: 26, stagger: 0.08 });
  AM.count('.stats .count');

  /* ---------- section heads: titles rise word by word ---------- */
  $$('.sec-head h2').forEach(function (h) { AM.headline(h, { scroll: true }); });
  $$('.sec-head .kicker, .sec-head p').forEach(function (el) {
    el.classList.add('in');
    g.from(el, { y: 18, opacity: 0, duration: 0.7, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
  });
  $$('.sec-head').forEach(function (s) { s.classList.add('in'); });

  /* ---------- the daily report writes itself ---------- */
  var report = q('.report');
  if (report) {
    report.classList.add('in');
    g.from(report, { y: 50, opacity: 0, duration: 1, scrollTrigger: { trigger: report, start: 'top 85%', once: true } });
    var played = false;
    function playReport() {
      var items = $$('#rCheck li'), vit = $$('#rVitals .vital');
      g.killTweensOf(items.concat(vit));
      g.fromTo(items, { x: 30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, stagger: 0.12, ease: 'power2.out' });
      g.fromTo($$('#rCheck .ok'), { scale: 0 }, { scale: 1, duration: 0.45, stagger: 0.12, ease: 'back.out(3)', delay: 0.15 });
      g.fromTo(vit, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, stagger: 0.08, delay: 0.2 });
      // numbers inside the vitals count up (keeps "/" and "%")
      $$('#rVitals .vital b').forEach(function (b) {
        var txt = b.textContent, nums = txt.match(/\d+/g); if (!nums) return;
        var o = { p: 0 };
        g.to(o, { p: 1, duration: 1.1, delay: 0.3, ease: 'power2.out',
          onUpdate: function () { var i = 0; b.textContent = txt.replace(/\d+/g, function (n) { return Math.round(+nums[i++] * o.p); }); },
          onComplete: function () { b.textContent = txt; } });
      });
    }
    ScrollTrigger.create({ trigger: '#rCheck', start: 'top 80%', once: true, onEnter: function () { played = true; playReport(); } });
    var tabs = q('#tabs');
    if (tabs) tabs.addEventListener('click', function (e) { if (e.target.closest('.tab') && played) setTimeout(playReport, 0); });
  }

  /* ---------- services index ---------- */
  var idx = q('#index');
  if (idx) {
    idx.classList.add('in');
    function rows() { g.fromTo($$('#index .row'), { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, stagger: 0.035, ease: 'power2.out' }); }
    ScrollTrigger.create({ trigger: idx, start: 'top 85%', once: true, onEnter: rows });
    var chips = q('#chips');
    if (chips) chips.addEventListener('click', function (e) { if (e.target.closest('.chip')) setTimeout(rows, 0); });
    g.from('#chips', { y: 16, opacity: 0, duration: 0.6, scrollTrigger: { trigger: '#chips', start: 'top 90%', once: true } });
  }

  /* ---------- photos and banner open from a clip ---------- */
  $$('.split .ph').forEach(function (ph, i) {
    ph.classList.add('in');
    AM.photo(ph, { from: i ? 'inset(18% 0% 0% 0% round 26px)' : 'inset(0% 0% 18% 0% round 26px)', delay: i * 0.12 });
    var cap = ph.querySelector('.cap');
    if (cap) g.from(cap.children, { y: 24, opacity: 0, duration: 0.7, stagger: 0.1, scrollTrigger: { trigger: ph, start: 'top 75%', once: true } });
  });
  var banner = q('.banner');
  if (banner) {
    banner.classList.add('in');
    AM.photo(banner, { from: 'inset(6% 14% 6% 14% round 40px)', drift: AM.mobile ? 6 : 12 });
    AM.headline(banner.querySelector('h2'), { scroll: true });
    g.from(banner.querySelectorAll('.over p, .over .btn'), { y: 22, opacity: 0, duration: 0.7, stagger: 0.12, scrollTrigger: { trigger: banner, start: 'top 70%', once: true } });
  }

  /* ---------- programs ---------- */
  function progsIn() { AM.tilt('.prog', 6); }
  AM.batch('.progs .prog', { y: 40, stagger: 0.12 });
  progsIn();
  var progs = q('#progs');
  if (progs) new MutationObserver(function () { g.set('.prog', { opacity: 1, y: 0 }); progsIn(); }).observe(progs, { childList: true });

  /* ---------- areas: pins drop in ---------- */
  var areas = q('#areasList');
  if (areas) {
    areas.classList.add('in');
    ScrollTrigger.create({ trigger: areas, start: 'top 88%', once: true, onEnter: function () {
      g.from('#areasList .area', { y: -26, opacity: 0, duration: 0.6, stagger: 0.04, ease: 'back.out(2.2)' });
    } });
  }

  /* ---------- steps: numbers flip in, one after another ---------- */
  AM.batch('.steps .step', { y: 36, stagger: 0.14 });
  $$('.steps .step .n').forEach(function (n, i) {
    g.from(n, { rotationY: 180, scale: 0.6, duration: 0.9, delay: i * 0.14, ease: 'back.out(1.7)', scrollTrigger: { trigger: '.steps', start: 'top 85%', once: true } });
  });
  AM.tilt('.step', 5);

  /* ---------- faq + booking ---------- */
  AM.batch('#faqList', { y: 30 });
  var book = q('.book');
  if (book) {
    book.classList.add('in');
    g.from('.book-side', { x: 60, opacity: 0, duration: 1, scrollTrigger: { trigger: book, start: 'top 80%', once: true } });
    g.from('#form > *', { y: 22, opacity: 0, duration: 0.5, stagger: 0.06, scrollTrigger: { trigger: book, start: 'top 75%', once: true } });
    g.from('.book-side li', { x: 24, opacity: 0, duration: 0.5, stagger: 0.08, scrollTrigger: { trigger: '.book-side ul', start: 'top 88%', once: true } });
  }

  /* any .reveal left untouched still gets a gentle entrance */
  AM.batch($$('.reveal').filter(function (e) { return !e.classList.contains('in'); }), { y: 30 });

  /* ---------- buttons ---------- */
  AM.magnetic('.btn-g, .btn-o', 0.25);
  AM.press('.btn, .tab, .chip, .area, .prog');
  AM.stickyAfter(q('.sticky'), q('.hero'));
})();
