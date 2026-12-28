<?php
/**
 * Site-wide config for SEO. Change SITE_URL here once when the domain changes.
 * Canonical / OG / sitemap URLs are built from SITE_URL + the page's path.
 */
if (!defined('SITE_URL')) {
  // Production domain, no trailing slash. On the live site the industries
  // pages live at the web root (e.g. https://3slogistics.me/industries/).
  define('SITE_URL',   'https://3slogistics.me');
  define('SITE_NAME',  '3S Logistics');
  define('SITE_LEGAL', 'Standard Solutions Logistics');
  define('SITE_LOCALE','en_SA');
  define('SITE_THEME', '#0f144f');      // navy, matches the nav
  define('SITE_LOGO',   SITE_URL . '/assets/img/3sl-logo.png');
  define('SITE_OG_IMG', SITE_URL . '/assets/img/3sl-share.jpg');   // 1200x630 share image
  define('SITE_WA',    '966509517055');
}

/**
 * Build an absolute canonical URL for a page path (e.g. "industries/electronics").
 * Pass '' for the home page.
 */
function canonical_url($path = '') {
  $path = trim($path, '/');
  return rtrim(SITE_URL, '/') . '/' . ($path === '' ? '' : $path . '/');
}
