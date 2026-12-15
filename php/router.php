<?php
/**
 * Local development only:  php -S localhost:8000 router.php
 * Mirrors the rewrite rules in .htaccess. Apache/cPanel does not use this file.
 */
if (PHP_SAPI !== 'cli-server') { http_response_code(404); exit; }

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$root = __DIR__;

if (preg_match('#^/(includes|data)(/|$)#', $path) || preg_match('#(^|/)(\.|_)[^/]*$#', $path) || preg_match('#\.(sqlite|md)$#', $path)) {
    http_response_code(403); exit('Forbidden');
}
if ($path !== '/' && is_file($root . $path)) {
    if (str_ends_with($path, '.php')) { chdir(dirname($root . $path)); require $root . $path; return true; }
    return false; // static file
}

$route = static function (string $file, array $get = []) use ($root) {
    $_GET = $get + $_GET;
    $_SERVER['SCRIPT_NAME'] = '/' . $file;
    chdir(dirname($root . '/' . $file));
    require $root . '/' . $file;
};

if (preg_match('#^/blogs/([^/]+)/?$#', $path, $m)) return $route('blog.php', ['slug' => $m[1]]);
if (preg_match('#^/services/([^/]+)/?$#', $path, $m)) return $route('product.php', ['id' => $m[1]]);
$trim = rtrim($path, '/');
if ($trim === '' ) return $route('index.php');
if (is_file($root . $trim . '.php')) return $route(ltrim($trim, '/') . '.php');
if (is_dir($root . $trim) && is_file($root . $trim . '/index.php')) return $route(ltrim($trim, '/') . '/index.php');

http_response_code(404);
require $root . '/404.php';
