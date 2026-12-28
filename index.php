<?php
require_once __DIR__ . '/partials/i18n.php';
$HOME_URL = lang_url('', PAGE_LANG);
$HOME_TITLE = 'COD Fulfillment & Warehousing in Saudi Arabia | 3S Logistics';
$HOME_DESC  = 'Free warehousing in Riyadh and Jeddah, Cash on Delivery with a 7-day payout cycle and last-mile delivery across Saudi Arabia for online stores. Get a quote.';
if (is_ar()) { [$HOME_TITLE, $HOME_DESC] = ar_seo(''); }
$h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
i18n_begin('', ar_dict('home'));
?>
<!DOCTYPE html>
<html lang="<?= PAGE_LANG ?>" dir="<?= is_ar() ? 'rtl' : 'ltr' ?>" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= $h($HOME_TITLE) ?></title>
<meta name="description" content="<?= $h($HOME_DESC) ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<link rel="canonical" href="<?= $HOME_URL ?>">
<meta name="theme-color" content="<?= SITE_THEME ?>">
<meta name="author" content="<?= SITE_NAME ?>">
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= is_ar() ? 'ar_SA' : SITE_LOCALE ?>">
<meta property="og:locale:alternate" content="<?= is_ar() ? SITE_LOCALE : 'ar_SA' ?>">
<meta property="og:title" content="<?= $h($HOME_TITLE) ?>">
<meta property="og:description" content="<?= $h($HOME_DESC) ?>">
<meta property="og:url" content="<?= $HOME_URL ?>">
<meta property="og:image" content="<?= SITE_OG_IMG ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="3S Logistics">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $h($HOME_TITLE) ?>">
<meta name="twitter:description" content="<?= $h($HOME_DESC) ?>">
<meta name="twitter:image" content="<?= SITE_OG_IMG ?>">
<link rel="icon" href="assets/img/favicon.png">
<link rel="preload" as="image" href="assets/img/hero-poster.webp" type="image/webp" fetchpriority="high">
<link rel="stylesheet" href="assets/css/style.css">


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/pages.css">
<link rel="stylesheet" href="assets/css/rtl.css">
<link rel="alternate" hreflang="en" href="<?= lang_url('', 'en') ?>">
<link rel="alternate" hreflang="ar" href="<?= lang_url('', 'ar') ?>">
<link rel="alternate" hreflang="x-default" href="<?= lang_url('', 'en') ?>">
<?php include __DIR__ . '/partials/home-schema.php'; ?>
<script>document.documentElement.classList.replace('no-js','js');</script>

</head>
<body class="is-intro">

<div class="intro" id="intro" aria-hidden="true">
  <img src="assets/img/3sl-logo.png" alt="" class="intro__logo" width="761" height="226">
  <div class="intro__bar"><span></span></div>
  <p class="intro__tag" data-i18n="hm.intro.tag">Delivering on-time, every time</p>
</div>

<div class="progress" id="progress" aria-hidden="true"></div>
<div class="cursor" id="cursor" aria-hidden="true"></div>
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>

<!-- ================= NAV ================= -->
<header class="nav" id="nav">
  <div class="nav__inner">
    <a href="#top" class="brand" aria-label="3S Logistics home">
      <img src="assets/img/3sl-logo.png" alt="3S Logistics" class="brand__logo" width="761" height="226">
    </a>
    <nav class="nav__links" id="navLinks" aria-label="Primary">
      <a href="#about" data-nav data-i18n="nav.about">About</a>
      <a href="#journey" data-nav data-i18n="nav.how">How it works</a>
     
      <a href="#industries" data-nav data-i18n="nav.industries">Industries</a>
       <a href="#services" data-nav data-i18n="nav.services">Services</a>
      <!--<a href="#network" data-nav data-i18n="nav.coverage">Network</a>-->
      <a href="#values" data-nav data-i18n="hm.nav.values">Values</a>
      <a href="#track" data-nav data-i18n="nav.track">Track</a>
      <a href="#contact" class="btn btn--gold btn--sm" data-i18n="nav.quote">Work with us</a>
      <div class="lang" role="group" aria-label="Language">
        <a href="<?= lang_path('', 'en') ?>" hreflang="en" lang="en"<?= is_ar() ? '' : ' aria-current="true"' ?>>EN</a>
        <a href="<?= lang_path('', 'ar') ?>" hreflang="ar" lang="ar"<?= is_ar() ? ' aria-current="true"' : '' ?>>عربي</a>
      </div>
    </nav>
    <button class="nav__toggle" id="navToggle" aria-expanded="false" aria-controls="navLinks" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<main id="top">

<!-- ================= HERO ================= -->
<section class="hero" id="hero">
  <div class="hero__media" id="heroMedia" aria-hidden="true">
    <video class="hero__video is-on" data-scene="0" autoplay muted loop playsinline preload="auto" poster="assets/img/hero-poster.webp"><source src="assets/videos/truck.mp4" type="video/mp4"></video>
    <video class="hero__video" data-scene="1" muted loop playsinline preload="none"><source src="assets/videos/warehouse-aisle.mp4" type="video/mp4"></video>
    <video class="hero__video" data-scene="2" muted loop playsinline preload="none"><source src="assets/videos/forklift.mp4" type="video/mp4"></video>
    <video class="hero__video" data-scene="3" muted loop playsinline preload="none"><source src="assets/videos/worker.mp4" type="video/mp4"></video>
  </div>
  <div class="hero__shade" aria-hidden="true"></div>
  <canvas class="hero__net" id="net" aria-hidden="true"></canvas>
  <div class="hero__grid" aria-hidden="true"></div>

  <div class="wrap hero__inner" id="heroInner">
    <div class="hero__copy">
      <!--<p class="eyebrow hero__eyebrow" data-i18n="hm.hero.eyebrow"><span class="blink"></span> Delivering on-time, every time</p>-->
      <h1 class="hero__title" id="heroTitle" data-i18n="hm.hero.title">
        <span class="line">We move your tst</span>
        <span class="line"><em>business</em></span>
         <span class="line"><em>forward</em></span>
      </h1>
      <p class="hero__lead" data-i18n="hm.hero.lead">
        3S Logistics is one of the leading e-commerce logistics companies in the region. From free warehousing
        and fulfillment in Saudi Arabia to Cash on Delivery and door-to-door courier across 220+ destinations,
        we handle the logistics so you can focus on growing your business.
      </p>
      <div class="hero__cta">
        <a href="#contact" class="btn btn--gold" data-i18n="hm.hero.ctaPrimary">Work with us <span class="btn__arrow">→</span></a>
        <a href="#services" class="btn btn--glass" data-i18n="hm.hero.ctaSecondary">Our services</a>
      </div>
      <p class="hero__rating">
        <span class="stars" aria-hidden="true">★★★★★</span>
        <span data-i18n="hm.hero.rating">Rated 4.9/5 by 1,000+ businesses</span>
      </p>
    </div>

    <div class="hero__right">
    <aside class="trackcard" aria-label="Track your shipment">
      <h2 data-i18n="hm.hero.trackTitle">Track your shipment</h2>Linehaul across the Kingdom
      <p data-i18n="hm.hero.trackText">Enter your tracking number for live status.</p>
      <form class="trackcard__form" id="heroTrackForm">
        <label for="heroTrackId" class="sr-only" data-i18n="hm.hero.trackLabel">Tracking number</label>
        <input id="heroTrackId" name="trackId" type="text" placeholder="Enter tracking number" data-i18n-ph="hm.hero.trackPh" value="3SL-48213001" spellcheck="false">
        <button type="submit" class="btn btn--gold" data-i18n="hm.hero.trackBtn">Track</button>
      </form>
      <ul class="trackcard__points">
        <li data-i18n="hm.hero.point1">Free warehousing &amp; fulfillment in KSA</li>
        <li data-i18n="hm.hero.point2">Cash on Delivery with 7-day refunds</li>
        <li data-i18n="hm.hero.point3">Door-to-door courier worldwide</li>
      </ul>
      <div class="trackcard__stats">
        <div><b>1K+</b><span data-i18n="hm.hero.stat1">Happy clients</span></div>
        <div><b>220+</b><span data-i18n="hm.hero.stat2">Destinations</span></div>
        <div><b>99%</b><span data-i18n="hm.hero.stat3">On-time rate</span></div>
      </div>
    </aside>
    </div>
  </div>

  <!--<div class="scenes" id="scenes" aria-label="Hero scenes">-->
  <!--  <button class="scene is-on" data-scene="0"><i></i><span data-i18n="hm.hero.scene1">Linehaul across the Kingdom</span></button>-->
  <!--  <button class="scene" data-scene="1"><i></i><span data-i18n="hm.hero.scene2">Free warehousing · Riyadh &amp; Jeddah</span></button>-->
  <!--  <button class="scene" data-scene="2"><i></i><span data-i18n="hm.hero.scene3">3K+ parcels picked &amp; packed a day</span></button>-->
  <!--  <button class="scene" data-scene="3"><i></i><span data-i18n="hm.hero.scene4">A trained team, 24/7</span></button>-->
  <!--</div>-->

