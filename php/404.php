<?php
declare(strict_types=1);
if (!defined('APP_ROOT')) {
    require __DIR__ . '/includes/bootstrap.php';
    http_response_code(404);
}
$pageTitle = 'Page Not Found';
require APP_ROOT . '/includes/header.php';
?>
<section class="nf-section">
  <div class="sh-container">
    <h1 class="nf-code">404</h1>
    <h2 class="nf-title">Page Not Found</h2>
    <p class="nf-lede">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
    <a href="<?= e(u('/')) ?>" class="sh-primaryButton">
      <div class="sh-primaryButtonText">RETURN HOME</div>
      <div class="sh-primaryButtonBg"></div>
    </a>
  </div>
</section>
<?php require APP_ROOT . '/includes/footer.php'; ?>
