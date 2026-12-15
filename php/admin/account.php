<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
$admin = require_login();

$errors = [];
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($action === 'password') {
        $st = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $st->execute([$admin['id']]);
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify((string) ($_POST['current'] ?? ''), (string) $st->fetchColumn())) {
            $errors[] = 'Current password is wrong.';
        } elseif (strlen($new) < 10) {
            $errors[] = 'New password must be at least 10 characters.';
        } elseif ($new !== ($_POST['new2'] ?? '')) {
            $errors[] = 'New passwords do not match.';
        } else {
            db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
            session_regenerate_id(true);
            flash('Password changed.');
            redirect('/admin/account');
        }
    } elseif ($action === 'add') {
        $u = trim((string) ($_POST['username'] ?? ''));
        $p = (string) ($_POST['password'] ?? '');
        $exists = db()->prepare('SELECT 1 FROM admins WHERE username = ?');
        $exists->execute([$u]);
        if (!preg_match('/^[A-Za-z0-9_.@-]{3,60}$/', $u)) {
            $errors[] = 'Username: 3–60 letters, numbers, dots, dashes or underscores.';
        } elseif ($exists->fetchColumn()) {
            $errors[] = 'That username is taken.';
        } elseif (strlen($p) < 10) {
            $errors[] = 'Password must be at least 10 characters.';
        } else {
            db()->prepare('INSERT INTO admins (username, password_hash, created_at) VALUES (?, ?, ?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT), now()]);
            flash('Admin "' . $u . '" added.');
            redirect('/admin/account');
        }
    } elseif ($action === 'remove') {
        $rid = (int) ($_POST['id'] ?? 0);
        if ($rid === (int) $admin['id']) {
            $errors[] = 'You cannot remove your own account.';
        } else {
            db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$rid]);
            flash('Admin removed.');
            redirect('/admin/account');
        }
    }
}

$admins = db()->query('SELECT id, username, created_at FROM admins ORDER BY id')->fetchAll();
admin_header('Account', $admin); ?>
<div class="page-head"><h1>Account</h1></div>
<?php foreach ($errors as $err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endforeach; ?>

<div class="grid-2">
  <form method="post" class="card form form-1">
    <h2>Change your password</h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="password">
    <div class="field"><label>Current password</label><input type="password" name="current" autocomplete="current-password" required></div>
    <div class="field"><label>New password (min 10)</label><input type="password" name="new" autocomplete="new-password" minlength="10" required></div>
    <div class="field"><label>Repeat new password</label><input type="password" name="new2" autocomplete="new-password" minlength="10" required></div>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Change password</button></div>
  </form>

  <div class="card form form-1">
    <h2>Admin users</h2>
    <table class="table compact">
      <?php foreach ($admins as $a): ?>
        <tr>
          <td><strong><?= e($a['username']) ?></strong><?= (int) $a['id'] === (int) $admin['id'] ? ' <span class="muted">(you)</span>' : '' ?></td>
          <td class="row-actions">
            <?php if ((int) $a['id'] !== (int) $admin['id']): ?>
              <form method="post" class="inline" data-confirm="Remove admin <?= e($a['username']) ?>?">
                <?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                <button class="btn btn-sm btn-danger" type="submit">Remove</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
    <form method="post">
      <h3>Add an admin</h3>
      <?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="field"><label>Username</label><input name="username" required></div>
      <div class="field"><label>Password (min 10)</label><input type="password" name="password" autocomplete="new-password" minlength="10" required></div>
      <div class="form-actions"><button class="btn btn-ghost" type="submit">Add admin</button></div>
    </form>
  </div>
</div>
<?php admin_footer();
