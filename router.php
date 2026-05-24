<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/demo';

if (strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
}

$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, rawurldecode($path));

if ($path !== '/' && is_file($file)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/demo/index.php';
$_SERVER['PHP_SELF'] = '/demo/index.php' . $path;

require __DIR__ . '/index.php';