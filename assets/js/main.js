/* ============================================================
   3S LOGISTICS — scroll-driven animation + visualizations
   No dependencies. Everything below is vanilla JS.
   ============================================================ */
(function () {
  'use strict';

  // Site root, worked out from this file's own address, so forms also work on /ar/ pages.
  const ROOT = new URL('../../', document.currentScript.src).href;

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const NS = 'http://www.w3.org/2000/svg';
  const $ = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
  const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
  const el = (tag, attrs, parent) => {
    const n = document.createElementNS(NS, tag);
    for (const k in attrs) n.setAttribute(k, attrs[k]);
    if (parent) parent.appendChild(n);
    return n;
  };
  const num = n => n.toLocaleString('en-US');

  /* ---------- scroll bus: one rAF-throttled listener ---------- */
  const scrollFns = [];
  let ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => { scrollFns.forEach(f => f()); ticking = false; });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);

  /* ---------- progress bar, nav state, back-to-top ---------- */
  (function chrome() {
    const bar = $('#progress'), nav = $('#nav'), top = $('#toTop');
    scrollFns.push(() => {
      const y = window.scrollY;
      const max = document.documentElement.scrollHeight - window.innerHeight;
      bar.style.width = (max > 0 ? (y / max) * 100 : 0) + '%';
      nav.classList.toggle('is-scrolled', y > 30);
      top.classList.toggle('is-on', y > window.innerHeight * 0.8);
    });
    top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }));

    const toggle = $('#navToggle'), links = $('#navLinks');
    toggle.addEventListener('click', () => {
      const open = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
    $$('a', links).forEach(a => a.addEventListener('click', () => {
      links.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    }));

    const map = new Map($$('[data-nav]').map(a => [a.getAttribute('href').slice(1), a]));
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        const a = map.get(e.target.id);
        if (a && e.isIntersecting) { map.forEach(x => x.classList.remove('is-active')); a.classList.add('is-active'); }
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    map.forEach((a, id) => { const s = document.getElementById(id); if (s) io.observe(s); });
  })();

  /* ---------- custom cursor ---------- */
  (function cursor() {
    const dot = $('#cursor'), ring = $('#cursorRing');
    if (!dot || !window.matchMedia('(hover: hover) and (pointer: fine)').matches || reduced) return;
    let x = 0, y = 0, rx = 0, ry = 0, raf;
    window.addEventListener('pointermove', e => {
      x = e.clientX; y = e.clientY;
      dot.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
      if (!raf) loop();
    });
    function loop() {
      rx += (x - rx) * 0.18; ry += (y - ry) * 0.18;
      ring.style.transform = `translate(${rx}px, ${ry}px) translate(-50%, -50%)`;
      raf = requestAnimationFrame(loop);
    }
    document.addEventListener('pointerover', e => {
      ring.classList.toggle('is-hover', !!e.target.closest('a, button, .card, .feature, .value, .lanes li, .hit, .node'));
    });
  })();

  /* ---------- hero: split headline into letters ---------- */
  (function heroTitle() {
    const title = $('#heroTitle');
    if (!title) return;
    const mk = (ch, i, l) => {
      const s = document.createElement('span');
      s.className = 'ch' + (ch === ' ' ? ' sp' : '');
      s.textContent = ch === ' ' ? ' ' : ch;
      s.style.setProperty('--i', i); s.style.setProperty('--l', l);
      return s;
    };
    // Arabic letters must stay joined, so Arabic is split by word, not by letter.
    const parts = t => document.documentElement.lang === 'ar' ? t.split(/( )/).filter(Boolean) : [...t];
    $$('.line', title).forEach((line, l) => {
      let i = 0; const frag = document.createDocumentFragment();
      Array.from(line.childNodes).forEach(node => {
        if (node.nodeType === 3) parts(node.textContent).forEach(ch => frag.appendChild(mk(ch, i++, l)));
        else if (node.nodeType === 1) {
          const c = node.cloneNode(false);
          parts(node.textContent).forEach(ch => c.appendChild(mk(ch, i++, l)));
          frag.appendChild(c);
        }
      });
      line.textContent = ''; line.appendChild(frag);
    });
    const go = () => setTimeout(() => title.classList.add('in'), 30);
    const hero = $('#hero');
    if (hero && hero.classList.contains('is-ready')) go(); else document.addEventListener('introdone', go, { once: true });
    setTimeout(go, 4500);
  })();

  /* ---------- hero: canvas route network ---------- */
  (function heroNet() {
    const c = $('#net');
    if (!c || reduced) return;
    const ctx = c.getContext('2d');
    const R = 150;
    let w = 0, h = 0, nodes = [], packets = [], running = false, raf = 0, lastSpawn = 0;
    let mx = 0, my = 0, tx = 0, ty = 0;

    function resize() {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = c.clientWidth; h = c.clientHeight;
      c.width = w * dpr; c.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      seed();
    }
    function seed() {
      const n = Math.round(clamp(w * h / 24000, 26, 64));
      nodes = [];
      for (let i = 0; i < n; i++) nodes.push({
        x: Math.random() * w, y: Math.random() * h,
        vx: (Math.random() - .5) * .3, vy: (Math.random() - .5) * .3,
        r: Math.random() * 1.5 + 1, hub: Math.random() < .14
      });
      packets = [];
    }
    const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);
    function spawn() {
      if (packets.length > 14 || !nodes.length) return;
      const a = nodes[(Math.random() * nodes.length) | 0];
      const near = nodes.filter(b => b !== a && dist(a, b) < R);
      if (!near.length) return;
      const b = near[(Math.random() * near.length) | 0];
      packets.push({ a, b, t: 0, sp: .005 + Math.random() * .007 });
    }
    function frame(ts) {
      if (!running) return;
      if (ts - lastSpawn > 260) { spawn(); lastSpawn = ts; }
      mx += (tx - mx) * .05; my += (ty - my) * .05;
      ctx.clearRect(0, 0, w, h);
      ctx.save();
      ctx.translate(mx * 22, my * 14);
      for (const n of nodes) {
        n.x += n.vx; n.y += n.vy;
        if (n.x < -20) n.x = w + 20; else if (n.x > w + 20) n.x = -20;
        if (n.y < -20) n.y = h + 20; else if (n.y > h + 20) n.y = -20;
      }
      ctx.lineWidth = 1;
      for (let i = 0; i < nodes.length; i++) for (let j = i + 1; j < nodes.length; j++) {
        const a = nodes[i], b = nodes[j], d = dist(a, b);
        if (d > R) continue;
        ctx.strokeStyle = `rgba(255,255,255,${(1 - d / R) * .22})`;
        ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
      }
      for (const n of nodes) {
        if (n.hub) {
          ctx.fillStyle = 'rgba(245,168,0,.18)';
          ctx.beginPath(); ctx.arc(n.x, n.y, n.r * 5, 0, Math.PI * 2); ctx.fill();
          ctx.fillStyle = '#f5a800';
          ctx.beginPath(); ctx.arc(n.x, n.y, n.r * 1.7, 0, Math.PI * 2); ctx.fill();
        } else {
          ctx.fillStyle = 'rgba(200,206,240,.8)';
          ctx.beginPath(); ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2); ctx.fill();
        }
      }
      for (let i = packets.length - 1; i >= 0; i--) {
        const p = packets[i]; p.t += p.sp;
        if (p.t >= 1 || dist(p.a, p.b) > R * 1.3) { packets.splice(i, 1); continue; }
        const x = p.a.x + (p.b.x - p.a.x) * p.t, y = p.a.y + (p.b.y - p.a.y) * p.t;
        const t0 = Math.max(0, p.t - .18);
        const x0 = p.a.x + (p.b.x - p.a.x) * t0, y0 = p.a.y + (p.b.y - p.a.y) * t0;
        const grad = ctx.createLinearGradient(x0, y0, x, y);
        grad.addColorStop(0, 'rgba(245,168,0,0)'); grad.addColorStop(1, 'rgba(255,211,107,.95)');
        ctx.strokeStyle = grad; ctx.lineWidth = 2;
        ctx.beginPath(); ctx.moveTo(x0, y0); ctx.lineTo(x, y); ctx.stroke();
        ctx.fillStyle = '#ffd36b'; ctx.shadowColor = '#f5a800'; ctx.shadowBlur = 10;
        ctx.beginPath(); ctx.arc(x, y, 2.4, 0, Math.PI * 2); ctx.fill();
        ctx.shadowBlur = 0;
      }
      ctx.restore();
      raf = requestAnimationFrame(frame);
    }
    function start() { if (running) return; running = true; raf = requestAnimationFrame(frame); }
    function stop() { running = false; cancelAnimationFrame(raf); }
    window.addEventListener('pointermove', e => { tx = e.clientX / window.innerWidth - .5; ty = e.clientY / window.innerHeight - .5; }, { passive: true });
    let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(resize, 150); });
    new IntersectionObserver(es => es.forEach(e => e.isIntersecting ? start() : stop())).observe(c);
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    resize(); start();
  })();

  /* ---------- reveal on scroll (observer + scroll safety net) ---------- */
  (function reveal() {
    let pending = $$('[data-reveal]');
    if (reduced) { pending.forEach(i => i.classList.add('in')); return; }
    const show = n => { n.classList.add('in'); pending = pending.filter(p => p !== n); };
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
    pending.forEach(i => io.observe(i));
    scrollFns.push(() => {
      if (!pending.length) return;
      const vh = window.innerHeight;
      const atBottom = window.scrollY + vh >= document.documentElement.scrollHeight - 4;
      pending.slice().forEach(n => {
        const r = n.getBoundingClientRect();
        if (atBottom || (r.top < vh * .92 && r.bottom > 0)) { show(n); io.unobserve(n); }
      });
    });
  })();

  /* ---------- counters ---------- */
  (function counters() {
    const fmt = (v, dec, sep) => sep ? num(Math.round(v)) : v.toFixed(dec);
    function run(n) {
      const end = parseFloat(n.dataset.count), dec = +n.dataset.decimals || 0, sep = n.dataset.sep === '1';
      if (reduced) { n.textContent = fmt(end, dec, sep); return; }
      const t0 = performance.now(), dur = 1900;
      (function tick(now) {
        const p = clamp((now - t0) / dur, 0, 1), e = 1 - Math.pow(2, -10 * p);
        n.textContent = fmt(end * e, dec, sep);
        if (p < 1) requestAnimationFrame(tick); else n.textContent = fmt(end, dec, sep);
      })(t0);
    }
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } }), { threshold: .5 });
    $$('[data-count]').forEach(n => io.observe(n));
  })();

  /* ---------- 3D tilt cards ---------- */
  (function tilt() {
    if (reduced) return;
    $$('.tilt').forEach(card => {
      card.addEventListener('pointermove', e => {
        if (e.pointerType !== 'mouse' || !card.classList.contains('in')) return;
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        card.style.setProperty('--mx', (x * 100) + '%'); card.style.setProperty('--my', (y * 100) + '%');
        card.style.transform = `perspective(900px) rotateX(${(.5 - y) * 8}deg) rotateY(${(x - .5) * 10}deg) translateY(-4px)`;
      });
      card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
  })();

  /* ---------- background words + showcase video parallax ---------- */
  // (function parallax() {
  //   const words = $$('[data-scroll-x]'), vid = $('#showcaseVideo');
  //   if (reduced) return;
  //   scrollFns.push(() => {
  //     const vh = window.innerHeight;
  //     words.forEach(wd => {
  //       const r = wd.parentElement.getBoundingClientRect();
  //       if (r.bottom < 0 || r.top > vh) return;
  //       const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
  //       const x = (p - .5) * parseFloat(wd.dataset.scrollX) * window.innerWidth;
  //       wd.style.transform = `translateX(calc(-50% + ${x.toFixed(1)}px))`;
  //     });
  //     if (vid) {
  //       const r = vid.parentElement.getBoundingClientRect();
  //       if (r.bottom > 0 && r.top < vh) {
  //         const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
  //         vid.style.setProperty('--vs', (1.25 - p * .2).toFixed(3));
  //       }
  //     }
  //   });
  // })();

  /* ---------- journey: pinned scroll scrub (shelf → out for delivery) ---------- */
  (function journey() {
    const track = $('#journeyTrack'), svg = $('#journeySvg');
    if (!track || !svg) return;
    const route = $('#routeBase'), drawn = $('#routeDrawn'), parcel = $('#parcel'), stage = $('.journey__stage', track);
    const pOpen = $('#parcelOpen'), pClosed = $('#parcelClosed'), pLabel = $('#parcelLabel');
    const scaleOut = $('#scaleOut'), labelOut = $('#labelOut'), van = $('#van'), vanDoor = $('#vanDoor'), vanText = $('#vanText'), speed = $('#speed'), outSign = $('#outSign');
    const wheels = $$('#van .wheel');
    const panel = $('#journeyPanel'), jStep = $('#jStep'), jTitle = $('#jTitle'), jText = $('#jText'), jWhere = $('#jWhere'), jMode = $('#jMode'), jBar = $('#jBar');
    const L = route.getTotalLength();
    const lenAtX = x => { let lo = 0, hi = L; for (let i = 0; i < 26; i++) { const mid = (lo + hi) / 2; if (route.getPointAtLength(mid).x < x) lo = mid; else hi = mid; } return (lo + hi) / 2; };
    const ease = t => t < .5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
    const q = (p, d) => clamp((p - d[0]) / (d[1] - d[0]), 0, 1);

    const steps = [
      { x: 120, dwell: [0, .08], label: 'Pick from shelf', mode: 'PICK', where: '3SL warehouse · Riyadh', title: 'Picked from the shelf', text: 'Your stock lives in our Saudi warehouses for free. When an order lands, the team picks the item from its bin within minutes.',
        ar: { label: 'الانتقاء من الرف', mode: 'انتقاء', where: 'مستودع 3S · الرياض', title: 'الانتقاء من الرف', text: 'مخزونك محفوظ مجاناً في مستودعاتنا بالسعودية. وعند وصول أي طلب، يلتقط الفريق المنتج من مكانه خلال دقائق.' } },
      { x: 398, dwell: [.22, .36], label: 'Pack', mode: 'PACK', where: 'Packing station', title: 'Packed & sealed', text: 'Packed in the right box with protective fill and sealed with 3SL tape. Fragile and pharma items get special handling.',
        ar: { label: 'التغليف', mode: 'تغليف', where: 'محطة التغليف', title: 'التغليف والإغلاق', text: 'يُغلّف في الصندوق المناسب مع حشوة واقية ويُختم بشريط 3S. وتحظى المنتجات القابلة للكسر والدوائية بمناولة خاصة.' } },
      { x: 620, dwell: [.46, .58], label: 'Weigh', mode: 'WEIGH', where: 'Scale · 2.40 kg', title: 'Weighed & measured', text: 'Exact weight and dimensions are captured automatically. That sets the shipping rate, so you never overpay.',
        ar: { label: 'الوزن', mode: 'وزن', where: 'الميزان · ٢٫٤٠ كجم', title: 'الوزن والقياس', text: 'يُحسب الوزن والأبعاد تلقائياً بدقة، فيُحدَّد سعر الشحن ولا تدفع أكثر مما يلزم.' } },
      { x: 820, dwell: [.66, .78], label: 'Label & scan', mode: 'LABEL', where: 'Scan arch', title: 'Labelled & scanned', text: 'The shipping label prints and the parcel is scanned. Tracking goes live for you and your customer at this moment.',
        ar: { label: 'الملصق والمسح', mode: 'ملصق', where: 'بوابة المسح', title: 'الملصق والمسح الضوئي', text: 'يُطبع ملصق الشحن وتُمسح الشحنة ضوئياً، ويبدأ التتبّع المباشر لك ولعميلك في هذه اللحظة.' } },
      { x: 1050, dwell: [.88, .93], label: 'Load', mode: 'LOAD', where: 'Loading dock', title: 'Loaded on the van', text: 'Sorted by route and loaded onto the 3SL van. Orders before the cut-off are dispatched the same day.',
        ar: { label: 'التحميل', mode: 'تحميل', where: 'رصيف التحميل', title: 'التحميل على المركبة', text: 'تُفرز حسب المسار وتُحمّل على مركبة 3S. والطلبات قبل الموعد النهائي تُرسَل في اليوم نفسه.' } },
      { x: 1190, dwell: [.93, 1], label: 'Out for delivery', mode: 'DELIVERY', where: 'On the road · GCC', title: 'Out for delivery', text: 'Next-day across the Gulf. Cash on Delivery is collected at the door and settled to your account in 7 days.', anchor: 'end',
        ar: { label: 'خرج للتوصيل', mode: 'توصيل', where: 'على الطريق · الخليج', title: 'خرج للتوصيل', text: 'توصيل في اليوم التالي عبر الخليج. ويُحصّل الدفع عند الاستلام عند الباب ويُحوّل إلى حسابك خلال ٧ أيام.' } }
    ];
    var isAr = function () { return document.documentElement.lang === 'ar'; };
    var sf = function (s, k) { return (isAr() && s.ar && s.ar[k] != null) ? s.ar[k] : s[k]; };
    const Ls = steps.slice(0, 5).map(s => lenAtX(s.x));
    const keys = [[0, Ls[0]], [.08, Ls[0]], [.22, Ls[1]], [.36, Ls[1]], [.46, Ls[2]], [.58, Ls[2]], [.66, Ls[3]], [.78, Ls[3]], [.88, Ls[4]], [1, Ls[4]]];
    const lenAt = p => {
      for (let i = 1; i < keys.length; i++) {
        if (p <= keys[i][0]) { const a = keys[i - 1], b = keys[i]; return a[1] + (b[1] - a[1]) * ease((p - a[0]) / (b[0] - a[0])); }
      }
      return Ls[4];
    };

    // timeline row on the floor
    const g = $('#stations');
    el('line', { x1: 120, y1: 470, x2: 1190, y2: 470, class: 'tl-base' }, g);
    const tlFill = el('line', { x1: 120, y1: 470, x2: 120, y2: 470, class: 'tl-fill' }, g);
    const stations = steps.map(s => {
      const st = el('g', { class: 'station' }, g);
      el('circle', { cx: s.x, cy: 470, r: 7 }, st);
      const t = el('text', { x: s.x, y: 498, 'text-anchor': s.anchor || 'middle' }, st); t.textContent = sf(s, 'label'); t._step = s;
      return st;
    });

    let cur = -1;
    function setPanel(s, i) {
      jStep.textContent = String(i + 1).padStart(2, '0');
      jTitle.textContent = sf(s, 'title'); jText.textContent = sf(s, 'text'); jWhere.textContent = sf(s, 'where'); jMode.textContent = sf(s, 'mode');
      panel.classList.remove('is-switching'); void panel.offsetWidth; panel.classList.add('is-switching');
    }
    // re-render panel + station labels when the language changes
    document.addEventListener('langchange', function () {
      stations.forEach(function (st) { var tx = st.querySelector('text'); if (tx && tx._step) tx.textContent = sf(tx._step, 'label'); });
      if (cur >= 0) setPanel(steps[cur], cur);
    });
    function update() {
      const r = track.getBoundingClientRect(), vh = window.innerHeight, total = Math.max(1, r.height - vh);
      const p = reduced ? 1 : clamp(-r.top / total, 0, 1);
      let idx = 0; steps.forEach((s, i) => { if (p >= s.dwell[0] - .02) idx = i; });

      // parcel position (lifts off the shelf first)
      const pt = route.getPointAtLength(lenAt(p));
      let y = pt.y; if (p < .08) y -= Math.sin(q(p, steps[0].dwell) * Math.PI) * 16;
      parcel.setAttribute('transform', `translate(${pt.x.toFixed(1)} ${y.toFixed(1)})`);
      drawn.style.strokeDashoffset = 1 - clamp((pt.x - 204) / (956 - 204), 0, 1);

      // pack: flaps close, tape on
      const q1 = ease(q(p, steps[1].dwell)); pOpen.style.opacity = 1 - q1; pClosed.style.opacity = q1;
      // weigh: display counts up
      scaleOut.textContent = (2.4 * ease(q(p, steps[2].dwell))).toFixed(2) + ' kg';
      // label: prints, sticks, scanner runs
      const q3 = q(p, steps[3].dwell);
      labelOut.setAttribute('transform', `translate(0 ${(q3 * 22).toFixed(1)})`);
      pLabel.style.opacity = q3 > .6 ? 1 : 0;
      svg.classList.toggle('scanning', idx === 3 && q3 < 1);
      // load: shutter closes over the parcel
      const q4 = ease(q(p, steps[4].dwell));
      vanDoor.setAttribute('height', (68 * q4).toFixed(1)); vanText.style.opacity = q4 > .9 ? 1 : 0;
      parcel.style.opacity = q4 > .5 ? 0 : 1;
      // depart: van drives out of the dock
      const q5 = q(p, steps[5].dwell), vx = ease(q5) * 340;
      van.setAttribute('transform', `translate(${vx.toFixed(1)} 0)`);
      wheels.forEach(w => { w.style.transform = `rotate(${(vx * 5).toFixed(0)}deg)`; });
      speed.style.opacity = (q5 > 0 && q5 < 1 ? Math.sin(q5 * Math.PI) : 0).toFixed(2);
      outSign.classList.toggle('is-on', idx >= 5);

      tlFill.setAttribute('x2', (120 + 1070 * p).toFixed(1));
      stations.forEach((st, i) => { st.classList.toggle('is-active', i === idx); st.classList.toggle('is-done', i < idx); });
      stage.style.setProperty('--jp', p.toFixed(3));
      jBar.style.width = (p * 100).toFixed(1) + '%';
      if (idx !== cur) { cur = idx; setPanel(steps[idx], idx); }
    }
    scrollFns.push(update);
    update();
  })();

  /* ---------- hero: video montage + scene indicators ---------- */
  (function montage() {
    const vids = $$('.hero__video'), scenes = $$('.scene'), hero = $('#hero');
    if (vids.length < 2) return;
    const DUR = 8000; let cur = 0, timer = 0, visible = true;
    const play = v => { const p = v.play(); if (p && p.catch) p.catch(() => {}); };
    function go(n) {
      const prev = vids[cur]; cur = (n + vids.length) % vids.length; const next = vids[cur];
      if (next !== prev) { try { next.currentTime = 0; } catch (e) {} play(next); next.classList.add('is-on'); prev.classList.remove('is-on'); setTimeout(() => { if (!prev.classList.contains('is-on')) prev.pause(); }, 1700); }
      scenes.forEach((s, i) => s.classList.toggle('is-on', i === cur));
      arm();
    }
    function arm() { clearTimeout(timer); if (visible && !reduced) timer = setTimeout(() => go(cur + 1), DUR); }
    scenes.forEach((s, i) => s.addEventListener('click', () => go(i)));
    new IntersectionObserver(es => es.forEach(e => {
      visible = e.isIntersecting;
      if (visible) { play(vids[cur]); arm(); } else { vids[cur].pause(); clearTimeout(timer); }
    })).observe(hero);
    if (reduced) { scenes.forEach(s => s.classList.remove('is-on')); return; }
    arm();
  })();

  /* ---------- hero: scroll parallax ---------- */
  (function heroParallax() {
    const inner = $('#heroInner'), media = $('#heroMedia');
    if (!inner || !media || reduced) return;
    scrollFns.push(() => {
      const vh = window.innerHeight, y = window.scrollY;
      if (y > vh * 1.3) return;
      const p = clamp(y / (vh * .9), 0, 1);
      inner.style.setProperty('--hy', (p * 90).toFixed(1) + 'px');
      inner.style.setProperty('--ho', clamp(1 - p * 1.15, 0, 1).toFixed(3));
      media.style.setProperty('--hs', (1 + p * .12).toFixed(3));
    });
  })();

  /* ---------- intro overlay ---------- */
  (function intro() {
    const box = $('#intro'), hero = $('#hero');
    let done = false;
    const finish = () => {
      if (done) return; done = true;
      document.body.classList.remove('is-intro');
      hero && hero.classList.add('is-ready');
      document.dispatchEvent(new Event('introdone'));
      if (box) { box.classList.add('is-done'); setTimeout(() => box.remove(), 1000); }
    };
    if (!box || reduced) { finish(); return; }
    const minTime = new Promise(r => setTimeout(r, 1500));
    const loaded = new Promise(r => { if (document.readyState === 'complete') r(); else window.addEventListener('load', r, { once: true }); });
    Promise.all([minTime, Promise.race([loaded, new Promise(r => setTimeout(r, 2000))])]).then(finish);
    setTimeout(finish, 3200);
  })();

  /* ---------- network: Riyadh + Jeddah hubs, GCC spokes, world ring ---------- */
  (function network() {
    const svg = $('#netSvg');
    if (!svg) return;
    const hub = { x: 440, y: 320, code: 'RUH', city: 'Riyadh · head office' };
    const spokes = [
      { x: 290, y: 350, code: 'JED', city: 'Jeddah · hub', type: 'hub', bend: 1, lx: 0, ly: 36 },
      { x: 560, y: 236, code: 'BAH', city: 'Manama · next day', type: 'gcc', bend: -1, lx: 0, ly: -16 },
      { x: 612, y: 282, code: 'DOH', city: 'Doha · next day', type: 'gcc', bend: 1, lx: 44, ly: 6 },
      { x: 700, y: 318, code: 'DXB', city: 'Dubai · next day', type: 'gcc', bend: -1, lx: 0, ly: -16 },
      { x: 770, y: 410, code: 'MCT', city: 'Muscat · next day', type: 'gcc', bend: 1, lx: 0, ly: 36 },
      { x: 150, y: 110, code: 'LHR', city: 'London', type: 'world', bend: -1, lx: 0, ly: -16 },
      { x: 330, y: 80, code: 'IST', city: 'Istanbul', type: 'world', bend: 1, lx: 0, ly: -16 },
      { x: 130, y: 300, code: 'CAI', city: 'Cairo', type: 'world', bend: 1, lx: -40, ly: 6 },
      { x: 810, y: 150, code: 'BOM', city: 'Mumbai', type: 'world', bend: -1, lx: 0, ly: -16 },
      { x: 830, y: 520, code: 'SIN', city: 'Singapore', type: 'world', bend: 1, lx: 0, ly: 36 }
    ];
    const gArcs = el('g', { class: 'arcs' }, svg), gNodes = el('g', { class: 'nodes' }, svg), gPk = el('g', { class: 'packets' }, svg);

    spokes.forEach((s, i) => {
      const mx = (hub.x + s.x) / 2, my = (hub.y + s.y) / 2;
      const dx = s.x - hub.x, dy = s.y - hub.y, len = Math.hypot(dx, dy);
      const nx = -dy / len, ny = dx / len, k = len * .2 * s.bend;
      const d = `M${hub.x} ${hub.y} Q${(mx + nx * k).toFixed(1)} ${(my + ny * k).toFixed(1)} ${s.x} ${s.y}`;
      const id = 'arc-' + s.code;
      el('path', { d, class: 'arc', id, 'stroke-dasharray': s.type === 'world' ? '3 7' : 'none' }, gArcs);
      el('path', { d, class: 'arc--lit', pathLength: 1, style: `--d:${(i * .1).toFixed(2)}s`, 'stroke-opacity': s.type === 'world' ? .45 : 1 }, gArcs);
      const pk = el('circle', { r: s.type === 'world' ? 3 : 4, class: 'packet' }, gPk);
      const am = el('animateMotion', { dur: (s.type === 'world' ? 7 + i * .4 : 3.2 + i * .3).toFixed(1) + 's', repeatCount: 'indefinite', begin: (i * .45) + 's' }, pk);
      const mp = el('mpath', {}, am);
      mp.setAttribute('href', '#' + id); mp.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', '#' + id);
      const n = el('g', { class: 'node' + (s.type === 'world' ? ' node--world' : '') + (s.type === 'hub' ? ' node--hub' : ''), 'data-code': s.code }, gNodes);
      el('circle', { cx: s.x, cy: s.y, r: s.type === 'hub' ? 9 : 7 }, n);
      const t = el('text', { x: s.x + s.lx, y: s.y + s.ly, 'text-anchor': 'middle' }, n); t.textContent = s.code;
      const c = el('text', { x: s.x + s.lx, y: s.y + s.ly + 14, 'text-anchor': 'middle', class: 'city' }, n); c.textContent = s.city;
      const title = el('title', {}, n); title.textContent = `${hub.code} → ${s.code} · ${s.city}`;
    });
    const hn = el('g', { class: 'node node--hub' }, gNodes);
    el('circle', { cx: hub.x, cy: hub.y, r: 14, class: 'ring' }, hn);
    el('circle', { cx: hub.x, cy: hub.y, r: 14, class: 'ring ring--2' }, hn);
    el('circle', { cx: hub.x, cy: hub.y, r: 12 }, hn);
    const ht = el('text', { x: hub.x, y: hub.y + 38, 'text-anchor': 'middle', style: 'font-size:15px;font-weight:700' }, hn); ht.textContent = hub.code;
    const hc = el('text', { x: hub.x, y: hub.y + 53, 'text-anchor': 'middle', class: 'city' }, hn); hc.textContent = hub.city;
    const cap = el('text', { x: 450, y: 585, 'text-anchor': 'middle', class: 'city', style: 'font-size:12px;letter-spacing:.08em' }, svg);
    // cap.textContent = 'GCC NEXT-DAY LANES IN GOLD  ·  DASHED: 220+ WORLDWIDE DESTINATIONS';
  })();

  /* ---------- volume chart: stacked bars by service ---------- */
  (function chart() {
    const svg = $('#chartSvg'), body = $('#chartBody'), tip = $('#tooltip');
    if (!svg) return;
    const months = ['Oct 25', 'Nov 25', 'Dec 25', 'Jan 26', 'Feb 26', 'Mar 26', 'Apr 26', 'May 26', 'Jun 26', 'Jul 26', 'Aug 26', 'Sep 26'];
    const series = [
      { key: 'Cash on Delivery', color: '#3a46c8', v: [52400, 54100, 58900, 49800, 51200, 56300, 57800, 55900, 59400, 61200, 62800, 63500] },
      { key: 'Fulfillment', color: '#d98f00', v: [19800, 20600, 23400, 18200, 19100, 21700, 22600, 22100, 23800, 24900, 25600, 26300] }
     
    ];
    const totals = months.map((_, i) => series.reduce((a, s) => a + s.v[i], 0));
    const YMAX = 115000, TICKS = [0, 25000, 50000, 75000, 100000];
    const k = n => n === 0 ? '0' : (n / 1000) + 'K';

    const legend = $('#legend');
    series.forEach(s => { const sp = document.createElement('span'); sp.setAttribute('role', 'listitem'); sp.innerHTML = `<i style="--c:${s.color}"></i>${s.key}`; legend.appendChild(sp); });

    const tbl = $('#chartTable');
    tbl.innerHTML = `<table><thead><tr><th>Month</th>${series.map(s => `<th>${s.key}</th>`).join('')}<th>Total</th></tr></thead>
      <tbody>${months.map((m, i) => `<tr><td>${m}</td>${series.map(s => `<td>${num(s.v[i])}</td>`).join('')}<td>${num(totals[i])}</td></tr>`).join('')}</tbody>
      <tfoot><tr><td>12 months</td>${series.map(s => `<td>${num(s.v.reduce((a, b) => a + b, 0))}</td>`).join('')}<td>${num(totals.reduce((a, b) => a + b, 0))}</td></tr></tfoot></table>`;
    const bC = $('#viewChart'), bT = $('#viewTable');
    function view(table) {
      body.hidden = table; tbl.hidden = !table;
      bC.classList.toggle('is-on', !table); bT.classList.toggle('is-on', table);
      bC.setAttribute('aria-selected', String(!table)); bT.setAttribute('aria-selected', String(table));
    }
    bC.addEventListener('click', () => view(false)); bT.addEventListener('click', () => view(true));

    function topRound(x, y, w, h, r) {
      r = Math.min(r, w / 2, h);
      return `M${x} ${y + h} V${y + r} Q${x} ${y} ${x + r} ${y} H${x + w - r} Q${x + w} ${y} ${x + w} ${y + r} V${y + h} Z`;
    }
    function build() {
      const W = body.clientWidth || 900, H = clamp(W * .4, 240, 380);
      svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
      svg.innerHTML = '';
      const m = { l: 44, r: 12, t: 22, b: 34 };
      const pw = W - m.l - m.r, ph = H - m.t - m.b, base = m.t + ph;
      const slot = pw / months.length, bw = clamp(slot * .56, 10, 46);
      const yOf = v => base - (v / YMAX) * ph;
      const narrow = W < 560;
      TICKS.forEach(t => {
        const y = yOf(t);
        el('line', { x1: m.l, x2: W - m.r, y1: y, y2: y, class: 'grid' }, svg);
        const tx = el('text', { x: m.l - 8, y: y + 4, 'text-anchor': 'end', class: 'axis' }, svg); tx.textContent = k(t);
      });
      months.forEach((mo, i) => {
        const cx = m.l + slot * i + slot / 2, x = cx - bw / 2;
        const col = el('g', { class: 'col', 'data-i': i }, svg);
        const bar = el('g', { class: 'bar', style: `--i:${i}` }, col);
        let cum = 0;
        series.forEach((s, si) => {
          const h = (s.v[i] / YMAX) * ph, y = base - cum - h;
          if (si === series.length - 1) el('path', { d: topRound(x, y, bw, Math.max(0, h - 2), 4), fill: s.color }, bar);
          else el('rect', { x, y, width: bw, height: Math.max(0, h - 2), fill: s.color }, bar);
          cum += h;
        });
        const tt = el('text', { x: cx, y: yOf(totals[i]) - 8, class: 'total' }, col); tt.textContent = num(totals[i]);
        const lab = el('text', { x: cx, y: H - 10, 'text-anchor': 'middle', class: 'axis' }, col);
        lab.textContent = narrow ? (i % 2 ? '' : mo.slice(0, 3)) : mo;
        const hit = el('rect', { x: m.l + slot * i, y: m.t, width: slot, height: ph, class: 'hit' }, col);
        const show = () => {
          $$('.col', svg).forEach(c => c.classList.remove('is-hot'));
          col.classList.add('is-hot'); svg.classList.add('has-hover');
          tip.innerHTML = `<b>${mo}</b>` + series.map(s => `<div><span><i style="--c:${s.color}"></i>${s.key}</span><span>${num(s.v[i])}</span></div>`).join('') + `<div class="sum"><span>Total</span><span>${num(totals[i])}</span></div>`;
          tip.hidden = false;
          const tw = tip.offsetWidth, left = clamp(cx, tw / 2 + 4, W - tw / 2 - 4);
          tip.style.left = left + 'px'; tip.style.top = yOf(totals[i]) + 'px';
        };
        hit.addEventListener('pointerenter', show); hit.addEventListener('click', show);
      });
      svg.addEventListener('pointerleave', () => { tip.hidden = true; svg.classList.remove('has-hover'); $$('.col', svg).forEach(c => c.classList.remove('is-hot')); });
    }
    build();
    let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(build, 180); });
  })();

  /* ---------- tracking demo ---------- */
  /* ---------- tracking (live API) ---------- */
