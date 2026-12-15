<?php
declare(strict_types=1);

/** Read helpers used by the public pages. All failures fall back to empty data. */

function settings(): array
{
    static $cache = null;
    if ($cache !== null) return $cache;
    require_once __DIR__ . '/seed-data.php';
    $cache = default_settings();
    try {
        foreach (db()->query('SELECT setting_key, setting_value FROM settings') as $row) {
            $cache[$row['setting_key']] = (string) $row['setting_value'];
        }
    } catch (Throwable $e) {
        error_log('[settings] ' . $e->getMessage());
    }
    return $cache;
}

function setting(string $key): string
{
    return settings()[$key] ?? '';
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}

function whatsapp_href(): string
{
    return 'https://wa.me/' . preg_replace('/\D/', '', setting('whatsappNumber')) . '?text=' . rawurlencode(setting('whatsappMessage'));
}

function safe_query(string $sql, array $params = []): array
{
    try {
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    } catch (Throwable $e) {
        error_log('[db] ' . $e->getMessage());
        return [];
    }
}

function decode_product(array $p): array
{
    $specs = json_decode((string) ($p['specs'] ?? ''), true);
    $p['specs'] = is_array($specs) ? $specs : [];
    foreach (['subcategory', 'material', 'certification', 'image', 'brochure', 'summary'] as $k) $p[$k] = (string) ($p[$k] ?? '');
    return $p;
}

function all_products(): array
{
    return array_map('decode_product', safe_query('SELECT * FROM products ORDER BY sort_order ASC, id ASC'));
}

function latest_products(int $limit = 4): array
{
    return array_map('decode_product', safe_query('SELECT * FROM products ORDER BY created_at DESC, id DESC LIMIT ' . (int) $limit));
}

function find_product(string $slug): ?array
{
    $rows = safe_query('SELECT * FROM products WHERE slug = ? LIMIT 1', [$slug]);
    return $rows ? decode_product($rows[0]) : null;
}

/** [['category' => ..., 'subcategories' => [...]], ...] sorted A–Z, for the mega menu. */
function category_menu(): array
{
    $map = [];
    foreach (safe_query('SELECT DISTINCT category, subcategory FROM products') as $row) {
        $cat = trim((string) $row['category']);
        if ($cat === '') continue;
        $map[$cat] ??= [];
        $sub = trim((string) ($row['subcategory'] ?? ''));
        if ($sub !== '') $map[$cat][$sub] = true;
    }
    ksort($map, SORT_NATURAL | SORT_FLAG_CASE);
    $out = [];
    foreach ($map as $cat => $subs) {
        $subs = array_keys($subs);
        sort($subs, SORT_NATURAL | SORT_FLAG_CASE);
        $out[] = ['category' => $cat, 'subcategories' => $subs];
    }
    return $out;
}

function all_blogs(?int $limit = null): array
{
    return safe_query('SELECT * FROM blogs ORDER BY published_date DESC, id DESC' . ($limit ? ' LIMIT ' . (int) $limit : ''));
}

function find_blog(string $slug): ?array
{
    $rows = safe_query('SELECT * FROM blogs WHERE slug = ? LIMIT 1', [$slug]);
    return $rows[0] ?? null;
}

function all_testimonials(): array
{
    return safe_query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC');
}

function all_leadership(): array
{
    return safe_query('SELECT * FROM leadership ORDER BY sort_order ASC, id ASC');
}

function all_faqs(): array
{
    return safe_query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC');
}

function all_banners(): array
{
    return safe_query('SELECT * FROM banners ORDER BY sort_order ASC, id ASC');
}

/**
 * Categories for the home showcase: every product category, enriched with the
 * admin-set tagline/image (categories table). Falls back to the first product image.
 */
function showcase_categories(): array
{
    $meta = [];
    foreach (safe_query('SELECT * FROM categories ORDER BY sort_order ASC, id ASC') as $row) $meta[$row['name']] = $row;

    $byCat = [];
    foreach (all_products() as $p) {
        $c = trim($p['category']);
        if ($c === '') continue;
        $byCat[$c] ??= ['count' => 0, 'image' => ''];
        $byCat[$c]['count']++;
        if ($byCat[$c]['image'] === '' && $p['image'] !== '') $byCat[$c]['image'] = $p['image'];
    }

    $out = [];
    foreach ($byCat as $name => $info) {
        $m = $meta[$name] ?? null;
        if ($m && (int) $m['show_on_home'] === 0) continue;
        $out[] = [
            'name' => $name,
            'tagline' => (string) ($m['tagline'] ?? ''),
            'image' => (string) (($m['image'] ?? '') ?: $info['image']),
            'count' => $info['count'],
            'order' => $m ? (int) $m['sort_order'] : 1000,
        ];
    }
    usort($out, static fn($a, $b) => [$a['order'], $a['name']] <=> [$b['order'], $b['name']]);
    return $out;
}

function all_clients(): array
{
    return safe_query('SELECT * FROM clients ORDER BY sort_order ASC, id ASC');
}

function all_gallery(): array
{
    return safe_query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC');
}

function all_certificates(): array
{
    return safe_query('SELECT * FROM certificates ORDER BY sort_order ASC, id ASC');
}

/** Groups rows by a column, keeping first-seen group order. */
function group_by(array $rows, string $key): array
{
    $out = [];
    foreach ($rows as $r) $out[(string) $r[$key]][] = $r;
    return $out;
}
