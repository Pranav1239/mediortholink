<?php
declare(strict_types=1);
$s = settings();
?>
<footer class="ft-footerSection">
  <div class="ft-container">
    <div class="fc">
      <div class="fc-copy">
        <h2 class="fc-title">Stocking your OT for the next case?</h2>
        <p class="fc-text">Talk to our Bangalore team about implants, instruments, availability and pricing.</p>
      </div>
      <div class="fc-actions">
        <a href="<?= e(u('/appointment')) ?>" class="x-btn x-btn--dark">Request Implants <span aria-hidden="true">&rarr;</span></a>
        <a href="<?= e(tel_href($s['officePhone'])) ?>" class="fc-call"><?= icon('phone', 16) ?> <?= e($s['officePhone']) ?></a>
      </div>
    </div>
    <div class="ft-footerCard">
      <div class="ft-grid">
        <div class="ft-brandCol">
          <a href="<?= e(u('/')) ?>" class="ft-logoWrap">
            <img src="<?= e(u('/images/logo.png')) ?>" width="383" height="383" alt="MediOrtho Link" class="ft-footerLogo" loading="lazy">
          </a>
          <p class="ft-brandBio"><?= e($s['brandBio']) ?></p>
          <div class="ft-sister">
            <img src="<?= e(u('/images/strength-for-your-bones.png')) ?>" width="120" height="132" alt="Strength for your Bones" loading="lazy">
          </div>
        </div>

        <div class="ft-linksCol">
          <h4 class="ft-colTitle">Company Links</h4>
          <ul class="ft-linksList">
            <li><a href="<?= e(u('/')) ?>" class="ft-footerLink">Home</a></li>
            <li><a href="<?= e(u('/about')) ?>" class="ft-footerLink">About Us</a></li>
            <li><a href="<?= e(u('/services')) ?>" class="ft-footerLink">Products</a></li>
            <li><a href="<?= e(u('/faq')) ?>" class="ft-footerLink">FAQ</a></li>
            <li><a href="<?= e(u('/gallery')) ?>" class="ft-footerLink">Gallery</a></li>
            <li><a href="<?= e(u('/certificates')) ?>" class="ft-footerLink">Certificates</a></li>
            <li><a href="<?= e(u('/clients')) ?>" class="ft-footerLink">Our Clients</a></li>
            <li><a href="<?= e(u('/users')) ?>" class="ft-footerLink">Our Users</a></li>
            <li><a href="<?= e(u('/blogs')) ?>" class="ft-footerLink">Blogs</a></li>
            <li><a href="<?= e(u('/contact')) ?>" class="ft-footerLink">Contact Us</a></li>
          </ul>
        </div>

        <div class="ft-addressCol">
          <h4 class="ft-colTitle">Office Address</h4>
          <div class="ft-addressText">
            <p><?= e($s['addressLine1']) ?></p>
            <p><?= e($s['addressLine2']) ?></p>
            <p><?= e($s['certificationText']) ?></p>
            <p class="ft-phoneHighlight">Ph: <?= e($s['officePhone']) ?></p>
          </div>
        </div>

        <div class="ft-contactCol">
          <h4 class="ft-colTitle">Contact Us</h4>
          <div class="ft-contactText">
            <p><a href="mailto:<?= e($s['email']) ?>" class="ft-emailLink"><?= e($s['email']) ?></a></p>
            <p><?= e($s['officePhone']) ?> - Office</p>
            <p><?= e($s['salesPhone']) ?> - Sales</p>
            <?php if ($s['businessHours'] !== ''): ?><p class="ft-hoursText"><?= e($s['businessHours']) ?></p><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="ft-divider"></div>
      <div class="ft-bottomBar">
        <p class="ft-copyrightText">MediOrtho Link <?= date('Y') ?> | All Rights Reserved.</p>
        <p class="ft-credit">Banner X-rays adapted from Wikimedia Commons: Mikael Häggström (CC0), Nicolai.Berger (<a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a>), Kolossos (<a href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener">CC BY-SA 3.0</a>), DavidIvar (CC BY-SA 4.0).</p>
      </div>
    </div>
  </div>
</footer>

</div>
</div>

<a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener noreferrer" class="wa-whatsappButton" aria-label="Chat with MediOrtho Link on WhatsApp">
  <?= whatsapp_icon(30) ?>
</a>

<script src="<?= e(u('/assets/js/site.js')) ?>?v=<?= filemtime(APP_ROOT . '/assets/js/site.js') ?>" defer></script>
</body>
</html>
