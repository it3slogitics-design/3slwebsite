/* 3SL — shared behaviour for the generated inner pages (nav, theme, reveals, counters, forms). */
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ROOT = document.body.getAttribute('data-root') || './';
  var WA = document.body.getAttribute('data-wa') || '966540791817';
  var fmt = function (n) { return Math.round(n).toLocaleString('en-US'); };

  var yr = $('#yr'); if (yr) yr.textContent = new Date().getFullYear();

  /* ---------- Word-split headings (same effect as the home page) ---------- */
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
  $$('.split').forEach(split);
  var h1 = $('.ph .split');
  if (h1) { h1.style.setProperty('--base', '.15s'); requestAnimationFrame(function () { requestAnimationFrame(function () { h1.classList.add('in'); }); }); }

  /* ---------- Reveals, counters, steps line ---------- */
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
  $$('.reveal, .steps, .split:not(.display), .stats [data-count]').forEach(function (el) { io.observe(el); });

  /* ---------- Nav ---------- */
  var nav = $('#nav'), burger = $('#burger'), links = $('#links'), lastY = window.scrollY;
  window.addEventListener('scroll', function () {
    var y = window.scrollY;
    nav.classList.toggle('solid', y > 60);
    if (Math.abs(y - lastY) > 6) { nav.classList.toggle('hide', y > lastY && y > 400 && !nav.classList.contains('menu')); lastY = y; }
  }, { passive: true });
  function closeMenu() { links.classList.remove('open'); nav.classList.remove('menu'); burger.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; }
  burger.addEventListener('click', function () {
    var open = links.classList.toggle('open');
    nav.classList.toggle('menu', open);
    burger.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  });
  $$('a', links).forEach(function (a) { a.addEventListener('click', closeMenu); });

  /* ---------- Theme ---------- */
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

  /* ---------- Language: Arabic lives on the home page for now ---------- */
  $$('.lang button').forEach(function (b) {
    b.addEventListener('click', function () {
      if (b.dataset.lang === 'ar') {
        try { localStorage.setItem('3sl-lang', 'ar'); } catch (e) {}
        location.href = ROOT + '?lang=ar';
      }
    });
  });

  /* ---------- Card tilt & magnetic buttons ---------- */
  if (!reduced && matchMedia('(hover:hover)').matches) {
    $$('.magnet').forEach(function (b) {
      b.addEventListener('mousemove', function (e) {
        var r = b.getBoundingClientRect();
        b.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .2 + 'px,' + (e.clientY - r.top - r.height / 2) * .3 + 'px)';
      });
      b.addEventListener('mouseleave', function () { b.style.transform = ''; });
    });
  }

  /* ---------- Forms → WhatsApp ---------- */
  function wa(text) { window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(text), '_blank', 'noopener'); }
  var trackForm = $('#trackForm');
  if (trackForm) trackForm.addEventListener('submit', function (e) {
    e.preventDefault(); var v = $('#awb').value.trim(); if (v) wa('Hello 3SL, please share the status of my shipment: ' + v);
  });
  var quote = $('#quote');
  if (quote) quote.addEventListener('submit', function (e) {
    e.preventDefault();
    var f = e.target.elements;
    var svc = $$('input[name=svc]:checked', e.target).map(function (x) { return x.nextElementSibling.textContent; }).join(', ') || '—';
    wa('Hello 3SL, I would like a quote.\n\nName: ' + f.namedItem('fullname').value + '\nCompany: ' + (f.namedItem('company').value || '—') + '\nPhone: ' + f.namedItem('phone').value + '\nMonthly orders: ' + f.namedItem('volume').value + '\nServices: ' + svc);
  });
})();
