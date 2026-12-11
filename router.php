<?php
declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rawurldecode($requestPath);

if ($requestPath === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    exit;
}

if ($requestPath === '/robots.txt') {
    require __DIR__ . '/robots.php';
    exit;
}

$privatePaths = ['/README.md', '/.readme', '/.htaccess', '/router.php'];
$isPrivatePath = in_array($requestPath, $privatePaths, true)
    || in_array($requestPath, ['/composer.json', '/composer.lock'], true)
    || $requestPath === '/vendor'
    || strpos($requestPath, '/vendor/') === 0
    || $requestPath === '/app'
    || strpos($requestPath, '/app/') === 0
    || preg_match('~(?:^|/)\.(?!well-known(?:/|$))~', $requestPath) === 1;

if ($isPrivatePath) {
    http_response_code(404);
    exit;
}

$assetsRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'assets');
$requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim($requestPath, '/'));
$publicAssetExtensions = ['css', 'js', 'jpeg', 'jpg', 'png', 'webp', 'svg', 'ico', 'txt', 'woff', 'woff2'];

if ($assetsRoot !== false && $requestedFile !== false
    && is_file($requestedFile)
    && strpos($requestedFile, $assetsRoot . DIRECTORY_SEPARATOR) === 0
    && in_array(strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION)), $publicAssetExtensions, true)) {
    return false;
}

require __DIR__ . '/index.php';
