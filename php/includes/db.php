<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $c = $GLOBALS['config']['db'];
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    if (($c['driver'] ?? 'sqlite') === 'mysql') {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int) ($c['port'] ?? 3306), $c['name']);
        $pdo = new PDO($dsn, $c['user'], $c['password'], $options);
    } else {
        $path = $c['sqlite_path'] ?? APP_ROOT . '/data/site.sqlite';
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0755, true);
        $pdo = new PDO('sqlite:' . $path, null, null, $options);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA journal_mode = WAL');
    }

    migrate($pdo);
    return $pdo;
}

function db_driver(): string
{
    return db()->getAttribute(PDO::ATTR_DRIVER_NAME);
}

/** Creates tables on first run and seeds starter content. */
function migrate(PDO $pdo): void
{
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $id    = $mysql ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $str   = $mysql ? 'VARCHAR(255)' : 'TEXT';
    $long  = $mysql ? 'MEDIUMTEXT' : 'TEXT';
    $ts    = $mysql ? 'DATETIME' : 'TEXT';
    $tail  = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    $tables = [
        'admins' => "id $id, username $str NOT NULL UNIQUE, password_hash $str NOT NULL, created_at $ts NOT NULL",
        'settings' => "setting_key " . ($mysql ? 'VARCHAR(100)' : 'TEXT') . " NOT NULL PRIMARY KEY, setting_value TEXT",
        'products' => "id $id, slug $str NOT NULL UNIQUE, sku $str NOT NULL, name $str NOT NULL, category $str NOT NULL,
            subcategory $str NULL, material $str NULL, certification $str NULL, image $str NULL, brochure $str NULL, summary TEXT NULL,
            specs TEXT NULL, sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'blogs' => "id $id, slug $str NOT NULL UNIQUE, title $str NOT NULL, excerpt TEXT NULL, content $long NOT NULL,
            cover_image $str NULL, author $str NULL, published_date " . ($mysql ? 'DATE' : 'TEXT') . " NOT NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'testimonials' => "id $id, name $str NOT NULL, designation $str NULL, quote TEXT NOT NULL, image $str NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'leadership' => "id $id, name $str NOT NULL, role $str NOT NULL, image $str NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'faqs' => "id $id, question TEXT NOT NULL, answer TEXT NOT NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'banners' => "id $id, kicker $str NULL, title $str NOT NULL, subtitle TEXT NULL, image $str NOT NULL,
            image_position $str NULL, button_text $str NULL, button_link $str NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'categories' => "id $id, name $str NOT NULL UNIQUE, tagline $str NULL, image $str NULL, show_on_home INT NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'clients' => "id $id, name $str NOT NULL, client_group $str NOT NULL, city $str NULL, logo $str NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'gallery' => "id $id, title $str NOT NULL, category $str NOT NULL, image $str NOT NULL, caption TEXT NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'certificates' => "id $id, title $str NOT NULL, issuer $str NULL, description TEXT NULL, image $str NULL, document $str NULL,
            sort_order INT NOT NULL DEFAULT 0, created_at $ts NOT NULL, updated_at $ts NOT NULL",
        'inquiries' => "id $id, category $str NOT NULL, name $str NOT NULL, phone $str NOT NULL, preferred_date $str NULL,
            city $str NULL, source $str NULL, status $str NOT NULL DEFAULT 'New', notes TEXT NULL,
            created_at $ts NOT NULL, updated_at $ts NOT NULL",
    ];

    $created = [];
    foreach ($tables as $name => $cols) {
        if (!table_exists($pdo, $name)) {
            $pdo->exec("CREATE TABLE $name ($cols)$tail");
            $created[] = $name;
        }
    }
    if ($created) seed($pdo, $created);

    // Columns added after first release: add them to existing databases.
    if (!column_exists($pdo, 'products', 'brochure')) {
        $pdo->exec("ALTER TABLE products ADD COLUMN brochure $str NULL");
    }
    import_main_site_products($pdo);
    use_own_category_images($pdo);
    use_xray_banners($pdo);
    add_directors($pdo);
    content_updates_dec_2026($pdo);
    correct_iso_standard($pdo);
}

/** One-time: replace the stock category photos with the company's own product photos (only if unchanged by admins). */
/** One-time: the company holds ISO 9001:2015 (TSNUK38107), not ISO 13485. Corrects stored text. */
function correct_iso_standard(PDO $pdo): void
{
    $flag = 'iso_9001_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;
    $pdo->exec("UPDATE products SET certification = 'ISO 9001:2015 & MSME Certified Distributor' WHERE certification LIKE '%ISO 13485%'");
    foreach ([
        'products' => ['summary', 'specs'],
        'blogs' => ['title', 'excerpt', 'content'],
        'faqs' => ['question', 'answer'],
        'banners' => ['kicker', 'title', 'subtitle'],
        'settings' => ['setting_value'],
    ] as $table => $columns) {
        foreach ($columns as $c) {
            $pdo->exec("UPDATE $table SET $c = REPLACE(REPLACE($c, '13485:2012', '9001:2015'), '13485', '9001:2015') WHERE $c LIKE '%13485%'");
        }
    }
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, now()]);
}