</section>

<!-- ================= TRUST ================= -->
<section class="trust" aria-label="Trusted across the Gulf">
  <div class="wrap trust__inner" data-reveal="up">
    <p data-i18n="hm.trust.text">Trusted by <b>1,000+ businesses</b> across the Middle East &amp; beyond</p>
    <ul class="flags">
      <li><span>🇸🇦</span><span data-i18n="hm.trust.sa">Saudi Arabia</span></li>
      <li><span>🇦🇪</span><span data-i18n="hm.trust.ae">UAE</span></li>
      <li><span>🇶🇦</span><span data-i18n="hm.trust.qa">Qatar</span></li>
      <li><span>🇧🇭</span><span data-i18n="hm.trust.bh">Bahrain</span></li>
      <li><span>🇴🇲</span><span data-i18n="hm.trust.om">Oman</span></li>
    </ul>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about section" id="about">
  <div class="bg-word" data-scroll-x="-0.22" aria-hidden="true">3SL</div>
  <div class="wrap about__grid">
    <div class="about__copy" data-reveal="up">
      <p class="eyebrow" data-i18n="hm.about.eyebrow">Who we are</p>
      <h2 class="section__title" data-i18n="hm.about.title">A Saudi logistics partner for <em>online stores</em></h2>
      <p class="section__lead" data-i18n="hm.about.lead">3S Logistics started in Saudi Arabia in 2020. We began with a focus on Cash on Delivery and now offer
delivery, warehousing and fulfillment for e-commerce businesses.
We deliver within Saudi Arabia. We run from Riyadh and Jeddah, so sellers deal with a team close to their customers.</p>
      <div class="minis">
        <div class="mini" data-reveal="blur" style="--d:0ms"><b><span data-count="06">6</span>+</b><span data-i18n="hm.about.mini1">years of excellence</span></div>
        <div class="mini" data-reveal="blur" style="--d:120ms"><b>24/7</b><span data-i18n="hm.about.mini2">Shipment support</span></div>
        <div class="mini" data-reveal="blur" style="--d:240ms"><b><span data-count="7">7</span>-day</b><span data-i18n="hm.about.mini3">COD refund cycle</span></div>
      </div>
      <a href="#services" class="btn btn--navy" data-i18n="hm.about.btn">Explore our services <span class="btn__arrow">→</span></a>
    </div>

    <div class="features">
      <article class="feature tilt" data-reveal="left" style="--d:0ms">
        <div class="feature__shine"></div>
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M6 20 24 8l18 12v22H6z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><rect x="13" y="28" width="9" height="8" fill="currentColor"/><rect x="24" y="28" width="9" height="8" fill="currentColor" opacity=".55"/><rect x="18.5" y="20" width="9" height="8" fill="currentColor" opacity=".8"/></svg>
        <h3 data-i18n="hm.about.f1h">Free Warehousing in KSA</h3>
        <p data-i18n="hm.about.f1p">Store your inventory for free and pay only minimal pick-pack-ship fees.</p>
      </article>
      <article class="feature tilt" data-reveal="right" style="--d:90ms">
        <div class="feature__shine"></div>
        <svg viewBox="0 0 48 48" aria-hidden="true"><rect x="5" y="12" width="38" height="24" rx="3" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="24" cy="24" r="6" fill="currentColor"/><path d="M11 18h3M34 30h3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        <h3 data-i18n="hm.about.f2h">Secure Cash on Delivery</h3>
        <p data-i18n="hm.about.f2p">Collect payments safely with transparent reconciliation and 7-day refunds.</p>
      </article>
      <article class="feature tilt" data-reveal="left" style="--d:180ms">
        <div class="feature__shine"></div>
        <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="18" fill="none" stroke="currentColor" stroke-width="2.5"/><path d="M6 24h36M24 6c6 6 6 30 0 36M24 6c-6 6-6 30 0 36" fill="none" stroke="currentColor" stroke-width="2" opacity=".7"/></svg>
        <h3 data-i18n="hm.about.f3h">Last-mile delivery</h3>
        <p data-i18n="hm.about.f3p">pickup from your location or our warehouse, then doorstep delivery across Saudi Arabia.</p>
      </article>
      <article class="feature tilt" data-reveal="right" style="--d:270ms">
        <div class="feature__shine"></div>
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 4c-8 0-14 6-14 14 0 10 14 26 14 26s14-16 14-26c0-8-6-14-14-14z" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="24" cy="18" r="5" fill="currentColor"/></svg>
        <h3 data-i18n="hm.about.f4h">Shipment Tracking</h3>
        <p data-i18n="hm.about.f4p">Shipments updates keep you and your customers informed at every step.</p>
      </article>
    </div>
  </div>

  <!-- <div class="wrap story">
    <div class="story__text" data-reveal="up">
      <p class="eyebrow">Our journey</p>
      <h2 class="section__title section__title--sm">How it all started</h2>
      <p>3S Logistics was established in 2020 as a complete logistics provider, and quickly became an industry pioneer in KSA for its exclusive Cash on Delivery service across Saudi Arabia. Despite numerous obstacles along the way, we never missed an opportunity to deliver quality services that stay accessible to everyone.</p>
      <p>Between 2020 and 2022 we turned the tables, giving our customers a promising brand in the world of logistics through tailored e-commerce solutions and advanced services.</p>
    </div>
    <div class="story__text" data-reveal="up" style="--d:120ms">
      <p class="eyebrow">What, why &amp; what for?</p>
      <h2 class="section__title section__title--sm">Built at the crossroads of trade</h2>
      <p>Starting with committed capital and a dream to innovate, 3S Logistics has evolved into one of the leading international logistics providers in the country. With its roots in KSA, we formed multiple hubs across different regions of the Middle East.</p>
      <p>Delivering value is the top priority of our overall strategy. We have secured the trust of a growing number of brands worldwide, and give local firms a unique platform to reach new markets abroad and grow their revenue.</p>
    </div>
  </div>

  <ol class="history wrap" id="history">
    <li data-reveal="up" style="--d:0ms"><b>2020</b><p>Founded in Saudi Arabia, pioneering exclusive Cash on Delivery across KSA.</p></li>
    <li data-reveal="up" style="--d:140ms"><b>2020–2022</b><p>Rapid growth with tailored e-commerce solutions and advanced logistics services.</p></li>
    <li data-reveal="up" style="--d:280ms"><b>Today</b><p>Multiple hubs across the Middle East, trusted by brands worldwide, 220+ destinations.</p></li>
    <li data-reveal="up" style="--d:420ms"><b>Tomorrow</b><p>Expanding the network further, connecting more businesses to new global markets.</p></li>
  </ol> -->
</section>

