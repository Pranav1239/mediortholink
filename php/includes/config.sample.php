<?php
/**
 * Copy this file to includes/config.php and fill in your values.
 *
 * On cPanel: create a MySQL database + user in "MySQL® Databases",
 * give the user ALL PRIVILEGES on the database, then put the details below.
 * Tables are created automatically on the first request.
 *
 * Leave 'driver' => 'sqlite' to run without MySQL (data stored in data/site.sqlite).
 */
return [
    'db' => [
        'driver'   => 'mysql',          // 'mysql' or 'sqlite'
        'host'     => 'localhost',
        'port'     => 3306,
        'name'     => 'cpaneluser_mediortho',
        'user'     => 'cpaneluser_mediortho',
        'password' => 'change-me',
        'sqlite_path' => __DIR__ . '/../data/site.sqlite',
    ],

    // Shown in <title> and admin header.
    'site_name' => 'MediOrtho Link',

    // Protects /admin/setup (first admin account) until an admin exists.
    // Set any long random string; you will type it once on the setup page.
    'setup_key' => '',

    // Set to true only while debugging; never on a live site.
    'debug' => false,
];
