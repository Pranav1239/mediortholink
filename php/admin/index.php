<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
$admin = require_login();

$count = static fn(string $sql) => (int) db()->query($sql)->fetchColumn();
$stats = [
    ['New inquiries', $count("SELECT COUNT(*) FROM inquiries WHERE status = 'New'"), '/admin/content?m=inquiries&f=New'],
    ['Products', $count('SELECT COUNT(*) FROM products'), '/admin/content?m=products'],
    ['Blog posts', $count('SELECT COUNT(*) FROM blogs'), '/admin/content?m=blogs'],
    ['Testimonials', $count('SELECT COUNT(*) FROM testimonials'), '/admin/content?m=testimonials'],
];
$recent = db()->query('SELECT * FROM inquiries ORDER BY created_at DESC, id DESC LIMIT 8')->fetchAll();

admin_header('Dashboard', $admin); ?>
<div class="page-head"><h1>Dashboard</h1></div>
<div class="stats">
  <?php foreach ($stats as [$label, $n, $href]): ?>
    <a class="card stat" href="<?= e(u($href)) ?>"><span class="stat-n"><?= $n ?></span><span class="stat-l"><?= e($label) ?></span></a>
  <?php endforeach; ?>
</div>

<div class="page-head"><h2>Latest inquiries</h2><a href="<?= e(u('/admin/content?m=inquiries')) ?>" class="btn btn-ghost">View all</a></div>
<?php if (!$recent): ?>
  <div class="card empty">No inquiries yet. Submissions from the website forms will appear here.</div>
<?php else: ?>
<div class="card table-wrap">
  <table class="table">
    <thead><tr><th>Received</th><th>Name / Facility</th><th>Phone</th><th>Category</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td data-label="Received"><?= e(date('j M Y, g:i a', strtotime($r['created_at']) ?: time())) ?></td>
          <td data-label="Name"><a class="strong" href="<?= e(u('/admin/content?m=inquiries&action=edit&id=' . $r['id'])) ?>"><?= e($r['name']) ?></a></td>
          <td data-label="Phone"><a href="<?= e(tel_href($r['phone'])) ?>"><?= e($r['phone']) ?></a></td>
          <td data-label="Category"><?= e($r['category']) ?></td>
          <td data-label="Status"><span class="badge status-<?= e(strtolower($r['status'])) ?>"><?= e($r['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<div class="quick">
  <a class="btn btn-primary" href="<?= e(u('/admin/content?m=products&action=new')) ?>">+ Add product</a>
  <a class="btn btn-ghost" href="<?= e(u('/admin/content?m=blogs&action=new')) ?>">+ Write blog post</a>
  <a class="btn btn-ghost" href="<?= e(u('/admin/settings')) ?>">Edit contact details</a>
</div>
<?php admin_footer();