<!-- ================= JOURNEY (pinned scroll) ================= -->
<section class="journey" id="journey">
  <div class="journey__track" id="journeyTrack">
    <div class="journey__stage">
      <div class="wrap journey__top">
        <div class="journey__head">
          <p class="eyebrow" data-i18n="hm.jrn.eyebrow">Inside the 3SL fulfillment center · scroll to move the parcel</p>
          <h2 class="section__title" data-i18n="hm.jrn.title">From the shelf to <em>out for delivery</em></h2>
        </div>
        <div class="journey__panel" id="journeyPanel">
          <div class="journey__step mono"><span id="jStep">01</span> / 06</div>
          <h3 id="jTitle">Picked from the shelf</h3>
          <p id="jText">Your stock lives in our Saudi warehouses for free. When an order lands, the team picks the item from its bin within minutes.</p>
          <div class="journey__meta mono">
            <span id="jWhere">3SL warehouse · Riyadh</span>
            <span id="jMode">PICK</span>
          </div>
          <div class="journey__bar"><span id="jBar"></span></div>
        </div>
      </div>

      <div class="journey__scene">
        <svg class="journey__svg" id="journeySvg" viewBox="0 0 1200 560" preserveAspectRatio="xMidYMax meet" aria-hidden="true">
          <defs>
            <linearGradient id="wallGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#eef0fa"/></linearGradient>
            <linearGradient id="floorGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#dde1f3"/><stop offset="1" stop-color="#eceef6"/></linearGradient>
            <filter id="glow" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="4" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
            <filter id="soft" x="-20%" y="-20%" width="140%" height="160%"><feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#0f144f" flood-opacity=".16"/></filter>
            <filter id="lamp" x="-50%" y="-200%" width="200%" height="500%"><feGaussianBlur stdDeviation="10"/></filter>
          </defs>

          <!-- wall + panels -->
          <rect x="0" y="0" width="1200" height="440" fill="url(#wallGrad)"/>
          <path d="M120 0v440M240 0v440M360 0v440M480 0v440M600 0v440M720 0v440M840 0v440M960 0v440" stroke="#e7e9fa" stroke-width="2"/>
          <!-- ceiling lamps -->
          <g class="lamps">
            <rect x="150" y="30" width="170" height="12" rx="6" fill="#f5a800" opacity=".45" filter="url(#lamp)"/><rect x="150" y="30" width="170" height="8" rx="4" fill="#f5a800"/>
            <rect x="515" y="30" width="170" height="12" rx="6" fill="#f5a800" opacity=".45" filter="url(#lamp)"/><rect x="515" y="30" width="170" height="8" rx="4" fill="#f5a800"/>
            <rect x="880" y="30" width="170" height="12" rx="6" fill="#f5a800" opacity=".45" filter="url(#lamp)"/><rect x="880" y="30" width="170" height="8" rx="4" fill="#f5a800"/>
          </g>
          <!-- floor -->
          <rect x="0" y="440" width="1200" height="120" fill="url(#floorGrad)"/>
          <line x1="0" y1="440" x2="1200" y2="440" stroke="#d0d4ec" stroke-width="2"/>

          <!-- racking: PICK -->
          <g filter="url(#soft)">
            <rect x="44" y="150" width="8" height="290" fill="#1e2a9c"/><rect x="196" y="150" width="8" height="290" fill="#1e2a9c"/>
            <rect x="44" y="200" width="160" height="8" fill="#3a46c8"/><rect x="44" y="272" width="160" height="8" fill="#3a46c8"/><rect x="44" y="344" width="160" height="8" fill="#3a46c8"/>
            <g fill="#8a93e0"><rect x="56" y="168" width="34" height="32" rx="2"/><rect x="96" y="176" width="40" height="24" rx="2"/><rect x="146" y="164" width="44" height="36" rx="2"/></g>
            <g fill="#c9cdee"><rect x="58" y="246" width="34" height="26" rx="2"/><rect x="152" y="240" width="40" height="32" rx="2"/></g>
            <g fill="#8a93e0"><rect x="56" y="316" width="44" height="28" rx="2"/><rect x="108" y="310" width="34" height="34" rx="2"/><rect x="150" y="320" width="40" height="24" rx="2"/></g>
            <g fill="#f5a800"><rect x="60" y="208" width="14" height="4"/><rect x="60" y="280" width="14" height="4"/><rect x="60" y="352" width="14" height="4"/><rect x="100" y="280" width="40" height="4" opacity=".9"/></g>
            <rect x="80" y="110" width="88" height="22" rx="5" fill="#0f144f"/>
            <text x="124" y="125" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="10" fill="#ffffff" letter-spacing="2">AISLE A</text>
          </g>

          <!-- conveyor belt -->
          <g>
            <rect x="190" y="404" width="780" height="16" rx="8" fill="#1e2a9c"/>
            <path class="beltline" d="M204 412H956" stroke="#8a93e0" stroke-width="3" stroke-dasharray="14 12" stroke-linecap="round"/>
            <path id="routeDrawn" d="M204 412H956" stroke="#f5a800" stroke-width="4" stroke-linecap="round" pathLength="1" style="stroke-dasharray:1;stroke-dashoffset:1" filter="url(#glow)"/>
            <g fill="#0f144f"><rect x="230" y="420" width="10" height="20"/><rect x="470" y="420" width="10" height="20"/><rect x="710" y="420" width="10" height="20"/><rect x="940" y="420" width="10" height="20"/></g>
          </g>

          <!-- PACK station: arch over the belt with supplies -->
          <g filter="url(#soft)">
            <rect x="334" y="296" width="6" height="108" fill="#3a46c8"/><rect x="456" y="296" width="6" height="108" fill="#3a46c8"/>
            <rect x="330" y="286" width="136" height="16" rx="5" fill="#1e2a9c"/>
            <text x="398" y="298" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="9" fill="#ffffff" letter-spacing="2">PACKING</text>
            <rect x="462" y="330" width="56" height="6" rx="3" fill="#3a46c8"/>
            <circle cx="478" cy="318" r="11" fill="#f5a800"/><circle cx="478" cy="318" r="4" fill="#ffffff"/>
            <rect x="494" y="310" width="22" height="20" rx="3" fill="#8a93e0"/>
          </g>

          <!-- WEIGH station: scale platform + display -->
          <g filter="url(#soft)">
            <rect x="570" y="398" width="100" height="6" rx="3" fill="#f5a800"/>
            <rect x="616" y="356" width="8" height="42" fill="#3a46c8"/>
            <rect x="584" y="314" width="72" height="44" rx="7" fill="#0f144f"/>
            <rect x="590" y="320" width="60" height="32" rx="4" fill="#1e2a9c"/>
            <text id="scaleOut" x="620" y="341" text-anchor="middle" font-family="IBM Plex Mono, Consolas, monospace" font-weight="500" font-size="13" fill="#f5a800">0.00 kg</text>
          </g>

          <!-- LABEL station: scan arch + printer -->
          <g filter="url(#soft)">
            <rect x="770" y="300" width="6" height="104" fill="#3a46c8"/><rect x="864" y="300" width="6" height="104" fill="#3a46c8"/>
            <rect x="766" y="290" width="108" height="16" rx="5" fill="#1e2a9c"/>
            <text x="820" y="302" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="9" fill="#ffffff" letter-spacing="2">SCAN</text>
            <path id="beam" d="M820 306 L 796 402 M820 306 L 844 402" stroke="#f5a800" stroke-width="2"/>
            <rect x="884" y="344" width="72" height="40" rx="7" fill="#0f144f"/>
            <rect x="896" y="336" width="48" height="8" rx="2" fill="#3a46c8"/>
            <rect id="labelOut" x="900" y="350" width="40" height="18" rx="2" fill="#ffffff" stroke="#c9cdee"/>
            <rect x="914" y="384" width="12" height="20" fill="#3a46c8"/>
          </g>

          <!-- LOADING DOCK + van -->
          <g>
            <rect x="976" y="150" width="224" height="290" fill="#e7e9fa"/>
            <rect x="976" y="150" width="224" height="14" fill="#1e2a9c"/>
            <path d="M976 164v276M1200 164v276" stroke="#1e2a9c" stroke-width="6"/>
            <g id="outSign">
              <rect x="1000" y="96" width="176" height="34" rx="9"/>
              <text x="1088" y="118" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="12" letter-spacing="2">OUT FOR DELIVERY</text>
            </g>
            <g id="speed" opacity="0" stroke="#8a93e0" stroke-width="3" stroke-linecap="round"><path d="M972 372h-44M982 392h-64M972 412h-44"/></g>
            <g id="van" filter="url(#soft)">
              <ellipse cx="1090" cy="440" rx="86" ry="6" fill="#0f144f" opacity=".16"/>
              <rect x="1000" y="352" width="130" height="76" rx="6" fill="#f5a800"/>
              <path d="M1130 368h34l26 30v30h-60z" fill="#ffc43d"/>
              <path d="M1136 374h24l18 22h-42z" fill="#0f144f" opacity=".55"/>
              <rect x="1004" y="356" width="122" height="68" rx="4" fill="#0f144f" opacity=".35"/>
              <rect id="vanDoor" x="1004" y="356" width="122" height="0" rx="4" fill="#d98f00"/>
              <text id="vanText" x="1065" y="398" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="800" font-size="20" fill="#0f144f" opacity="0">3SL</text>
              <g class="wheel"><circle cx="1032" cy="430" r="10" fill="#0f144f" stroke="#ffffff" stroke-width="3"/><path d="M1032 422v16M1024 430h16" stroke="#8a93e0" stroke-width="1.5"/></g>
              <g class="wheel"><circle cx="1152" cy="430" r="10" fill="#0f144f" stroke="#ffffff" stroke-width="3"/><path d="M1152 422v16M1144 430h16" stroke="#8a93e0" stroke-width="1.5"/></g>
            </g>
          </g>

          <!-- timeline row (built by JS) -->
          <g id="stations"></g>

          <!-- parcel route guide (invisible) -->
          <path id="routeBase" d="M120 272 C 120 340, 170 404, 204 404 L 956 404 L 1050 420" fill="none" stroke="none"/>

          <!-- the parcel: origin at bottom centre -->
          <g id="parcel" filter="url(#soft)">
            <g id="parcelOpen">
              <rect x="-20" y="-36" width="40" height="36" rx="3" fill="#f5a800"/>
              <rect x="-20" y="-36" width="40" height="3" fill="#d98f00"/>
              <rect x="-20" y="-48" width="17" height="12" rx="2" fill="#ffc43d" transform="rotate(-28 -20 -36)"/>
              <rect x="3" y="-48" width="17" height="12" rx="2" fill="#ffc43d" transform="rotate(28 20 -36)"/>
              <rect x="-13" y="-30" width="26" height="14" rx="2" fill="#8a93e0"/>
            </g>
            <g id="parcelClosed" opacity="0">
              <rect x="-20" y="-36" width="40" height="36" rx="3" fill="#f5a800"/>
              <rect x="-20" y="-40" width="40" height="6" rx="2" fill="#ffc43d"/>
              <rect x="-3" y="-40" width="6" height="40" fill="#0f144f" opacity=".45"/>
              <rect id="parcelLabel" x="-14" y="-28" width="28" height="14" rx="1.5" fill="#ffffff" stroke="#c9cdee" opacity="0"/>
            </g>
          </g>
        </svg>
      </div>
    </div>
  </div>
