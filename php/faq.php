<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$pageTitle = 'FAQ';
$pageDescription = 'Answers to common questions about MediOrtho Link, our certifications, products and how we work with surgeons and hospitals.';
require __DIR__ . '/includes/header.php';
?>
<div class="pgx pgx--faq">
  <div class="sh-container"><?php section_faq(); ?></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
