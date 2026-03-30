<?php

declare(strict_types=1);

session_start();

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'raw_php_blog');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'Raw PHP Blog');
define('BASE_URL', '/module19');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('UPLOAD_URL', 'uploads');

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
