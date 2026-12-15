<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

const CATEGORY_ALL = 'All Products';
const PAGE_SIZE = 12;

$products = all_products();

$categories = array_values(array_unique(array_filter(array_column($products, 'category'))));
sort($categories, SORT_NATURAL | SORT_FLAG_CASE);

$category = (string) ($_GET['category'] ?? '');
if (!in_array($category, $categories, true)) $category = '';

$subcategories = [];
if ($category !== '') {
    foreach ($products as $p) {
        if ($p['category'] === $category && $p['subcategory'] !== '') $subcategories[$p['subcategory']] = true;
    }
    $subcategories = array_keys($subcategories);
    sort($subcategories, SORT_NATURAL | SORT_FLAG_CASE);
}
$subcategory = (string) ($_GET['subcategory'] ?? '');
if (!in_array($subcategory, $subcategories, true)) $subcategory = '';

$q = trim((string) ($_GET['q'] ?? ''));
$needle = mb_strtolower($q);

$filtered = array_values(array_filter($products, static function (array $p) use ($category, $subcategory, $needle): bool {
    if ($category !== '' && $p['category'] !== $category) return false;
    if ($subcategory !== '' && $p['subcategory'] !== $subcategory) return false;
    if ($needle === '') return true;
    foreach (['name', 'sku', 'material', 'summary'] as $field) {
        if (str_contains(mb_strtolower($p[$field]), $needle)) return true;
    }
    return false;
}));

$total = count($filtered);
$totalPages = max(1, (int) ceil($total / PAGE_SIZE));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);
$paged = array_slice($filtered, ($page - 1) * PAGE_SIZE, PAGE_SIZE);

