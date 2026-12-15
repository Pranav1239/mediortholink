<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['id'] ?? '');
$product = $slug !== '' ? find_product($slug) : null;
if (!$product) not_found();

$catHref = catalog_url($product['category']);
$trustPoints = [
    ['🛡️', 'ISO 13485:2012 Certified Manufacturing'],
    ['🚚', 'Fulfilled from Yeshwanthpur, Bangalore'],
    ['⚙️', 'Precision Engineered & Quality Tested'],
    ['📋', 'Technical Documentation on Request'],
];
$specLabel = 'font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px';
$specValue = 'font-size:15px;font-weight:800;color:#0f172a';

$pageTitle = $product['name'];
$pageDescription = $product['summary'] ?: null;
require __DIR__ . '/includes/header.php';
?>
<div style="background-color:#ffffff;min-height:100vh">

  <div style="padding-top:110px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0">
    <div style="max-width:1180px;margin:0 auto;padding:18px 1.5rem">
      <nav style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;font-size:13px;font-weight:600;color:#64748b" aria-label="Breadcrumb">
        <a href="<?= e(u('/')) ?>" style="color:#64748b;text-decoration:none">Home</a>
        <span style="color:#cbd5e1">/</span>
        <a href="<?= e(u('/services')) ?>" style="color:#64748b;text-decoration:none">Products</a>
        <span style="color:#cbd5e1">/</span>
        <a href="<?= e($catHref) ?>" style="color:#64748b;text-decoration:none"><?= e($product['category']) ?></a>
        <span style="color:#cbd5e1">/</span>
        <span style="color:#0f172a"><?= e($product['name']) ?></span>
      </nav>
    </div>
  </div>

  <div style="max-width:1180px;margin:0 auto;padding:48px 1.5rem 100px">

    <div class="sv-detailHero">
      <div>
        <div class="sv-detailImageSticky" style="background-color:#f1f5f9;border-radius:24px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 20px 40px rgba(15,23,42,0.06);aspect-ratio:1 / 1">
          <?php if ($product['image']): ?>
            <img src="<?= e(u($product['image'])) ?>" alt="<?= e($product['name']) ?>" style="width:100%;height:100%;object-fit:contain;background:#ffffff;padding:28px;box-sizing:border-box">
          <?php endif; ?>
          <div style="position:absolute;top:20px;left:20px">
            <span style="font-size:12px;font-weight:800;background-color:rgba(15,23,42,0.85);color:#ffffff;padding:6px 14px;border-radius:10px;backdrop-filter:blur(8px)">SKU: <?= e($product['sku']) ?></span>
          </div>
          <?php if ($product['certification']): ?>
            <div style="position:absolute;bottom:20px;left:20px">
              <span style="font-size:12px;font-weight:700;background-color:rgba(22,163,74,0.92);color:#ffffff;padding:6px 14px;border-radius:10px">✓ <?= e($product['certification']) ?></span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div style="display:flex;flex-direction:column">
        <span style="font-size:13px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1px;margin-bottom:14px">
          <?= e($product['category']) ?><?= $product['subcategory'] ? ' › ' . e($product['subcategory']) : '' ?>
        </span>
        <h1 class="sv-detailTitle" style="font-size:36px;font-weight:900;color:#0f172a;line-height:1.15;margin-bottom:18px"><?= e($product['name']) ?></h1>
        <p style="font-size:16px;color:#475569;line-height:1.75;margin-bottom:28px;max-width:620px"><?= e($product['summary']) ?></p>

        <div class="sv-detailQuickSpecs" style="display:grid;gap:1px;background-color:#e2e8f0;border:1px solid #e2e8f0;border-radius:18px;overflow:hidden;margin-bottom:32px">
          <div style="background-color:#f8fafc;padding:18px 20px"><span style="<?= $specLabel ?>">SKU</span><span style="<?= $specValue ?>"><?= e($product['sku']) ?></span></div>
          <?php if ($product['material']): ?>
            <div style="background-color:#f8fafc;padding:18px 20px"><span style="<?= $specLabel ?>">Primary Material</span><span style="<?= $specValue ?>"><?= e($product['material']) ?></span></div>
          <?php endif; ?>
          <div style="background-color:#f8fafc;padding:18px 20px"><span style="<?= $specLabel ?>">Fulfillment Center</span><span style="font-size:15px;font-weight:800;color:#0ea5e9">Yeshwanthpur, Bangalore</span></div>
          <div style="background-color:#f8fafc;padding:18px 20px"><span style="<?= $specLabel ?>">Certification</span><span style="<?= $specValue ?>"><?= e($product['certification'] ?: 'On Request') ?></span></div>
        </div>

        <div style="margin-bottom:32px">
          <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:10px">
            <a href="<?= e(u('/appointment')) ?>" style="flex:1 1 260px;background-color:#0ea5e9;color:#ffffff;padding:16px 24px;border-radius:14px;font-weight:700;font-size:15px;text-align:center;text-decoration:none">Get Pricing &amp; Availability</a>
            <a href="<?= e(u('/contact')) ?>" style="flex:1 1 200px;background-color:#f1f5f9;color:#0f172a;padding:16px 20px;border-radius:14px;font-weight:700;font-size:15px;text-align:center;text-decoration:none">Talk to a Product Specialist</a>
          </div>
          <?php if ($product['brochure']): ?>
            <a href="<?= e(u($product['brochure'])) ?>" target="_blank" rel="noopener" class="sv-brochure">
              <span class="sv-brochureIcon">PDF</span>
              <span><strong>Download Product Catalogue</strong><small>Full range of sizes &amp; options</small></span>
              <span class="sv-brochureArrow">↓</span>
            </a>
          <?php endif; ?>
          <p style="font-size:12.5px;color:#94a3b8;margin:0;font-weight:500">No obligation — our team replies with catalogs, MOQs &amp; certification documents within 1 business day.</p>
        </div>

        <div class="sv-detailTrustGrid" style="display:grid;gap:14px">
          <?php foreach ($trustPoints as [$ic, $label]): ?>
            <div style="display:flex;align-items:center;gap:10px">
              <span style="font-size:18px;flex-shrink:0"><?= $ic ?></span>
              <span style="font-size:13px;font-weight:600;color:#475569;line-height:1.4"><?= e($label) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php if ($product['specs']): ?>
      <div style="margin-bottom:40px">
        <h2 style="font-size:24px;font-weight:800;color:#0f172a;margin-bottom:4px">Key Engineering Specifications &amp; Features</h2>
        <p style="font-size:14px;color:#64748b;margin-bottom:24px">Precision detailing for <?= e(mb_strtolower($product['name'])) ?>, verified against clinical and export documentation standards.</p>
        <div class="sv-detailSpecGrid" style="display:grid;gap:16px">
          <?php foreach ($product['specs'] as $spec): ?>
            <div style="display:flex;align-items:flex-start;gap:14px;background:#f8fafc;padding:18px 20px;border-radius:16px;border:1px solid #e2e8f0">
              <div style="width:26px;height:26px;border-radius:50%;background-color:rgba(14,165,233,0.15);color:#0ea5e9;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0;margin-top:1px">✓</div>
              <p style="font-size:14px;color:#334155;line-height:1.6;margin:0;font-weight:500"><?= e((string) $spec) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="sv-detailClosingCta" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px;background:linear-gradient(135deg,#0f172a 0%,#0ea5e9 140%);border-radius:24px;padding:36px 40px">
      <div>
        <h3 style="font-size:22px;font-weight:800;color:#ffffff;margin-bottom:6px">Sourcing <?= e($product['name']) ?> in bulk or for export?</h3>
        <p style="font-size:14px;color:rgba(255,255,255,0.8);margin:0">We quote MOQs, landed costs, and lead times directly from our Bangalore facility — no distributor markup.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="<?= e(u('/appointment')) ?>" style="background-color:#ffffff;color:#0f172a;padding:14px 24px;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none;white-space:nowrap">Request Bulk Pricing</a>
        <a href="<?= e($catHref) ?>" style="border:1px solid rgba(255,255,255,0.4);color:#ffffff;padding:14px 24px;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none">Browse <?= e($product['category']) ?> →</a>
      </div>
    </div>

  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