</section>

<!-- ================= OUR JOURNEY (animated timeline) ================= -->
<section class="sec tl-sec" id="our-journey" aria-label="Our journey">
  <div class="wrap">
    <div class="sec-head center">
      <p class="kicker" data-reveal data-i18n="tl.kicker">Our journey</p>
      <h2 class="h2" data-reveal style="--d:60ms" data-i18n="tl.title">From one idea to a <em>regional network</em></h2>
      <p class="sub" data-reveal style="--d:120ms" data-i18n="tl.sub">Scroll to follow the road: how a Cash on Delivery pioneer in Saudi Arabia grew into a Gulf-wide logistics partner.</p>
    </div>
    <div class="tl">
      <span class="tl-track" aria-hidden="true">
        <i class="tl-fill"></i>
        <i class="tl-runner"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16V6h11v10M14 9h4l3 4v3h-7"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg></i>
      </span>
      <ol class="tl-list">
        <li class="tl-item" style="--c:var(--precision)">
          <span class="tl-year" aria-hidden="true">2020</span>
          <span class="tl-node"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 21V4M6 4h11l-2 4 2 4H6"/></svg></span>
          <article class="tl-card">
            <time class="tl-when" data-i18n="tl.0.y">2020</time>
            <h3 data-i18n="tl.0.t">Founded in Saudi Arabia</h3>
            <p data-i18n="tl.0.d">Standard Solution Services is established, evolving from COD Solutions. 3S Logistics becomes a pioneer of exclusive Cash on Delivery across the Kingdom.</p>
            <div class="tl-metric"><b data-i18n="tl.0.m">COD</b><small data-i18n="tl.0.ml">our first service</small></div>
          </article>
        </li>
        <li class="tl-item" style="--c:var(--connect)">
          <span class="tl-year" aria-hidden="true">2022</span>
          <span class="tl-node"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 15c-1 1-1.5 4-1.5 4s3-.5 4-1.5M9 15l-3-3c1-4 4-7.5 9-8.5l5 5c-1 5-4.5 8-8.5 9zM14.5 9.5h.01"/></svg></span>
          <article class="tl-card">
            <time class="tl-when" data-i18n="tl.1.y">2020–2022</time>
            <h3 data-i18n="tl.1.t">Rapid growth</h3>
            <p data-i18n="tl.1.d">Despite obstacles along the way, we never stopped improving. Tailored e-commerce solutions and advanced logistics services gave sellers a promising local brand to rely on.</p>
          </article>
        </li>
        <li class="tl-item" style="--c:var(--growth)">
          <span class="tl-year" aria-hidden="true">NOW</span>
          <span class="tl-node"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-5.7-7-11a7 7 0 0 1 14 0c0 5.3-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
          <article class="tl-card">
            <time class="tl-when" data-i18n="tl.2.y">Today</time>
            <h3 data-i18n="tl.2.t">Hubs across the Middle East</h3>
            <p data-i18n="tl.2.d">Rooted in Riyadh and Jeddah with 10+ regional offices, 220+ destinations and a trained team behind every parcel, trusted by brands across the Gulf and beyond.</p>
            <div class="tl-metric"><b data-tl-count="3000" data-suffix="+">3,000+</b><small data-i18n="tl.2.ml">parcels every day</small></div>
          </article>
        </li>
        <li class="tl-item future" style="--c:var(--protect)">
          <span class="tl-year" aria-hidden="true">NEXT</span>
          <span class="tl-node"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/></svg></span>
          <article class="tl-card">
            <time class="tl-when" data-i18n="tl.3.y">Tomorrow</time>
            <h3 data-i18n="tl.3.t">Expanding the network</h3>
            <p data-i18n="tl.3.d">More hubs, more lanes and more tools, connecting local sellers to new global markets and giving every brand a platform to grow its revenue abroad.</p>
            <div class="tl-metric"><b data-tl-count="220" data-suffix="+">220+</b><small data-i18n="tl.3.ml">destinations and growing</small></div>
          </article>
        </li>
      </ol>
    </div>
  </div>
</section>

<!-- ================= WAREHOUSE SHOWCASE ================= -->
<section class="showcase" id="showcase">
  <video class="showcase__video" id="showcaseVideo" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
    <source src="assets/videos/warehouse-aisle.mp4" type="video/mp4">
  </video>
  <div class="showcase__shade" aria-hidden="true"></div>
  <div class="wrap showcase__inner" data-reveal="zoom">
    <p class="pill" data-i18n="hm.show.pill">Inside our fulfillment centers</p>
    <h2 class="section__title" data-i18n="hm.show.title">Where your orders <em>come to life</em></h2>
    <p class="section__lead section__lead--light" data-i18n="hm.show.lead">Modern warehouses, organized inventory and a trained team, picking, packing and shipping thousands of parcels every day across the Gulf.</p>
    <div class="showcase__stats">
      <div><b><span data-count="3">3</span>K+</b><span data-i18n="hm.show.stat1">Parcels / day</span></div>
      <div><b><span data-count="97.03">97</span>%</b><span data-i18n="hm.show.stat2">Order accuracy</span></div>
      <div><b>24/7</b><span data-i18n="hm.show.stat3">Operations</span></div>
    </div>
  </div>
