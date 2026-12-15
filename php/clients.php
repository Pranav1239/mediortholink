<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$clients = all_clients();
$groups = group_by($clients, 'client_group');
$groupInfo = [
    'Private Hospitals' => ['Leading multi-speciality hospitals across Bangalore.', 'building'],
    'Government Institutions' => ['Government hospitals and institutes of medical sciences across Karnataka.', 'shield'],
    'Private Medical Colleges' => ['Teaching hospitals and medical colleges training the next generation of surgeons.', 'award'],
];
$pageTitle = 'Our Clients';
$pageDescription = 'Hospitals, government institutions and medical colleges across Karnataka supplied by MediOrtho Link.';
$stats = '<div class="ph-stats"><div><strong>' . count($clients) . '+</strong><small>Institutions served</small></div><div><strong>' . count($groups) . '</strong><small>Sectors</small></div><div><strong>2013</strong><small>Supplying since</small></div></div>';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx">
  <?php page_hero('Our Clients', 'Trusted by hospitals <span class="pg-accent">across Karnataka.</span>', 'Private hospitals, government institutions and medical colleges rely on MediOrtho Link for orthopaedic implants and surgical goods.', $stats); ?>

  <section class="cl">
    <div class="sh-container">
      <?php foreach ($groups as $g => $rows): [$gDesc, $gIcon] = $groupInfo[$g] ?? ['', 'building']; ?>
        <div class="cl-group">
          <div class="cl-head">
            <span class="cl-head-ico"><?= icon($gIcon, 20) ?></span>
            <div>
              <h2 class="cl-head-title"><?= e($g) ?> <em><?= count($rows) ?></em></h2>
              <?php if ($gDesc): ?><p><?= e($gDesc) ?></p><?php endif; ?>
            </div>
          </div>
          <div class="cl-grid">
            <?php foreach ($rows as $c) client_tile($c); ?>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="ct-note">
        <span><?= icon('building', 20) ?></span>
        <p><strong>Supplying a hospital or medical college?</strong> Talk to our team about rate contracts, consignment stock and case support.</p>
        <a href="<?= e(u('/contact')) ?>" class="x-btn x-btn--dark">Become a client <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
