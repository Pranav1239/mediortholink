<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

/*
 * POST /api/inquiries
 * Accepts JSON (from site.js) or a normal form post (no-JS fallback).
 * JSON in  -> JSON out (201 / 4xx).  Form in -> redirect back with ?inquiry=ok|error.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    json_response(['error' => 'Method not allowed'], 405);
}

$isJson = str_contains(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json');
$body = $isJson ? json_decode((string) file_get_contents('php://input'), true) : $_POST;
if (!is_array($body)) $body = [];

$field = static function (string $key, int $max = 255) use ($body): string {
    $v = $body[$key] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
};

$respond = static function (bool $ok, string $error = '', int $status = 400, ?int $id = null) use ($isJson, $field): never {
    if ($isJson) {
        $ok ? json_response(['id' => $id], 201) : json_response(['error' => $error], $status);
    }
    $back = $field('redirect');
    if (!str_starts_with($back, '/') || str_starts_with($back, '//')) $back = '/contact';
    [$path, $hash] = array_pad(explode('#', $back, 2), 2, '');
    redirect($path . (str_contains($path, '?') ? '&' : '?') . 'inquiry=' . ($ok ? 'ok' : 'error') . ($hash !== '' ? '#' . $hash : ''), 303);
};

// Honeypot: bots fill every field. Pretend success, store nothing.
if ($field('website') !== '') $respond(true, '', 201, 0);

$category = $field('category');
$name = $field('name');
$phone = $field('phone', 64);
if ($category === '' || $name === '' || $phone === '') {
    $respond(false, 'category, name and phone are required', 400);
}
if (!preg_match('/^[0-9+\-\s().]{6,64}$/', $phone)) {
    $respond(false, 'phone number looks invalid', 422);
}

$preferredDate = $field('preferredDate', 32);
if ($preferredDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferredDate)) $preferredDate = '';

// Basic flood protection: max 5 inquiries per IP per 10 minutes.
start_session();
$_SESSION['inq'] = array_filter($_SESSION['inq'] ?? [], static fn($t) => $t > time() - 600);
if (count($_SESSION['inq']) >= 5) $respond(false, 'Too many requests, please try again later', 429);

try {
    $now = now();
    $st = db()->prepare('INSERT INTO inquiries (category, name, phone, preferred_date, city, source, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $st->execute([$category, $name, $phone, $preferredDate ?: null, $field('city') ?: null, $field('source', 50) ?: null, 'New', $now, $now]);
    $_SESSION['inq'][] = time();
    $respond(true, '', 201, (int) db()->lastInsertId());
} catch (Throwable $e) {
    error_log('[inquiries] ' . $e->getMessage());
    $respond(false, 'Failed to submit inquiry', 500);
}
