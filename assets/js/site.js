/* 3SL v2 — interactions, motion, language switching and the "How it works" player */
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var WA = '966540791817';
  var C = { precision: '#F11C1C', connect: '#F4B41A', movement: '#F1F11C', growth: '#1CF11C', infra: '#1DEEB3', protect: '#1CDEF1', gold: '#F4B41A' };
  var LINES = [C.precision, C.connect, C.movement, C.growth, C.infra, C.protect];
  var pick = function (a) { return a[Math.random() * a.length | 0]; };
  var lang = document.documentElement.lang === 'ar' ? 'ar' : 'en';
  var T = function () { return window.I18N_JS[lang]; };
  var fmt = function (n) { return Math.round(n).toLocaleString('en-US'); };

  $('#yr').textContent = new Date().getFullYear();

  /* ---------- Word-split headings ---------- */
  function split(el) {
    var i = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            var w = document.createElement('span'); w.className = 'w';
            var s = document.createElement('span'); s.textContent = part; s.style.setProperty('--i', i++);
            w.appendChild(s); frag.appendChild(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) walk(n);
      });
    })(el);
  }

  /* ---------- i18n ---------- */
  var src = new Map();
  $$('[data-i18n]').forEach(function (el) { src.set(el, el.innerHTML); });
  $$('[data-i18n-ph]').forEach(function (el) { src.set(el, el.getAttribute('placeholder')); });

  function applyLang(l, animate) {
    lang = l;
    var dict = (window.I18N[l]) || {};
    document.documentElement.lang = l;
    document.documentElement.dir = l === 'ar' ? 'rtl' : 'ltr';
    $$('[data-i18n]').forEach(function (el) {
      var k = el.getAttribute('data-i18n');
      el.innerHTML = l === 'en' ? src.get(el) : (dict[k] != null ? dict[k] : src.get(el));
      if (el.classList.contains('split')) {
        split(el);
        if (el.classList.contains('in') && animate) { el.classList.remove('in'); void el.offsetWidth; requestAnimationFrame(function () { el.classList.add('in'); }); }
      }
    });
    $$('[data-i18n-ph]').forEach(function (el) {
      var k = el.getAttribute('data-i18n-ph');
      el.setAttribute('placeholder', l === 'en' ? src.get(el) : (dict[k] || src.get(el)));
    });
    $$('.lang button').forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.lang === l)); });
    try { localStorage.setItem('3sl-lang', l); } catch (e) {}
    buildMarquee(); buildMap(); refillFeed(); setCaption();
    document.title = l === 'ar' ? '3SL — توصيل الميل الأخير والدفع عند الاستلام والتخزين في السعودية' : '3SL — Last-Mile, COD & Fulfillment Logistics in Saudi Arabia';
  }
  $$('.lang button').forEach(function (b) {
    b.addEventListener('click', function () { if (b.dataset.lang !== lang) applyLang(b.dataset.lang, true); });
  });

  /* ---------- Marquee ---------- */
  function buildMarquee() {
    var list = T().marquee, html = '';
    for (var r = 0; r < 2; r++) list.forEach(function (c) { html += '<span>' + c + '</span>'; });
    $('#mq').innerHTML = html;
  }

  /* ---------- Coverage map (portal) ---------- */
  var HUBS = [['Riyadh', 46.7, 24.7], ['Jeddah', 39.2, 21.5]];
  var CITY = [['Dammam', 50.1, 26.4], ['Madinah', 39.6, 24.5], ['Abha', 42.5, 18.2], ['Tabuk', 36.6, 28.4], ['Dubai', 55.3, 25.2], ['Doha', 51.5, 25.3, 1], ['Manama', 50.6, 26.2, 2], ['Muscat', 58.4, 23.6], ['Kuwait', 47.9, 29.4], ['Amman', 35.9, 32], ['Karachi', 67, 24.9], ['Lahore', 74.3, 31.5]];
  function proj(lon, lat) { return [(lon - 33) * 11.4 + 10, (34 - lat) * 11.4 + 40]; }
  function buildMap() {
    var map = $('#map'), names = T().mapCities, html = '', rh = '', nh = '';
    for (var gx = 10; gx < 520; gx += 16) for (var gy = 30; gy < 260; gy += 16) html += '<circle cx="' + gx + '" cy="' + gy + '" r="1.2"/>';
    $('.grid', map).innerHTML = html;
    CITY.forEach(function (c, idx) {
      var hub = (c[1] < 43 || c[0] === 'Amman') ? HUBS[1] : HUBS[0];
      var a = proj(hub[1], hub[2]), b = proj(c[1], c[2]);
      var mx = (a[0] + b[0]) / 2, my = Math.min(a[1], b[1]) - 30 - Math.abs(a[0] - b[0]) * .12;
      var id = 'r' + idx;
      rh += '<path id="' + id + '" class="route" d="M' + a[0] + ' ' + a[1] + 'Q' + mx + ' ' + my + ' ' + b[0] + ' ' + b[1] + '"/>';
      if (!reduced) rh += '<circle r="3" class="route-dot"><animateMotion dur="' + (2.4 + Math.random() * 2).toFixed(2) + 's" begin="' + (Math.random() * 2).toFixed(2) + 's" repeatCount="indefinite"><mpath href="#' + id + '"/></animateMotion></circle>';
      var end = b[0] > 440, dy = c[3] === 1 ? 16 : -10, lbl = c[3] === 2 ? '' : (names[c[0]] || c[0]);
      nh += '<g class="nd"><circle class="h" cx="' + b[0] + '" cy="' + b[1] + '" r="5"/><circle class="c" cx="' + b[0] + '" cy="' + b[1] + '" r="4"/><text x="' + (end ? b[0] - 8 : b[0] + 8) + '" y="' + (b[1] + dy) + '" text-anchor="' + (end ? 'end' : 'start') + '">' + lbl + '</text></g>';
    });
    HUBS.forEach(function (h) {
      var p = proj(h[1], h[2]), j = h[0] === 'Jeddah';
      nh += '<g class="nd hub"><circle class="h" cx="' + p[0] + '" cy="' + p[1] + '" r="6"/><circle class="c" cx="' + p[0] + '" cy="' + p[1] + '" r="6"/><text x="' + (j ? p[0] - 12 : p[0] + 10) + '" y="' + (j ? p[1] + 4 : p[1] + 20) + '" text-anchor="' + (j ? 'end' : 'start') + '">' + names[h[0]] + '</text></g>';
    });
    $('#routes', map).innerHTML = rh; $('#nodes', map).innerHTML = nh;
  }

  /* ---------- Live feed ---------- */
  var EVC = [['#0A7FA8', '#E3F6FC'], ['#0B8C76', '#E1FAF2'], ['#0B8C76', '#E1FAF2'], ['#A5740A', '#FDF0CF'], ['#7A7A00', '#FBFBD9'], ['#0B8A0B', '#E5FBE5'], ['#C0201E', '#FDE6E6']];
  var feed = $('#feed'), k = 48213;
  function addRow(anim) {
    var t = T(), e = Math.random() * t.events.length | 0, row = document.createElement('div');
    row.className = 'frow' + (anim ? ' in' : '');
    row.innerHTML = '<div class="fc"><span class="fid">#3SL-' + (k++) + '</span><span class="fcity">' + pick(t.cities) + ' <span>· ' + (Math.random() < .5 ? t.express : t.standard) + '</span></span></div><span class="fev" style="color:' + EVC[e][0] + ';background:' + EVC[e][1] + '">' + t.events[e] + '</span>';
    feed.prepend(row);
    while (feed.children.length > 7) feed.lastChild.remove();
  }
  function refillFeed() { feed.innerHTML = ''; for (var i = 0; i < 7; i++) addRow(false); }

  /* ---------- Loader / boot ---------- */
  function boot() {
    if (document.body.classList.contains('ready')) return;
    document.body.classList.add('ready');
    var h = $('.hero .split'); h.style.setProperty('--base', '1.2s'); h.classList.add('in');
    setTimeout(function () { $('#loader').classList.add('done'); }, reduced ? 0 : 1000);
    setTimeout(function () { $$('.hero-proof [data-count]').forEach(count); }, reduced ? 0 : 2000);
  }
  applyLang(lang, false);
  if (document.readyState === 'complete') boot(); else window.addEventListener('load', boot);
  setTimeout(boot, 3500);

  /* ---------- Reveals & counters ---------- */
  function count(el) {
    if (el._done) return; el._done = true;
    var to = +el.dataset.count, suf = el.dataset.suffix || '', t0 = null, dur = reduced ? 1 : 1800;
    (function step(t) {
      t0 = t0 || t;
      var p = Math.min(1, (t - t0) / dur);
      el.textContent = fmt(to * (1 - Math.pow(1 - p, 4))) + suf;
      if (p < 1) requestAnimationFrame(step);
    })(performance.now());
  }
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      if (e.target.hasAttribute('data-count')) count(e.target);
      $$('[data-count]', e.target).forEach(count);
      io.unobserve(e.target);
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
  $$('.reveal, .split:not(.display), .stats [data-count]').forEach(function (el) { io.observe(el); });

  /* ---------- Nav ---------- */
  var nav = $('#nav');
  var lastY = window.scrollY;
  window.addEventListener('scroll', function () {
    var y = window.scrollY;
    nav.classList.toggle('solid', y > 60);
    if (y < 300) $$('a.active', links).forEach(function (a) { a.classList.remove('active'); });
    // Floating header: tuck away while scrolling down, return on scroll up
    if (Math.abs(y - lastY) > 6) { nav.classList.toggle('hide', y > lastY && y > 400 && !nav.classList.contains('menu')); lastY = y; }
  }, { passive: true });
  var burger = $('#burger'), links = $('#links');
  function closeMenu() { links.classList.remove('open'); nav.classList.remove('menu'); burger.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; }
  burger.addEventListener('click', function () {
    var open = links.classList.toggle('open');
    nav.classList.toggle('menu', open);
    burger.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  });
  $$('a', links).forEach(function (a) { a.addEventListener('click', closeMenu); });
  var navIO = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      $$('a', links).forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id); });
    });
  }, { rootMargin: '-45% 0px -50% 0px' });
  $$('main section[id]').forEach(function (s) { navIO.observe(s); });

  /* ---------- Brand pattern tiles ---------- */
  function tileSVG(kind, color) {
    var s = 'stroke="' + color + '" stroke-width="2.4" fill="none"', f = 'fill="' + C.gold + '"';
    return '<svg viewBox="0 0 100 100">' + ({
      sq: '<rect x="2" y="2" width="96" height="96" ' + s + '/>',
      ci: '<circle cx="50" cy="50" r="47" ' + s + '/>',
      qc: '<path d="M2 98V2a96 96 0 0 1 96 96z" ' + s + '/>',
      dot: '<circle cx="50" cy="50" r="48" ' + f + '/>',
      qf: '<path d="M2 98V2a96 96 0 0 1 96 96z" ' + f + '/>'
    })[kind] + '</svg>';
  }
  var KINDS = ['sq', 'sq', 'ci', 'ci', 'qc', 'qc', 'qc', 'qc', 'dot', 'qf'];
  function fillPattern(root, n) {
    var out = [];
    for (var i = 0; i < n; i++) {
      var t = document.createElement('div'); t.className = 't';
      t._r = (Math.random() * 4 | 0) * 90; t.style.transform = 'rotate(' + t._r + 'deg)';
      t.innerHTML = tileSVG(pick(KINDS), pick(LINES));
      root.appendChild(t); out.push(t);
    }
    return out;
  }
  var heroTiles = fillPattern($('#heroPattern'), Math.ceil(window.innerWidth / 90) * 10);
  fillPattern($('#statsPattern'), 32);
  if (!reduced) setInterval(function () {
    if (document.hidden || window.scrollY > 900) return;
    var t = pick(heroTiles); t._r += 90; t.style.transform = 'rotate(' + t._r + 'deg)';
  }, 420);

  /* ---------- Light / dark theme ---------- */
  var themeBtn = $('#themeBtn'), root = document.documentElement;
  function syncTheme() {
    var dark = root.getAttribute('data-theme') === 'dark';
    themeBtn.setAttribute('aria-pressed', String(dark));
    themeBtn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
  }
  syncTheme();
  themeBtn.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.classList.add('theme-anim');
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('3sl-theme', next); } catch (e) {}
    syncTheme();
    setTimeout(function () { root.classList.remove('theme-anim'); }, 600);
  });

  /* ---------- Hero 3SL mark: clones + parallax ---------- */
  var mark = $('.m-main .mark3');
  if (mark) {
    $$('.m-ghost, .m-left, .about-mark').forEach(function (w) { w.appendChild(mark.cloneNode(true)); });
    var hero = $('.hero');
    if (!reduced && window.matchMedia('(pointer:fine)').matches) hero.addEventListener('mousemove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      hero.style.setProperty('--mx', (x - .5).toFixed(3)); hero.style.setProperty('--my', (y - .5).toFixed(3));
      hero.style.setProperty('--gx', (x * 100).toFixed(1) + '%'); hero.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
    });
  }

  /* ---------- Hero action tabs ---------- */
  var tabs = $('.action-tabs');
  $$('button', tabs).forEach(function (b) {
    b.addEventListener('click', function () {
      $$('button', tabs).forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-selected', String(x === b)); });
      tabs.classList.toggle('q', b.dataset.tab === 'quote');
      $$('.action-form').forEach(function (f) { f.classList.toggle('on', f.dataset.pane === b.dataset.tab); });
      $('.action-form.on input').focus({ preventScroll: true });
    });
  });

  /* ---------- Portal live numbers ---------- */
  var kO = 1284, kD = 1097, kC = 214560;
  setInterval(function () {
    if (document.hidden || reduced) return;
    addRow(true);
    kO += 1 + (Math.random() * 3 | 0); kD += Math.random() < .7 ? 1 : 0; kC += 89 + (Math.random() * 400 | 0);
    $('#kOrders').textContent = fmt(kO); $('#kDel').textContent = fmt(kD); $('#kCod').textContent = fmt(kC);
  }, 1800);

  /* ---------- Bento mini animations ---------- */
  var stops = $$('.mr-stops span'), line = $('.mr-line i'), st = 0;
  function routeStep() {
    stops.forEach(function (s, i) { s.classList.toggle('on', i <= st); });
    line.style.width = (st / (stops.length - 1) * 100) + '%';
    st = (st + 1) % (stops.length + 1);
    if (st === stops.length) setTimeout(function () { st = 0; routeStep(); }, 1600); else setTimeout(routeStep, 1100);
  }
  if (!reduced) routeStep(); else { st = 3; stops.forEach(function (s) { s.classList.add('on'); }); line.style.width = '100%'; }
  var mc = 48920;
  setInterval(function () { if (!document.hidden && !reduced) { mc += 50 + (Math.random() * 300 | 0); $('#miniCod').textContent = fmt(mc); } }, 2200);

  /* ---------- Card tilt & magnetic buttons ---------- */
  if (!reduced && matchMedia('(hover:hover)').matches) {
    $$('.tilt').forEach(function (c) {
      c.addEventListener('mousemove', function (e) {
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        c.style.transform = 'perspective(900px) rotateY(' + x * 6 + 'deg) rotateX(' + -y * 6 + 'deg) translateY(-4px)';
      });
      c.addEventListener('mouseleave', function () { c.style.transform = ''; });
    });
    $$('.magnet').forEach(function (b) {
      b.addEventListener('mousemove', function (e) {
        var r = b.getBoundingClientRect();
        b.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .2 + 'px,' + (e.clientY - r.top - r.height / 2) * .3 + 'px)';
      });
      b.addEventListener('mouseleave', function () { b.style.transform = ''; });
    });
  }

  /* ---------- "How the system works" player ---------- */
  var SCENE = 6000, N = 5, TOTAL = SCENE * N;
  var player = $('#player'), stage = $('#stage'), segs = $$('#segs button'), chaps = $$('#chapters li');
  var time = 0, playing = false, started = false, last = 0, scene = -1, inView = false, userPaused = false;
  function setScene(i, force) {
    if (i === scene && !force) return;
    scene = i;
    stage.setAttribute('data-scene', '-1'); void stage.offsetWidth;   // restart CSS keyframes
    stage.setAttribute('data-scene', String(i));
    chaps.forEach(function (c, j) { c.classList.toggle('on', j === i); });
    setCaption();
  }
  function setCaption() {
    var i = Math.max(0, scene);
    $('#capN').textContent = '0' + (i + 1);
    $('#capT').textContent = T().captions[i];
  }
  function mmss(ms) { var s = Math.floor(ms / 1000); return Math.floor(s / 60) + ':' + ('0' + s % 60).slice(-2); }
  function render() {
    segs.forEach(function (b, j) {
      var p = Math.max(0, Math.min(1, (time - j * SCENE) / SCENE));
      b.firstChild.style.width = (p * 100) + '%';
    });
    $('#ctlTime').textContent = mmss(time) + ' / ' + mmss(TOTAL);
    if (scene === 4) {
      var p = Math.max(0, Math.min(1, (time - 4 * SCENE - 600) / 2000));
      $('#vBal').textContent = fmt(18450 + 249 * 37 * (1 - Math.pow(1 - p, 3)));
    }
  }
  function loop(t) {
    if (!playing) return;
    var dt = last ? Math.min(100, t - last) : 0; last = t;
    time += dt;
    if (time >= TOTAL) { time = 0; }
    setScene(Math.floor(time / SCENE));
    render();
    requestAnimationFrame(loop);
  }
  function play() {
    if (playing) return;
    if (!started) { started = true; stage.classList.add('started'); setScene(Math.floor(time / SCENE), true); }
    playing = true; last = 0;
    stage.classList.remove('paused'); stage.classList.add('playing'); player.classList.add('is-playing');
    requestAnimationFrame(loop);
  }
  function pause() {
    playing = false;
    stage.classList.add('paused'); stage.classList.remove('playing'); player.classList.remove('is-playing');
  }
  function seek(i) { time = i * SCENE; setScene(i, true); render(); userPaused = false; play(); }
  $('#bigPlay').addEventListener('click', function (e) { e.stopPropagation(); userPaused = false; play(); });
  stage.addEventListener('click', function () { if (!started) return play(); if (playing) { userPaused = true; pause(); } else { userPaused = false; play(); } });
  $('#ctlPlay').addEventListener('click', function () { if (playing) { userPaused = true; pause(); } else { userPaused = false; play(); } });
  segs.forEach(function (b, i) { b.addEventListener('click', function () { seek(i); }); });
  chaps.forEach(function (c, i) { $('button', c).addEventListener('click', function () { seek(i); }); });
  new IntersectionObserver(function (es) {
    inView = es[0].isIntersecting;
    if (inView && !userPaused && !reduced) play();
    else if (!inView && playing) pause();
  }, { threshold: 0.55 }).observe(stage);
  stage.setAttribute('data-scene', '-1');
  render();

  /* ---------- Forms → WhatsApp ---------- */
  function wa(text) { window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(text), '_blank', 'noopener'); }
  // TODO: point tracking at the real 3SL tracking system/API once available.
  $('#trackForm').addEventListener('submit', function (e) {
    e.preventDefault(); var v = $('#awb').value.trim(); if (v) wa(T().trackMsg + v);
  });
  $('#miniQuote').addEventListener('submit', function (e) {
    e.preventDefault(); var v = $('#mqPhone').value.trim(); if (v) wa(T().quoteMsg + '\n' + T().f.phone + ': ' + v);
  });
  $('#qaPickup').addEventListener('click', function (e) { e.preventDefault(); wa(T().pickupMsg); });
  $('#quote').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = e.target.elements, L = T().f;
    var svc = $$('input[name=svc]:checked', e.target).map(function (x) { return x.nextElementSibling.textContent; }).join(', ') || '—';
    wa(T().quoteMsg + '\n\n' + L.name + ': ' + f.namedItem('fullname').value + '\n' + L.company + ': ' + (f.namedItem('company').value || '—') + '\n' + L.phone + ': ' + f.namedItem('phone').value + '\n' + L.volume + ': ' + f.namedItem('volume').value + '\n' + L.services + ': ' + svc);
  });
})();
