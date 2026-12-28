<?php
$base = '../';
$active = 'industries';
$page_title = 'Logistics for Every E-commerce Category in KSA | 3S Logistics';
$page_desc  = 'Delivery, COD and fulfillment shaped around how you sell: fashion, perfume and beauty, electronics, home, health and gifts across Saudi Arabia.';
$page_path  = 'industries';
$breadcrumbs = [['Home', ''], ['Industries', 'industries']];
$faqs = [
  ['q'=>'Do you work with small brands?','a'=>'Yes. 3S Logistics serves boutique brands and high-volume stores alike, and pricing is tailored to your monthly order volume.'],
  ['q'=>"My category isn't listed. Can you still help?",'a'=>'Most likely. Contact us with what you sell and we will confirm handling, storage and delivery options.'],
];
$breadcrumbs_ar = [['الرئيسية', ''], ['القطاعات', 'industries']];
$faqs_ar = [
  ['q'=>'هل تعملون مع العلامات الصغيرة؟','a'=>'نعم. تخدم 3S Logistics العلامات الناشئة والمتاجر الكبيرة على حدٍّ سواء، والأسعار مصمّمة حسب حجم طلباتك الشهري.'],
  ['q'=>'فئتي غير مدرجة. هل يمكنكم المساعدة؟','a'=>'على الأرجح نعم. تواصل معنا بما تبيعه وسنؤكّد خيارات المناولة والتخزين والتوصيل.'],
];
include $base . 'partials/head.php';
?>

<!-- ================= PAGE HERO ================= -->
<section class="ph" style="--c:var(--growth)">
  <div class="ph-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i><i class="b3"></i></div>
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="<?= $base ?>" data-i18n="ix.home">Home</a></li><li aria-current="page" data-i18n="nav.industries">Industries</li></ol></nav>
    <div class="ph-grid">
      <div class="ph-copy">
        <p class="chip" data-reveal data-i18n="nav.industries"><span class="dot"></span> Industries</p>
        <h1 class="display" data-reveal style="--d:80ms" data-i18n="ind.title">Built for the way <em>you sell.</em></h1>
        <p class="lead" data-reveal style="--d:160ms" data-i18n="ind.lead">From boutique brands to high-volume stores, we shape delivery around your products, your customers and your busiest seasons.</p>
        <ul class="ph-points" data-reveal style="--d:240ms">
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 10 17.5 19 7"/></svg><span data-i18n="ixl.p1">COD, returns and fulfillment for every category</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 10 17.5 19 7"/></svg><span data-i18n="ixl.p2">Fragile, bulky and high-value handling</span></li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 10 17.5 19 7"/></svg><span data-i18n="ixl.p3">Peak-season ready</span></li>
        </ul>
        <div class="ph-actions" data-reveal style="--d:320ms">
          <a href="<?= $base ?>#contact" class="btn btn-gold" data-i18n="ix.getquote">Get a quote <span class="arr">→</span></a>
          <a href="https://wa.me/966509517055" target="_blank" rel="noopener" class="btn btn-line" data-i18n="ix.wa">Chat on WhatsApp</a>
        </div>
      </div>
      <div class="ph-art" aria-hidden="true" data-reveal style="--d:200ms">
        <div class="art-card">
          <i class="ring r1"></i><i class="ring r2"></i>
          <span class="art-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7l9-4 9 4-9 4-9-4zm0 0v10l9 4 9-4V7M12 11v10"/></svg></span>
          <i class="orb o1"></i><i class="orb o2"></i><i class="orb o3"></i>
        </div>
        <div class="art-chip c1"><b>10,000+</b><small>businesses served</small></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= HUB GRID ================= -->
