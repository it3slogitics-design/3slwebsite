<?php
/**
 * Shared <head> + nav for inner pages (industries, etc.)
 * Expects before include:
 *   $base      — relative path back to site root, e.g. "../" or "../../"
 *   $page_title, $page_desc  — SEO strings
 *   $active    — which nav item is active (e.g. "industries")
 *   $page_path — canonical path for this page, e.g. "industries/electronics" (no slashes)
 *   $page_jsonld — (optional) array of JSON-LD graph nodes to embed
 *   $og_type   — (optional) Open Graph type, defaults to "website"
 * Uses THIS site's theme: Poppins font, navy nav, 3sl-logo.png.
 */
require_once __DIR__ . '/i18n.php';
$base       = isset($base) ? $base : '';
$page_title = isset($page_title) ? $page_title : SITE_NAME;
$page_desc  = isset($page_desc) ? $page_desc : SITE_NAME . ' — Cash on Delivery, warehousing and courier across the GCC.';
$active     = isset($active) ? $active : '';
$page_path  = isset($page_path) ? $page_path : '';
$og_type    = isset($og_type) ? $og_type : 'website';
$canonical  = lang_url($page_path, PAGE_LANG);
if (is_ar()) {
  if ($seo = ar_seo($page_path)) { [$page_title, $page_desc] = $seo; }
  if (!empty($faqs_ar)) { $faqs = $faqs_ar; }                 // Arabic FAQ schema
  if (!empty($breadcrumbs_ar)) { $breadcrumbs = $breadcrumbs_ar; }
}
i18n_begin($page_path, ar_dict());
$home       = $base !== '' ? $base : './';   // folder root → Apache serves its index.php; URL stays clean
$esc = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };

// Breadcrumb JSON-LD is built automatically from $breadcrumbs (array of [name,path]).
$jsonld_graph = [];
if (!empty($breadcrumbs)) {
  $items = [];
  foreach ($breadcrumbs as $i => $bc) {
    $items[] = ['@type'=>'ListItem','position'=>$i+1,'name'=>$bc[0],'item'=>lang_url($bc[1], PAGE_LANG)];
  }
  $jsonld_graph[] = ['@type'=>'BreadcrumbList','itemListElement'=>$items];
}
// FAQ JSON-LD from $faqs (array of ['q'=>..,'a'=>..])
if (!empty($faqs)) {
  $mainEntity = [];
  foreach ($faqs as $q) {
    $mainEntity[] = ['@type'=>'Question','name'=>strip_tags($q['q']),
      'acceptedAnswer'=>['@type'=>'Answer','text'=>strip_tags($q['a'])]];
  }
  $jsonld_graph[] = ['@type'=>'FAQPage','mainEntity'=>$mainEntity];
}
if (!empty($page_jsonld)) { $jsonld_graph = array_merge($jsonld_graph, $page_jsonld); }
?><!DOCTYPE html>
<html lang="<?= PAGE_LANG ?>" dir="<?= is_ar() ? 'rtl' : 'ltr' ?>" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= $esc($page_title) ?></title>
<meta name="description" content="<?= $esc($page_desc) ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<link rel="canonical" href="<?= $esc($canonical) ?>">
<meta name="theme-color" content="<?= SITE_THEME ?>">
<meta name="author" content="<?= SITE_NAME ?>">
<!-- Open Graph -->
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:type" content="<?= $esc($og_type) ?>">
<meta property="og:locale" content="<?= is_ar() ? 'ar_SA' : SITE_LOCALE ?>">
<meta property="og:locale:alternate" content="<?= is_ar() ? SITE_LOCALE : 'ar_SA' ?>">
<meta property="og:title" content="<?= $esc($page_title) ?>">
<meta property="og:description" content="<?= $esc($page_desc) ?>">
<meta property="og:url" content="<?= $esc($canonical) ?>">
<meta property="og:image" content="<?= SITE_OG_IMG ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="3S Logistics">
<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $esc($page_title) ?>">
<meta name="twitter:description" content="<?= $esc($page_desc) ?>">
<meta name="twitter:image" content="<?= SITE_OG_IMG ?>">
<link rel="icon" href="<?= $base ?>assets/img/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<?php if (is_ar()): ?><link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
<?php endif; ?><link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<link rel="stylesheet" href="<?= $base ?>assets/css/industries.css">
<link rel="stylesheet" href="<?= $base ?>assets/css/rtl.css">
<link rel="alternate" hreflang="en" href="<?= lang_url($page_path, 'en') ?>">
<link rel="alternate" hreflang="ar" href="<?= lang_url($page_path, 'ar') ?>">
<link rel="alternate" hreflang="x-default" href="<?= lang_url($page_path, 'en') ?>">
<?php if (!empty($jsonld_graph)): ?>
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@graph'=>$jsonld_graph], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<script>document.documentElement.classList.replace('no-js','js');</script>
</head>
<body class="ipage">

<a class="skip" href="#main">Skip to content</a>
<div class="progress" id="progress" aria-hidden="true"></div>

<!-- ================= NAV ================= -->
<header class="nav is-scrolled" id="nav">
  <div class="nav__inner">
    <a href="<?= $home ?>" class="brand" aria-label="3S Logistics home">
      <img src="<?= $base ?>assets/img/3sl-logo.png" alt="3S Logistics" class="brand__logo" width="761" height="226">
    </a>
   <nav class="nav__links" id="navLinks" aria-label="Primary">
      <a href="<?= $home ?>#about" data-i18n="nav.about">About</a>
      <a href="<?= $home ?>#journey" data-i18n="nav.how">How it works</a>
       <a href="<?= $base ?>industries/"<?= $active==='industries' ? ' class="is-active"' : '' ?> data-i18n="nav.industries">Industries</a>
      <a href="<?= $home ?>#services" data-i18n="nav.services">Services</a>
    
     <a href="<?= $home ?>#values" data-i18n="hm.nav.values">Values</a>
      <!-- <a href="<?= $home ?>#our-journey" data-i18n="nav.coverage">Network</a> -->
      <a href="<?= $home ?>#track" data-i18n="nav.track">Track</a>
      <a href="<?= $home ?>#contact" class="btn btn--gold btn--sm" data-i18n="nav.quote">Work with us</a>
      <div class="lang" role="group" aria-label="Language">
        <a href="<?= lang_path($page_path, 'en') ?>" hreflang="en" lang="en"<?= is_ar() ? '' : ' aria-current="true"' ?>>EN</a>
        <a href="<?= lang_path($page_path, 'ar') ?>" hreflang="ar" lang="ar"<?= is_ar() ? ' aria-current="true"' : '' ?>>عربي</a>
      </div>
    </nav>
    <button class="nav__toggle" id="navToggle" aria-expanded="false" aria-controls="navLinks" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<main id="main">