/** One-time: new Udyam certificate (2026-27), cropped certificate photos, Fortis logo, Boss Multispeciality Hospital. */
function content_updates_dec_2026(PDO $pdo): void
{
    $flag = 'content_dec_2026_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;
    $pdo->prepare('UPDATE certificates SET image = ?, document = ?, description = ?, updated_at = ? WHERE document = ?')->execute([
        '/images/certificates/udyam-msme-2026.jpg',
        '/docs/udyam-registration-certificate-2026.pdf',
        'Registered micro enterprise, classified for 2026-27 — Udyam Registration No. UDYAM-KR-03-0017575, incorporated 10/04/2013.',
        now(),
        '/docs/udyam-msme-registration.pdf',
    ]);
    // Certificate photos cropped to the certificate itself (no wall or table behind them).
    foreach (['koda-membership', 'nebula-dealership'] as $cert) {
        foreach (['certificates', 'gallery'] as $table) {
            $pdo->prepare("UPDATE $table SET image = ?, updated_at = ? WHERE image = ?")
                ->execute(["/images/own/cert-$cert-clean.jpg", now(), "/images/own/cert-$cert.jpg"]);
        }
    }
    $pdo->prepare("UPDATE clients SET logo = ?, updated_at = ? WHERE name = 'Fortis Hospital' AND (logo IS NULL OR logo = '')")
        ->execute(['/images/clients/fortis.svg', now()]);
    $pdo->prepare("UPDATE clients SET name = 'Narayana Hrudayalaya Hospital', updated_at = ? WHERE name = 'Narayana Health'")->execute([now()]);
    $pdo->prepare('UPDATE clients SET logo = ?, updated_at = ? WHERE logo = ?')
        ->execute(['/images/clients/narayana-hrudayalaya.png', now(), '/images/clients/narayana-health.svg']);
    $name = 'Boss Multispeciality Hospital';
    $has = $pdo->prepare('SELECT COUNT(*) FROM clients WHERE name = ?');
    $has->execute([$name]);
    if (!$has->fetchColumn()) {
        // sort_order 5 = right after Narayana Hrudayalaya Hospital, the last private hospital
        $pdo->prepare('INSERT INTO clients (name, client_group, city, logo, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([$name, 'Private Hospitals', 'Kamakshipalya, Bangalore', '/images/clients/boss-multispeciality.png', 5, now(), now()]);
    }
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, now()]);
}

/** One-time: add the two directors (photos from the company profile) unless already listed. */
function add_directors(PDO $pdo): void
{
    $flag = 'directors_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;
    $has = $pdo->prepare('SELECT COUNT(*) FROM leadership WHERE name = ?');
    $add = $pdo->prepare('INSERT INTO leadership (name, role, image, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ([
        ['Vinod Kumar Jingade', 'Director', '/images/own/director-vinod-kumar-jingade.jpg'],
        ['Girish V', 'Director', '/images/own/director-girish-v.jpg'],
    ] as $i => [$name, $role, $img]) {
        $has->execute([$name]);
        if (!$has->fetchColumn()) $add->execute([$name, $role, $img, $i, now(), now()]);
    }
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, now()]);
}

/** One-time: swap the stock seed banners for the licensed X-ray banners (only rows still on a seed image). */
function use_xray_banners(PDO $pdo): void
{
    $flag = 'xray_banners_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;
    $map = [
        '/images/new/hero/Banner2.jpg' => ['/images/banners/hip-replacement-xray.jpg', '65% 50%'],
        '/images/new/hero/Banner3.jpg' => ['/images/banners/trauma-plate-xray.jpg', '65% 50%'],
        '/images/new/hero/Banner4.jpg' => ['/images/banners/tibial-nail-xray.jpg', '65% 50%'],
        '/images/new/hero/Banner5.jpg' => ['/images/banners/wrist-plate-xray.jpg', '65% 50%'],
    ];
    $up = $pdo->prepare('UPDATE banners SET image = ?, image_position = ?, updated_at = ? WHERE image = ?');
    foreach ($map as $old => [$img, $pos]) $up->execute([$img, $pos, now(), $old]);
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, now()]);
}

function use_own_category_images(PDO $pdo): void
{
    $flag = 'own_category_images_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;
    require_once __DIR__ . '/seed-data.php';
    $old = [];
    foreach (seed_categories() as $c) $old[$c[0]] = $c[2];
    $up = $pdo->prepare('UPDATE categories SET image = ?, updated_at = ? WHERE name = ? AND (image = ? OR image IS NULL OR image = \'\')');
    foreach (own_category_images() as $name => $img) $up->execute([$img, now(), $name, $old[$name] ?? '']);
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, now()]);
}

