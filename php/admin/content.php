<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
$admin = require_login();

$models = admin_models();
$m = (string) ($_GET['m'] ?? '');
if (!isset($models[$m])) redirect('/admin');
$model = $models[$m];
$fields = $model['fields'];
$action = (string) ($_GET['action'] ?? 'list');
$id = (int) ($_GET['id'] ?? 0);
$self = '/admin/content?m=' . $m;
$creatable = $model['creatable'] ?? true;

function find_row(string $table, int $id): ?array
{
    $st = db()->prepare("SELECT * FROM $table WHERE id = ?");
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

/* ---------------- POST: delete ---------------- */
if ($action === 'delete') {
    require_post();
    db()->prepare("DELETE FROM $m WHERE id = ?")->execute([$id]);
    flash($model['singular'] . ' deleted.');
    redirect($self);
}

/* ---------------- POST: quick status change (inquiries) ---------------- */
if ($action === 'status' && isset($model['filter'])) {
    require_post();
    $value = (string) ($_POST['value'] ?? '');
    if (in_array($value, $model['filter']['options'], true)) {
        db()->prepare("UPDATE $m SET {$model['filter']['field']} = ?, updated_at = ? WHERE id = ?")->execute([$value, now(), $id]);
        flash('Status updated.');
    }
    redirect($self . (isset($_POST['back']) ? '&' . ltrim((string) $_POST['back'], '&?') : ''));
}

/* ---------------- CSV export ---------------- */
if ($action === 'export' && !empty($model['exportable'])) {
    $rows = db()->query("SELECT * FROM $m ORDER BY {$model['order']}")->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $m . '-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // Excel-friendly UTF-8
    if ($rows) {
        fputcsv($out, array_keys($rows[0]), ',', '"', '\\');
        foreach ($rows as $r) {
            // Neutralise spreadsheet formulas in user-submitted data.
            $r = array_map(static fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v, $r);
            fputcsv($out, $r, ',', '"', '\\');
        }
    }
    exit;
}

/* ---------------- POST: save ---------------- */
$errors = [];
$values = [];
if ($action === 'save') {
    require_post();
    $existing = $id ? find_row($m, $id) : null;
    if ($id && !$existing) redirect($self);
    if (!$id && !$creatable) redirect($self);

    foreach ($fields as $name => $f) {
        $type = $f['type'];
        if ($type === 'readonly') continue;
        $raw = $_POST[$name] ?? '';
        $raw = is_string($raw) ? trim($raw) : '';

        switch ($type) {
            case 'slug':
                if ($raw === '') {
                    $from = $_POST[$f['from']] ?? '';
                    $raw = is_string($from) ? trim($from) : '';
                }
                $raw = $raw === '' ? '' : slugify($raw);
                break;
            case 'number':
                $raw = (string) (int) $raw;
                break;
            case 'date':
                if ($raw !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) $errors[$name] = 'Use a valid date.';
                break;
            case 'select':
                if ($raw !== '' && !in_array($raw, $f['options'], true)) $errors[$name] = 'Pick one of the options.';
                break;
            case 'lines':
                $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $raw) ?: [])));
                $raw = json_encode($lines, JSON_UNESCAPED_UNICODE);
                break;
            case 'image':
                if (!empty($_POST[$name . '__remove'])) {
                    $raw = '';
                }
                try {
                    $uploaded = handle_image_upload($name . '__file');
                    if ($uploaded !== null) $raw = $uploaded;
                } catch (RuntimeException $ex) {
                    $errors[$name] = $ex->getMessage();
                }
                if ($raw !== '' && !preg_match('#^(/|https?://)#i', $raw)) $errors[$name] = 'Image path must start with / or https://';
                break;
            case 'pdf':
                if (!empty($_POST[$name . '__remove'])) $raw = '';
                try {
                    $uploaded = handle_pdf_upload($name . '__file');
                    if ($uploaded !== null) $raw = $uploaded;
                } catch (RuntimeException $ex) {
                    $errors[$name] = $ex->getMessage();
                }
                if ($raw !== '' && !preg_match('#^(/|https?://)#i', $raw)) $errors[$name] = 'File path must start with / or https://';
                break;
        }

        $empty = $type === 'lines' ? $raw === '[]' : $raw === '';
        if (!empty($f['required']) && $empty && !isset($errors[$name])) $errors[$name] = $f['label'] . ' is required.';
        $values[$name] = $raw;
    }

    if (isset($fields['slug']) && !isset($errors['slug']) && $values['slug'] !== '') {
        $st = db()->prepare("SELECT id FROM $m WHERE slug = ? AND id <> ?");
        $st->execute([$values['slug'], $id]);
        if ($st->fetchColumn()) $errors['slug'] = 'Another ' . strtolower($model['singular']) . ' already uses this slug.';
    }

    if (!$errors) {
        $values = array_map(static fn($v) => $v === '' ? null : $v, $values);
        $values['updated_at'] = now();
        if ($id) {
            $set = implode(', ', array_map(static fn($c) => "$c = ?", array_keys($values)));
            db()->prepare("UPDATE $m SET $set WHERE id = ?")->execute([...array_values($values), $id]);
        } else {
            $values['created_at'] = now();
            $cols = implode(', ', array_keys($values));
            $qs = implode(', ', array_fill(0, count($values), '?'));
            db()->prepare("INSERT INTO $m ($cols) VALUES ($qs)")->execute(array_values($values));
            $id = (int) db()->lastInsertId();
        }
        flash($model['singular'] . ' saved.');
        redirect($self . '&action=edit&id=' . $id);
    }
    $action = 'edit';
    $row = array_merge($existing ?? [], $values);
}

