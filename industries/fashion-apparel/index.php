<?php
$base = '../../';
$ind = [
  'slug'     => 'fashion-apparel',
  'seoTitle' => 'Fashion & Apparel Delivery with COD & Returns in KSA | 3S Logistics',
  'seoDesc'  => 'Size swaps, easy returns and secure COD for fashion and abaya brands in Saudi Arabia. Handled right at the door by 3S Logistics couriers.',
  'accent'   => 'var(--precision)',
  'chip'     => 'Fashion &amp; apparel',
  'title'    => 'Fashion &amp; apparel delivery with <em>returns that work.</em>',
  'lead'     => 'Size swaps and easy returns, handled right at the door. 3S Logistics helps fashion and abaya brands in Saudi Arabia keep conversion high with COD, fast delivery and a returns flow customers trust.',
  'points'   => ['Door-step size swaps and returns','COD for first-time buyers','Free storage for seasonal stock'],
  'artIcon'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a2 2 0 1 1 2 2c-1 0-2 .7-2 1.8V9M12 9 3 15.5c-.8.6-.4 1.5.6 1.5h16.8c1 0 1.4-.9.6-1.5L12 9Z"/></svg>',
  'artChipB' => 'COD',
  'artChipS' => 'built for fashion',
  'featKicker' => 'Why fashion brands choose 3S Logistics',
  'featTitle'  => 'Returns are part of <em>the model.</em>',
  'features' => [
    ['no'=>'01','h3'=>'Exchange at the door','p'=>'Couriers can facilitate size swaps on delivery, so fewer orders become lost sales.'],
    ['no'=>'02','h3'=>'COD builds trust','p'=>'Many shoppers prefer to pay once they have seen the item. COD removes the biggest barrier for new buyers.'],
    ['no'=>'03','h3'=>'Returns restocked','p'=>'Returned garments are inspected and restocked in our warehouse, ready for the next order.'],
    ['no'=>'04','h3'=>'Seasonal storage','p'=>'Pre-stock new collections, Ramadan and Eid ranges and sale stock for free in Riyadh and Jeddah.'],
    ['no'=>'05','h3'=>'Fast delivery','p'=>'Same-day and next-day options for in-season fashion.'],
    ['no'=>'06','h3'=>'Clear reconciliation','p'=>'COD collected, returned and refused orders are matched in a single statement.'],
  ],
  'faqs' => [
    ['q'=>'Can couriers handle size exchanges?','a'=>'We support exchange and return flows at the door. Terms are set per client, so tell us your return policy and we will configure it.'],
    ['q'=>'How are refused COD orders handled?','a'=>'Refused parcels come back through our tracked reverse-logistics process and are returned to you or restocked in our warehouse.'],
  ],
  'rels' => [
    ['href'=>'#services','accent'=>'var(--movement)','icon'=>'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9h11a5 5 0 0 1 0 10H9M4 9l4-4M4 9l4 4"/></svg>','b'=>'Pickups &amp; returns','s'=>'Scheduled pickups and hassle-free reverse logistics for returns.'],
    ['href'=>'#services','accent'=>'var(--connect)','icon'=>'<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M14.5 9.2c-.5-.8-1.4-1.2-2.5-1.2-1.5 0-2.5.8-2.5 2s1 1.7 2.5 2 2.5.8 2.5 2-1 2-2.5 2c-1.1 0-2-.4-2.5-1.2M12 6.5V8M12 16v1.5"/></svg>','b'=>'Cash on Delivery','s'=>'Pioneers of exclusive COD in KSA. We collect, reconcile and remit, fast and transparent.'],
    ['href'=>'#services','accent'=>'var(--infra)','icon'=>'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10 12 4l9 6v10H3zM7 20v-6h10v6M7 17h10"/></svg>','b'=>'Warehousing &amp; fulfillment','s'=>'Store free in Riyadh and Jeddah. We pick, pack and ship every order.'],
  ],
];
include $base . 'partials/industry-template.php';
