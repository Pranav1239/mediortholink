<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$photos = all_gallery();
$albums = array_keys(group_by($photos, 'category'));
$pageTitle = 'Gallery';
$pageDescription = 'Photos of the MediOrtho Link office in Yeshwanthpur, Bangalore, our team, awards and recognition.';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx">
  <?php page_hero('Gallery', 'Inside <span class="pg-accent">MediOrtho Link</span>', 'Our Bangalore head office, our team and the recognition we have earned along the way.'); ?>

  <section class="gl" data-gallery>
    <div class="sh-container">
      <?php if (count($albums) > 1): ?>
        <div class="gl-filters" role="tablist" aria-label="Albums">
          <button type="button" class="gl-chip is-on" data-filter="*">All <em><?= count($photos) ?></em></button>
          <?php foreach ($albums as $a): ?>
            <button type="button" class="gl-chip" data-filter="<?= e($a) ?>"><?= e($a) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($photos): ?>
        <div class="gl-grid">
          <?php foreach ($photos as $i => $p): ?>
            <a href="<?= e(u($p['image'])) ?>" class="gl-item" data-album="<?= e($p['category']) ?>" data-lightbox="gallery" data-caption="<?= e($p['title'] . ($p['caption'] ? ' — ' . $p['caption'] : '')) ?>" style="--gi: <?= $i ?>">
              <img src="<?= e(u($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
              <span class="gl-cap"><strong><?= e($p['title']) ?></strong><small><?= e($p['category']) ?></small></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="gl-empty">Photos will appear here soon.</p>
      <?php endif; ?>
    </div>
  </section>

  <section class="gl-video">
    <div class="sh-container gl-video-inner">
      <div class="gl-video-copy">
        <?= pill('Office tour') ?>
        <h2 class="sx-h2">Take a walk through our office</h2>
        <p>See where your implants are stocked, checked and dispatched from &mdash; our head office in Yeshwanthpur, Bangalore.</p>
        <a href="<?= e(u('/contact')) ?>" class="x-btn x-btn--dark">Visit us <span aria-hidden="true">&rarr;</span></a>
      </div>
      <?php office_video(); ?>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
