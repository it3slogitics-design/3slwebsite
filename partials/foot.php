<?php
/**
 * Shared footer for inner pages. Expects $base (e.g. "../" or "../../").
 * Mirrors the home page footer; links point to home-page hash sections
 * and to the industries pages that exist on this site.
 */
$base = isset($base) ? $base : '';
$home = $base !== '' ? $base : './';   // folder root → clean URL (no index.php)
?>
</main>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="wrap footer__grid">
    <div class="footer__brand">
      <img src="<?= $base ?>assets/img/3sl-logo.png" alt="3S Logistics" class="footer__logo" width="761" height="226">
      <p data-i18n="ft.tag">3S Logistics (Standard Solutions Logistics), delivering on-time, every time. Your trusted partner for Cash on Delivery, warehousing and courier across the GCC and 220+ destinations.</p>
    </div>
    <div class="footer__col">
      <h4 data-i18n="ft.company">Company</h4>
      <a href="<?= $home ?>#about" data-i18n="nav.about">About</a><a href="<?= $home ?>#services" data-i18n="nav.services">Services</a><a href="<?= $home ?>#our-journey" data-i18n="nav.coverage">Network</a><a href="<?= $home ?>#values" data-i18n="ftx.values">Values</a><a href="<?= $home ?>#track" data-i18n="ftx.track">Track Shipment</a>
    </div>
    <div class="footer__col">
      <h4 data-i18n="nav.industries">Industries</h4>
      <a href="<?= $base ?>industries/fashion-apparel/" data-i18n="ind.1">Fashion &amp; apparel</a><a href="<?= $base ?>industries/beauty-perfume/" data-i18n="ind.2">Beauty &amp; perfume</a><a href="<?= $base ?>industries/electronics/" data-i18n="ind.3">Electronics</a><a href="<?= $base ?>industries/home-living/" data-i18n="ind.4">Home &amp; living</a><a href="<?= $base ?>industries/health-wellness/" data-i18n="ind.5">Health &amp; wellness</a><a href="<?= $base ?>industries/gifts-accessories/" data-i18n="ind.6">Gifts &amp; accessories</a>
    </div>
    <div class="footer__col">
      <h4 data-i18n="ft.reach">Contact</h4>
      <span data-i18n="ftx.loc">Riyadh &amp; Jeddah, Saudi Arabia</span>
      <a href="tel:+966509517055"><bdi>+966 50 951 7055</bdi></a>
      <a href="tel:+966551416707"><bdi>+966 55 141 6707</bdi></a>
      <a href="mailto:info@3slogistics.me">info@3slogistics.me</a>
      <span data-i18n="ftx.hours">Saturday – Thursday | 10 AM – 06 PM</span>
    </div>
  </div>
  <div class="wrap footer__bottom">
    <span data-i18n="ftx.rights">© 2026 3S Logistics. All rights reserved.</span>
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

<?php
/* Arabic for this page's own strings. Used by the /ar/ version only. */
if (isset($extra_i18n_ar) && is_array($extra_i18n_ar)) i18n_add($extra_i18n_ar);
?>
<script src="<?= $base ?>assets/js/main.js" defer></script>
</body>
</html>