<section class="sec s-hub">
  <div class="wrap">
    <div class="sec-head center">
      <p class="kicker" data-reveal data-i18n="ixl.hubk">Choose your category</p>
      <h2 class="h2" data-reveal style="--d:60ms" data-i18n="ixl.hubt">Logistics that fits <em>your products.</em></h2>
      <p class="sub" data-reveal style="--d:120ms" data-i18n="ixl.hubs">Every category has its own delivery challenges: sizes and returns, fragile bottles, high-ticket handovers, bulky items, repeat orders, gifting peaks. Pick yours.</p>
    </div>
    <div class="inds hub-grid">
      <a href="<?= $base ?>industries/fashion-apparel/" class="ind" data-reveal style="--c:var(--precision);--d:0s">
        <span class="ind-no">01</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a2 2 0 1 1 2 2c-1 0-2 .7-2 1.8V9M12 9 3 15.5c-.8.6-.4 1.5.6 1.5h16.8c1 0 1.4-.9.6-1.5L12 9Z"/></svg></span>
        <h3 data-i18n="ind.1">Fashion &amp; apparel</h3>
        <p data-i18n="ind.1d">Size swaps and easy returns, handled right at the door.</p>
        <ul class="ind-tags"><li data-i18n="ind.1a">Returns</li><li data-i18n="ind.1b">COD</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="<?= $base ?>industries/beauty-perfume/" class="ind" data-reveal style="--c:var(--connect);--d:0.07s">
        <span class="ind-no">02</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6v3H9zM10 6v2M14 6v2M6 12a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v7a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2zM9 14h6"/></svg></span>
        <h3 data-i18n="ind.2">Beauty &amp; perfume</h3>
        <p data-i18n="ind.2d">Careful handling for fragile, high-value bottles.</p>
        <ul class="ind-tags"><li data-i18n="ind.2a">Fragile care</li><li data-i18n="ind.2b">Same-day</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="<?= $base ?>industries/electronics/" class="ind" data-reveal style="--c:var(--protect);--d:0.14s">
        <span class="ind-no">03</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.5 18.5h3"/></svg></span>
        <h3 data-i18n="ind.3">Electronics</h3>
        <p data-i18n="ind.3d">Verified handover and secure COD for high-ticket orders.</p>
        <ul class="ind-tags"><li data-i18n="ind.3a">Secure COD</li><li data-i18n="ind.3b">Live tracking</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="<?= $base ?>industries/home-living/" class="ind" data-reveal style="--c:var(--growth);--d:0s">
        <span class="ind-no">04</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11V9a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v2M2.5 13a1.5 1.5 0 0 1 3 0v2h13v-2a1.5 1.5 0 0 1 3 0v4h-19zM5 17v2M19 17v2"/></svg></span>
        <h3 data-i18n="ind.4">Home &amp; living</h3>
        <p data-i18n="ind.4d">Bulky items stored and routed with extra care.</p>
        <ul class="ind-tags"><li data-i18n="ind.4a">Warehousing</li><li data-i18n="ind.4b">Scheduled</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="<?= $base ?>industries/health-wellness/" class="ind" data-reveal style="--c:var(--infra);--d:0.07s">
        <span class="ind-no">05</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10ZM8.5 11.5h2l1-2 1.5 4 1-2h1.5"/></svg></span>
        <h3 data-i18n="ind.5">Health &amp; wellness</h3>
        <p data-i18n="ind.5d">Fast, reliable restocks your customers count on.</p>
        <ul class="ind-tags"><li data-i18n="ind.5a">Express</li><li data-i18n="ind.5b">Repeat orders</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
      <a href="<?= $base ?>industries/gifts-accessories/" class="ind" data-reveal style="--c:var(--movement);--d:0.14s">
        <span class="ind-no">06</span>
        <span class="ind-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16v4H4zM5.5 14h13v7h-13zM12 10v11M12 10S10.5 4.5 8 5.2 9 10 12 10Zm0 0s1.5-5.5 4-4.8S15 10 12 10Z"/></svg></span>
        <h3 data-i18n="ind.6">Gifts &amp; accessories</h3>
        <p data-i18n="ind.6d">Peak-season ready for Ramadan, Eid and White Friday.</p>
        <ul class="ind-tags"><li data-i18n="ind.6a">Peak season</li><li data-i18n="ind.6b">Gift orders</li></ul>
        <span class="ind-go" aria-hidden="true"><span class="arr">→</span></span>
      </a>
    </div>
  </div>
</section>

