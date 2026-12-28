/* 3SL — scroll-driven timeline.
   A road draws itself down the page as you scroll; a courier icon rides its tip; each stop pops, pulses and
   slides its card in when the road reaches it. Content comes from content/shared.json via build.mjs. */
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fmt = function (n) { return Math.round(n).toLocaleString('en-US'); };
  Array.prototype.forEach.call(document.querySelectorAll('.tl'), init);

  function init(tl) {
    var track = tl.querySelector('.tl-track');
    var items = Array.prototype.slice.call(tl.querySelectorAll('.tl-item')).map(function (el) {
      return { el: el, node: el.querySelector('.tl-node'), year: el.querySelector('.tl-year'), done: false };
    });
    var counters = Array.prototype.slice.call(tl.querySelectorAll('[data-tl-count]'));

    function countUp(el) {
      if (el._done) return; el._done = true;
      var to = +el.getAttribute('data-tl-count'), suf = el.getAttribute('data-suffix') || '', t0 = null, dur = reduced ? 1 : 1600;
      (function step(t) {
        t0 = t0 || t;
        var p = Math.min(1, (t - t0) / dur);
        el.textContent = fmt(to * (1 - Math.pow(1 - p, 4))) + suf;
        if (p < 1) requestAnimationFrame(step);
      })(performance.now());
    }

    if (reduced) {
      tl.classList.add('static');
      counters.forEach(countUp);
      return;
    }

    tl.classList.add('is-anim');
    var cur = 0, target = 0, raf = 0, ticking = false;

    function measure() {
      if (!track.offsetParent) return;
      var r = track.getBoundingClientRect(), vh = window.innerHeight;
      var anchor = vh * 0.58;                               // the "reading line" the road follows
      var th = r.height;
      target = Math.max(0, Math.min(th, anchor - r.top));
      tl.style.setProperty('--th', th + 'px');
      // parallax for the ghost years
      items.forEach(function (it) {
        if (!it.year) return;
        var ir = it.el.getBoundingClientRect();
        var d = (ir.top + ir.height / 2 - vh / 2) / vh;      // -1 … 1
        it.year.style.setProperty('--par', (d * -46).toFixed(1) + 'px');
      });
    }

    function frame() {
      raf = 0;
      if (!track.offsetParent) return;                         // page is hidden (all-in-one edition)
      cur += (target - cur) * 0.14;                           // ease the road toward the scroll position
      if (Math.abs(target - cur) < 0.4) cur = target;
      tl.style.setProperty('--fill', cur.toFixed(1) + 'px');
      var trackTop = track.getBoundingClientRect().top;
      items.forEach(function (it) {
        var nr = it.node.getBoundingClientRect();
        var y = nr.top + nr.height / 2 - trackTop;           // node centre along the road
        var on = cur >= y - 2;
        if (on !== it.el.classList.contains('on')) {
          it.el.classList.toggle('on', on);
          if (on) Array.prototype.forEach.call(it.el.querySelectorAll('[data-tl-count]'), countUp);
        }
      });
      if (cur !== target) raf = requestAnimationFrame(frame);
    }

    function onScroll() {
      if (ticking) return; ticking = true;
      requestAnimationFrame(function () { ticking = false; measure(); if (!raf) raf = requestAnimationFrame(frame); });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    window.addEventListener('load', onScroll);
    // language switch / font load can change heights
    if (window.ResizeObserver) new ResizeObserver(onScroll).observe(tl);
    onScroll();

  }
})();
