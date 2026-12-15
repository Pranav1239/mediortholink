<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$clients = array_values(array_filter(all_clients(), static fn($c) => !empty($c['logo'])));
$testimonials = all_testimonials();
$users = [
    ['users', 'Orthopaedic Surgeons', 'Trauma, joint replacement, spine and arthroscopy surgeons who need the right implant, size and instruments on the day of surgery.', ['Case-wise implant sets', 'Size range on standby', 'Technical support for the case']],
    ['building', 'Hospitals & Trauma Centres', 'Multi-speciality and orthopaedic hospitals that need dependable stock and quick replenishment for their operation theatres.', ['Consignment & OT stock', 'Fast replenishment', 'Batch-wise documentation']],
    ['shield', 'Government Institutions', 'Government hospitals and institutes of medical sciences that need certified products and complete tender paperwork.', ['ISO & MSME certified supply', 'Tender & rate-contract support', 'Compliance documents']],
    ['award', 'Medical Colleges', 'Teaching hospitals and medical colleges training surgeons, with reliable implants for both clinical work and training.', ['Teaching-hospital supply', 'Workshop & demo sets', 'Product training']],
];
$pageTitle = 'Our Users';
$pageDescription = 'Orthopaedic surgeons, hospitals, government institutions and medical colleges who use MediOrtho Link implants and surgical goods.';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx">
  <?php page_hero('Our Users', 'Built around the people <span class="pg-accent">who operate.</span>', 'From the surgeon planning a case to the hospital stocking its OT, here is who uses MediOrtho Link implants and surgical goods — and what we do for each.'); ?>

  <section class="us">
    <div class="sh-container">
      <div class="us-grid">
        <?php foreach ($users as $i => [$ic, $title, $desc, $points]): ?>
          <article class="us-card" style="--ui: <?= $i ?>">
            <span class="us-ico"><?= icon($ic, 24) ?></span>
            <h2 class="us-title"><?= e($title) ?></h2>
            <p class="us-desc"><?= e($desc) ?></p>
            <ul class="us-list">
              <?php foreach ($points as $pt): ?><li><span class="pr-check">✓</span><?= e($pt) ?></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if ($clients): ?>
  <section class="us-trust">
    <div class="sh-container">
      <div class="us-trust-head">
        <h2 class="sx-h2">Used every day at</h2>
        <a href="<?= e(u('/clients')) ?>" class="mm-all">See all clients &rarr;</a>
      </div>
    </div>
    <div class="lg-marquee" aria-label="Client logos">
      <div class="lg-track">
        <?php for ($k = 0; $k < 2; $k++): foreach ($clients as $c): ?>
          <span class="lg-item"<?= $k ? ' aria-hidden="true"' : '' ?>><img src="<?= e(u($c['logo'])) ?>" alt="<?= $k ? '' : e($c['name']) ?>" loading="lazy"></span>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($testimonials): ?>
  <section class="us-voices">
    <div class="sh-container">
      <h2 class="sx-h2">What our users say</h2>
      <div class="us-quotes">
        <?php foreach ($testimonials as $t): ?>
          <figure class="us-quote">
            <blockquote>&ldquo;<?= e($t['quote']) ?>&rdquo;</blockquote>
            <figcaption><strong><?= e($t['name']) ?></strong><?php if ($t['designation']): ?><small><?= e($t['designation']) ?></small><?php endif; ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
