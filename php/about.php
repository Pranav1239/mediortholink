<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$s = settings();
$leadership = all_leadership();
$clientCount = count(all_clients());
$pageTitle = 'About Us';
$pageDescription = 'MediOrtho Link — orthopaedic implants and surgical goods from Bangalore since 2013. Government of India certified with ISO & MSME registration.';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx abx">

  <!-- Intro + office video -->
  <section class="abx-intro">
    <div class="sh-container abx-intro-grid">
      <div class="abx-video"><?php office_video('vd--lg'); ?></div>
      <div class="abx-copy">
        <span class="abx-tag"><b>About</b> Company</span>
        <h1 class="abx-title">Medi Ortho <span class="pg-accent">Link</span></h1>
        <p>We supply orthopaedic implants and surgical goods from Bangalore, started in 2013 with over 15 years of industry experience.</p>
        <p>A company certified by the Government of India with ISO &amp; MSME registration. Our head office is situated in Yeshwanthpur, Bangalore.</p>
        <blockquote class="abx-quote">&ldquo;Connecting Excellence in Orthopedic Implants and Surgical Goods&rdquo;</blockquote>
        <div class="abx-actions">
          <a href="<?= e(u('/services')) ?>" class="x-btn x-btn--dark">Explore Products <span aria-hidden="true">&rarr;</span></a>
          <a href="<?= e(tel_href($s['officePhone'])) ?>" class="abx-call">
            <span class="abx-call-ico"><?= icon('phone', 18) ?></span>
            <span><small>Call us 24/7</small><strong><?= e($s['officePhone']) ?></strong></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Numbers -->
  <section class="abx-stats">
    <div class="sh-container">
      <div class="abx-stats-row">
        <div><strong>2013</strong><small>Founded in Bangalore</small></div>
        <div><strong>15+</strong><small>Years of experience</small></div>
        <div><strong><?= max($clientCount, 15) ?>+</strong><small>Hospitals &amp; colleges served</small></div>
        <div><strong>ISO &amp; MSME</strong><small>Govt. of India certified</small></div>
      </div>
    </div>
  </section>

  <!-- Vision / Mission -->
  <section class="abx-vm">
    <div class="sh-container abx-vm-grid">
      <article class="abx-vm-card">
        <span class="abx-vm-ico"><?= icon('info', 22) ?></span>
        <h2>Our Vision</h2>
        <p>A world where every patient receives top-tier orthopaedic solutions that speed up recovery and improve quality of life.</p>
      </article>
      <article class="abx-vm-card abx-vm-card--red">
        <span class="abx-vm-ico"><?= icon('shield', 22) ?></span>
        <h2>Our Mission</h2>
        <p>To connect healthcare professionals with exceptional orthopaedic implants and surgical goods, fostering excellence in patient care.</p>
      </article>
    </div>
  </section>

  <!-- Office -->
  <section class="abx-office">
    <div class="sh-container abx-office-grid">
      <div class="abx-office-copy">
        <?= pill('Our Office') ?>
        <h2 class="sx-h2">Visit our head office in <span class="pg-accent">Yeshwanthpur.</span></h2>
        <p>Surgeons, hospital teams and partners are always welcome. Our office houses our stock, our documentation desk and the team that coordinates every case.</p>
        <p class="abx-addr"><?= icon('pin', 18) ?> <?= e($s['addressLine1']) ?>, <?= e($s['addressLine2']) ?></p>
        <a href="<?= e(u('/gallery')) ?>" class="x-btn x-btn--dark">View gallery <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="abx-office-photos">
        <a href="<?= e(u('/images/own/reception-team.jpg')) ?>" data-lightbox="office" data-caption="Reception & front desk" class="abx-ph abx-ph--a"><img src="<?= e(u('/images/own/reception-team.jpg')) ?>" alt="MediOrtho Link reception and front desk" loading="lazy"></a>
        <a href="<?= e(u('/images/own/office-lobby.jpg')) ?>" data-lightbox="office" data-caption="Office lobby" class="abx-ph abx-ph--b"><img src="<?= e(u('/images/own/office-lobby.jpg')) ?>" alt="MediOrtho Link office lobby" loading="lazy"></a>
        <a href="<?= e(u('/images/own/office-map-wall-blue.jpg')) ?>" data-lightbox="office" data-caption="Serving India & Karnataka" class="abx-ph abx-ph--c"><img src="<?= e(u('/images/own/office-map-wall-blue.jpg')) ?>" alt="MediOrtho Link coverage wall" loading="lazy"></a>
      </div>
    </div>
  </section>

  <!-- Recognition -->
  <section class="abx-rec">
    <div class="sh-container">
      <div class="abx-rec-head">
        <div>
          <?= pill('Recognition') ?>
          <h2 class="sx-h2">Recognised by the industry</h2>
        </div>
        <a href="<?= e(u('/certificates')) ?>" class="mm-all">All certificates &rarr;</a>
      </div>
      <div class="abx-rec-grid">
        <a href="<?= e(u('/images/own/award-ceremony.jpg')) ?>" data-lightbox="awards" data-caption="MediOrtho Link, Bangalore — award ceremony" class="abx-rec-card abx-rec-card--wide">
          <img src="<?= e(u('/images/own/award-ceremony.jpg')) ?>" alt="MediOrtho Link receiving an award on stage" loading="lazy">
          <span><strong>Award ceremony</strong><small>MediOrtho Link, Bangalore honoured on stage</small></span>
        </a>
        <a href="<?= e(u('/images/own/award-koda-2025.jpg')) ?>" data-lightbox="awards" data-caption="KODA Udyamita Samarambha, Bengaluru 2025" class="abx-rec-card">
          <img src="<?= e(u('/images/own/award-koda-2025.jpg')) ?>" alt="KODA award 2025" loading="lazy">
          <span><strong>KODA Award 2025</strong><small>Karnataka Orthopaedic Distributors Association</small></span>
        </a>
        <a href="<?= e(u('/images/own/cert-koda-membership.jpg')) ?>" data-lightbox="awards" data-caption="KODA membership certificate" class="abx-rec-card">
          <img src="<?= e(u('/images/own/cert-koda-membership.jpg')) ?>" alt="KODA membership certificate" loading="lazy">
          <span><strong>KODA Member No. 027</strong><small>Certificate of membership</small></span>
        </a>
      </div>
    </div>
  </section>

  <?php section_core_values(); ?>

  <?php if ($leadership): ?>
  <section class="pg-expertSection">
    <div class="sh-container">
      <div class="pg-expertWrapper">
        <div class="pg-expertTop">
          <?php section_eyebrow('Our Leadership'); ?>
          <h2 class="pg-aboutTitle">Meet the Team</h2>
        </div>
        <div class="pg-doctorsLists">
          <?php foreach ($leadership as $person): ?>
            <div class="pg-expertCard">
              <div class="pg-overflowExpert">
                <img src="<?= e(u($person['image'] ?: '/images/logo.png')) ?>" width="612" height="720" loading="lazy" alt="<?= e($person['name']) ?>" class="pg-expertImage">
              </div>
              <div class="pg-cardContentWrap" style="cursor: default">
                <p class="pg-expertDesignation"><?= e($person['role']) ?></p>
                <p class="pg-expertName"><?= e($person['name']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