</section>
<!-- industry -->
<section class="sec ind-sec" id="industries">
  <div class="wrap">
    <div class="ind-layout">
    <div class="ind-intro">
      <p class="kicker reveal" data-i18n="ind.kicker">Industries</p>
      <h2 class="h2 split" data-i18n="ind.title">Built for the way <em>you sell.</em></h2>
      <p class="ind-lead reveal" data-i18n="ind.lead">From boutique brands to high-volume stores, we shape delivery around your products, your customers and your busiest seasons.</p>
      <a href="#contact" class="btn btn-navy magnet reveal"><span data-i18n="ind.cta">Talk to our team</span> <span class="arr">→</span></a>
    </div>
    <div class="inds">
      <a href="industries/fashion-apparel/" class="ind reveal" style="--c:var(--precision);--d:0.00s">
        <span class="ind-no">01</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a2 2 0 1 1 2 2c-1 0-2 .7-2 1.8V9M12 9 3 15.5c-.8.6-.4 1.5.6 1.5h16.8c1 0 1.4-.9.6-1.5L12 9Z"/></svg></span>
        <h3 data-i18n="ind.1">Fashion &amp; apparel</h3>
        <p data-i18n="ind.1d">Size swaps and easy returns, handled right at the door.</p>
        <ul class="ind-tags"><li data-i18n="ind.1a">Returns</li><li data-i18n="ind.1b">COD</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="industries/beauty-perfume/" class="ind reveal" style="--c:var(--connect);--d:0.07s">
        <span class="ind-no">02</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6v3H9zM10 6v2M14 6v2M6 12a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v7a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2zM9 14h6"/></svg></span>
        <h3 data-i18n="ind.2">Beauty &amp; perfume</h3>
        <p data-i18n="ind.2d">Careful handling for fragile, high-value bottles.</p>
        <ul class="ind-tags"><li data-i18n="ind.2a">Fragile care</li><li data-i18n="ind.2b">Same-day</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="industries/electronics/" class="ind reveal" style="--c:var(--protect);--d:0.14s">
        <span class="ind-no">03</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.5 18.5h3"/></svg></span>
        <h3 data-i18n="ind.3">Electronics</h3>
        <p data-i18n="ind.3d">Verified handover and secure COD for high-ticket orders.</p>
        <ul class="ind-tags"><li data-i18n="ind.3a">Secure COD</li><li data-i18n="ind.3b">Live tracking</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="industries/home-living/" class="ind reveal" style="--c:var(--growth);--d:0.21s">
        <span class="ind-no">04</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11V9a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v2M2.5 13a1.5 1.5 0 0 1 3 0v2h13v-2a1.5 1.5 0 0 1 3 0v4h-19zM5 17v2M19 17v2"/></svg></span>
        <h3 data-i18n="ind.4">Home &amp; living</h3>
        <p data-i18n="ind.4d">Bulky items stored and routed with extra care.</p>
        <ul class="ind-tags"><li data-i18n="ind.4a">Warehousing</li><li data-i18n="ind.4b">Scheduled</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="industries/health-wellness/" class="ind reveal" style="--c:var(--infra);--d:0.28s">
        <span class="ind-no">05</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10ZM8.5 11.5h2l1-2 1.5 4 1-2h1.5"/></svg></span>
        <h3 data-i18n="ind.5">Health &amp; wellness</h3>
        <p data-i18n="ind.5d">Fast, reliable restocks your customers count on.</p>
        <ul class="ind-tags"><li data-i18n="ind.5a">Express</li><li data-i18n="ind.5b">Repeat orders</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="industries/gifts-accessories/" class="ind reveal" style="--c:var(--movement);--d:0.35s">
        <span class="ind-no">06</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16v4H4zM5.5 14h13v7h-13zM12 10v11M12 10S10.5 4.5 8 5.2 9 10 12 10Zm0 0s1.5-5.5 4-4.8S15 10 12 10Z"/></svg></span>
        <h3 data-i18n="ind.6">Gifts &amp; accessories</h3>
        <p data-i18n="ind.6d">Peak-season ready for Ramadan, Eid and White Friday.</p>
        <ul class="ind-tags"><li data-i18n="ind.6a">Peak season</li><li data-i18n="ind.6b">Gift orders</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
    </div>
  </div>
  </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="services section" id="services">
  <div class="bg-word" data-scroll-x="0.22" aria-hidden="true">Services</div>
  <div class="wrap">
    <div class="section__head section__head--center" data-reveal="up">
      <p class="eyebrow" data-i18n="svc.kicker">What we offer</p>
      <h2 class="section__title" data-i18n="hm.svc.title">Logistics built for <em>e-commerce</em></h2>
      <p class="section__lead" data-i18n="hm.svc.lead">End-to-end solutions that help your online business ship faster, collect payments safely, and scale across borders, all under one roof.</p>
    </div>

    <!--<ul class="perks" data-reveal="up" style="--d:100ms">-->
    <!--  <li data-i18n="hm.svc.perk1">Same-day pickup</li>-->
    <!--  <li data-i18n="hm.svc.perk2">100% secure payments</li>-->
    <!--  <li data-i18n="hm.svc.perk3">Live GPS tracking</li>-->
    <!--  <li data-i18n="hm.svc.perk4">24/7 shipment support</li>-->
    <!--</ul>-->

   <div class="cards">

  <!-- 01 Inventory & Returns (featured) -->
  <article class="card card--featured tilt" data-reveal="left" style="--d:0ms">
    <div class="card__shine"></div>
    <span class="card__num">01</span>
    <svg class="card__icon" viewBox="0 0 64 64" aria-hidden="true"><rect x="8" y="22" width="48" height="32" rx="3" fill="none" stroke="currentColor" stroke-width="3"/><path d="M8 32h48" stroke="currentColor" stroke-width="3"/><path d="M24 12H14l6-6M14 12c10-8 26-4 30 6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="26" y="40" width="12" height="6" rx="1" fill="currentColor"/></svg>
    <h3 data-i18n="hm.svc.c0h">Inventory &amp; Return Management</h3>
    <p style="color:white !important" data-i18n="hm.svc.c0p">Refused and returned parcels come back to you or go back into stock.</p>
    <ul class="card__list">
      <li data-i18n="hm.svc.c0l1">Returns sent back to you</li>
      <li data-i18n="hm.svc.c0l2">Or restocked automatically</li>
      <li data-i18n="hm.svc.c0l3">Real-time stock visibility</li>
    </ul>
    <div class="card__stat"><b>24/7</b><span data-i18n="hm.svc.c0stat">stock visibility</span></div>
    <a href="#contact" class="card__link" data-i18n="hm.svc.c3link">Learn more <span class="btn__arrow">→</span></a>
  </article>

  <!-- 02 Warehouse & Fulfillment (white) -->
  <article class="card tilt" data-reveal="up" style="--d:100ms">
    <div class="card__shine"></div>
    <span class="card__num">02</span>
    <svg class="card__icon" viewBox="0 0 64 64" aria-hidden="true"><path d="M6 26 32 10l26 16v30H6z" fill="none" stroke="currentColor" stroke-width="3"/><rect x="14" y="36" width="12" height="10" fill="currentColor"/><rect x="28" y="36" width="12" height="10" fill="currentColor" opacity=".7"/><rect x="21" y="26" width="12" height="10" fill="currentColor" opacity=".85"/><rect x="42" y="36" width="10" height="10" fill="currentColor" opacity=".5"/></svg>
    <h3 data-i18n="hm.svc.c2h">Warehouse &amp; Fulfillment</h3>
    <p data-i18n="hm.svc.c2p">Store inventory in our Saudi Arabia warehouses for free and only pay minimal fulfillment fees. We pick, pack and ship for you.</p>
    <ul class="card__list">
      <li data-i18n="hm.svc.c2l1">Free warehousing in Saudi Arabia</li>
      <li data-i18n="hm.svc.c2l2">Minimal fulfillment charges</li>
      <li data-i18n="hm.svc.c2l3">Real-time inventory tracking</li>
    </ul>
    <div class="card__stat"><b data-i18n="hm.svc.c2statv">FREE</b><span data-i18n="hm.svc.c2stat">KSA warehousing</span></div>
    <a href="#contact" class="card__link" data-i18n="hm.svc.c2link">Learn more <span class="btn__arrow">→</span></a>
  </article>

  <!-- 03 Global Courier (featured) -->
  <article class="card card--featured tilt" data-reveal="up" style="--d:200ms">
    <div class="card__shine"></div>
    <span class="card__num">03</span>
    <svg class="card__icon" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="24" fill="none" stroke="currentColor" stroke-width="3"/><path d="M8 32h48M32 8c8 8 8 40 0 48M32 8c-8 8-8 40 0 48" fill="none" stroke="currentColor" stroke-width="2.5" opacity=".7"/></svg>
    <h3 data-i18n="hm.svc.c3h">Last-mile delivery</h3>
    <p  style="color:white !important" data-i18n="hm.svc.c3pn">pickup from your location or our warehouse, then doorstep delivery across Saudi Arabia..</p>
    <ul class="card__list">
      <li data-i18n="hm.svc.c3l1">220+ worldwide destinations</li>
      <li data-i18n="hm.svc.c3l2">10+ regional offices</li>
      <li data-i18n="hm.svc.c3l3">End-to-end shipment tracking</li>
    </ul>
    <div class="card__stat"><b>220+</b><span data-i18n="hm.svc.c3stat">destinations</span></div>
    <a href="#contact" class="card__link" data-i18n="hm.svc.c3link">Learn more <span class="btn__arrow">→</span></a>
  </article>

  <!-- 04 Cash on Delivery (white) -->
  <article class="card tilt" data-reveal="right" style="--d:300ms">
    <div class="card__shine"></div>
    <span class="card__num">04</span>
    <svg class="card__icon" viewBox="0 0 64 64" aria-hidden="true"><rect x="6" y="16" width="52" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="32" cy="32" r="8" fill="currentColor"/><path d="M14 24h4M46 40h4" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
    <h3 data-i18n="hm.svc.c1h">Cash on Delivery</h3>
    <p data-i18n="hm.svc.c1p">Collect payments in cash anywhere we deliver. We handle reconciliation and transfer your funds on a reliable 7-day cycle.</p>
    <ul class="card__list">
      <li data-i18n="hm.svc.c1l1">International payment collection</li>
      <li data-i18n="hm.svc.c1l2">Fast 7-day refund processing</li>
      <li data-i18n="hm.svc.c1l3">Transparent reporting dashboard</li>
    </ul>
    <div class="card__stat"><b>7</b><span data-i18n="hm.svc.c1stat">day refund cycle</span></div>
    <a href="#contact" class="card__link" data-i18n="hm.svc.c1link">Learn more <span class="btn__arrow">→</span></a>
  </article>

</div>

    <div class="expert" data-reveal="wipe">
      <p data-i18n="hm.svc.expertText">Not sure which service fits your business? Let our experts build a custom logistics plan for you.</p>
      <a href="#contact" class="btn btn--gold" data-i18n="hm.svc.expertBtn">Talk to an expert <span class="btn__arrow">→</span></a>
    </div>
  </div>
</section>

<!-- ================= STATS ================= -->
<section class="stats" id="stats">
  <div class="wrap stats__grid">
    <div class="stat" data-reveal="blur" style="--d:0ms"><span class="stat__num"><span data-count="1000" data-sep="1">1,000</span>+</span><span class="stat__label" data-i18n="stat.1">Satisfied clients</span></div>
    <div class="stat" data-reveal="blur" style="--d:120ms"><span class="stat__num"><span data-count="3000" data-sep="1">3,000</span>+</span><span class="stat__label" data-i18n="stat.2">Daily parcels</span></div>
    <div class="stat" data-reveal="blur" style="--d:240ms"><span class="stat__num"><span data-count="220">220</span>+</span><span class="stat__label" data-i18n="stat.3">Destinations</span></div>
    <div class="stat" data-reveal="blur" style="--d:360ms"><span class="stat__num"><span data-count="10">10</span>+</span><span class="stat__label" data-i18n="stat.4">Regional offices</span></div>
  </div>
</section>

