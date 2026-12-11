<?php
declare(strict_types=1);

$siteConfig = require __DIR__ . '/app/config/site.php';
$baseUrl = $siteConfig['base_url'];

if ($baseUrl === '') {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Configure TCI_BASE_URL to publish the XML sitemap.';
    exit;
}

$routes = require __DIR__ . '/app/config/routes.php';
$locales = ['fr', 'en', 'de'];
$pageKeys = array_unique(array_values($routes['fr']));
$localizedUrl = static function (string $pageKey, string $locale) use ($routes, $baseUrl): string {
    $path = array_search($pageKey, $routes[$locale], true);
    if ($path === false) {
        throw new RuntimeException('Missing localized route for ' . $pageKey . ' (' . $locale . ')');
    }

    return $baseUrl . '/' . $locale . ($path === '/' ? '/' : $path . '/');
};
$xml = static function (string $value): string {
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
};

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\" xmlns:xhtml=\"http://www.w3.org/1999/xhtml\">\n";

foreach ($pageKeys as $pageKey) {
    foreach ($locales as $locale) {
        $url = $localizedUrl($pageKey, $locale);
        echo "  <url>\n    <loc>" . $xml($url) . "</loc>\n";
        foreach ($locales as $alternateLocale) {
            echo '    <xhtml:link rel="alternate" hreflang="' . $xml($alternateLocale) . '" href="' . $xml($localizedUrl($pageKey, $alternateLocale)) . "\" />\n";
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $xml($localizedUrl($pageKey, 'fr')) . "\" />\n";
        echo "  </url>\n";
    }
}

echo "</urlset>\n";
