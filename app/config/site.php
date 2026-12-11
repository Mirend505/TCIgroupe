<?php
declare(strict_types=1);

$baseUrl = trim((string) (getenv('TCI_BASE_URL') ?: ''));

if ($baseUrl !== '') {
    $parts = parse_url($baseUrl);
    if ($parts === false
        || !isset($parts['scheme'], $parts['host'])
        || strtolower($parts['scheme']) !== 'https'
        || isset($parts['user'])
        || isset($parts['pass'])
        || isset($parts['query'])
        || isset($parts['fragment'])
        || (isset($parts['path']) && !in_array($parts['path'], ['', '/'], true))
        || filter_var($baseUrl, FILTER_VALIDATE_URL) === false) {
        throw new RuntimeException('TCI_BASE_URL must be an origin such as https://www.example.com');
    }

    $baseUrl = rtrim($baseUrl, '/');
}

return ['base_url' => $baseUrl];
