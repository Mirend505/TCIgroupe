<?php
declare(strict_types=1);

$routes = require __DIR__ . '/app/config/routes.php';
$siteConfig = require __DIR__ . '/app/config/site.php';
$siteBaseUrl = $siteConfig['base_url'];
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$segments = explode('/', trim($requestPath, '/'));
$locale = $segments[0] ?? 'fr';
$supportedLocales = ['fr', 'en', 'de'];

if (!in_array($locale, $supportedLocales, true)) {
    header('Location: /fr/', true, 302);
    exit;
}

$pagePath = '/' . implode('/', array_slice($segments, 1));
$pagePath = $pagePath === '/' ? '/' : rtrim($pagePath, '/');
$page = $routes[$locale][$pagePath] ?? null;

if ($page === null) {
    http_response_code(404);
    $page = 'not-found';
}

$translations = require __DIR__ . '/app/i18n/' . $locale . '.php';
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

function tr(string $key): string
{
    global $translations;
    if (!array_key_exists($key, $translations)) {
        throw new RuntimeException('Missing translation: ' . $key);
    }

    return $translations[$key];
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function route_url(string $pageKey, string $locale): string
{
    global $routes;
    $path = array_search($pageKey, $routes[$locale], true);
    if ($path === false) {
        $path = '/';
    }

    return '/' . $locale . ($path === '/' ? '/' : $path . '/');
}

$formSubmissionStatus = null;
$csrfToken = null;
$formPages = ['contact', 'careers'];

if (in_array($page, $formPages, true)) {
    $isHttps = isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    if (!isset($_SESSION['form_csrf_token']) || !is_string($_SESSION['form_csrf_token'])) {
        $_SESSION['form_csrf_token'] = bin2hex(random_bytes(32));
    }

    $csrfToken = $_SESSION['form_csrf_token'];
    if (isset($_SESSION['form_submission_status'])
        && $_SESSION['form_submission_status']['page'] === $page) {
        $formSubmissionStatus = $_SESSION['form_submission_status'];
        unset($_SESSION['form_submission_status']);
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && in_array($page, $formPages, true)) {
    require __DIR__ . '/app/form-submission.php';
    handle_form_submission($page, $locale);
}

$seoPage = $page === 'not-found' ? 'home' : $page;
$pageTitle = tr('meta.' . $seoPage . '_title');
$pageDescription = tr('meta.' . $seoPage . '_description');
$isIndexable = $page !== 'not-found' && !in_array($page, ['privacy', 'legal'], true);
$documentTitle = stripos($pageTitle, 'TCI GROUP') === false
    ? $pageTitle . ' | TCI GROUP'
    : $pageTitle;
$canonicalUrl = null;
$alternateUrls = [];

if ($isIndexable && $siteBaseUrl !== '') {
    $canonicalUrl = $siteBaseUrl . route_url($page, $locale);
    foreach ($supportedLocales as $alternateLocale) {
        $alternateUrls[$alternateLocale] = $siteBaseUrl . route_url($page, $alternateLocale);
    }
}

if ($page === 'not-found') {
    $content = '<main class="section"><div class="container"><h1>' . h(tr('not_found.title')) . '</h1><p>' . h(tr('not_found.body')) . '</p><a class="button button--primary" href="' . h(route_url('home', $locale)) . '">' . h(tr('not_found.home')) . '</a></div></main>';
} else {
    ob_start();
    $pageView = strpos($page, 'service-') === 0 ? 'service-detail' : $page;
    require __DIR__ . '/app/views/pages/' . $pageView . '.php';
    $content = (string) ob_get_clean();
}

require __DIR__ . '/app/views/layouts/main.php';
