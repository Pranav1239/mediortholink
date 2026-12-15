<?php
declare(strict_types=1);

/** HTML-escape. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Base path the site is installed under ('' when at the domain root). */
function base_path(): string
{
    static $base = null;
    if ($base !== null) return $base;
    $cfg = $GLOBALS['config']['base_path'] ?? null;
    if (is_string($cfg)) return $base = rtrim($cfg, '/');
    $doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $app = realpath(APP_ROOT) ?: APP_ROOT;
    $base = ($doc !== '' && str_starts_with($app, $doc)) ? str_replace('\\', '/', substr($app, strlen($doc))) : '';
    return $base = rtrim($base, '/');
}

/** Site URL for an absolute app path like "/about". */
function u(string $path = '/'): string
{
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:') || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
        return $path;
    }
    return base_path() . '/' . ltrim($path, '/');
}

/** Current request path relative to the install base, e.g. "/blogs/foo". */
function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
    $path = '/' . trim($path, '/');
    $path = preg_replace('#\.php$#', '', $path);
    return $path === '/index' ? '/' : $path;
}

function redirect(string $path, int $code = 302): never
{
    header('Location: ' . u($path), true, $code);
    exit;
}

function format_date(?string $value): string
{
    if (!$value) return '';
    $ts = strtotime($value);
    return $ts === false ? $value : date('j F Y', $ts);
}

function catalog_url(?string $category = null, ?string $subcategory = null): string
{
    $q = [];
    if ($category) $q['category'] = $category;
    if ($subcategory) $q['subcategory'] = $subcategory;
    return u('/services') . ($q ? '?' . http_build_query($q, '', '&', PHP_QUERY_RFC3986) : '');
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('mol_sess');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => (base_path() ?: '') . '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    start_session();
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(419);
        exit('Session expired. Go back, refresh the page and try again.');
    }
}

function flash(?string $message = null, string $type = 'success'): ?array
{
    start_session();
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . bin2hex(random_bytes(3));
}

function not_found(): never
{
    http_response_code(404);
    require APP_ROOT . '/404.php';
    exit;
}

const BADGE_ICON = '/images/68f06809395a46f2d4696554_Group_3.svg';
