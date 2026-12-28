/* 3S Logistics — language engine (EN / AR).
   Self-contained: does NOT depend on main.js. English text lives in the HTML;
   elements carry data-i18n / data-i18n-ph keys that map into window.I18N.ar
   (defined in i18n.js + i18n-generated.js). Toggling to Arabic sets dir="rtl",
   lang="ar", swaps text, and remembers the choice in localStorage.
   On English it restores the original HTML, so nothing is lost. */
(function () {
  'use strict';
  if (!window.I18N) window.I18N = { ar: {} };

  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var src = new Map();      // original (English) HTML per element
  var srcPh = new Map();    // original placeholder per element
  var lang = 'en';

  // Snapshot the English source once, before any switching.
  $$('[data-i18n]').forEach(function (el) { src.set(el, el.innerHTML); });
  $$('[data-i18n-ph]').forEach(function (el) { srcPh.set(el, el.getAttribute('placeholder') || ''); });

  function applyLang(l) {
    lang = l;
    var dict = window.I18N[l] || {};
    var de = document.documentElement;
    de.lang = l;
    de.dir = (l === 'ar') ? 'rtl' : 'ltr';
    document.body && document.body.classList.toggle('is-ar', l === 'ar');

    $$('[data-i18n]').forEach(function (el) {
      var k = el.getAttribute('data-i18n');
      if (l === 'en') { el.innerHTML = src.get(el); }
      else { el.innerHTML = (dict[k] != null ? dict[k] : src.get(el)); }
    });
    $$('[data-i18n-ph]').forEach(function (el) {
      var k = el.getAttribute('data-i18n-ph');
      el.setAttribute('placeholder', l === 'en' ? srcPh.get(el) : (dict[k] != null ? dict[k] : srcPh.get(el)));
    });
    // reflect state on the toggle buttons
    $$('.lang button, [data-lang]').forEach(function (b) {
      if (b.dataset && b.dataset.lang) b.setAttribute('aria-pressed', String(b.dataset.lang === l));
    });
    try { localStorage.setItem('3sl-lang', l); } catch (e) {}
    // let other scripts (e.g. the JS-driven journey panel) re-render for the new language
    try { document.dispatchEvent(new CustomEvent('langchange', { detail: { lang: l } })); } catch (e) {}
  }

  // Wire up any language buttons (data-lang="en" / data-lang="ar").
  $$('[data-lang]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault();
      if (b.dataset.lang !== lang) applyLang(b.dataset.lang);
    });
  });

  // Restore the saved choice (default English).
  var saved = 'en';
  try { saved = localStorage.getItem('3sl-lang') || 'en'; } catch (e) {}
  applyLang(saved === 'ar' ? 'ar' : 'en');
})();
