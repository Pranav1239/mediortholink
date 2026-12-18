<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';
require_once __DIR__ . '/includes/icons.php';

$testimonials = all_testimonials();
$latestProducts = latest_products(4);
$latestBlogs = all_blogs(3);

$banners = all_banners();
if (!$banners) {
    require_once __DIR__ . '/includes/seed-data.php';
    $keys = ['kicker', 'title', 'subtitle', 'image', 'image_position', 'button_text', 'button_link'];
    $banners = array_map(static fn($b) => array_combine($keys, $b), seed_banners());
}
$categories = showcase_categories();
$productCount = count(all_products());
$logoClients = array_values(array_filter(all_clients(), static fn($c) => !empty($c['logo'])));
$officePhone = setting('officePhone');

$inquiryStatus = $_GET['inquiry'] ?? '';

require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hx" data-hero>
  <div class="hx-frame">
    <?php foreach ($banners as $i => $b): ?>
      <div class="hx-slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide>
        <img class="hx-img" src="<?= e(u($b['image'])) ?>" alt="" <?= $i === 0 ? 'fetchpriority="high"' : 'decoding="async"' ?> style="object-position: <?= e($b['image_position'] ?: '50% 50%') ?>">
        <div class="hx-copy">
          <?php if ($b['kicker']): ?><span class="hx-kicker"><span class="x-pill-dot"></span><?= e($b['kicker']) ?></span><?php endif; ?>
          <<?= $i === 0 ? 'h1' : 'p' ?> class="hx-title"><?= e($b['title']) ?></<?= $i === 0 ? 'h1' : 'p' ?>>
          <?php if ($b['subtitle']): ?><p class="hx-sub"><?= e($b['subtitle']) ?></p><?php endif; ?>
          <div class="hx-actions">
            <?php if ($b['button_text']): ?>
              <a href="<?= e(u($b['button_link'] ?: '/services')) ?>" class="x-btn x-btn--light"><span class="x-btn-ico">&rarr;</span><?= e($b['button_text']) ?></a>
            <?php endif; ?>
            <a href="<?= e(u('/services')) ?>" class="x-btn x-btn--ghost">Our Products</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <div class="hx-shade" aria-hidden="true"></div>
    <?= mesh_svg('hx-mesh') ?>

    <div class="hx-stats">
      <div class="hx-stat"><span class="hx-stat-n" data-count="15" data-suffix="+">15+</span><span class="hx-stat-l">Years Experience</span></div>
      <div class="hx-stat"><span class="hx-stat-n" data-count="<?= max($productCount, 1) ?>" data-suffix="+"><?= $productCount ?>+</span><span class="hx-stat-l">Products in Catalog</span></div>
      <div class="hx-stat"><span class="hx-stat-n" data-count="100" data-suffix="%">100%</span><span class="hx-stat-l">ISO &amp; MSME Certified</span></div>
    </div>

    <?php if (count($banners) > 1): ?>
    <div class="hx-controls">
      <button type="button" class="hx-arrow" data-hero-prev aria-label="Previous slide">&larr;</button>
      <div class="hx-dots">
        <?php foreach ($banners as $i => $_): ?>
          <button type="button" class="hx-dot<?= $i === 0 ? ' is-active' : '' ?>" aria-label="Show slide <?= $i + 1 ?>" data-hero-dot><span></span></button>
        <?php endforeach; ?>
      </div>
      <button type="button" class="hx-arrow" data-hero-next aria-label="Next slide">&rarr;</button>
    </div>
    <?php endif; ?>

    <a href="<?= e(tel_href($officePhone)) ?>" class="hx-notch">
      <span class="hx-notch-ico"><?= icon('phone', 18, '#ffffff') ?></span>
      <span><strong>Est. 2013 &middot; Bangalore</strong><small>Call <?= e($officePhone) ?></small></span>
    </a>
  </div>
</section>

