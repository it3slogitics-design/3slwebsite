<?php
/**
 * Home page structured data. Every fact here also appears on the page.
 * Riyadh has its full address. For Jeddah only the city is given until 3SL
 * confirms the street address, then add 'streetAddress' and 'postalCode'.
 */
$ROOT_URL = canonical_url('');
$D  = is_ar() ? ar_dict('home') : [];
$tx = function ($key, $en) use ($D) { return isset($D[$key]) ? trim(strip_tags($D[$key])) : $en; };
$countries = array_map(function ($c) { return ['@type' => 'Country', 'name' => $c]; },
  ['Saudi Arabia', 'United Arab Emirates', 'Qatar', 'Bahrain', 'Oman', 'Kuwait']);
$hours = [['@type' => 'OpeningHoursSpecification',
  'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
  'opens' => '10:00', 'closes' => '18:00']];
$offers = array_map(function ($s) use ($ROOT_URL) {
  return ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s[0], 'description' => $s[1],
    'provider' => ['@id' => $ROOT_URL . '#org']]];
}, [
  [$tx('hm.svc.c1h', 'Cash on Delivery'), $tx('hm.svc.c1p', 'Collect payments in cash anywhere we deliver. We handle reconciliation and transfer your funds on a reliable 7-day cycle.')],
  [$tx('hm.svc.c2h', 'Warehouse & Fulfillment'), $tx('hm.svc.c2p', 'Store inventory in our Saudi Arabia warehouses for free and only pay minimal fulfillment fees. We pick, pack and ship for you.')],
  [$tx('hm.svc.c3h', 'Last-mile delivery'), $tx('hm.svc.c3pn', 'Pickup from your location or our warehouse, then doorstep delivery across Saudi Arabia.')],
  [$tx('hm.svc.c0h', 'Inventory & Return Management'), $tx('hm.svc.c0p', 'Refused and returned parcels come back to you or go back into stock.')],
]);
$faq = [
  ['faq.q1', 'faq.a1', 'Which cities do you deliver to?', 'All major cities across Saudi Arabia, plus the UAE, Qatar, Oman, Bahrain, Kuwait, Jordan and Pakistan — and 220+ destinations worldwide through our network.'],
  ['faq.q2', 'faq.a2', 'How does Cash on Delivery work?', 'Our courier collects payment at the door, every collection is scanned and reconciled, and the funds are remitted to you on an agreed schedule with a full statement.'],
  ['faq.q3', 'faq.a3', 'Is warehousing really free?', 'Yes — we offer free warehousing in Saudi Arabia for fulfillment clients. You pay only for the fulfillment and delivery services you use.'],
  ['faq.q4', 'faq.a4', 'How do I track a parcel?', 'Enter your tracking number at the top of this page, or message our team on WhatsApp with your order number.'],
  ['faq.q5', 'faq.a5', 'What are your working hours?', 'Saturday to Thursday, 10:00 AM – 6:00 PM (KSA time).'],
];
$branch = function ($id, $city, $tel, $address) use ($ROOT_URL, $hours) {
  return ['@type' => 'LocalBusiness', '@id' => $ROOT_URL . '#' . $id, 'name' => SITE_NAME . ' ' . $city,
    'parentOrganization' => ['@id' => $ROOT_URL . '#org'], 'url' => $ROOT_URL, 'image' => SITE_OG_IMG, 'logo' => SITE_LOGO,
    'telephone' => $tel, 'email' => 'info@3slogistics.me', 'openingHoursSpecification' => $hours,
    'address' => array_merge(['@type' => 'PostalAddress'], $address, ['addressLocality' => $city, 'addressCountry' => 'SA'])];
};
$graph = [
  [
    '@type' => 'Organization', '@id' => $ROOT_URL . '#org',
    'name' => SITE_NAME, 'legalName' => SITE_LEGAL, 'alternateName' => ['3SL', 'Standard Solutions Logistics'],
    'url' => $ROOT_URL, 'logo' => SITE_LOGO, 'image' => SITE_OG_IMG, 'email' => 'info@3slogistics.me', 'foundingDate' => '2020',
    'areaServed' => $countries,
    'sameAs' => [
      'https://www.facebook.com/standardsolutionslogistics2',
      'https://www.instagram.com/3s.logistics',
      'https://www.linkedin.com/company/standard-solutions-logistics/',
    ],
    'contactPoint' => [
      ['@type' => 'ContactPoint', 'telephone' => '+966509517055', 'contactType' => 'sales', 'areaServed' => 'SA', 'availableLanguage' => ['English', 'Arabic']],
      ['@type' => 'ContactPoint', 'telephone' => '+966551416707', 'contactType' => 'customer service', 'areaServed' => 'SA', 'availableLanguage' => ['English', 'Arabic']],
    ],
    'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'E-commerce logistics services', 'itemListElement' => $offers],
  ],
  $branch('riyadh', 'Riyadh', '+966509517055', ['streetAddress' => 'Warehouse #10 near AEMCO Mazen Logistics Park, 2nd Ring Road, Al Sulayi']),
  $branch('jeddah', 'Jeddah', '+966551416707', []),
  [
    '@type' => 'WebSite', '@id' => $ROOT_URL . '#website', 'url' => $ROOT_URL, 'name' => SITE_NAME,
    'publisher' => ['@id' => $ROOT_URL . '#org'], 'inLanguage' => ['en', 'ar'],
  ],
  [
    '@type' => 'FAQPage', 'inLanguage' => PAGE_LANG,
    'mainEntity' => array_map(function ($f) use ($tx) {
      return ['@type' => 'Question', 'name' => $tx($f[0], $f[2]),
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $tx($f[1], $f[3])]];
    }, $faq),
  ],
];
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
