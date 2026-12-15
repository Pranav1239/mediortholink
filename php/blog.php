<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
$post = $slug !== '' ? find_blog($slug) : null;
if (!$post) not_found();

$pageTitle = $post['title'];
$pageDescription = $post['excerpt'] ?: null;
require __DIR__ . '/includes/header.php';
?>
<div class="sp-page">
  <div class="sp-inner">
    <div style="margin-bottom: 24px">
      <a href="<?= e(u('/blogs')) ?>" style="display:inline-flex;align-items:center;gap:8px;color:#0ea5e9;font-weight:700;font-size:15px;text-decoration:none;background-color:#ffffff;padding:10px 18px;border-radius:9999px;border:1px solid #e2e8f0">← Back to Blog</a>
    </div>

    <div class="sp-header" style="margin-bottom: 32px">
      <h1 class="sp-title" style="margin-bottom: 10px"><?= e($post['title']) ?></h1>
      <div class="bl-postMeta">
        <?= e(format_date($post['published_date'])) ?>
        <?php if (!empty($post['author'])): ?><span class="bl-postMetaDivider">&bull;</span><?= e($post['author']) ?><?php endif; ?>
      </div>
    </div>

    <div class="bl-postCoverWrap">
      <?php if (!empty($post['cover_image'])): ?>
        <img src="<?= e(u($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>" class="bl-postCoverImage">
      <?php else: ?>
        <div class="bl-coverArt bl-coverArtVariant1">
          <div class="bl-coverArtGlow"></div>
          <img src="<?= e(u(BADGE_ICON)) ?>" alt="" aria-hidden="true" class="bl-coverArtMark">
        </div>
      <?php endif; ?>
    </div>

    <?php /* Content is HTML written by logged-in admins in the admin panel, not public input. */ ?>
    <div class="bl-postBody"><?= $post['content'] ?></div>

    <div class="sp-centered" style="margin-top: 56px">
      <a href="<?= e(u('/contact')) ?>" class="sp-eyebrow" style="text-decoration: none">Have a question about this post? Contact MediOrtho Link &rarr;</a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
