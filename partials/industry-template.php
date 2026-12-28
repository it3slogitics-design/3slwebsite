<?php
/**
 * Industry detail page template.
 * Each industries/<slug>/index.php defines $ind (array) then includes this.
 * $base is "../../" (2 levels deep). Content/layout mirrors the reference
 * detail pages; theme is THIS site's (Poppins + navy/gold).
 *
 * $ind keys:
 *   slug, accent, chip, title(html), lead, points[3],
 *   artIcon(svg), artChipB, artChipS,
 *   featKicker, featTitle(html), features[ {no,h3,p} x6 ],
 *   faqs[ {q,a} ], rels[ {href,accent,icon,b,s} ],
 *   seoTitle, seoDesc
 */
require_once __DIR__ . '/i18n.php';
$base = '../../';
$active = 'industries';
$page_title = $ind['seoTitle'];
$page_desc  = $ind['seoDesc'];
$page_path  = 'industries/' . $ind['slug'];
$crumbName  = html_entity_decode(strip_tags($ind['chip']), ENT_QUOTES, 'UTF-8');
$breadcrumbs = [
  ['Home', ''],
  ['Industries', 'industries'],
  [$crumbName, $page_path],
];
$faqs = $ind['faqs'];   // head.php turns these into FAQPage JSON-LD
$page_jsonld = [[
  '@type' => 'Service',
  'name' => html_entity_decode(strip_tags($ind['title']), ENT_QUOTES, 'UTF-8'),
  'serviceType' => 'E-commerce delivery and fulfillment',
  'description' => $ind['seoDesc'],
  'areaServed' => ['@type' => 'Country', 'name' => 'Saudi Arabia'],
  'provider' => ['@type' => 'Organization', '@id' => canonical_url('') . '#org', 'name' => '3S Logistics', 'url' => canonical_url('')],
]];
$ACCENTS = ['var(--precision)','var(--connect)','var(--movement)','var(--growth)','var(--infra)','var(--protect)'];

/* ---- Arabic: load translations for this page, build a key->text map + a
   data-i18n attribute emitter. Keys are "ix.<slug>.<field>".  ---- */
$slug = $ind['slug'];
$AR_ALL = @include __DIR__ . '/industry-ar.php';
$ar = (is_array($AR_ALL) && isset($AR_ALL[$slug])) ? $AR_ALL[$slug] : [];
$faqs_ar = $ar['faqs'] ?? [];
$breadcrumbs_ar = [['الرئيسية', ''], ['القطاعات', 'industries'], [strip_tags($ar['chip'] ?? $crumbName), $page_path]];
$ar_map = [];                           // key => arabic html
$kp = 'ix.' . str_replace('-', '_', $slug) . '.';
// helper: register an arabic value under a key, return the data-i18n attr
$i18n = function ($key, $arValue) use (&$ar_map, $kp) {
  if ($arValue === null || $arValue === '') return '';
  $ar_map[$kp . $key] = $arValue;
  return ' data-i18n="' . $kp . $key . '"';
};
// pre-register all fields we have Arabic for
$a_chip   = isset($ar['chip'])      ? $i18n('chip', $ar['chip'])         : '';
$a_title  = isset($ar['title'])     ? $i18n('title', $ar['title'])       : '';
$a_lead   = isset($ar['lead'])      ? $i18n('lead', $ar['lead'])         : '';
$a_fkick  = isset($ar['featKicker'])? $i18n('fkick', $ar['featKicker'])  : '';
$a_ftitle = isset($ar['featTitle']) ? $i18n('ftitle', $ar['featTitle'])  : '';
$a_chipB  = isset($ar['artChipB'])  ? $i18n('chipb', $ar['artChipB'])    : '';
$a_chipS  = isset($ar['artChipS'])  ? $i18n('chips', $ar['artChipS'])    : '';
/* Arabic for the "Related pages" cards, keyed by their English title. */
$REL_AR = [
  'Cash on Delivery' => ['b'=>'الدفع عند الاستلام', 's'=>'روّاد خدمة الدفع عند الاستلام الحصرية في المملكة. نحصّل ونطابق ونحوّل، بسرعة وشفافية.'],
  'Last-mile delivery' => ['b'=>'توصيل الميل الأخير', 's'=>'توصيل في نفس اليوم واليوم التالي إلى باب العميل في جميع أنحاء المملكة، مع تحديث مباشر في كل خطوة.'],
  'Warehousing &amp; fulfillment' => ['b'=>'التخزين وتجهيز الطلبات', 's'=>'خزّن مجاناً في الرياض وجدة. نحن نجهّز ونغلّف ونشحن كل طلب.'],
  'Pickups &amp; returns' => ['b'=>'الاستلام والمرتجعات', 's'=>'استلام مجدول وخدمات مرتجعات بلا متاعب.'],
  'Riyadh' => ['b'=>'الرياض', 's'=>'المكتب الرئيسي ومركز التجهيز على الطريق الدائري الثاني.'],
  'Beauty &amp; perfume' => ['b'=>'التجميل والعطور', 's'=>'مناولة دقيقة للعبوات القابلة للكسر وعالية القيمة.'],
  'Gifts &amp; accessories' => ['b'=>'الهدايا والإكسسوارات', 's'=>'جاهزون لمواسم الذروة في رمضان والعيد والجمعة البيضاء.'],
];
$DELAYS  = ['0s','0.07s','0.14s','0s','0.07s','0.14s'];
include $base . 'partials/head.php';
?>

