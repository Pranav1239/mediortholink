<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
require_post();
$_SESSION = [];
session_regenerate_id(true);
redirect('/admin/login');
