<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$posts = all_blogs();
$pageTitle = 'Blog';

function cover_art(int $index, ?string $tag = null): string
{
    $variants = ['bl-coverArtVariant1', 'bl-coverArtVariant2', 'bl-coverArtVariant3'];
    return '<div class="bl-coverArt ' . $variants[$index % 3] . '"><div class="bl-coverArtGlow"></div>'
        . ($tag ? '<span class="bl-coverArtTag">' . e($tag) . '</span>' : '')
        . '<img src="' . e(u(BADGE_ICON)) . '" alt="" aria-hidden="true" class="bl-coverArtMark"></div>';
}

function post_meta(array $post, string $dividerClass): string
{
    $html = e(format_date($post['published_date']));
    if (!empty($post['author'])) $html .= '<span class="' . $dividerClass . '">&bull;</span>' . e($post['author']);
    return $html;
}

require __DIR__ . '/includes/header.php';
?>
<div class="sp-page">
  <div class="sp-inner bl-pageInner">
    <div class="sp-header">
      <span class="sp-eyebrow">MEDIORTHO LINK BLOG</span>
      <h1 class="sp-title">Insights &amp; <span class="sp-accent">Updates</span></h1>
      <p class="sp-lede">News, orthopaedic industry updates, and stories from MediOrtho Link&rsquo;s Bangalore facility.</p>
    </div>

    <?php if (!$posts): ?>
      <div class="bl-emptyState">
        <h3 class="bl-emptyStateTitle">No posts yet</h3>
        <p class="bl-emptyStateBody">Check back soon for updates from MediOrtho Link.</p>
      </div>
    <?php else: $featured = array_shift($posts); ?>
      <a href="<?= e(u('/blogs/' . rawurlencode($featured['slug']))) ?>" class="bl-featuredCard">
        <div class="bl-featuredImageWrap">
          <?php if (!empty($featured['cover_image'])): ?>
            <img src="<?= e(u($featured['cover_image'])) ?>" alt="<?= e($featured['title']) ?>" class="bl-featuredImage">
          <?php else: ?>
            <?= cover_art(0, 'Latest Article') ?>
          <?php endif; ?>
        </div>
        <div class="bl-featuredBody">
          <span class="bl-featuredEyebrow">Featured</span>
          <h2 class="bl-featuredTitle"><?= e($featured['title']) ?></h2>
          <?php if (!empty($featured['excerpt'])): ?><p class="bl-featuredExcerpt"><?= e($featured['excerpt']) ?></p><?php endif; ?>
          <div class="bl-featuredMeta"><?= post_meta($featured, 'bl-featuredMetaDivider') ?></div>
          <span class="bl-featuredCta">Read Full Article &rarr;</span>
        </div>
      </a>

      <?php if ($posts): ?>
        <h3 class="bl-gridHeading">More Articles</h3>
        <div class="bl-blogGrid">
          <?php foreach ($posts as $idx => $post): ?>
            <a href="<?= e(u('/blogs/' . rawurlencode($post['slug']))) ?>" class="bl-blogCard">
              <div class="bl-blogImageWrap">
                <?php if (!empty($post['cover_image'])): ?>
                  <img src="<?= e(u($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>" class="bl-blogImage" loading="lazy">
                <?php else: ?>
                  <?= cover_art($idx + 1) ?>
                <?php endif; ?>
              </div>
              <div class="bl-blogCardBody">
                <span class="bl-blogMeta"><?= post_meta($post, 'bl-blogMetaDivider') ?></span>
                <h3 class="bl-blogTitle"><?= e($post['title']) ?></h3>
                <?php if (!empty($post['excerpt'])): ?><p class="bl-blogExcerpt"><?= e($post['excerpt']) ?></p><?php endif; ?>
                <span class="bl-blogReadMore">Read Details &rarr;</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