<!-- ================= PAGE HERO ================= -->
<section class="ph" style="--c:<?= $ind['accent'] ?>">
  <div class="ph-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i><i class="b3"></i></div>
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="<?= $base ?>" data-i18n="ix.home">Home</a></li><li><a href="<?= $base ?>industries/" data-i18n="nav.industries">Industries</a></li><li aria-current="page"<?= $a_chip ?>><?= $ind['chip'] ?></li></ol></nav>
    <div class="ph-grid">
      <div class="ph-copy">
        <p class="chip" data-reveal<?= $a_chip ?>><span class="dot"></span> <?= $ind['chip'] ?></p>
        <h1 class="display" data-reveal style="--d:80ms"<?= $a_title ?>><?= $ind['title'] ?></h1>
        <p class="lead" data-reveal style="--d:160ms"<?= $a_lead ?>><?= $ind['lead'] ?></p>
        <ul class="ph-points" data-reveal style="--d:240ms">
          <?php foreach ($ind['points'] as $pi => $pt): $ap = isset($ar['points'][$pi]) ? $i18n('pt'.$pi, $ar['points'][$pi]) : ''; ?>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 10 17.5 19 7"/></svg><span<?= $ap ?>><?= $pt ?></span></li>
          <?php endforeach; ?>
        </ul>
        <div class="ph-actions" data-reveal style="--d:320ms">
          <a href="<?= $base ?>#contact" class="btn btn-gold" data-i18n="ix.getquote">Get a quote <span class="arr">→</span></a>
          <a href="https://wa.me/966509517055" target="_blank" rel="noopener" class="btn btn-line" data-i18n="ix.wa">Chat on WhatsApp</a>
        </div>
      </div>
      <div class="ph-art" aria-hidden="true" data-reveal style="--d:200ms">
        <div class="art-card">
          <i class="ring r1"></i><i class="ring r2"></i>
          <span class="art-ic"><?= $ind['artIcon'] ?></span>
          <i class="orb o1"></i><i class="orb o2"></i><i class="orb o3"></i>
        </div>
        <div class="art-chip c1"><b<?= $a_chipB ?>><?= $ind['artChipB'] ?></b><small<?= $a_chipS ?>><?= $ind['artChipS'] ?></small></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= FEATURE CARDS ================= -->
