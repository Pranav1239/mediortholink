<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_models.php';

start_session();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

function admin_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
}

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) return null;
    // Idle timeout: 2 hours.
    if (($_SESSION['admin_seen'] ?? 0) < time() - 7200) {
        unset($_SESSION['admin_id']);
        return null;
    }
    $_SESSION['admin_seen'] = time();
    static $admin = null;
    if ($admin === null) {
        $st = db()->prepare('SELECT id, username FROM admins WHERE id = ?');
        $st->execute([$_SESSION['admin_id']]);
        $admin = $st->fetch() ?: null;
    }
    return $admin;
}

function require_login(): array
{
    if (admin_count() === 0) redirect('/admin/setup');
    $admin = current_admin();
    if (!$admin) redirect('/admin/login');
    return $admin;
}

function login_admin(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_seen'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }
    csrf_check();
}

/**
 * Saves an uploaded image from $_FILES[$key]. Returns its public path ("/uploads/2026/12/abc.webp"),
 * null when no file was sent. Throws RuntimeException with a readable message on bad input.
 */
function handle_image_upload(string $key): ?string
{
    $f = $_FILES[$key] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . (int) $f['error'] . '). The file may be too large.');
    if ($f['size'] > 8 * 1024 * 1024) throw new RuntimeException('Image must be 8 MB or smaller.');

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $info = @getimagesize($f['tmp_name']);
    $mime = $info['mime'] ?? '';
    if (!isset($allowed[$mime])) throw new RuntimeException('Only JPG, PNG, WEBP or GIF images are allowed.');

    $sub = date('Y/m');
    $dir = APP_ROOT . '/uploads/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Could not create the uploads folder. Check its permissions.');
    $name = bin2hex(random_bytes(10)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save the uploaded file.');
    @chmod($dir . '/' . $name, 0644);
    return '/uploads/' . $sub . '/' . $name;
}

function handle_pdf_upload(string $key): ?string
{
    $f = $_FILES[$key] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . (int) $f['error'] . '). The file may be too large.');
    if ($f['size'] > 20 * 1024 * 1024) throw new RuntimeException('PDF must be 20 MB or smaller.');
    $head = (string) file_get_contents($f['tmp_name'], false, null, 0, 5);
    if ($head !== '%PDF-') throw new RuntimeException('Only PDF files are allowed.');

    $sub = date('Y/m');
    $dir = APP_ROOT . '/uploads/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Could not create the uploads folder. Check its permissions.');
    $name = bin2hex(random_bytes(10)) . '.pdf';
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save the uploaded file.');
    @chmod($dir . '/' . $name, 0644);
    return '/uploads/' . $sub . '/' . $name;
}

/* ---------------- Layout ---------------- */

function admin_header(string $title, ?array $admin = null): void
{
    $path = current_path();
    $nav = [
        ['/admin', 'Dashboard'],
        ['/admin/content?m=inquiries', 'Inquiries'],
        ['/admin/content?m=banners', 'Home Banners'],
        ['/admin/content?m=categories', 'Categories'],
        ['/admin/content?m=products', 'Products'],
        ['/admin/content?m=blogs', 'Blog Posts'],
        ['/admin/content?m=testimonials', 'Testimonials'],
        ['/admin/content?m=leadership', 'Leadership'],
        ['/admin/content?m=faqs', 'FAQs'],
        ['/admin/content?m=gallery', 'Gallery'],
        ['/admin/content?m=certificates', 'Certificates'],
        ['/admin/content?m=clients', 'Our Clients'],
        ['/admin/settings', 'Site Settings'],
        ['/admin/account', 'Account'],
    ];
    $m = $_GET['m'] ?? '';
    $flash = flash();
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · MediOrtho Link Admin</title>
<link rel="icon" href="<?= e(u('/images/logo.png')) ?>">
<link rel="stylesheet" href="<?= e(u('/admin/admin.css')) ?>?v=<?= filemtime(__DIR__ . '/admin.css') ?>">
</head>
<body class="<?= $admin ? 'has-nav' : 'is-auth' ?>">
<?php if ($admin): ?>
<aside class="side">
  <a class="side-brand" href="<?= e(u('/admin')) ?>"><img src="<?= e(u('/images/logo.png')) ?>" alt=""> <span>Admin</span></a>
  <nav class="side-nav">
    <?php foreach ($nav as [$href, $label]):
        $hrefPath = strtok($href, '?');
        parse_str((string) parse_url($href, PHP_URL_QUERY), $hq);
        $active = $hrefPath === $path && (($hq['m'] ?? '') === $m);
    ?>
      <a href="<?= e(u($href)) ?>" class="<?= $active ? 'active' : '' ?>"><?= e($label) ?><?php
        if ($label === 'Inquiries') { $n = new_inquiry_count(); if ($n) echo ' <span class="pill">' . $n . '</span>'; }
      ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="<?= e(u('/')) ?>" target="_blank" rel="noopener">View site ↗</a>
    <form method="post" action="<?= e(u('/admin/logout')) ?>"><?= csrf_field() ?><button type="submit" class="linkish">Log out (<?= e($admin['username']) ?>)</button></form>
  </div>
</aside>
<?php endif; ?>
<main class="main">
<?php if ($flash): ?><div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php
}

function admin_footer(): void
{
    ?>
</main>
<script>
document.querySelectorAll('[data-confirm]').forEach(function (el) {
  el.addEventListener('submit', function (e) { if (!window.confirm(el.getAttribute('data-confirm'))) e.preventDefault(); });
});
document.querySelectorAll('[data-slug-from]').forEach(function (slug) {
  var src = document.querySelector('[name="' + slug.getAttribute('data-slug-from') + '"]');
  if (!src) return;
  var touched = slug.value !== '';
  slug.addEventListener('input', function () { touched = slug.value !== ''; });
  src.addEventListener('input', function () {
    if (touched) return;
    slug.value = src.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  });
});
document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
  input.addEventListener('change', function () {
    var img = document.getElementById(input.getAttribute('data-preview'));
    if (img && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; }
  });
});
</script>
</body>
</html>
<?php
}

function new_inquiry_count(): int
{
    try {
        return (int) db()->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();
    } catch (Throwable) {
        return 0;
    }
}
