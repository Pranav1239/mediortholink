<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';
require_once __DIR__ . '/includes/icons.php';

$s = settings();
$pageTitle = 'Contact Us';
$inquiryStatus = $_GET['inquiry'] ?? '';
$officeAddress = trim($s['addressLine1'] . ', ' . $s['addressLine2'], ', ');

$mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('MediOrtho Link, ' . $officeAddress);
$quick = [
    ['phone', 'Call the office', $s['officePhone'], tel_href($s['officePhone']), false],
    ['phone', 'Sales enquiries', $s['salesPhone'] ?: $s['officePhone'], tel_href($s['salesPhone'] ?: $s['officePhone']), false],
    ['whatsapp', 'WhatsApp', 'Chat with our team', whatsapp_href(), true],
    ['mail', 'Email us', $s['email'], 'mailto:' . $s['email'], false],
];

require __DIR__ . '/includes/header.php';
?>
<div class="cp">
  <div class="sh-container">

    <header class="cp-hero">
      <div class="cp-hero-copy">
        <?= pill('Contact MediOrtho Link') ?>
        <h1 class="cp-title">Let&rsquo;s talk about <span class="pg-accent">your next case.</span></h1>
        <p class="cp-lead">Surgeons, hospitals and medical device partners &mdash; our Yeshwanthpur team helps with implants, instruments, availability, pricing and documentation.</p>
      </div>
      <div class="cp-hero-side">
        <figure class="cp-photo">
          <img src="<?= e(u('/images/own/reception-team.jpg')) ?>" alt="MediOrtho Link reception, Yeshwanthpur, Bangalore" fetchpriority="high">
          <figcaption class="cp-stat"><span class="cp-dot"></span><span><strong>Usually replies within 1 business day</strong><small>Our front desk, Yeshwanthpur, Bangalore</small></span></figcaption>
        </figure>
      </div>
    </header>

    <div class="cp-quick">
      <?php foreach ($quick as $i => [$ic, $label, $value, $href, $external]): ?>
        <a href="<?= e($href) ?>" class="cp-q" style="--qi: <?= $i ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>>
          <span class="cp-q-ico<?= $ic === 'whatsapp' ? ' cp-q-ico--wa' : '' ?>"><?= $ic === 'whatsapp' ? whatsapp_icon(20) : icon($ic, 20) ?></span>
          <span class="cp-q-label"><?= e($label) ?></span>
          <span class="cp-q-value"><?= e($value) ?></span>
          <span class="cp-q-arrow" aria-hidden="true">&rarr;</span>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="cp-main">
      <div class="cp-formwrap">
        <h2 class="cp-h2">Send us a request</h2>
        <p class="cp-sub">Pick what you need and leave your details &mdash; we&rsquo;ll call you back.</p>
        <?php inquiry_form('contact', '/contact', $inquiryStatus); ?>
      </div>

      <aside class="cp-office">
        <div class="cp-map">
          <iframe title="MediOrtho Link office location" src="https://www.google.com/maps?q=<?= e(rawurlencode($officeAddress)) ?>&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="cp-office-body">
          <a href="<?= e(u('/images/own/office-lobby.jpg')) ?>" class="cp-lobby" data-lightbox="contact" data-caption="Office lobby, Yeshwanthpur"><img src="<?= e(u('/images/own/office-lobby.jpg')) ?>" alt="MediOrtho Link office lobby" loading="lazy"></a>
          <span class="cp-office-tag">Head Office &middot; Bangalore</span>
          <h3 class="cp-office-name">MediOrtho Link</h3>
          <p class="cp-office-addr"><?= e($s['addressLine1']) ?><br><?= e($s['addressLine2']) ?></p>
          <a href="<?= e($mapsLink) ?>" target="_blank" rel="noopener" class="cp-directions"><?= icon('pin', 16) ?> Get directions <span aria-hidden="true">&rarr;</span></a>
          <dl class="cp-facts">
            <?php if (!empty($s['businessHours'])): ?><div><dt>Hours</dt><dd><?= e($s['businessHours']) ?></dd></div><?php endif; ?>
            <div><dt>Email</dt><dd><?= implode('<br>', array_map('e', array_filter([$s['email'], $s['secondaryEmail'] ?? '']))) ?></dd></div>
            <div><dt>Certified</dt><dd>ISO 13485:2012 &amp; MSME &middot; Govt. of India</dd></div>
          </dl>
        </div>
      </aside>
    </div>

  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