<section class="sec s-feat">
  <div class="wrap">
    <div class="sec-head center">
      <p class="kicker" data-reveal<?= $a_fkick ?>><?= $ind['featKicker'] ?></p>
      <h2 class="h2" data-reveal style="--d:60ms"<?= $a_ftitle ?>><?= $ind['featTitle'] ?></h2>
    </div>
    <div class="fgrid cols-3">
      <?php foreach ($ind['features'] as $i => $f):
        $afh = isset($ar['features'][$i]['h3']) ? $i18n('f'.$i.'h', $ar['features'][$i]['h3']) : '';
        $afp = isset($ar['features'][$i]['p'])  ? $i18n('f'.$i.'p', $ar['features'][$i]['p'])  : ''; ?>
      <article class="fcard" data-reveal style="--c:<?= $ACCENTS[$i] ?>;--d:<?= $DELAYS[$i] ?>">
        <span class="fcard-no"><?= $f['no'] ?></span>
        <h3<?= $afh ?>><?= $f['h3'] ?></h3>
        <p<?= $afp ?>><?= $f['p'] ?></p>
      </article>
      <?php endforeach; ?>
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
      <?php foreach ($ind['faqs'] as $i => $q):
        $aq = isset($ar['faqs'][$i]['q']) ? $i18n('q'.$i, $ar['faqs'][$i]['q']) : '';
        $aa = isset($ar['faqs'][$i]['a']) ? $i18n('a'.$i, $ar['faqs'][$i]['a']) : ''; ?>
      <details data-reveal<?= $i ? ' style="--d:80ms"' : '' ?>><summary<?= $aq ?>><?= $q['q'] ?></summary><p<?= $aa ?>><?= $q['a'] ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= RELATED ================= -->
<section class="sec s-rel">
  <div class="wrap">
    <div class="sec-head center">
      <p class="kicker" data-reveal data-i18n="ix.keep">Keep exploring</p>
      <h2 class="h2" data-reveal style="--d:60ms" data-i18n="ix.related">Related <em>pages.</em></h2>
    </div>
    <div class="rels">
      <?php foreach ($ind['rels'] as $i => $r): ?>
      <?php
        $rk = 'ix.rel' . $i;
        $arB = isset($REL_AR[$r['b']]['b']) ? $i18n($rk.'b', $REL_AR[$r['b']]['b']) : '';
        $arS = isset($REL_AR[$r['b']]['s']) ? $i18n($rk.'s', $REL_AR[$r['b']]['s']) : '';
      ?>
      <a href="<?= $r['href'][0] === '#' ? $base . str_replace('#network', '#our-journey', $r['href']) : $r['href'] ?>" class="rel" data-reveal style="--c:<?= $r['accent'] ?>;--d:<?= ['0s','0.07s','0.14s'][$i] ?>">
        <span class="rel-ic"><?= $r['icon'] ?></span>
        <span class="rel-t"><b<?= $arB ?>><?= $r['b'] ?></b><small<?= $arS ?>><?= $r['s'] ?></small></span>
        <span class="rel-go"><span class="arr">→</span></span>
      </a>
      <?php endforeach; ?>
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
/* Collect this page's Arabic (per-page content + shared labels). foot.php emits
   it as a script AFTER i18n.js/i18n-generated.js but BEFORE i18n-engine.js so it
   merges into window.I18N.ar without being overwritten. */
$extra_i18n_ar = array_merge([
  'ix.home'     => 'الرئيسية',
  'ix.getquote' => 'اطلب عرض سعر',
  'ix.wa'       => 'تواصل عبر واتساب',
  'ix.keep'     => 'واصل الاستكشاف',
  'ix.related'  => 'صفحات <em>ذات صلة.</em>',
  'ix.ctaTitle' => 'جاهز للمضي <em>بأعمالك قدماً؟</em>',
  'ix.ctaText'  => 'احصل على خطة لوجستية مصمّمة حول منتجاتك وعملائك ونموّك، مع فريق مخصّص في الرياض وجدة.',
], $ar_map);
include $base . 'partials/foot.php';
?>
