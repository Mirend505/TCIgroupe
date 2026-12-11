<?php
declare(strict_types=1);

$siteConfig = require __DIR__ . '/app/config/site.php';
$baseUrl = $siteConfig['base_url'];

header('Content-Type: text/plain; charset=UTF-8');

if ($baseUrl === '') {
    echo "User-agent: *\nDisallow: /\n";
    exit;
}

echo "User-agent: *\nAllow: /\n";
echo 'Sitemap: ' . $baseUrl . "/sitemap.xml\n";