<!-- INTRO: card stack -->
<section class="hz" data-hz>
  <div class="sh-container hz-grid">
    <div class="hz-copy">
      <?= pill('Govt. ISO 9001:2015 & MSME Certified') ?>
      <h2 class="hz-title"><span class="hz-line"><span>Engineered</span></span> <span class="hz-line"><span>for Better</span></span> <span class="hz-line hz-accent"><span>Recovery.</span></span></h2>
      <p class="hz-sub">MediOrtho Link supplies a complete range of orthopaedic implants and surgical goods &mdash; from trauma plates and nailing systems to joint, spine and arthroscopy solutions &mdash; to hospitals across India since 2013.</p>
      <div class="hz-actions">
        <a href="<?= e(u('/services')) ?>" class="x-btn x-btn--dark hz-cta"><?= icon('document', 18, '#ffffff') ?>View Product Catalogue</a>
        <a href="<?= e(u('/appointment')) ?>" class="hz-link">Request Implants <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="hz-trust">
        <div class="hz-badges" aria-label="Certifications">
          <span class="hz-badge"><b>ISO</b><small>9001</small></span>
          <span class="hz-badge"><b>MSME</b><small>Regd.</small></span>
          <span class="hz-badge"><b>GOVT</b><small>of India</small></span>
          <span class="hz-badge"><b>2013</b><small>Est.</small></span>
          <span class="hz-badge"><b><?= max($productCount, 1) ?>+</b><small>Products</small></span>
        </div>
        <div class="hz-rating">
          <span class="hz-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
          <span>Trusted by leading surgeons</span>
        </div>
      </div>
    </div>

    <div class="hz-stack" data-hz-stack aria-hidden="true">
      <?php foreach ($categories as $i => $c): ?>
        <div class="hz-card" data-hz-card style="--k: <?= $i ?>">
          <div class="hz-card-media">
            <?php if ($c['image']): ?><img src="<?= e(u($c['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
          </div>
          <div class="hz-card-foot">
            <span class="hz-card-name"><?= e($c['name']) ?></span>
            <span class="hz-card-tag"><?= e($c['tagline'] ?: $c['count'] . ' products') ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($categories): ?>
<!-- CATEGORY SHOWCASE -->
<section class="cx" id="categories">
  <div class="sh-container">
    <div class="cx-head">
      <?= pill('Our Product Range') ?>
      <h2 class="cx-title">Solutions for Every Specialty</h2>
      <p class="cx-lead">Certified implants and instruments across every orthopaedic discipline, ready to ship from our Bangalore facility.</p>
    </div>
    <div class="cx-grid">
      <?php foreach ($categories as $i => $c): ?>
        <a href="<?= e(catalog_url($c['name'])) ?>" class="cx-card" style="--i: <?= $i ?>" data-tilt>
          <div class="cx-media">
            <?php if ($c['image']): ?><img src="<?= e(u($c['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
            <span class="cx-count"><?= $c['count'] ?> product<?= $c['count'] === 1 ? '' : 's' ?></span>
          </div>
          <div class="cx-body">
            <div>
              <h3 class="cx-name"><?= e($c['name']) ?></h3>
              <?php if ($c['tagline']): ?><p class="cx-tag"><?= e($c['tagline']) ?></p><?php endif; ?>
            </div>
            <span class="cx-arrow" aria-hidden="true">&rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="cx-more"><a href="<?= e(u('/services')) ?>" class="x-btn x-btn--dark">View Full Catalogue <span aria-hidden="true">&rarr;</span></a></div>
  </div>
</section>
<?php endif; ?>

<?php if ($logoClients): ?>
<!-- CLIENTS -->
<section class="lg">
  <div class="sh-container lg-head">
    <p class="lg-label"><span class="lg-line"></span>Trusted by leading hospitals &amp; medical colleges across Karnataka</p>
    <a href="<?= e(u('/clients')) ?>" class="mm-all">Our clients &rarr;</a>
  </div>
  <div class="lg-marquee" aria-label="Client logos">
    <div class="lg-track">
      <?php for ($k = 0; $k < 2; $k++): foreach ($logoClients as $c): ?>
        <span class="lg-item"<?= $k ? ' aria-hidden="true"' : '' ?>><img src="<?= e(u($c['logo'])) ?>" alt="<?= $k ? '' : e($c['name']) ?>" loading="lazy"></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php section_why_tabs(); ?>

