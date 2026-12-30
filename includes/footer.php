<?php if (!isset($page)) { http_response_code(404); exit; } ?>
</main>
<footer class="site-footer"><div class="container"><div class="footer-main">
<div><?php require __DIR__ . '/brand-link.php'; ?><p><?= tr('We buy used Range Rovers and supply used parts across the United Arab Emirates (UAE).') ?></p></div>
<div>
  <h2><?= tr('Company') ?></h2>
  <a href="<?= localHref('/about') ?>"><?= tr('About Us') ?></a>
  <a href="<?= localHref('/how-it-works') ?>"><?= tr('How It Works') ?></a>
  <a href="<?= localHref('/about#services') ?>"><?= tr('Services') ?></a>
</div>
<div>
  <h2><?= tr('Support') ?></h2>
  <a href="<?= localHref('/faq') ?>"><?= tr('FAQ') ?></a>
  <a href="<?= localHref('/contact') ?>"><?= tr('Contact Us') ?></a>
</div>
<div><h2><?= tr('Legal') ?></h2><a href="<?= localHref('/privacy-policy') ?>"><?= tr('Privacy Policy') ?></a><a href="<?= localHref('/terms-conditions') ?>"><?= tr('Terms & Conditions') ?></a></div>
</div>
<div class="footer-bottom">
  <span>© <?= gmdate("Y") ?> <bdi lang="en">Damaged Car Uae</bdi></span>
  <a class="footer-credit" href="https://studio.farhadcomputer.xyz/" lang="en" dir="ltr">Design and Development by <strong>Farhad Computer AI Studio</strong></a>
  <span><?= tr('Dubai, United Arab Emirates') ?></span>
</div></div></footer>
<div class="floating-contact">
<?php if ($callNumber = whatsappNumber()):
    $callLabel = match (locale()) {
        'bn' => 'এখনই কল করুন',
        'ar' => 'اتصل الآن',
        default => 'Call now',
    };
?>
<a class="floating-call" href="tel:+<?= e($callNumber) ?>" title="<?= e($callLabel) ?>" aria-label="<?= e($callLabel) ?>">
  <svg width="25" height="25" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.56 3.58.56a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.19 2.46.56 3.59a1 1 0 0 1-.25 1.01z"/></svg>
</a>
<?php endif; ?>
<a class="floating-whatsapp" href="<?= whatsappHref(whatsappInquiryMessage(), '/contact#whatsapp') ?>" aria-label="<?= tr(whatsappNumber() === null ? 'Contact us' : 'Contact us on WhatsApp') ?>"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.7A8.9 8.9 0 0 1 8.1 19.6L3 21l1.4-4.8A8.9 8.9 0 1 1 21 11.7Z"/><path d="M9 8c-.5-.8-2.1.1-1.7 1.8.5 2.2 2.9 4.7 5.3 5.4 1.9.5 3.1-1.1 2.3-1.7l-1.7-1c-.3-.1-.5 0-.7.4-.4.6-.8.3-1.6-.3-.8-.6-1.5-1.3-1.8-2-.2-.3 0-.5.3-.8.4-.4.5-.7.3-1Z"/></svg></a>
</div>
</body></html>