/* ---------------- Edit / new form ---------------- */
if ($action === 'edit' || $action === 'new') {
    if ($action === 'new' && !$creatable) redirect($self);
    if (!isset($row)) {
        $row = $id ? find_row($m, $id) : [];
        if ($id && !$row) redirect($self);
        if (!$id) foreach ($fields as $name => $f) if (isset($f['default'])) $row[$name] = ($f['default'])();
    }
    $isNew = !$id;
    $heading = $isNew ? 'New ' . $model['singular'] : 'Edit ' . $model['singular'];

    // Suggestions for category / subcategory inputs.
    $datalists = [];
    foreach ($fields as $name => $f) {
        if (!empty($f['datalist'])) {
            $src = $m === 'categories' ? 'products' : $m;
            $col = $m === 'categories' ? 'category' : $name;
            $datalists[$name] = db()->query("SELECT DISTINCT $col FROM $src WHERE $col IS NOT NULL AND $col <> '' ORDER BY $col")->fetchAll(PDO::FETCH_COLUMN);
        }
    }

    admin_header($heading, $admin); ?>
    <div class="page-head">
      <div>
        <a href="<?= e(u($self)) ?>" class="back">← <?= e($model['label']) ?></a>
        <h1><?= e($heading) ?></h1>
      </div>
      <?php if (!$isNew && isset($model['view'])): ?>
        <a class="btn btn-ghost" href="<?= e(u(($model['view'])($row))) ?>" target="_blank" rel="noopener">View on site ↗</a>
      <?php endif; ?>
    </div>
    <?php if ($errors): ?><div class="flash flash-error">Please fix the highlighted fields.</div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" action="<?= e(u($self . '&action=save' . ($id ? '&id=' . $id : ''))) ?>" class="card form">
      <?= csrf_field() ?>
      <?php foreach ($fields as $name => $f):
          $val = (string) ($row[$name] ?? '');
          $err = $errors[$name] ?? null;
          $req = !empty($f['required']) ? ' required' : '';
          $fid = 'f-' . $name;
      ?>
        <div class="field<?= $err ? ' has-error' : '' ?><?= in_array($f['type'], ['html', 'lines', 'textarea', 'image', 'pdf'], true) ? ' field-wide' : '' ?>">
          <label for="<?= $fid ?>"><?= e($f['label']) ?><?= $req ? ' <span class="req">*</span>' : '' ?></label>
          <?php switch ($f['type']):
            case 'textarea': ?>
              <textarea id="<?= $fid ?>" name="<?= $name ?>" rows="4"<?= $req ?>><?= e($val) ?></textarea>
            <?php break; case 'html': ?>
              <textarea id="<?= $fid ?>" name="<?= $name ?>" rows="18" class="mono"<?= $req ?>><?= e($val) ?></textarea>
            <?php break; case 'lines':
              $list = json_decode($val, true); $val = is_array($list) ? implode("\n", $list) : $val; ?>
              <textarea id="<?= $fid ?>" name="<?= $name ?>" rows="7"<?= $req ?>><?= e($val) ?></textarea>
            <?php break; case 'number': ?>
              <input id="<?= $fid ?>" type="number" name="<?= $name ?>" value="<?= e($val === '' ? '0' : $val) ?>"<?= $req ?>>
            <?php break; case 'date': ?>
              <input id="<?= $fid ?>" type="date" name="<?= $name ?>" value="<?= e(substr($val, 0, 10)) ?>"<?= $req ?>>
            <?php break; case 'select': ?>
              <select id="<?= $fid ?>" name="<?= $name ?>"<?= $req ?>>
                <option value="">— Select —</option>
                <?php foreach ($f['options'] as $opt): ?><option value="<?= e($opt) ?>"<?= $opt === $val ? ' selected' : '' ?>><?= e($f['labels'][$opt] ?? $opt) ?></option><?php endforeach; ?>
                <?php if ($val !== '' && !in_array($val, $f['options'], true)): ?><option selected><?= e($val) ?></option><?php endif; ?>
              </select>
            <?php break; case 'readonly': ?>
              <div class="readonly"><?= e($val !== '' ? $val : '—') ?></div>
            <?php break; case 'slug': ?>
              <input id="<?= $fid ?>" type="text" name="<?= $name ?>" value="<?= e($val) ?>" data-slug-from="<?= e($f['from']) ?>" pattern="[a-z0-9\-]+"<?= $req ?>>
            <?php break; case 'image': ?>
              <div class="image-field">
                <img id="<?= $fid ?>-preview" src="<?= e($val !== '' ? u($val) : '') ?>" alt="" class="thumb-lg"<?= $val === '' ? ' hidden' : '' ?>>
                <div class="image-inputs">
                  <input type="file" name="<?= $name ?>__file" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="<?= $fid ?>-preview">
                  <input id="<?= $fid ?>" type="text" name="<?= $name ?>" value="<?= e($val) ?>" placeholder="…or an image path / URL, e.g. /images/photo.webp">
                  <?php if ($val !== ''): ?><label class="check"><input type="checkbox" name="<?= $name ?>__remove" value="1"> Remove image</label><?php endif; ?>
                </div>
              </div>
            <?php break; case 'pdf': ?>
              <div class="image-inputs">
                <?php if ($val !== ''): ?><a href="<?= e(u($val)) ?>" target="_blank" rel="noopener">Open current PDF ↗</a><?php endif; ?>
                <input type="file" name="<?= $name ?>__file" accept="application/pdf">
                <input id="<?= $fid ?>" type="text" name="<?= $name ?>" value="<?= e($val) ?>" placeholder="…or a PDF path / URL">
                <?php if ($val !== ''): ?><label class="check"><input type="checkbox" name="<?= $name ?>__remove" value="1"> Remove PDF</label><?php endif; ?>
              </div>
            <?php break; default: ?>
              <input id="<?= $fid ?>" type="text" name="<?= $name ?>" value="<?= e($val) ?>"<?= $req ?><?= !empty($f['datalist']) ? ' list="dl-' . $name . '"' : '' ?>>
              <?php if (!empty($f['datalist'])): ?>
                <datalist id="dl-<?= $name ?>"><?php foreach ($datalists[$name] as $opt): ?><option value="<?= e($opt) ?>"><?php endforeach; ?></datalist>
              <?php endif; ?>
          <?php endswitch; ?>
          <?php if ($err): ?><p class="error"><?= e($err) ?></p><?php elseif (!empty($f['help'])): ?><p class="help"><?= e($f['help']) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save <?= e(strtolower($model['singular'])) ?></button>
        <a href="<?= e(u($self)) ?>" class="btn btn-ghost">Cancel</a>
      </div>
    </form>

    <?php if (!$isNew): ?>
      <form method="post" action="<?= e(u($self . '&action=delete&id=' . $id)) ?>" class="danger-zone" data-confirm="Delete this <?= e(strtolower($model['singular'])) ?>? This cannot be undone.">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger">Delete <?= e(strtolower($model['singular'])) ?></button>
      </form>
    <?php endif;
    admin_footer();
    exit;
}