<!-- ================= COMMON TO ALL ================= -->
<section class="sec s-feat">
  <div class="wrap">
    <div class="sec-head center">
      <p class="kicker" data-reveal data-i18n="ixl.ck">Common to all</p>
      <h2 class="h2" data-reveal style="--d:60ms" data-i18n="ixl.ct">What every seller <em>gets.</em></h2>
    </div>
    <div class="fgrid cols-3">
      <article class="fcard" data-reveal style="--c:var(--precision);--d:0s"><span class="fcard-no">01</span><h3 data-i18n="ixl.c1h">Cash on Delivery</h3><p data-i18n="ixl.c1p">Reconciled, remitted and reported, whatever you sell.</p></article>
      <article class="fcard" data-reveal style="--c:var(--connect);--d:0.07s"><span class="fcard-no">02</span><h3 data-i18n="ixl.c2h">Free warehousing</h3><p data-i18n="ixl.c2p">Store in Riyadh and Jeddah and pay only for pick, pack and ship.</p></article>
      <article class="fcard" data-reveal style="--c:var(--movement);--d:0.14s"><span class="fcard-no">03</span><h3 data-i18n="ixl.c3h">Live tracking</h3><p data-i18n="ixl.c3p">Status for you and your customer at every step.</p></article>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="sec faq-sec">
  <div class="wrap faq-wrap">
    <div>
      <p class="kicker" data-reveal data-i18n="faq.kicker">FAQ</p>
      <h2 class="h2" data-reveal style="--d:60ms" data-i18n="faq.title">Questions, <em>answered.</em></h2>
      <p class="sub" data-reveal style="--d:120ms"><span data-i18n="faq.cant">Can't find what you need?</span> <a href="https://wa.me/966509517055" target="_blank" rel="noopener" data-i18n="faq.wa">Message us on WhatsApp</a></p>
    </div>
    <div class="faq">
      <details data-reveal><summary data-i18n="ixl.q1">Do you work with small brands?</summary><p data-i18n="ixl.a1">Yes. 3S Logistics serves boutique brands and high-volume stores alike, and pricing is tailored to your monthly order volume.</p></details>
      <details data-reveal style="--d:80ms"><summary data-i18n="ixl.q2">My category isn't listed. Can you still help?</summary><p data-i18n="ixl.a2">Most likely. Contact us with what you sell and we will confirm handling, storage and delivery options.</p></details>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="sec s-cta">
  <div class="wrap">
    <div class="cta-in" data-reveal>
      <div>
        <h2 class="h2" data-i18n="ix.ctaTitle">Ready to move your <em>business forward?</em></h2>
        <p data-i18n="ix.ctaText">Get a tailored logistics plan built around your products, your customers and your growth, with a dedicated team in Riyadh and Jeddah.</p>
      </div>
      <div class="cta-actions">
        <a href="<?= $base ?>#contact" class="btn btn-gold" data-i18n="ix.getquote">Get a quote <span class="arr">→</span></a>
        <a href="https://wa.me/966509517055" target="_blank" rel="noopener" class="btn btn-line light" data-i18n="ix.wa">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php
/* Arabic for the listing page's own strings (hub, features, FAQ, CTA, points). */
$extra_i18n_ar = [
  'ix.home'     => 'الرئيسية',
  'ix.getquote' => 'اطلب عرض سعر',
  'ix.wa'       => 'تواصل عبر واتساب',
  'ix.ctaTitle' => 'جاهز للمضي <em>بأعمالك قدماً؟</em>',
  'ix.ctaText'  => 'احصل على خطة لوجستية مصمّمة حول منتجاتك وعملائك ونموّك، مع فريق مخصّص في الرياض وجدة.',
  'ixl.p1'  => 'الدفع عند الاستلام والمرتجعات وتجهيز الطلبات لكل فئة',
  'ixl.p2'  => 'مناولة المنتجات القابلة للكسر والكبيرة وعالية القيمة',
  'ixl.p3'  => 'جاهزون لمواسم الذروة',
  'ixl.hubk' => 'اختر فئتك',
  'ixl.hubt' => 'لوجستيات تناسب <em>منتجاتك.</em>',
  'ixl.hubs' => 'لكل فئة تحدياتها في التوصيل: المقاسات والمرتجعات، العبوات القابلة للكسر، تسليم الطلبات عالية القيمة، المنتجات الكبيرة، الطلبات المتكررة، وذروة الهدايا. اختر فئتك.',
  'ixl.ck'  => 'مشترك للجميع',
  'ixl.ct'  => 'ما يحصل عليه <em>كل بائع.</em>',
  'ixl.c1h' => 'الدفع عند الاستلام',
  'ixl.c1p' => 'محصّل ومطابَق ومُبلَّغ عنه، مهما كان ما تبيعه.',
  'ixl.c2h' => 'تخزين مجاني',
  'ixl.c2p' => 'خزّن في الرياض وجدة وادفع فقط مقابل التجهيز والتغليف والشحن.',
  'ixl.c3h' => 'تتبّع مباشر',
  'ixl.c3p' => 'الحالة لك ولعميلك في كل خطوة.',
  'ixl.q1'  => 'هل تعملون مع العلامات الصغيرة؟',
  'ixl.a1'  => 'نعم. تخدم 3S Logistics العلامات الناشئة والمتاجر الكبيرة على حدٍّ سواء، والأسعار مصمّمة حسب حجم طلباتك الشهري.',
  'ixl.q2'  => 'فئتي غير مدرجة. هل يمكنكم المساعدة؟',
  'ixl.a2'  => 'على الأرجح نعم. تواصل معنا بما تبيعه وسنؤكّد خيارات المناولة والتخزين والتوصيل.',
];
include $base . 'partials/foot.php';
?>
