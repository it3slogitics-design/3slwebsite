/* 3SL all-in-one edition — tiny hash router + live SEO updater.
   Reads the editable <script id="seo-data"> block and, on every page change, updates <title>, meta description,
   canonical, Open Graph / Twitter tags and the JSON-LD. Pages live in <div class="spa-page" data-route="…">. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var SEO = {};
  try { SEO = JSON.parse($('#seo-data').textContent); } catch (e) { console.warn('seo-data is not valid JSON', e); }
  var WA = '966540791817';

  /* inline images (kept once in window.ASSETS) */
  $$('[data-asset]').forEach(function (i) { var a = window.ASSETS && window.ASSETS[i.getAttribute('data-asset')]; if (a) i.src = a; });
  var icon = document.createElement('link'); icon.rel = 'icon'; icon.href = (window.ASSETS || {})['mark.png'] || ''; document.head.appendChild(icon);

  /* word-split the headings on inner pages (home headings are split by site.js) */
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
  $$('.spa-page:not([data-route=""]) .split').forEach(function (el) { if (!el.querySelector('.w') && !el.hasAttribute('data-i18n')) split(el); });

  /* steps line draws when visible */
  var stepsIO = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); stepsIO.unobserve(e.target); } });
  }, { threshold: 0.2 });
  $$('.steps').forEach(function (el) { stepsIO.observe(el); });

  /* SEO head updater */
  function meta(sel, create) {
    var el = $(sel); if (!el && create) { el = create(); document.head.appendChild(el); } return el;
  }
  function setMeta(name, val, attr) {
    attr = attr || 'name';
    var el = meta('meta[' + attr + '="' + name + '"]', function () { var m = document.createElement('meta'); m.setAttribute(attr, name); return m; });
    el.setAttribute('content', val);
  }
  function abs(path) { return (SEO.site.url || '').replace(/\/$/, '') + '/' + (path ? path + '/' : ''); }
  function applySEO(path) {
    var e = (SEO.pages || {})[path];
    if (!e) { document.title = 'Page not found | 3SL Logistics'; setMeta('robots', 'noindex'); return; }
    document.title = e.title;
    setMeta('description', e.description);
    setMeta('robots', e.noindex ? 'noindex,follow' : 'index,follow,max-image-preview:large');
    var can = meta('link[rel="canonical"]', function () { var l = document.createElement('link'); l.rel = 'canonical'; return l; });
    can.href = abs(path);
    var t = (e.og && e.og.title) || e.title, d = (e.og && e.og.description) || e.description, img = (e.og && e.og.image) || SEO.site.ogImage;
    setMeta('og:title', t, 'property'); setMeta('og:description', d, 'property'); setMeta('og:url', abs(path), 'property'); setMeta('og:image', img, 'property');
    setMeta('twitter:title', t); setMeta('twitter:description', d); setMeta('twitter:image', img);
    $$('script[type="application/ld+json"]').forEach(function (s) { s.remove(); });
    var g = (SEO.schema || {})[path];
    if (g) { var s = document.createElement('script'); s.type = 'application/ld+json'; s.textContent = JSON.stringify({ '@context': 'https://schema.org', '@graph': g }); document.head.appendChild(s); }
  }

  /* router */
  var routes = $$('.spa-page'), cur = null;
  function routeFromHash() {
    var h = location.hash;
    if (!h || h === '#') return '';
    if (h.indexOf('#/') !== 0) return null;                  // in-page anchor, e.g. #contact
    return h.slice(2).replace(/\/+$/, '');
  }
  function show(path, first) {
    var found = routes.filter(function (r) { return r.getAttribute('data-route') === path; })[0];
    if (!found) { path = '404'; found = routes[routes.length - 1]; }
    routes.forEach(function (r) { r.hidden = r !== found; });
    cur = path;
    applySEO(path);
    // nav state
    var key = path.split('/')[0];
    $$('#links a').forEach(function (a) {
      var h = a.getAttribute('href') || '';
      if (h === '#/' + key && key) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
    var burger = $('#burger'), links = $('#links'), nav = $('#nav');
    if (links) links.classList.remove('open'); if (nav) { nav.classList.remove('menu'); nav.classList.remove('hide'); } if (burger) burger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    if (!first) { window.scrollTo(0, 0); }
    // heading entrance on inner pages
    var h1 = $('.ph .split', found);
    if (h1 && !h1.classList.contains('in')) { h1.style.setProperty('--base', '.15s'); requestAnimationFrame(function () { requestAnimationFrame(function () { h1.classList.add('in'); }); }); }
    // make timelines / observers re-measure now that the page is visible
    setTimeout(function () { window.dispatchEvent(new Event('resize')); window.dispatchEvent(new Event('scroll')); }, 30);
  }
  function onHash() {
    var p = routeFromHash();
    if (p === null) return;                                  // anchor link: let the browser scroll within the current page
    if (p !== cur) show(p, false);
  }
  window.addEventListener('hashchange', onHash);
  var start = routeFromHash();
  document.documentElement.style.scrollBehavior = 'auto';
  show(start === null ? '' : start, true);
  setTimeout(function () { document.documentElement.style.scrollBehavior = ''; }, 100);

  /* forms on inner pages → WhatsApp (home forms are handled by site.js) */
  function wa(text) { window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(text), '_blank', 'noopener'); }
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.id === 'trackForm2') { e.preventDefault(); var v = $('#awb2').value.trim(); if (v) wa('Hello 3SL, please share the status of my shipment: ' + v); }
    if (f.id === 'quote2') {
      e.preventDefault(); var el = f.elements;
      var svc = $$('input[name=svc]:checked', f).map(function (x) { return x.nextElementSibling.textContent; }).join(', ') || '—';
      wa('Hello 3SL, I would like a quote.\n\nName: ' + el.namedItem('fullname').value + '\nCompany: ' + (el.namedItem('company').value || '—') + '\nPhone: ' + el.namedItem('phone').value + '\nMonthly orders: ' + el.namedItem('volume').value + '\nServices: ' + svc);
    }
  });

  /* magnetic buttons on inner pages */
  if (!reduced && matchMedia('(hover:hover)').matches) {
    $$('.spa-page:not([data-route=""]) .magnet').forEach(function (b) {
      b.addEventListener('mousemove', function (e) {
        var r = b.getBoundingClientRect();
        b.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .2 + 'px,' + (e.clientY - r.top - r.height / 2) * .3 + 'px)';
      });
      b.addEventListener('mouseleave', function () { b.style.transform = ''; });
    });
  }
})();