/* ---------------- List ---------------- */
$q = trim((string) ($_GET['q'] ?? ''));
$filterValue = (string) ($_GET['f'] ?? '');
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(' . implode(' OR ', array_map(static fn($c) => "$c LIKE ?", $model['search'])) . ')';
    foreach ($model['search'] as $_) $params[] = '%' . $q . '%';
}
if (isset($model['filter']) && in_array($filterValue, $model['filter']['options'], true)) {
    $where[] = $model['filter']['field'] . ' = ?';
    $params[] = $filterValue;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$perPage = 25;
$st = db()->prepare("SELECT COUNT(*) FROM $m$whereSql");
$st->execute($params);
$total = (int) $st->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $pages);
$st = db()->prepare("SELECT * FROM $m$whereSql ORDER BY {$model['order']} LIMIT $perPage OFFSET " . (($page - 1) * $perPage));
$st->execute($params);
$rows = $st->fetchAll();

$keep = http_build_query(array_filter(['q' => $q, 'f' => $filterValue, 'page' => $page > 1 ? $page : null]));

admin_header($model['label'], $admin); ?>
<div class="page-head">
  <h1><?= e($model['label']) ?> <span class="muted">(<?= $total ?>)</span></h1>
  <div class="actions">
    <?php if (!empty($model['exportable'])): ?><a class="btn btn-ghost" href="<?= e(u($self . '&action=export')) ?>">Export CSV</a><?php endif; ?>
    <?php if ($creatable): ?><a class="btn btn-primary" href="<?= e(u($self . '&action=new')) ?>">+ New <?= e(strtolower($model['singular'])) ?></a><?php endif; ?>
  </div>
