<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

if (admin_count() === 0) redirect('/admin/setup');
if (current_admin()) redirect('/admin');

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // Throttle: after 5 failures, lock this session out for 10 minutes.
    $fails = array_filter($_SESSION['login_fails'] ?? [], static fn($t) => $t > time() - 600);
    if (count($fails) >= 5) {
        $error = 'Too many failed attempts. Try again in 10 minutes.';
    } else {
        $st = db()->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
        $st->execute([$username]);
        $row = $st->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
            }
            unset($_SESSION['login_fails']);
            login_admin((int) $row['id']);
            redirect('/admin');
        }
        usleep(400000);
        $fails[] = time();
        $_SESSION['login_fails'] = $fails;
        $error = 'Wrong username or password.';
    }
}

admin_header('Log in'); ?>
<form method="post" class="card auth">
  <img src="<?= e(u('/images/logo.png')) ?>" alt="MediOrtho Link" class="auth-logo">
  <h1>Admin login</h1>
  <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <div class="field"><label for="u">Username</label><input id="u" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus></div>
  <div class="field"><label for="p">Password</label><input id="p" type="password" name="password" autocomplete="current-password" required></div>
  <button class="btn btn-primary btn-block" type="submit">Log in</button>
</form>
<?php admin_footer();