(function tracking() {
  const form = $('#trackForm'); if (!form) return;
  const input = $('#trackId'), err = $('#trackError');
  const tkId = $('#tkId'), tkRoute = $('#tkRoute'), tkStatus = $('#tkStatus'), tkMeta = $('#tkMeta'), tl = $('#timeline');
  const ENDPOINT = ROOT + 'connection/tracking.php';
  const submitBtn = form.querySelector('button[type="submit"]');

  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const clean = s => String(s || '').toUpperCase().replace(/[^A-Z0-9]/g, '');

  /* ---------- DUMMY DATA (sirf demo numbers ke liye) ---------- */
  const DEMO = {
    '3SL-48213001': {
      route: 'Riyadh → Jeddah', status: 'Out for delivery', cls: '',
      meta: { Service: 'Cash on Delivery', Parcel: '1 box · 2.4 kg', 'COD amount': 'SAR 349', Courier: 'Khalid A. · 3SL fleet', ETA: 'Today · before 6 PM', Customer: 'Al Rawdah, Jeddah' },
      steps: [
        { t: '06 Oct · 10:12', h: 'Order received', p: 'Order synced from your store. Stock available at Riyadh warehouse.', s: 'done' },
        { t: '06 Oct · 13:40', h: 'Picked & packed', p: 'Packed by 3SL fulfillment team, label 3SL-48213001 applied.', s: 'done' },
        { t: '06 Oct · 19:05', h: 'Departed Riyadh hub', p: 'Linehaul to Jeddah, 3SL truck RUH-JED-07.', s: 'done' },
        { t: '07 Oct · 06:30', h: 'Arrived Jeddah hub', p: 'Sorted for Al Rawdah delivery route.', s: 'done' },
        { t: '07 Oct · 09:15', h: 'Out for delivery', p: 'With courier Khalid A. Customer notified by SMS and WhatsApp.', s: 'active' },
        { t: 'Today', h: 'Delivered · cash collected', p: 'SAR 349 collected at the door with proof of delivery.', s: 'pending' },
        { t: '7-day cycle', h: 'Funds settled', p: 'Transferred to your account with reconciliation report.', s: 'pending' }
      ]
    },
    '3SL-48207002': {
      route: 'Jeddah → Dubai', status: 'In transit', cls: '',
      meta: { Service: '3S Logistics', Parcel: '3 boxes · 11 kg', Mode: 'Air · next day', Reference: '3SL-AE-77120', ETA: 'Tomorrow · 2 PM', Consignee: 'Business Bay, Dubai' },
      steps: [
        { t: '07 Oct · 11:20', h: 'Picked up', p: 'Collected from your Jeddah store, same-day pickup.', s: 'done' },
        { t: '07 Oct · 16:05', h: 'Export cleared', p: 'Customs declaration filed and released at Jeddah.', s: 'done' },
        { t: '07 Oct · 22:40', h: 'Departed Jeddah', p: 'Uplifted on the evening Dubai flight.', s: 'done' },
        { t: '08 Oct · 01:50', h: 'In transit to Dubai', p: 'Arriving Dubai hub early morning. Live GPS active.', s: 'active' },
        { t: 'ETA 08 Oct', h: 'Import clearance', p: 'Pre-filed by the 3SL Dubai team.', s: 'pending' },
        { t: 'ETA 08 Oct', h: 'Out for delivery', p: 'Business Bay route, next-day promise.', s: 'pending' },
        { t: 'ETA 08 Oct', h: 'Delivered', p: 'Proof of delivery with signature.', s: 'pending' }
      ]
    },
    '3SL-48190004': {
      route: 'Riyadh → Dammam', status: 'Delivered · funds settled', cls: 'status--done',
      meta: { Service: 'Cash on Delivery', Parcel: '2 boxes · 6.1 kg', 'COD amount': 'SAR 1,120', Delivered: '01 Oct 2026 · 15:42', Settled: '08 Oct 2026', Customer: 'Al Faisaliyah, Dammam' },
      steps: [
        { t: '29 Sep · 09:30', h: 'Order received', p: 'Order synced from your store.', s: 'done' },
        { t: '29 Sep · 12:10', h: 'Picked & packed', p: 'Packed at Riyadh fulfillment center.', s: 'done' },
        { t: '29 Sep · 20:00', h: 'Departed Riyadh', p: 'Linehaul to Dammam.', s: 'done' },
        { t: '30 Sep · 07:20', h: 'Arrived Dammam hub', p: 'Sorted for next-day delivery.', s: 'done' },
        { t: '01 Oct · 15:42', h: 'Delivered · cash collected', p: 'SAR 1,120 collected. Photo and signature attached.', s: 'done' },
        { t: '08 Oct · 10:00', h: 'Funds settled', p: 'SAR 1,120 transferred to merchant account. Report sent.', s: 'done' }
      ]
    }
  };

  // demo lookup: dash ke saath ya baghair dono chalenge
  function findDemo(id) {
    const key = Object.keys(DEMO).find(k => clean(k) === clean(id));
    return key ? { key, data: DEMO[key] } : null;
  }

  /* ---------- REAL API data -> UI format ---------- */
  function normalize(id, api) {
    const events = Array.isArray(api) ? api : (api.data || []);
    if (!events.length) return null;

    const stamp = e => new Date(`${e.date}T${e.time || '00:00:00'}`).getTime() || 0;
    const sorted = [...events].sort((a, b) => stamp(a) - stamp(b));

    const fmt = e => {
      const d = new Date(`${e.date}T${e.time || '00:00:00'}`);
      if (isNaN(d)) return `${e.date || ''} ${e.time || ''}`.trim();
      const day = d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }).toUpperCase();
      const tm = d.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
      return `${day} · ${tm}`;
    };

    const last = sorted[sorted.length - 1];
    const isDelivered = /deliver/i.test(last.Status || '') && !/out for|attempt|undeliver/i.test(last.Status || '');

    const steps = sorted.map((e, i) => ({
      t: fmt(e),
      h: e.Status || '—',
      p: e.comment || '',
      s: (i === sorted.length - 1 && !isDelivered) ? 'active' : 'done'
    }));

    const first = sorted[0];
    return {
      route: last.Status || 'In progress',
      status: last.Status || 'In progress',
      cls: isDelivered ? 'status--done' : '',
      meta: {
        'Shipment No.': first.ShipmentNumber || id,
        Reference: first.ShipmentReference || '—',
        Created: fmt(first),
        'Last update': fmt(last),
        Events: String(sorted.length)
      },
      steps
    };
  }

  /* ---------- render ---------- */
  function render(id, d) {
    tkId.textContent = id; tkRoute.textContent = d.route;
    tkStatus.className = 'status ' + d.cls; tkStatus.innerHTML = `<i></i> ${esc(d.status)}`;
    tkMeta.innerHTML = Object.entries(d.meta).map(([k, v]) => `<div><dt>${esc(k)}</dt><dd>${esc(v)}</dd></div>`).join('');
    tl.innerHTML = '';
    const activeIdx = d.steps.findIndex(s => s.s === 'active');
    const lastDone = d.steps.map(s => s.s).lastIndexOf('done');
    const fillTo = activeIdx >= 0 ? activeIdx : lastDone;
    tl.style.setProperty('--fill', '0%');
    d.steps.forEach((s, i) => {
      const li = document.createElement('li'); li.className = s.s; li.style.setProperty('--i', i);
      li.innerHTML = `<time>${esc(s.t)}</time><h4>${esc(s.h)}</h4><p>${esc(s.p)}</p>`; tl.appendChild(li);
    });
    requestAnimationFrame(() => requestAnimationFrame(() => {
      const items = $$('li', tl);
      if (fillTo > 0 && items.length) {
        const a = items[0].getBoundingClientRect(), b = items[fillTo].getBoundingClientRect();
        tl.style.setProperty('--fill', (b.top - a.top) + 'px');
      }
    }));
  }

  function showError(msg) { err.textContent = msg; err.hidden = false; }

  /* ---------- track ---------- */
  async function track(raw, scroll) {
    const id = clean(raw);
    if (!id) { showError('Please enter a tracking number.'); return; }
    err.hidden = true;

    // 1) Demo number? -> dummy data, API call nahi
    const demo = findDemo(id);
    if (demo) {
      input.value = demo.key;
      render(demo.key, demo.data);
      if (scroll) document.getElementById('track').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
      return;
    }

    // 2) Real number -> API
    submitBtn.disabled = true; submitBtn.textContent = 'Tracking…';
    try {
      const body = new FormData();
      body.append('tracking_number', id);
      const res = await fetch(ENDPOINT, { method: 'POST', body });
      const json = await res.json();

      if (!json.success) { showError(json.message || 'Shipment not found.'); return; }
      const view = normalize(id, json.data);
      if (!view) { showError('No tracking events found for this shipment.'); return; }
      input.value = id;
      render(id, view);
      if (scroll) document.getElementById('track').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
    } catch (e) {
      showError('Could not reach the tracking service. Please try again.');
    } finally {
      submitBtn.disabled = false; submitBtn.textContent = 'Track';
    }
  }

  form.addEventListener('submit', e => { e.preventDefault(); track(input.value); });
  $$('[data-sample]', form).forEach(b => b.addEventListener('click', () => { input.value = b.dataset.sample; track(b.dataset.sample); }));
  const heroForm = $('#heroTrackForm');
  if (heroForm) heroForm.addEventListener('submit', e => { e.preventDefault(); input.value = $('#heroTrackId').value; track(input.value, true); });

  // Page load par dummy data show
  render('3SL-48213001', DEMO['3SL-48213001']);
})();
  /* ---------- contact + newsletter forms (demo, no backend) ---------- */