</div>

<form method="get" action="<?= e(u('/admin/content')) ?>" class="toolbar">
  <input type="hidden" name="m" value="<?= e($m) ?>">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search <?= e(strtolower($model['label'])) ?>…">
  <?php if (isset($model['filter'])): ?>
    <select name="f" onchange="this.form.submit()">
      <option value="">All statuses</option>
      <?php foreach ($model['filter']['options'] as $opt): ?><option<?= $opt === $filterValue ? ' selected' : '' ?>><?= e($opt) ?></option><?php endforeach; ?>
    </select>
  <?php endif; ?>
  <button class="btn btn-ghost" type="submit">Search</button>
  <?php if ($q !== '' || $filterValue !== ''): ?><a href="<?= e(u($self)) ?>" class="btn-link">Clear</a><?php endif; ?>
</form>

<?php if (!$rows): ?>
  <div class="card empty">Nothing here yet.<?php if ($creatable): ?> <a href="<?= e(u($self . '&action=new')) ?>">Add the first <?= e(strtolower($model['singular'])) ?></a>.<?php endif; ?></div>
<?php else: ?>
<div class="card table-wrap">
  <table class="table">
    <thead><tr><?php foreach ($model['list'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): $editUrl = u($self . '&action=edit&id=' . $r['id']); ?>
      <tr>
        <?php foreach ($model['list'] as $col => $label): $v = (string) ($r[$col] ?? ''); ?>
          <td data-label="<?= e($label) ?>">
            <?php if (($fields[$col]['type'] ?? '') === 'image'): ?>
              <?php if ($v !== ''): ?><img src="<?= e(u($v)) ?>" alt="" class="thumb"><?php else: ?><span class="thumb thumb-empty"></span><?php endif; ?>
            <?php elseif ($col === ($model['title'] ?? '')): ?>
              <a href="<?= e($editUrl) ?>" class="strong"><?= e(mb_strimwidth($v, 0, 90, '…')) ?></a>
            <?php elseif (isset($model['filter']) && $col === $model['filter']['field']): ?>
              <form method="post" action="<?= e(u($self . '&action=status&id=' . $r['id'])) ?>" class="inline">
                <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($keep) ?>">
                <select name="value" onchange="this.form.submit()" class="status status-<?= e(strtolower($v)) ?>">
                  <?php foreach ($model['filter']['options'] as $opt): ?><option<?= $opt === $v ? ' selected' : '' ?>><?= e($opt) ?></option><?php endforeach; ?>
                </select>
              </form>
            <?php elseif ($col === 'created_at'): ?>
              <?= e(date('j M Y, g:i a', strtotime($v) ?: time())) ?>
            <?php elseif ($col === 'phone'): ?>
              <a href="<?= e(tel_href($v)) ?>"><?= e($v) ?></a>
            <?php elseif (isset($fields[$col]['labels'])): ?>
              <?= e($fields[$col]['labels'][$v] ?? $v) ?>
            <?php elseif ($col === 'published_date'): ?>
              <?= e(format_date($v)) ?>
            <?php else: ?>
              <?= e(mb_strimwidth($v, 0, 60, '…')) ?>
            <?php endif; ?>
          </td>
        <?php endforeach; ?>
        <td class="row-actions"><a href="<?= e($editUrl) ?>" class="btn btn-sm btn-ghost"><?= $creatable ? 'Edit' : 'Open' ?></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if ($pages > 1): ?>
  <nav class="pager">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="<?= e(u($self . '&' . http_build_query(array_filter(['q' => $q, 'f' => $filterValue, 'page' => $i])))) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
<?php endif;
admin_footer();