<!-- ================= NETWORK ================= -->
<!--<section class="network section" id="network">-->
<!--  <div class="bg-word bg-word--light" data-scroll-x="-0.2" aria-hidden="true">Gulf</div>-->
<!--  <div class="wrap network__grid">-->
<!--    <div class="network__copy" data-reveal="up">-->
<!--      <p class="eyebrow eyebrow--light" data-i18n="cov.kicker">GCC coverage</p>-->
<!--      <h2 class="section__title" data-i18n="hm.net.title">Covering the <em>entire Gulf</em></h2>-->
<!--      <p class="section__lead section__lead--light" data-i18n="hm.net.lead">With roots in Saudi Arabia and hubs across the GCC, Saudi Arabia, UAE, Qatar, Bahrain and Oman, we keep your business moving fast and reliably throughout the Gulf.</p>-->
<!--      <div class="netstats">-->
<!--        <div data-reveal="blur" style="--d:0ms"><b>220+</b><span data-i18n="hm.net.stat1">Destinations</span></div>-->
<!--        <div data-reveal="blur" style="--d:100ms"><b>10+</b><span data-i18n="hm.net.stat2">Regional hubs</span></div>-->
<!--        <div data-reveal="blur" style="--d:200ms"><b>3K+</b><span data-i18n="hm.net.stat3">Parcels / day</span></div>-->
<!--        <div data-reveal="blur" style="--d:300ms"><b>24/7</b><span data-i18n="hm.net.stat4">Live tracking</span></div>-->
<!--      </div>-->
<!--      <ul class="lanes" id="lanes">-->
<!--        <li data-reveal="left" style="--d:0ms"><span class="flag">🇸🇦</span><b data-i18n="hm.net.l1c">Saudi Arabia</b><span data-i18n="hm.net.l1d">Head office · Riyadh &amp; Jeddah</span><em data-i18n="hm.net.l1t">HUB</em></li>-->
<!--        <li data-reveal="left" style="--d:70ms"><span class="flag">🇦🇪</span><b data-i18n="hm.net.l2c">UAE</b><span data-i18n="hm.net.l2d">Dubai · Abu Dhabi</span><em data-i18n="hm.net.l2t">Next day</em></li>-->
<!--        <li data-reveal="left" style="--d:140ms"><span class="flag">🇶🇦</span><b data-i18n="hm.net.l3c">Qatar</b><span data-i18n="hm.net.l3d">Doha</span><em data-i18n="hm.net.l3t">Next day</em></li>-->
<!--        <li data-reveal="left" style="--d:210ms"><span class="flag">🇧🇭</span><b data-i18n="hm.net.l4c">Bahrain</b><span data-i18n="hm.net.l4d">Manama</span><em data-i18n="hm.net.l4t">Next day</em></li>-->
<!--        <li data-reveal="left" style="--d:280ms"><span class="flag">🇴🇲</span><b data-i18n="hm.net.l5c">Oman</b><span data-i18n="hm.net.l5d">Muscat</span><em data-i18n="hm.net.l5t">Next day</em></li>-->
<!--      </ul>-->
<!--      <p class="network__note" data-i18n="hm.net.note">Same-day pickup &amp; next-day delivery across the Gulf</p>-->
<!--    </div>-->
<!--    <div class="network__map" data-reveal="wipe" id="networkMap">-->
<!--      <svg viewBox="0 0 900 600" id="netSvg" aria-label="3S Logistics network from the Riyadh and Jeddah hubs"></svg>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->

<!-- ================= VOLUME (data viz) ================= -->
<section class="volume section" id="volume">
  <div class="wrap">
    <div class="section__head" data-reveal="up">
      <p class="eyebrow" data-i18n="hm.vol.eyebrow">Operations at a glance · illustrative figures</p>
      <h2 class="section__title" data-i18n="hm.vol.title">Parcels moved, <em>month by month</em></h2>
      <p class="section__lead" data-i18n="hm.vol.lead">Sample monthly volumes by service, Oct 2025 to Sep 2026, to show how your dashboard reads. Hover a month for the breakdown or switch to the table.</p>
    </div>

    <div class="kpis">
      <div class="kpi" data-reveal="up" style="--d:0ms">
        <span class="kpi__label" data-i18n="hm.vol.k1label">Parcels · Sep 2026</span>
        <span class="kpi__value"><span data-count="108400" data-sep="1">108,400</span></span>
        <span class="kpi__delta kpi__delta--up" data-i18n="hm.vol.k1delta">▲ 14% vs Sep 2025</span>
        <svg class="spark" viewBox="0 0 120 32" aria-hidden="true"><polyline points="0,26 12,24 24,25 36,20 48,21 60,16 72,17 84,12 96,13 108,8 120,6" fill="none" stroke="var(--gold-deep)" stroke-width="2"/><circle cx="120" cy="6" r="3" fill="var(--gold-deep)"/></svg>
      </div>
      <div class="kpi" data-reveal="up" style="--d:100ms">
        <span class="kpi__label" data-i18n="hm.vol.k2label">On-time rate</span>
        <span class="kpi__value"><span data-count="99">99</span><small>%</small></span>
        <span class="kpi__delta kpi__delta--up" data-i18n="hm.vol.k2delta">▲ 0.6 pts</span>
        <svg class="spark" viewBox="0 0 120 32" aria-hidden="true"><polyline points="0,18 12,16 24,20 36,14 48,15 60,12 72,13 84,10 96,11 108,8 120,7" fill="none" stroke="var(--gold-deep)" stroke-width="2"/><circle cx="120" cy="7" r="3" fill="var(--gold-deep)"/></svg>
      </div>
      <div class="kpi" data-reveal="up" style="--d:200ms">
        <span class="kpi__label" data-i18n="hm.vol.k3label">COD settlement</span>
        <span class="kpi__value"><span data-count="7">7</span><small data-i18n="hm.vol.k3unit">days</small></span>
        <span class="kpi__delta" data-i18n="hm.vol.k3delta">every week</span>
        <svg class="spark" viewBox="0 0 120 32" aria-hidden="true"><polyline points="0,14 12,14 24,14 36,14 48,14 60,14 72,14 84,14 96,14 108,14 120,14" fill="none" stroke="var(--gold-deep)" stroke-width="2"/><circle cx="120" cy="14" r="3" fill="var(--gold-deep)"/></svg>
      </div>
      <div class="kpi" data-reveal="up" style="--d:300ms">
        <span class="kpi__label" data-i18n="hm.vol.k4label">Order accuracy</span>
        <span class="kpi__value"><span data-count="97">97</span><small>%</small></span>
        <span class="kpi__delta kpi__delta--up" data-i18n="hm.vol.k4delta">▲ 0.3 pts</span>
        <svg class="spark" viewBox="0 0 120 32" aria-hidden="true"><polyline points="0,16 12,15 24,17 36,13 48,14 60,12 72,12 84,10 96,10 108,9 120,8" fill="none" stroke="var(--gold-deep)" stroke-width="2"/><circle cx="120" cy="8" r="3" fill="var(--gold-deep)"/></svg>
      </div>
    </div>

    <div class="chart" data-reveal="zoom" id="chartWrap">
      <div class="chart__top">
        <div class="chart__title">
          <h3 data-i18n="hm.vol.chartTitle">Parcels by service</h3>
          <!--<span data-i18n="hm.vol.chartSub">monthly · sample data</span>-->
        </div>
        <div class="chart__legend" id="legend" role="list"></div>
        <div class="chart__toggle" role="tablist" aria-label="View">
          <button class="is-on" id="viewChart" role="tab" aria-selected="true" data-i18n="hm.vol.viewChart">Chart</button>
          <button style="display: none;" id="viewTable" role="tab" aria-selected="false" data-i18n="hm.vol.viewTable">Table</button>
        </div>
      </div>
      <div class="chart__body" id="chartBody">
        <svg id="chartSvg" viewBox="0 0 960 360" role="img" aria-label="Stacked bar chart of monthly parcels by Cash on Delivery, Fulfillment "></svg>
        <div class="tooltip" id="tooltip" hidden></div>
      </div>
      <div class="chart__table" id="chartTable" hidden></div>
    </div>
  </div>
</section>

