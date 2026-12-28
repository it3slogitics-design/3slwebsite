<?php
/**
 * Server side language layer (EN at "/", AR at "/ar/").
 *
 * English pages render exactly as they are written.
 * Arabic pages are thin wrappers in /ar/... that set PAGE_LANG = 'ar' and run
 * the same English page. The finished HTML then passes through i18n_render(),
 * which swaps every data-i18n element for its Arabic text and fixes the links.
 * Google therefore gets a real Arabic page at its own URL.
 *
 * Arabic text lives in ONE place: partials/ar-dict.php (site) and
 * partials/industry-ar.php (industry detail pages).
 */
require_once __DIR__ . '/config.php';

if (!defined('PAGE_LANG')) define('PAGE_LANG', 'en');
function is_ar() { return PAGE_LANG === 'ar'; }

/** Site-root path of a page in a given language, e.g. /ar/industries/ */
function lang_path($path, $lang) {
  $root = rtrim((string)parse_url(SITE_URL, PHP_URL_PATH), '/') . '/';
  $path = trim($path, '/');
  return $root . ($lang === 'ar' ? 'ar/' : '') . ($path === '' ? '' : $path . '/');
}
/** Absolute URL of a page in a given language. */
function lang_url($path, $lang) {
  return canonical_url(($lang === 'ar' ? 'ar/' : '') . trim($path, '/'));
}
/** Arabic dictionary: shared keys, plus the home page's own keys. */
function ar_dict($scope = 'shared') {
  static $d = null;
  if ($d === null) $d = require __DIR__ . '/ar-dict.php';
  return $scope === 'home' ? array_merge($d['shared'], $d['home']) : $d['shared'];
}
/** Arabic <title> and description for a page path, or null. */
function ar_seo($path) {
  static $s = null;
  if ($s === null) $s = require __DIR__ . '/ar-seo.php';
  return $s[trim($path, '/')] ?? null;
}

/** Start translating the output. Does nothing on English pages. */
function i18n_begin($path, array $dict) {
  if (!is_ar()) return;
  $GLOBALS['I18N_PATH'] = trim($path, '/');
  $GLOBALS['I18N_DICT'] = $dict;
  ob_start('i18n_render');
}
function i18n_add(array $more) {
  if (is_ar()) $GLOBALS['I18N_DICT'] = array_merge($GLOBALS['I18N_DICT'], $more);
}

function i18n_render($html) {
  $dict = $GLOBALS['I18N_DICT'];
  $html = preg_replace('/<!--.*?-->/s', '', $html);

  // 1) Swap the inner HTML of each data-i18n element.
  $out = ''; $pos = 0;
  while (preg_match('/<([a-z0-9]+)\b[^>]*\sdata-i18n="([^"]+)"[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE, $pos)) {
    $start = $m[0][1] + strlen($m[0][0]);
    $tag = $m[1][0]; $key = $m[2][0];
    $out .= substr($html, $pos, $start - $pos);
    $pos = $start;
    if (!isset($dict[$key])) continue;
    // Find the matching closing tag, allowing for nested tags of the same name.
    $depth = 1; $scan = $start; $end = null;
    while (preg_match('#<(/?)' . $tag . '\b[^>]*>#i', $html, $t, PREG_OFFSET_CAPTURE, $scan)) {
      $depth += $t[1][0] === '/' ? -1 : 1;
      $scan = $t[0][1] + strlen($t[0][0]);
      if ($depth === 0) { $end = $t[0][1]; break; }
    }
    if ($end === null) continue;
    $out .= $dict[$key];
    $pos = $end;
  }
  $html = $out . substr($html, $pos);

  // 2) Placeholders.
  $html = preg_replace_callback('/<(?:input|textarea)\b[^>]*data-i18n-ph="([^"]+)"[^>]*>/i', function ($m) use ($dict) {
    if (!isset($dict[$m[1]])) return $m[0];
    $v = htmlspecialchars($dict[$m[1]], ENT_QUOTES, 'UTF-8');
    return preg_replace_callback('/\splaceholder="[^"]*"/', function () use ($v) { return ' placeholder="' . $v . '"'; }, $m[0]);
  }, $html);

  // 3) Relative links: files go to the site root, pages go to their /ar/ version.
  $here = $GLOBALS['I18N_PATH'] === '' ? [] : explode('/', $GLOBALS['I18N_PATH']);
  $root = lang_path('', 'en');
  return preg_replace_callback('/\s(href|src|poster)="([^"]*)"/', function ($m) use ($here, $root) {
    $u = $m[2];
    if ($u === '' || $u[0] === '#' || $u[0] === '/' || preg_match('/^[a-z][a-z0-9+.-]*:/i', $u)) return $m[0];
    [$file, $hash] = array_pad(explode('#', $u, 2), 2, null);
    $parts = $here;
    foreach (explode('/', $file) as $p) {
      if ($p === '..') array_pop($parts);
      elseif ($p !== '.' && $p !== '') $parts[] = $p;
    }
    $abs = implode('/', $parts);
    $isFile = strpos($abs, 'assets/') === 0 || strpos($abs, 'connection/') === 0;
    $url = $isFile ? $root . $abs : lang_path($abs, 'ar');
    return ' ' . $m[1] . '="' . $url . ($hash !== null ? '#' . $hash : '') . '"';
  }, $html);
}
