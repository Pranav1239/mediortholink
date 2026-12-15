<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$certs = all_certificates();
$pageTitle = 'Certificates';
$pageDescription = 'MediOrtho Link certifications: ISO 9001:2015, Udyam (MSME), drug licence, GST, KODA membership and manufacturer dealership certificates.';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx">
  <?php page_hero('Certificates', 'Certified, registered <span class="pg-accent">&amp; trusted.</span>', 'ISO 9001:2015 certified, MSME (Udyam) registered and licensed by the Drugs Control Department — a member of the Karnataka Orthopaedic Distributors Association and an authorised dealer for leading implant manufacturers.'); ?>

  <section class="ct">
    <div class="sh-container">
      <div class="ct-grid">
        <?php foreach ($certs as $i => $c): ?>
          <article class="ct-card<?= $c['image'] ? ' ct-card--img' : '' ?>" style="--ci: <?= $i ?>">
            <?php if ($c['image']): ?>
              <a href="<?= e(u($c['image'])) ?>" class="ct-media" data-lightbox="certs" data-caption="<?= e($c['title']) ?>">
                <img src="<?= e(u($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy">
                <span class="ct-zoom">View certificate</span>
              </a>
            <?php else: ?>
              <div class="ct-seal" aria-hidden="true"><?= icon('shield', 34) ?></div>
            <?php endif; ?>
            <div class="ct-body">
              <?php if ($c['issuer']): ?><span class="ct-issuer"><?= e($c['issuer']) ?></span><?php endif; ?>
              <h2 class="ct-title"><?= e($c['title']) ?></h2>
              <?php if ($c['description']): ?><p class="ct-desc"><?= e($c['description']) ?></p><?php endif; ?>
              <?php if (!empty($c['document'])): ?><a href="<?= e(u($c['document'])) ?>" target="_blank" rel="noopener" class="ct-pdf"><span>PDF</span> View certificate</a><?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="ct-note">
        <span><?= icon('document', 20) ?></span>
        <p><strong>Need copies for your tender or vendor registration?</strong> Download our company profile, or ask us for test reports and other documents.</p>
        <a href="<?= e(u('/docs/medi-ortho-link-company-profile.pdf')) ?>" target="_blank" rel="noopener" class="x-btn x-btn--dark">Company profile (PDF) <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