<!-- ================= VALUES ================= -->
<section class="values section" id="values">
  <div class="wrap">
    <div class="section__head section__head--center" data-reveal="up">
      <p class="eyebrow" data-i18n="hm.val.eyebrow">Why choose us</p>
      <h2 class="section__title" data-i18n="hm.val.title">The values that <em>move us forward</em></h2>
      <p class="section__lead" data-i18n="hm.val.lead">Everything we do is built around keeping your business moving, reliably, affordably and on-time.</p>
    </div>
    <div class="vgrid">
      <article class="value" data-reveal="rotate" style="--d:0ms">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 14h32l-4 22H12z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="M18 22h12M18 28h8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><circle cx="24" cy="10" r="3" fill="currentColor"/></svg>
        <h3 data-i18n="hm.val.v1h">Transparent Pricing</h3>
        <p data-i18n="hm.val.v1p">Clear, competitive rates with no hidden fees, the most economical shipping in the region.</p>
      </article>
      <article class="value" data-reveal="rotate" style="--d:120ms">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 5 8 11v12c0 9 7 16 16 20 9-4 16-11 16-20V11z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="m17 24 5 5 9-10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h3 data-i18n="hm.val.v2h">Secured Payments</h3>
        <p data-i18n="hm.val.v2p">Your Cash on Delivery funds are protected and settled straight to your account every week.</p>
      </article>
      <article class="value" data-reveal="rotate" style="--d:240ms">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M6 30h22l6-8h8l2 8" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><circle cx="14" cy="34" r="4" fill="currentColor"/><circle cx="36" cy="34" r="4" fill="currentColor"/><path d="M2 16h14M4 22h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity=".7"/></svg>
        <h3 data-i18n="hm.val.v3h">Fastest Delivery</h3>
        <p data-i18n="hm.val.v3p">Speed built into every lane, same-day pickup and on-time delivery, every single time.</p>
      </article>
      <article class="value" data-reveal="rotate" style="--d:360ms">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M10 26v-4a14 14 0 0 1 28 0v4" fill="none" stroke="currentColor" stroke-width="2.5"/><rect x="6" y="24" width="8" height="12" rx="3" fill="currentColor"/><rect x="34" y="24" width="8" height="12" rx="3" fill="currentColor"/><path d="M38 36c0 4-4 6-10 6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        <h3 data-i18n="hm.val.v4h">Shipment Support</h3>
        <p data-i18n="hm.val.v4p">A real team at your side 24/7, ready to help whenever and wherever you need us.</p>
      </article>
    </div>
  </div>
</section>

<!-- ================= TRACK ================= -->
<section class="track section" id="track">
  <div class="bg-word" data-scroll-x="0.2" aria-hidden="true">Track</div>
  <div class="wrap track__grid">
    <div class="track__copy" data-reveal="up">
      <p class="eyebrow" data-i18n="hm.trk.eyebrow">Live tracking · demo with sample data</p>
      <h2 class="section__title" data-i18n="hm.trk.title">Know where it is. <em>Always.</em></h2>
      <p class="section__lead" data-i18n="hm.trk.lead">Every parcel gets one 3SL tracking number that follows it from pickup to Cash on Delivery settlement. Try a sample number below.</p>
      <form class="track__form" id="trackForm" autocomplete="off">
        <label for="trackId" data-i18n="hm.trk.label">Tracking number</label>
        <div class="track__row">
          <input id="trackId" name="trackId" type="text" value="3SL-48213001" spellcheck="false">
          <button type="submit" class="btn btn--gold" data-i18n="hm.trk.btn">Track</button>
        </div>
        <div class="track__samples">
          <span data-i18n="hm.trk.try">Try:</span> <button type="button" data-sample="3SL-48213001">3SL-48213001</button>
          <button type="button" data-sample="3SL-48207002">3SL-48207002</button>
          <button type="button" data-sample="3SL-48190004">3SL-48190004</button>
        </div>
        <p class="track__error" id="trackError" hidden></p>
      </form>
    </div>

    <div class="tracker" id="tracker" data-reveal="right">
      <div class="tracker__head">
        <div>
          <span class="mono" id="tkId">3SL-48213001</span>
          <h3 id="tkRoute">Riyadh → Jeddah</h3>
        </div>
        <span class="status" id="tkStatus"><i></i> Out for delivery</span>
      </div>
      <dl class="tracker__meta" id="tkMeta"></dl>
      <ol class="timeline" id="timeline"></ol>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="faqs section" id="faq">
  <div class="bg-word" data-scroll-x="-0.2" aria-hidden="true">FAQ</div>
  <div class="wrap faqs__grid">
    <div class="faqs__head" data-reveal="up">
      <p class="eyebrow" data-i18n="faq.kicker">Good to know</p>
      <h2 class="section__title" data-i18n="faq.title">Questions, <em>answered</em></h2>
      <p class="section__lead" data-i18n="hm.faq.lead">Everything you need to know about shipping, Cash on Delivery and warehousing with 3S Logistics. Still stuck? <a href="https://wa.me/966509517055" target="_blank" rel="noopener">Message us on WhatsApp</a>.</p>
    </div>
    <div class="faqs__list">
      <details class="faq-item" data-reveal="up" style="--d:0ms">
        <summary data-i18n="faq.q1">Which cities do you deliver to?</summary>
        <p data-i18n="faq.a1">All major cities across Saudi Arabia, plus the UAE, Qatar, Oman, Bahrain, Kuwait, Jordan and Pakistan — and 220+ destinations worldwide through our network.</p>
      </details>
      <details class="faq-item" data-reveal="up" style="--d:80ms">
        <summary data-i18n="faq.q2">How does Cash on Delivery work?</summary>
        <p data-i18n="faq.a2">Our courier collects payment at the door, every collection is scanned and reconciled, and the funds are remitted to you on an agreed schedule with a full statement.</p>
      </details>
      <details class="faq-item" data-reveal="up" style="--d:160ms">
        <summary data-i18n="faq.q3">Is warehousing really free?</summary>
        <p data-i18n="faq.a3">Yes — we offer free warehousing in Saudi Arabia for fulfillment clients. You pay only for the fulfillment and delivery services you use.</p>
      </details>
      <details class="faq-item" data-reveal="up" style="--d:240ms">
        <summary data-i18n="faq.q4">How do I track a parcel?</summary>
        <p data-i18n="faq.a4">Enter your tracking number at the top of this page, or message our team on WhatsApp with your order number.</p>
      </details>
      <details class="faq-item" data-reveal="up" style="--d:320ms">
        <summary data-i18n="faq.q5">What are your working hours?</summary>
        <p data-i18n="faq.a5">Saturday to Thursday, 10:00 AM – 6:00 PM (KSA time).</p>
      </details>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta section" id="cta">
  <div class="wrap cta__box" data-reveal="zoom">
    <div class="cta__copy">
      <h2 class="section__title" data-i18n="ct.title">Let's move your <em>business forward</em></h2>
      <p class="section__lead section__lead--light" data-i18n="hm.cta.lead">Join 1,000+ businesses that trust 3S Logistics to ship faster, collect payments safely and scale across 220+ destinations. Get a tailored logistics plan built around your products, your customers and your growth, with a dedicated team by your side 24/7.</p>
      <ul class="cta__points">
        <li data-i18n="hm.cta.point1">Free onboarding &amp; account setup</li>
        <li data-i18n="hm.cta.point2">No hidden fees, transparent pricing</li>
        <li data-i18n="hm.cta.point3">Go live in as little as 48 hours</li>
      </ul>
      <div class="cta__actions">
        <a href="#contact" class="btn btn--gold" data-i18n="hm.cta.btn">Get started <span class="btn__arrow">→</span></a>
        <a href="tel:+966509517055" class="btn btn--glass">+966 50 951 7055</a>
      </div>
    </div>
    <div class="cta__art" aria-hidden="true">
      <div class="orb orb--1"></div><div class="orb orb--2"></div>
      <div class="parcel"><span></span></div>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section class="contact section" id="contact">
  <div class="wrap">
    <div class="section__head" data-reveal="up">
      <p class="eyebrow" data-i18n="ct.kicker">Get in touch</p>
      <h2 class="section__title" data-i18n="hm.con.title">Contact <em>information</em></h2>
      <p class="section__lead" data-i18n="hm.con.lead">Reach out to our offices in Saudi Arabia. Our team replies within 24 hours.</p>
    </div>
    <div class="contact__grid">
      <div class="offices">
        <article class="office" data-reveal="left" style="--d:0ms">
          <h3 data-i18n="hm.con.riyadhTitle">Riyadh Office</h3>
          <p data-i18n="hm.con.riyadhAddr">Warehouse #10 near AEMCO Mazen Logistics Park, 2nd Ring Road, Al Sulayi, Riyadh</p>
          <a href="tel:+966509517055">+966 50 951 7055</a>
          <a href="mailto:info@3slogistics.me">info@3slogistics.me</a>
          <span data-i18n="hm.con.riyadhHours">Saturday – Thursday | 10 AM – 06 PM</span>
        </article>
        <article class="office" data-reveal="left" style="--d:120ms">
          <h3 data-i18n="hm.con.jeddahTitle">Jeddah Office</h3>
          <p data-i18n="hm.con.jeddahAddr"> Warehouse JLSA8184, 8184 Abi Muhammad Al-Mawsili, 2320, As Sarawat, Jeddah 22524, Saudi Arabia</p>
          <a href="tel:+966551416707">+966 55 141 6707</a>
          <a href="mailto:info@3slogistics.me">info@3slogistics.me</a>
          <span data-i18n="hm.con.jeddahHours">Saturday – Thursday | 10 AM – 06 PM</span>
        </article>
        <!--  <article class="office" data-reveal="left" style="--d:120ms">-->
        <!--  <h3 data-i18n="hm.con.jeddahTitle">UAE Office</h3>-->
        <!--  <p data-i18n="hm.con.jeddahAddr">Warehouse #3, Third Street, Industrial Area 10, Sharjah, UAE</p>-->
        <!--  <a href="tel:++97143299747">+971 4 329 9747</a>-->
        <!--  <a href="mailto:info@3slogistics.me">info@3slogistics.me</a>-->
        <!--  <span data-i18n="hm.con.jeddahHours">Saturday – Thursday | 10 AM – 06 PM</span>-->
        <!--</article>-->
        <div class="social" data-reveal="left" style="--d:240ms">
          <p class="eyebrow" data-i18n="hm.con.follow">Follow us</p>
          <a href="https://www.facebook.com/standardsolutionslogistics2" target="_blank" rel="noopener">Facebook</a>
          <a href="https://www.instagram.com/3s.logistics" target="_blank" rel="noopener">Instagram</a>
          <a href="https://www.linkedin.com/company/standard-solutions-logistics/" target="_blank" rel="noopener">LinkedIn</a>
          <a href="https://wa.me/966509517055" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>

      <form class="qform" id="quoteForm" novalidate data-reveal="right">
  <div class="qform__grid">
    <div class="field"><label for="qName" data-i18n="ct.name">Name</label><input id="qName" name="name" type="text" required placeholder="Your name" data-i18n-ph="hm.con.phName"></div>
    <div class="field"><label for="qCompany" data-i18n="ct.company">Company</label><input id="qCompany" name="company" type="text" placeholder="Your store or brand" data-i18n-ph="hm.con.phCompany"></div>
    <div class="field"><label for="qEmail" data-i18n="hm.con.email">Email</label><input id="qEmail" name="email" type="email" required placeholder="you@company.com"></div>
    <div class="field"><label for="qPhone" data-i18n="ct.phone">Phone</label><input id="qPhone" name="phone" type="tel" placeholder="+966 5x xxx xxxx"></div>
    <div class="field field--full">
  <label for="qCity" data-i18n="hm.con.city">City</label>
  <select id="qCity" name="city" required>
   <option value="" data-i18n="hm.con.citySel">Select city</option>