<!-- ABOUT -->
<section class="ab" data-ab>
  <div class="sh-container ab-grid">
    <div class="ab-visual" aria-hidden="true">
      <div class="ab-main"><img src="<?= e(u('/images/own/office-lobby.jpg')) ?>" alt="" loading="lazy" data-parallax="-0.06"></div>
      <div class="ab-second"><img src="<?= e(u('/images/own/reception-team.jpg')) ?>" alt="" loading="lazy"></div>
      <div class="ab-badge">
        <span class="ab-badge-n">2013</span>
        <span class="ab-badge-l">Serving Indian<br>hospitals since</span>
      </div>
      <div class="ab-chip"><?= icon('shield', 18, '#0ea5e9') ?><span><strong>ISO 9001:2015</strong><small>&amp; MSME Certified</small></span></div>
    </div>

    <div class="ab-copy">
      <?= pill('Welcome to MediOrtho Link') ?>
      <h2 class="ab-title">Connecting surgeons with implants they can <span class="pg-accent">trust.</span></h2>
      <p class="ab-text">Founded in 2013 in Bangalore, MediOrtho Link is a Government of India certified distributor of orthopaedic implants &amp; surgical goods. From our Yeshwanthpur facility we supply hospitals and surgeons under an ISO 9001:2015 certified quality system &mdash; on time, every case.</p>

      <div class="ab-points">
        <div class="ab-point">
          <span class="ab-point-ico"><?= icon('box', 20) ?></span>
          <div><h3>Global Quality Implants</h3><p>Top-grade implants and instruments engineered for precision and durability.</p></div>
        </div>
        <div class="ab-point">
          <span class="ab-point-ico"><?= icon('info', 20) ?></span>
          <div><h3>Surgeon &amp; Clinical Partnerships</h3><p>We work with surgeons and academicians to turn clinical insight into the right solutions.</p></div>
        </div>
      </div>

      <div class="ab-actions">
        <a href="<?= e(u('/about')) ?>" class="x-btn x-btn--dark">More About Us <span aria-hidden="true">&rarr;</span></a>
        <a href="<?= e(tel_href($officePhone)) ?>" class="ab-call">
          <span class="ab-call-ico"><?= icon('phone', 16, '#ffffff') ?></span>
          <span><small>Talk to our team</small><strong><?= e($officePhone) ?></strong></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- OFFICE VIDEO -->
<section class="hv">
  <div class="sh-container hv-grid">
    <div class="hv-copy">
      <?= pill('Inside MediOrtho Link') ?>
      <h2 class="sx-h2">See where your implants <span class="pg-accent">come from.</span></h2>
      <p>Take a short tour of our head office in Yeshwanthpur, Bangalore &mdash; the team, the stock and the desk that coordinates every case.</p>
      <div class="hv-links">
        <a href="<?= e(u('/gallery')) ?>" class="hv-link"><?= icon('image', 18) ?><span><strong>Gallery</strong><small>Office, team &amp; awards</small></span></a>
        <a href="<?= e(u('/certificates')) ?>" class="hv-link"><?= icon('shield', 18) ?><span><strong>Certificates</strong><small>ISO, MSME &amp; KODA</small></span></a>
      </div>
    </div>
    <?php office_video('vd--lg'); ?>
  </div>
</section>

<?php if ($latestProducts): ?>
<!-- LATEST PRODUCTS -->
<section class="sh-section">
  <div class="sh-container">
    <div class="pg-latestTop">
      <?php section_eyebrow('Fresh to the Catalog'); ?>
      <div class="pg-latestHeaderRow">
        <h2 class="pg-latestTitle">Latest Products</h2>
        <a href="<?= e(u('/services')) ?>" class="pg-latestViewAll">View All Products &rarr;</a>
      </div>
    </div>
    <div class="pg-latestGrid">
      <?php foreach ($latestProducts as $p): ?>
        <a href="<?= e(u('/services/' . rawurlencode($p['slug']))) ?>" class="pg-latestCard">
          <div class="pg-latestImageWrap">
            <?php if ($p['image']): ?>
              <img src="<?= e(u($p['image'])) ?>" alt="<?= e($p['name']) ?>" class="pg-latestImage" loading="lazy">
            <?php else: ?>
              <div class="pg-latestImagePlaceholder"></div>
            <?php endif; ?>
            <span class="pg-latestBadge">New</span>
          </div>
          <div class="pg-latestCardBody">
            <span class="pg-latestCategory"><?= e($p['category']) ?><?= $p['subcategory'] ? ' › ' . e($p['subcategory']) : '' ?></span>
            <h3 class="pg-latestName"><?= e($p['name']) ?></h3>
            <span class="pg-latestSku">SKU: <?= e($p['sku']) ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php section_process_steps(); ?>

