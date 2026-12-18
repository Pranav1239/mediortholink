<?php
/**
 * Site header. Set before including:
 *   $pageTitle (optional), $pageDescription (optional)
 */
declare(strict_types=1);
require_once __DIR__ . '/icons.php';

$path = current_path();
$isHome = $path === '/';
$categoryMenu = category_menu();
// Mega menu: category menu enriched with the showcase image + product count.
$megaInfo = [];
foreach (showcase_categories() as $c) $megaInfo[$c['name']] = $c;
$megaCats = array_map(static fn($g) => $g + ['image' => $megaInfo[$g['category']]['image'] ?? '', 'count' => $megaInfo[$g['category']]['count'] ?? 0, 'tagline' => $megaInfo[$g['category']]['tagline'] ?? ''], $categoryMenu);
usort($megaCats, static fn($a, $b) => ($megaInfo[$a['category']]['order'] ?? 999) <=> ($megaInfo[$b['category']]['order'] ?? 999));
$title = isset($pageTitle) && $pageTitle ? $pageTitle . ' | MediOrtho Link' : 'MediOrtho Link - Distributors of Orthopaedic Implants & Surgical Goods';
$description = $pageDescription ?? 'MediOrtho Link, founded in 2013 in Bangalore, is a Govt. of India certified (ISO 9001:2015 & MSME) distributor of orthopaedic implants & surgical goods in Yeshwanthpur, Bangalore.';

$isActive = static function (string $href) use ($path): bool {
    if ($href === '/') return $path === '/';
    return $path === $href || str_starts_with($path, $href . '/');
};

$drawerLinks = [
    ['/', 'Home', 'home'],
    ['/about', 'About Us', 'info'],
    ['/services', 'Products', 'box'],
    ['/faq', 'FAQ', 'question'],
    ['/gallery', 'Gallery', 'image'],
    ['/certificates', 'Certificates', 'shield'],
    ['/clients', 'Our Clients', 'building'],
    ['/users', 'Our Users', 'users'],
    ['/contact', 'Contact Us', 'mail'],
];
$officePhone = setting('officePhone');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="icon" href="<?= e(u('/images/logo.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(u('/images/logo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="<?= e(u('/assets/css/site.css')) ?>?v=<?= filemtime(APP_ROOT . '/assets/css/site.css') ?>">
<link rel="stylesheet" href="<?= e(u('/assets/css/v2.css')) ?>?v=<?= filemtime(APP_ROOT . '/assets/css/v2.css') ?>">
<script>
window.SITE_BASE = <?= json_encode(base_path()) ?>;
(function (d) {
  d.documentElement.classList.add('js');
  try {
    var seen = sessionStorage.getItem('mol_intro');
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (<?= $isHome ? 'false' : 'true' ?> || seen || reduce) d.documentElement.classList.add('pl-skip', 'is-ready');
    else sessionStorage.setItem('mol_intro', '1');
  } catch (e) { d.documentElement.classList.add('pl-skip', 'is-ready'); }
})(document);
</script>
</head>
<body<?= $isHome ? ' class="is-home"' : '' ?>>
<?php if ($isHome): ?>
<div class="pl" data-preloader aria-hidden="true">
  <div class="pl-curtain pl-curtain--top"></div>
  <div class="pl-curtain pl-curtain--bottom"></div>
  <div class="pl-center">
    <div class="pl-mark">
      <svg class="pl-ring" viewBox="0 0 200 200">
        <circle class="pl-ring-track" cx="100" cy="100" r="92"/>
        <path class="pl-arc pl-arc--red" d="M100 192 A92 92 0 0 1 8 100 A92 92 0 0 1 100 8"/>
        <path class="pl-arc pl-arc--blue" d="M100 8 A92 92 0 0 1 192 100 A92 92 0 0 1 100 192"/>
      </svg>
      <img src="<?= e(u('/images/logo.png')) ?>" alt="" class="pl-logo" width="383" height="383">
    </div>
    <div class="pl-bar"><span></span></div>
  </div>
</div>
<?php endif; ?>
<div class="sx-progress" data-scroll-progress></div>
<div class="ly-pageWrapper">
<div class="ly-mainWrapper">

