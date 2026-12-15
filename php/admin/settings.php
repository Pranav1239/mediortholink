<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
$admin = require_login();
require_once dirname(__DIR__) . '/includes/seed-data.php';

$fields = [
    'brandBio' => ['Footer brand description', 'textarea'],
    'addressLine1' => ['Address line 1', 'text'],
    'addressLine2' => ['Address line 2', 'text'],
    'certificationText' => ['Certification text (footer)', 'text'],
    'officePhone' => ['Office phone', 'text'],
    'salesPhone' => ['Sales phone', 'text'],
    'email' => ['Primary email', 'email'],
    'secondaryEmail' => ['Secondary email (contact page)', 'email'],
    'businessHours' => ['Business hours (optional)', 'text'],
    'whatsappNumber' => ['WhatsApp number (digits with country code, e.g. 919845164422)', 'text'],
    'whatsappMessage' => ['WhatsApp pre-filled message', 'textarea'],
    'officeVideo' => ['Office video (YouTube link or video ID, shown on Home and About)', 'text'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo = db();
    $mysql = db_driver() === 'mysql';
    $sql = $mysql
        ? 'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        : 'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value';
    $st = $pdo->prepare($sql);
    foreach ($fields as $key => $_) {
        $v = $_POST[$key] ?? '';
        $st->execute([$key, is_string($v) ? trim($v) : '']);
    }
    flash('Settings saved.');
    redirect('/admin/settings');
}

$values = settings();
admin_header('Site Settings', $admin); ?>
<div class="page-head"><h1>Site Settings</h1></div>
<p class="muted">Contact details used in the header, footer, contact page and WhatsApp button.</p>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <?php foreach ($fields as $key => [$label, $type]): ?>
    <div class="field<?= $type === 'textarea' ? ' field-wide' : '' ?>">
      <label for="s-<?= $key ?>"><?= e($label) ?></label>
      <?php if ($type === 'textarea'): ?>
        <textarea id="s-<?= $key ?>" name="<?= $key ?>" rows="4"><?= e($values[$key] ?? '') ?></textarea>
      <?php else: ?>
        <input id="s-<?= $key ?>" type="<?= $type ?>" name="<?= $key ?>" value="<?= e($values[$key] ?? '') ?>">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Save settings</button></div>
</form>
<?php admin_footer();