<!-- INQUIRY FORM -->
<section class="iq" id="inquiry" data-iq>
  <div class="sh-container">
    <div class="iq-shell">
      <div class="iq-side">
        <?= pill('Request Implants') ?>
        <h2 class="iq-title">Need implants for an <span class="pg-accent">upcoming case?</span></h2>
        <p class="iq-text">Tell us what you need. Our Bangalore team replies with availability, pricing and catalogues &mdash; usually within one business day.</p>

        <div class="iq-contacts">
          <a href="<?= e(tel_href($officePhone)) ?>" class="iq-contact">
            <span class="iq-contact-ico"><?= icon('phone', 18) ?></span>
            <span><small>Call us</small><strong><?= e($officePhone) ?></strong></span>
          </a>
          <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="iq-contact">
            <span class="iq-contact-ico iq-contact-ico--wa"><?= whatsapp_icon(18) ?></span>
            <span><small>WhatsApp</small><strong>Chat with our team</strong></span>
          </a>
          <a href="mailto:<?= e(setting('email')) ?>" class="iq-contact">
            <span class="iq-contact-ico"><?= icon('mail', 18) ?></span>
            <span><small>Email</small><strong><?= e(setting('email')) ?></strong></span>
          </a>
        </div>

        <div class="iq-photo">
          <img src="<?= e(u('/images/own/office-map-wall-blue.jpg')) ?>" alt="" loading="lazy">
          <span class="iq-photo-chip"><span class="x-pill-dot"></span>Replies within 1 business day</span>
        </div>
      </div>

      <?php inquiry_form('home', '/#inquiry', $inquiryStatus); ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<!-- TESTIMONIALS -->
<section class="sh-section">
  <div class="pg-testimonialsWrapper">
    <div class="pg-testimonialsTop">
      <?php section_eyebrow('Clinical Testimonials'); ?>
      <h2 class="pg-completeText">Trusted by Orthopedic Surgeons &amp; Healthcare Leaders</h2>
    </div>
    <div class="pg-testimonialsMarquee">
      <div class="pg-testimonialsMarqueeItems">
        <?php foreach (array_merge($testimonials, $testimonials) as $t): ?>
          <div class="pg-testimonialsMarqueeItem">
            <div class="pg-topTestimonial">
              <?php if (!empty($t['image'])): ?>
                <img src="<?= e(u($t['image'])) ?>" width="240" height="240" loading="lazy" alt="<?= e($t['name']) ?>" class="pg-testiIcon">
              <?php else: ?>
                <div class="pg-testiIconPlaceholder" aria-hidden="true"><img src="<?= e(u(BADGE_ICON)) ?>" alt="" class="pg-testiIconPlaceholderMark"></div>
              <?php endif; ?>
              <img src="<?= e(u('/images/698cb6c54e15a0922e59ac51_Frame_95876.webp')) ?>" width="208" height="208" loading="lazy" alt="" aria-hidden="true" class="pg-testiIcon pg-testiIconQuote">
            </div>
            <div class="pg-middleTestimonial">
              <p class="pg-testimonialsDesp">&ldquo;<?= e($t['quote']) ?>&rdquo;</p>
            </div>
            <div class="pg-bottomTestimonial">
              <p class="pg-testiAuthorName"><?= e($t['name']) ?></p>
              <p class="pg-testiAuthorDesig"><?= e($t['designation'] ?? '') ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($latestBlogs): ?>
<!-- BLOG -->
<section class="sh-section">
  <div class="sh-container pg-blogsSectionWrapper">
    <div class="pg-latestTop">
      <?php section_eyebrow('MediOrtho Link Blog'); ?>
      <div class="pg-latestHeaderRow">
        <h2 class="pg-latestTitle">Insights &amp; Updates</h2>
        <a href="<?= e(u('/blogs')) ?>" class="pg-latestViewAll">View All Articles &rarr;</a>
      </div>
    </div>
    <div class="pg-blogsGrid">
      <?php foreach ($latestBlogs as $post): ?>
        <a href="<?= e(u('/blogs/' . rawurlencode($post['slug']))) ?>" class="pg-blogsCard">
          <div class="pg-blogsImageWrap">
            <?php if (!empty($post['cover_image'])): ?>
              <img src="<?= e(u($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>" class="pg-blogsImage" loading="lazy">
            <?php else: ?>
              <div class="pg-blogsImagePlaceholder"><img src="<?= e(u(BADGE_ICON)) ?>" alt="" aria-hidden="true"></div>
            <?php endif; ?>
          </div>
          <div class="pg-blogsCardBody">
            <span class="pg-blogsMeta"><?= e(format_date($post['published_date'])) ?></span>
            <h3 class="pg-blogsTitle"><?= e($post['title']) ?></h3>
            <?php if (!empty($post['excerpt'])): ?><p class="pg-blogsExcerpt"><?= e($post['excerpt']) ?></p><?php endif; ?>
            <span class="pg-blogsReadMore">Read Details &rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
