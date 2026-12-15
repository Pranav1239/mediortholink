<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

$configFile = __DIR__ . '/config.php';
$config = is_file($configFile) ? require $configFile : require __DIR__ . '/config.sample.php';
if (!is_file($configFile)) {
    // No config yet: run on SQLite so the site works out of the box.
    $config['db']['driver'] = 'sqlite';
}
$GLOBALS['config'] = $config;

if (!empty($config['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set('Asia/Kolkata');

require __DIR__ . '/helpers.php';
require __DIR__ . '/db.php';
require __DIR__ . '/repo.php';
