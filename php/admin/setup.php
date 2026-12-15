<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

// Only usable while no admin account exists.
if (admin_count() > 0) redirect('/admin/login');

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $setupKey = (string) ($GLOBALS['config']['setup_key'] ?? '');
    if ($setupKey !== '' && !hash_equals($setupKey, (string) ($_POST['setup_key'] ?? ''))) {
        $error = 'Setup key is wrong. It is the setup_key value in includes/config.php.';
    } elseif (!preg_match('/^[A-Za-z0-9_.@-]{3,60}$/', $username)) {
        $error = 'Username: 3–60 letters, numbers, dots, dashes or underscores.';
    } elseif (strlen($password) < 10) {
        $error = 'Password must be at least 10 characters.';
    } elseif ($password !== ($_POST['password2'] ?? '')) {
        $error = 'Passwords do not match.';
    } else {
        db()->prepare('INSERT INTO admins (username, password_hash, created_at) VALUES (?, ?, ?)')
            ->execute([$username, password_hash($password, PASSWORD_DEFAULT), now()]);
        login_admin((int) db()->lastInsertId());
        flash('Admin account created. Welcome!');
        redirect('/admin');
    }
}

admin_header('Set up admin'); ?>
<form method="post" class="card auth">
  <img src="<?= e(u('/images/logo.png')) ?>" alt="MediOrtho Link" class="auth-logo">
  <h1>Create the admin account</h1>
  <p class="muted">This page only works once. After this, log in at <code>/admin</code>.</p>
  <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <?php if (!empty($GLOBALS['config']['setup_key'])): ?>
  <div class="field"><label for="k">Setup key (from includes/config.php)</label><input id="k" type="password" name="setup_key" required></div>
  <?php endif; ?>
  <div class="field"><label for="u">Username</label><input id="u" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus></div>
  <div class="field"><label for="p">Password (min 10 characters)</label><input id="p" type="password" name="password" autocomplete="new-password" minlength="10" required></div>
  <div class="field"><label for="p2">Repeat password</label><input id="p2" type="password" name="password2" autocomplete="new-password" minlength="10" required></div>
  <button class="btn btn-primary btn-block" type="submit">Create account</button>
</form>
<?php admin_footer();