/** Builds a catalog URL keeping current filters, overriding with $changes. */
function list_url(array $changes): string
{
    global $category, $subcategory, $q, $page;
    $params = array_merge(['category' => $category, 'subcategory' => $subcategory, 'q' => $q, 'page' => $page], $changes);
    $params = array_filter($params, static fn($v) => $v !== '' && $v !== null && $v !== 1);
    return u('/services') . ($params ? '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986) : '') . '#results';
}

$pageNumbers = [];
if ($totalPages <= 7) {
    $pageNumbers = range(1, $totalPages);
} else {
    $pageNumbers[] = 1;
    if ($page > 3) $pageNumbers[] = '...';
    for ($i = max(2, $page - 1); $i <= min($totalPages - 1, $page + 1); $i++) $pageNumbers[] = $i;
    if ($page < $totalPages - 2) $pageNumbers[] = '...';
    $pageNumbers[] = $totalPages;
}

$pageTitle = $category !== '' ? $category . ' - Products' : 'Products';
require __DIR__ . '/includes/header.php';
?>
<div style="padding-top:130px;padding-bottom:100px;background-color:#ffffff;min-height:100vh">
  <div style="max-width:1280px;margin:0 auto;padding:0 1.5rem">

    <div style="text-align:center;max-width:850px;margin:0 auto 50px">
      <span style="font-size:13px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1.5px;display:inline-block;padding:6px 16px;background:rgba(14,165,233,0.1);border-radius:20px;margin-bottom:16px">Govt. ISO &amp; MSME Certified Catalog</span>
      <h1 style="font-size:44px;font-weight:900;color:#0f172a;line-height:1.15;margin-bottom:18px" class="pc-heroTitle">Orthopaedic Implants &amp; <span style="color:#0ea5e9">Surgical Products</span></h1>
      <p style="font-size:18px;color:#475569;line-height:1.6;margin:0">Explore our comprehensive range of high-precision joint replacements, trauma fixation systems, spinal implants, and surgical tools distributed directly from our facility in Yeshwanthpur, Bangalore.</p>
    </div>

    <!-- Search & filters -->
    <div class="pc-filters">
      <form method="get" action="<?= e(u('/services')) ?>" class="pc-search" data-catalog-form>
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
        <?php if ($subcategory !== ''): ?><input type="hidden" name="subcategory" value="<?= e($subcategory) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" class="pc-searchInput" placeholder="Search products by name, SKU (e.g. MOL-THR), material, or keywords..." aria-label="Search products">
        <svg class="pc-searchIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <?php if ($q !== ''): ?><a class="pc-searchClear" href="<?= e(list_url(['q' => '', 'page' => 1])) ?>">Clear ✕</a><?php endif; ?>
      </form>

      <div class="pc-pillRow">
        <span class="pc-filterLabel">Filter:</span>
        <a href="<?= e(list_url(['category' => '', 'subcategory' => '', 'page' => 1])) ?>" class="pc-pill<?= $category === '' ? ' is-active' : '' ?>"><?= CATEGORY_ALL ?></a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?= e(list_url(['category' => $cat, 'subcategory' => '', 'page' => 1])) ?>" class="pc-pill<?= $category === $cat ? ' is-active' : '' ?>"><?= e($cat) ?></a>
        <?php endforeach; ?>
      </div>

      <?php if ($subcategories): ?>
        <form method="get" action="<?= e(u('/services')) ?>" class="pc-pillRow">
          <input type="hidden" name="category" value="<?= e($category) ?>">
          <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
          <label class="pc-filterLabel" for="subcategory">Subcategory:</label>
          <div class="pc-selectWrap">
            <select id="subcategory" name="subcategory" class="pc-select<?= $subcategory !== '' ? ' is-active' : '' ?>" data-autosubmit>
              <option value="">All Subcategories</option>
              <?php foreach ($subcategories as $sub): ?>
                <option value="<?= e($sub) ?>"<?= $sub === $subcategory ? ' selected' : '' ?>><?= e($sub) ?></option>
              <?php endforeach; ?>
            </select>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <noscript><button type="submit" class="pc-pill">Apply</button></noscript>
        </form>
      <?php endif; ?>
    </div>

    <!-- Results counter -->
    <div id="results" class="pc-resultsBar">
      <p class="pc-resultsText">
        Showing <strong><?= $paged ? (($page - 1) * PAGE_SIZE + 1) : 0 ?>–<?= ($page - 1) * PAGE_SIZE + count($paged) ?></strong> of
        <strong><?= $total ?></strong> product<?= $total === 1 ? '' : 's' ?>
        <?= $category !== '' ? ' in "' . e($category) . '"' : '' ?>
        <?= $subcategory !== '' ? ' › "' . e($subcategory) . '"' : '' ?>
      </p>
      <?php if ($totalPages > 1): ?><p class="pc-pageOf">Page <?= $page ?> of <?= $totalPages ?></p><?php endif; ?>
    </div>

    <?php if (!$filtered): ?>
      <div class="pc-empty">
        <span style="font-size:40px;display:block;margin-bottom:12px">🔍</span>
        <h3 style="font-size:20px;font-weight:700;color:#0f172a;margin-bottom:8px">No products found</h3>
        <p style="color:#64748b;font-size:15px;margin-bottom:20px">Try searching with a different keyword or select another category filter.</p>
        <a href="<?= e(u('/services')) ?>" class="pc-btnPrimary" style="display:inline-block;flex:none;padding:10px 20px;border-radius:9999px">Reset Filters</a>
      </div>
    <?php else: ?>
      <div class="pc-grid">
        <?php foreach ($paged as $p): $href = u('/services/' . rawurlencode($p['slug'])); ?>
          <div class="pc-card">
            <div>
              <a href="<?= e($href) ?>" class="pc-media">
                <?php if ($p['image']): ?><img src="<?= e(u($p['image'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php endif; ?>
                <span class="pc-sku"><?= e($p['sku']) ?></span>
                <?php if ($p['certification']): ?><span class="pc-cert"><?= e($p['certification']) ?></span><?php endif; ?>
              </a>
              <div class="pc-body">
                <span class="pc-cat"><?= e($p['category']) ?><?= $p['subcategory'] ? ' › ' . e($p['subcategory']) : '' ?></span>
                <h3 class="pc-name"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></h3>
                <p class="pc-summary"><?= e($p['summary']) ?></p>
                <?php if ($p['material']): ?>
                  <div class="pc-material">
                    <p class="pc-materialLabel">Material &amp; Standard:</p>
                    <p class="pc-materialValue"><?= e($p['material']) ?></p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <div class="pc-actions">
              <a href="<?= e($href) ?>" class="pc-btnSecondary">View Specs Page →</a>
              <a href="<?= e(u('/appointment')) ?>" class="pc-btnPrimary">Inquire Now</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <nav class="pc-pagination" aria-label="Pagination">
        <?php if ($page > 1): ?>
          <a href="<?= e(list_url(['page' => $page - 1])) ?>" class="pc-pageNav">← Prev</a>
        <?php else: ?>
          <span class="pc-pageNav is-disabled">← Prev</span>
        <?php endif; ?>
        <?php foreach ($pageNumbers as $num): ?>
          <?php if ($num === '...'): ?>
            <span class="pc-ellipsis">&hellip;</span>
          <?php else: ?>
            <a href="<?= e(list_url(['page' => $num])) ?>" class="pc-pageNum<?= $num === $page ? ' is-active' : '' ?>"<?= $num === $page ? ' aria-current="page"' : '' ?>><?= $num ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?= e(list_url(['page' => $page + 1])) ?>" class="pc-pageNav">Next →</a>
        <?php else: ?>
          <span class="pc-pageNav is-disabled">Next →</span>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