(function quote() {
  const form = document.querySelector('#quoteForm'); if (!form) return;
  const done = document.querySelector('#quoteDone');
  const ref  = document.querySelector('#quoteRef');
  const btn  = form.querySelector('button[type="submit"]');
  const ENDPOINT = ROOT + 'connection/quote.php';
  const citySel   = form.elements['city'];
const cityOther = form.elements['city_other'];
const toggleCity = () => {
  const isOther = citySel.value === 'Other';
  cityOther.hidden = !isOther;
  cityOther.required = isOther;
  if (!isOther) cityOther.value = '';
};
citySel.addEventListener('change', toggleCity);
form.addEventListener('reset', () => setTimeout(toggleCity, 0));

  // #quoteError na ho to khud bana lo
  let err = document.querySelector('#quoteError');
  if (!err) {
    err = document.createElement('p');
    err.id = 'quoteError';
    err.setAttribute('role', 'alert');
    err.style.cssText = 'color:#d33;font-size:.9rem;margin:.5rem 0 0';
    err.hidden = true;
    btn.insertAdjacentElement('afterend', err);
  }
  const showError = m => { err.textContent = m; err.hidden = false; };

  form.addEventListener('submit', async e => {
    e.preventDefault();
    err.hidden = true;

    const name  = form.elements['name'].value.trim();
    const email = form.elements['email'].value.trim();
    if (!name)  { showError('Please enter your name.');  form.elements['name'].focus();  return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('Please enter a valid email.'); form.elements['email'].focus(); return; }
if (!citySel.value) { showError('Please select your city.'); citySel.focus(); return; }
if (citySel.value === 'Other' && !cityOther.value.trim()) {
  showError('Please type your city.'); cityOther.focus(); return;
}
    const original = btn.innerHTML;
    btn.disabled = true; btn.textContent = 'Sending…';

    let json;
    try {
      const res = await fetch(ENDPOINT, { method: 'POST', body: new FormData(form) });
      json = await res.json();
    } catch (x) {
      console.error('Quote request failed:', x);
      showError('Could not send your request. Please try again.');
      btn.disabled = false; btn.innerHTML = original;
      return;
    }

    if (!json.success) {
      showError(json.message || 'Something went wrong.');
    } else {
      // UI update: yahan error aaye to bhi request bhej chuki hai
      try {
        if (ref)  ref.textContent = json.reference;
        if (done) done.hidden = false;
        form.reset();
      } catch (x) {
        console.error('UI update error:', x);
      }
    }
    btn.disabled = false; btn.innerHTML = original;
  });
})();

  onScroll();
})();