<option value="Abha">Abha</option>
<option value="Anak">Anak</option>
<option value="Dammam">Dammam</option>
<option value="Dhahran">Dhahran</option>
<option value="Dubai">Dubai</option>
<option value="Hofuf">Hofuf</option>
<option value="Jeddah">Jeddah</option>
<option value="Jubail">Jubail</option>
<option value="Khamis Mushait">Khamis Mushait</option>
<option value="Khobar">Khobar</option>
<option value="Madinah">Madinah</option>
<option value="Makkah">Makkah</option>
<option value="Qatif">Qatif</option>
<option value="Riyadh">Riyadh</option>
<option value="Saihat">Saihat</option>
<option value="Tarut">Tarut</option>
<option value="AlMubarraz">Al Mubarraz</option>
<option value="Hassa">Hassa</option>
<option value="Ras Tanura">Ras Tanura</option>
<option value="Safwa">Safwa</option>
    <option value="Other" data-i18n="hm.con.cityOther">Other</option>
  </select>
  <input id="qCityOther" name="city_other" type="text" placeholder="Type your city" data-i18n-ph="hm.con.phCity" maxlength="100" hidden style="margin-top:.5rem">
</div>
    <div class="field field--full"><label for="qService" data-i18n="hm.con.service">Select service</label>
      <select id="qService" name="service">
        <option value="Cash on Delivery" data-i18n="hm.con.opt1">Cash on Delivery</option>
        <option value="Warehouse &amp; Fulfillment" data-i18n="hm.con.opt2">Warehouse &amp; Fulfillment</option>
        <option value="Last-mile delivery" data-i18n="hm.con.opt3">Last-mile delivery</option>
      </select>
    </div>
    <div class="field field--full"><label for="qNotes" data-i18n="hm.con.message">Message</label><textarea id="qNotes" name="notes" rows="4" placeholder="Tell us about your products, monthly orders and destinations." data-i18n-ph="hm.con.phNotes"></textarea></div>
  </div>

  <!-- honeypot (bots ke liye) -->
  <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;width:1px;height:1px;padding:0;border:0;overflow:hidden;clip:rect(0 0 0 0);opacity:0" aria-hidden="true">

  <button type="submit" class="btn btn--gold btn--block" data-i18n="hm.con.send">Send request <span class="btn__arrow">→</span></button>

  <p class="qform__error" id="quoteError" role="alert" hidden style="color:#d33;font-size:.9rem;margin:.5rem 0 0"></p>

  <div class="qform__done" id="quoteDone" hidden>
    <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="none" stroke="currentColor" stroke-width="3" pathLength="1"/><path d="m14 25 7 7 13-15" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" pathLength="1"/></svg>
    <h3 data-i18n="hm.con.doneTitle">Request received</h3>
    <p data-i18n="hm.con.doneText">Reference <b class="mono" id="quoteRef">3SQ-00000</b>. Our team will reply within 24 hours.</p>
  </div>
</form>
    </div>
  </div>
</section>

</main>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="wrap newsletter" data-reveal="up">
    <div>
      <h3 data-i18n="hm.news.title">Stay in the loop</h3>
      <p data-i18n="hm.news.text">Get logistics tips, offers and shipping updates straight to your inbox.</p>
    </div>
    <form class="newsletter__form" id="newsForm" novalidate>
      <label for="newsEmail" class="sr-only" data-i18n="hm.news.label">Email address</label>
      <input id="newsEmail" type="email" placeholder="Your email address" data-i18n-ph="hm.news.ph" required>
      <button type="submit" class="btn btn--gold" data-i18n="hm.news.btn">Subscribe</button>
      <p class="newsletter__done" id="newsDone" hidden data-i18n="hm.news.done">Subscribed. Welcome aboard.</p>
    </form>
  </div>
  <div class="wrap footer__grid">
    <div class="footer__brand">
      <img src="assets/img/3sl-logo.png" alt="3S Logistics" class="footer__logo" width="761" height="226">
      <p data-i18n="hm.ft.brand">3S Logistics (Standard Solutions Logistics), delivering on-time, every time. Your trusted partner for Cash on Delivery, warehousing and courier across the GCC and 220+ destinations.</p>
    </div>
    <div class="footer__col">
      <h4 data-i18n="ft.company">Company</h4>
      <a href="#about" data-i18n="hm.ft.comp1">About</a><a href="#services" data-i18n="hm.ft.comp2">Services</a><a href="industries/" data-i18n="nav.industries">Industries</a><a href="#our-journey" data-i18n="hm.ft.comp3">Network</a><a href="#values" data-i18n="hm.ft.comp4">Values</a><a href="#track" data-i18n="hm.ft.comp5">Track Shipment</a>
    </div>
    <div class="footer__col">
      <h4 data-i18n="ft.services">Services</h4>
      <a href="#services" data-i18n="hm.ft.svc1">Cash on Delivery</a><a href="#services" data-i18n="hm.ft.svc2">Warehouse &amp; Fulfillment</a><a href="#contact" data-i18n="hm.ft.svc4">Get a Quote</a>
    </div>
    <div class="footer__col">
      <h4 data-i18n="ft.reach">Contact</h4>
      <span data-i18n="hm.ft.loc">Riyadh &amp; Jeddah, Saudi Arabia</span>
      <a href="tel:+966509517055">+966 50 951 7055</a>
      <a href="tel:+966551416707">+966 55 141 6707</a>
      <a href="mailto:info@3slogistics.me">info@3slogistics.me</a>
      <span data-i18n="hm.ft.hours">Saturday – Thursday | 10 AM – 06 PM</span>
    </div>
  </div>
  <div class="wrap footer__bottom">
    <span data-i18n="ft.rights">© 2026 3S Logistics. All rights reserved.</span>
    <span class="footer__social">
      <a href="https://www.facebook.com/standardsolutionslogistics2" target="_blank" rel="noopener">Facebook</a>
      <a href="https://www.instagram.com/3s.logistics" target="_blank" rel="noopener">Instagram</a>
      <a href="https://www.linkedin.com/company/standard-solutions-logistics/" target="_blank" rel="noopener">LinkedIn</a>
    </span>
  </div>
</footer>

<a class="wa" href="https://wa.me/966509517055" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C9 3 3.3 8.7 3.3 15.7c0 2.5.7 4.9 2 7L3 29l6.5-2.1c2 1.1 4.2 1.7 6.5 1.7 7 0 12.7-5.7 12.7-12.7S23 3 16 3zm0 23.2c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1.3 1.3-3.8-.3-.4a10.4 10.4 0 1 1 9 5zm5.7-7.8c-.3-.2-1.9-.9-2.1-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.6 8.6 0 0 1-4.2-3.7c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.7s1.2 3.2 1.3 3.4c.2.2 2.3 3.5 5.6 4.9 2.1.9 2.9 1 3.9.8.6-.1 1.9-.8 2.2-1.5.3-.8.3-1.4.2-1.5l-.6-.4z" fill="currentColor"/></svg>
</a>
<button class="totop" id="toTop" aria-label="Back to top">↑</button>

<script src="assets/js/main.js" defer></script>
<script src="assets/js/timeline.js" defer></script>
</body>
</html>
