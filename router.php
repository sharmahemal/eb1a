<?php
/**
 * Only for local testing with PHP's built-in server:
 *   php -S localhost:8000 router.php
 * Apache/nginx hosting does not use this file.
 */
$file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_URI'] !== '/' && is_file($file) && substr($file, -4) !== '.php') {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