function column_exists(PDO $pdo, string $table, string $column): bool
{
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $st = $pdo->prepare("SHOW COLUMNS FROM $table LIKE ?");
        $st->execute([$column]);
        return (bool) $st->fetch();
    }
    foreach ($pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC) as $c) {
        if ($c['name'] === $column) return true;
    }
    return false;
}

/**
 * One-time import of the product range from the previous website (mediortholink.com).
 * Runs once per database; products already present (same slug) are left untouched,
 * and products deleted in the admin afterwards are not re-created.
 */
function import_main_site_products(PDO $pdo): void
{
    $flag = 'import_main_products_v1';
    $st = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $st->execute([$flag]);
    if ($st->fetchColumn()) return;

    require_once __DIR__ . '/seed-data.php';
    $now = now();
    $exists = $pdo->prepare('SELECT 1 FROM products WHERE slug = ?');
    $ins = $pdo->prepare('INSERT INTO products (slug, sku, name, category, subcategory, material, certification, image, brochure, summary, specs, sort_order, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach (main_site_products() as $i => $p) {
        $exists->execute([$p['slug']]);
        if ($exists->fetchColumn()) continue;
        $ins->execute([$p['slug'], $p['sku'], $p['name'], $p['category'], $p['subcategory'], 'ISO 9001:2015 & MSME Certified Distributor',
            $p['image'], $p['brochure'], $p['summary'], '[]', -100 + $i, $now, $now]);
    }
    $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)')->execute([$flag, $now]);
}

function table_exists(PDO $pdo, string $name): bool
{
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $st = $pdo->prepare('SHOW TABLES LIKE ?');
    } else {
        $st = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name = ?");
    }
    $st->execute([$name]);
    return (bool) $st->fetchColumn();
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function seed(PDO $pdo, array $created): void
{
    require_once __DIR__ . '/seed-data.php';
    $now = now();

    if (in_array('settings', $created, true)) {
        $st = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
        foreach (default_settings() as $k => $v) $st->execute([$k, $v]);
    }

    if (in_array('products', $created, true)) {
        $st = $pdo->prepare('INSERT INTO products (slug, sku, name, category, subcategory, material, certification, image, summary, specs, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (seed_products() as $i => $p) {
            $st->execute([$p['slug'], $p['sku'], $p['name'], $p['category'], $p['subcategory'] ?? '', $p['material'], $p['certification'],
                $p['image'], $p['summary'], json_encode($p['specs'], JSON_UNESCAPED_UNICODE), $i, $now, $now]);
        }
    }

    if (in_array('banners', $created, true)) {
        $st = $pdo->prepare('INSERT INTO banners (kicker, title, subtitle, image, image_position, button_text, button_link, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (seed_banners() as $i => $b) $st->execute([...$b, $i, $now, $now]);
    }

    if (in_array('categories', $created, true)) {
        $st = $pdo->prepare('INSERT INTO categories (name, tagline, image, show_on_home, sort_order, created_at, updated_at) VALUES (?, ?, ?, 1, ?, ?, ?)');
        foreach (seed_categories() as $i => $c) $st->execute([...$c, $i, $now, $now]);
    }

    if (in_array('faqs', $created, true)) {
        $st = $pdo->prepare('INSERT INTO faqs (question, answer, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?)');
        foreach (site_faqs() as $i => $f) $st->execute([$f['q'], $f['a'], $i, $now, $now]);
    }

    if (in_array('clients', $created, true)) {
        $st = $pdo->prepare('INSERT INTO clients (name, client_group, city, logo, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach (seed_clients() as $i => $c) $st->execute([...$c, $i, $now, $now]);
    }

    if (in_array('gallery', $created, true)) {
        $st = $pdo->prepare('INSERT INTO gallery (title, category, image, caption, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach (seed_gallery() as $i => $g) $st->execute([...$g, $i, $now, $now]);
    }

    if (in_array('certificates', $created, true)) {
        $st = $pdo->prepare('INSERT INTO certificates (title, issuer, description, image, document, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (seed_certificates() as $i => $c) $st->execute([...$c, $i, $now, $now]);
    }

    if (in_array('blogs', $created, true)) {
        $st = $pdo->prepare('INSERT INTO blogs (slug, title, excerpt, content, cover_image, author, published_date, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, ?)');
        foreach (seed_blogs() as $b) {
            $st->execute([$b['slug'], $b['title'], $b['excerpt'], $b['content'], $b['cover_image'], $b['author'], $b['published_date'], $now, $now]);
        }
    }
}
