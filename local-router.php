<?php
declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rawurldecode($requestPath);

$rootFiles = [
    '/sitemap.xml' => ['sitemap.xml', 'application/xml; charset=UTF-8'],
    '/robots.txt' => ['robots.txt', 'text/plain; charset=UTF-8'],
];

if (isset($rootFiles[$requestPath])) {
    [$filename, $contentType] = $rootFiles[$requestPath];
    header('Content-Type: ' . $contentType);
    header('Cache-Control: public, max-age=3600');
    readfile(__DIR__ . DIRECTORY_SEPARATOR . $filename);
    exit;
}

$privatePaths = ['/README.md', '/.readme', '/.htaccess', '/router.php', '/local-router.php'];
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
$publicAssetExtensions = ['css', 'js', 'jpeg', 'jpg', 'png', 'webp', 'svg', 'webmanifest', 'ico', 'txt', 'woff', 'woff2'];

if ($assetsRoot !== false && $requestedFile !== false
    && is_file($requestedFile)
    && strpos($requestedFile, $assetsRoot . DIRECTORY_SEPARATOR) === 0
    && in_array(strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION)), $publicAssetExtensions, true)) {
    if (strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION)) === 'webmanifest') {
        header('Content-Type: application/manifest+json; charset=UTF-8');
    } else {
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'txt' => 'text/plain',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ];
        $extension = strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION));
        header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
    }

    header('Cache-Control: public, max-age=3600');
    readfile($requestedFile);
    exit;
}

require __DIR__ . '/index.php';
