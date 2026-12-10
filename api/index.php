<?php
// Vercel keeps the original request URI when it invokes this function.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (!is_string($path)) {
    http_response_code(404);
    exit;
}

if (in_array($path, ['/', '/index.php', '/index.html', '/admin', '/admin/'], true)
    || preg_match('~\A/admin/[A-Za-z0-9_-]+\.html\z~', $path)) {
    $script = '/index.php';
} elseif ($path === '/uploads' || str_starts_with($path, '/uploads/')) {
    $script = '/controllers/document.php';
} elseif (preg_match('~\A/controllers/[A-Za-z0-9_-]+\.php\z~', $path)) {
    $script = $path;
} else {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$file = realpath($root . $script);
if ($file === false || $file !== $root . $script || !is_file($file)) {
    http_response_code(404);
    exit;
}

$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $script;
$_SERVER['SCRIPT_FILENAME'] = $file;
chdir(dirname($file));
require $file;