<header class="nav-header<?= $isHome ? ' nav-headerTransparent' : ' nav-headerScrolled' ?>" data-nav data-home="<?= $isHome ? '1' : '0' ?>">
  <div class="nav-inner" data-nav-inner>
    <a href="<?= e(u('/')) ?>" class="nav-brand">
      <img src="<?= e(u('/images/logo-mark.png')) ?>" width="246" height="266" alt="" class="nav-brandLogo">
      <span class="nav-brandText"><strong>Medi <b>Ortho</b> Link</strong><small>Bringing Life Back To Your Bones</small></span>
    </a>

    <nav class="nav-desktopNav">
      <?php foreach ([['/', 'Home'], ['/about', 'About Us']] as [$href, $label]): $active = $isActive($href); ?>
        <a href="<?= e(u($href)) ?>" class="nav-navLink<?= $active ? ' nav-navLinkActive' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?>>
          <?= e($label) ?><?php if ($active): ?><span class="nav-navLinkUnderline"></span><?php endif; ?>
        </a>
      <?php endforeach; ?>

      <div class="nav-megaTrigger" data-mega>
        <?php $active = $isActive('/services'); ?>
        <a href="<?= e(u('/services')) ?>" class="nav-navLink nav-megaTriggerLink<?= $active ? ' nav-navLinkActive' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?> aria-expanded="false" data-mega-link>
          Products <?= chevron_icon('x-chevron') ?>
          <?php if ($active): ?><span class="nav-navLinkUnderline"></span><?php endif; ?>
        </a>
        <?php if ($categoryMenu): ?>
        <div class="nav-megaPanel mm" data-mega-panel>
          <div class="mm-inner">
            <div class="mm-intro">
              <span class="mm-eyebrow">Our Product Range</span>
              <p class="mm-lead">Certified orthopaedic implants, instruments and surgical goods &mdash; pick a range to see every product, size and catalogue.</p>
            </div>
            <div class="mm-grid">
              <?php foreach ($megaCats as $i => $g): ?>
                <a href="<?= e(catalog_url($g['category'])) ?>" class="mm-tile" style="--mi: <?= $i ?>">
                  <span class="mm-thumb"><?php if ($g['image']): ?><img src="<?= e(u($g['image'])) ?>" alt="" loading="lazy"><?php endif; ?></span>
                  <span class="mm-text">
                    <strong><?= e($g['category']) ?> <em><?= (int) $g['count'] ?></em></strong>
                    <?php if ($g['tagline']): ?><small><?= e($g['tagline']) ?></small><?php endif; ?>
                    <?php if ($g['subcategories']): ?><span class="mm-subs"><?= e(implode(' · ', array_slice($g['subcategories'], 0, 3))) ?><?= count($g['subcategories']) > 3 ? ' +' . (count($g['subcategories']) - 3) . ' more' : '' ?></span><?php endif; ?>
                  </span>
                  <span class="mm-go" aria-hidden="true">&rarr;</span>
                </a>
              <?php endforeach; ?>
            </div>
            <div class="mm-foot">
              <span>ISO 9001:2015 &amp; MSME certified &middot; shipped from Bangalore</span>
              <a href="<?= e(u('/services')) ?>" class="mm-all">View Full Catalogue <span aria-hidden="true">&rarr;</span></a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <?php foreach ([['/faq', 'FAQ'], ['/gallery', 'Gallery'], ['/certificates', 'Certificates'], ['/clients', 'Our Clients'], ['/users', 'Our Users'], ['/contact', 'Contact Us']] as [$href, $label]): $active = $isActive($href); ?>
        <a href="<?= e(u($href)) ?>" class="nav-navLink<?= $active ? ' nav-navLinkActive' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?>>
          <?= e($label) ?><?php if ($active): ?><span class="nav-navLinkUnderline"></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="nav-rightCluster">
      <a href="<?= e(tel_href($officePhone)) ?>" class="nav-callButton" aria-label="Call MediOrtho Link at <?= e($officePhone) ?>">
        <?= icon('phone', 15, '#ffffff') ?>
        <span class="nav-callButtonText">Call Now</span>
      </a>
      <button type="button" class="nav-toggleButton" aria-label="Toggle Navigation Menu" aria-expanded="false" data-nav-toggle>&#9776;</button>
    </div>
  </div>

  <div class="nav-drawerOverlay" data-nav-drawer hidden>
    <div class="nav-drawerScroll">
      <span class="nav-drawerLabel">Navigation</span>
      <nav class="nav-drawerLinks">
        <?php foreach ($drawerLinks as [$href, $label, $ic]): $active = $isActive($href); ?>
          <?php if ($href === '/services'): ?>
            <div class="nav-drawerProductsBlock">
              <div class="nav-drawerLink<?= $active ? ' nav-drawerLinkActive' : '' ?>" role="button" tabindex="0" aria-expanded="false" data-drawer-products>
                <span class="nav-drawerLinkIcon"><?= icon($ic) ?></span>
                <span class="nav-drawerLinkLabel"><?= e($label) ?></span>
                <span class="nav-drawerArrow"><?= chevron_icon('x-chevron') ?></span>
              </div>
              <div class="nav-drawerCategoryList" data-drawer-categories hidden>
                <a href="<?= e(u('/services')) ?>" class="nav-drawerCategoryLink">All Products</a>
                <?php foreach ($megaCats as $group): ?>
                  <a href="<?= e(catalog_url($group['category'])) ?>" class="nav-drawerCategoryLink nav-drawerCat">
                    <span class="nav-drawerCatThumb"><?php if ($group['image']): ?><img src="<?= e(u($group['image'])) ?>" alt="" loading="lazy"><?php endif; ?></span>
                    <span class="nav-drawerCatText"><strong><?= e($group['category']) ?></strong><?php if ($group['tagline']): ?><small><?= e($group['tagline']) ?></small><?php endif; ?></span>
                    <span class="nav-drawerCatCount"><?= (int) $group['count'] ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php else: ?>
            <a href="<?= e(u($href)) ?>" class="nav-drawerLink<?= $active ? ' nav-drawerLinkActive' : '' ?>" data-drawer-close>
              <span class="nav-drawerLinkIcon"><?= icon($ic) ?></span>
              <span class="nav-drawerLinkLabel"><?= e($label) ?></span>
              <span class="nav-drawerArrow">&rarr;</span>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>

      <div class="nav-drawerFooter">
        <div class="nav-drawerCard">
          <p class="nav-drawerCardTitle">MediOrtho Link HQ</p>
          <p class="nav-drawerCardBody">
            Yeshwanthpur, Bangalore, Karnataka<br>
            Govt. ISO 9001:2015 &amp; MSME Certified Distributors
          </p>
        </div>
        <a href="<?= e(tel_href($officePhone)) ?>" class="nav-drawerCall">
          <?= icon('phone', 16) ?>
          <span>Call <?= e($officePhone) ?></span>
        </a>
      </div>
    </div>
  </div>
</header>
