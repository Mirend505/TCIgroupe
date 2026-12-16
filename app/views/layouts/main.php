<!doctype html>
<html lang="<?= h($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= h($pageDescription) ?>">
    <meta name="theme-color" content="#102a43">
    <link rel="icon" href="/assets/icons/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="/assets/icons/favicon.svg">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/icons/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/icons/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/icons/apple-touch-icon.png">
    <link rel="manifest" href="/assets/icons/site.webmanifest">
    <title><?= h($documentTitle) ?></title>
    <?php if (!$isIndexable): ?>
        <meta name="robots" content="noindex,follow">
    <?php endif; ?>
    <?php if ($canonicalUrl !== null): ?>
        <link rel="canonical" href="<?= h($canonicalUrl) ?>">
        <?php foreach ($alternateUrls as $alternateLocale => $alternateUrl): ?>
            <link rel="alternate" hreflang="<?= h($alternateLocale) ?>" href="<?= h($alternateUrl) ?>">
        <?php endforeach; ?>
        <link rel="alternate" hreflang="x-default" href="<?= h($alternateUrls['fr']) ?>">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="TCI GROUP">
        <meta property="og:title" content="<?= h($documentTitle) ?>">
        <meta property="og:description" content="<?= h($pageDescription) ?>">
        <meta property="og:url" content="<?= h($canonicalUrl) ?>">
        <meta property="og:locale" content="<?= h(['fr' => 'fr_FR', 'en' => 'en_GB', 'de' => 'de_DE'][$locale]) ?>">
        <?php foreach ($supportedLocales as $alternateLocale): ?>
            <?php if ($alternateLocale !== $locale): ?>
                <meta property="og:locale:alternate" content="<?= h(['fr' => 'fr_FR', 'en' => 'en_GB', 'de' => 'de_DE'][$alternateLocale]) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <meta property="og:image" content="<?= h($siteBaseUrl) ?>/assets/images/hero-hospitality.webp">
        <meta property="og:image:type" content="image/webp">
        <meta property="og:image:width" content="2000">
        <meta property="og:image:height" content="1333">
        <meta property="og:image:alt" content="<?= h(tr('home.hero_alt')) ?>">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= h($documentTitle) ?>">
        <meta name="twitter:description" content="<?= h($pageDescription) ?>">
        <meta name="twitter:image" content="<?= h($siteBaseUrl) ?>/assets/images/hero-hospitality.webp">
        <meta name="twitter:image:alt" content="<?= h(tr('home.hero_alt')) ?>">
        <?php
        $organizationId = $siteBaseUrl . '/#organization';
        $websiteId = $siteBaseUrl . '/#website';
        $websiteUrl = $siteBaseUrl . route_url('home', $locale);
        ?>
        <script type="application/ld+json"><?= json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $organizationId,
                    'name' => 'TCI GROUP',
                    'slogan' => 'Excellence in Service, Everywhere.',
                    'url' => $siteBaseUrl . '/',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $siteBaseUrl . '/assets/images/tci-group-logo.jpeg',
                        'width' => 565,
                        'height' => 146,
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $websiteId,
                    'url' => $websiteUrl,
                    'name' => 'TCI GROUP',
                    'inLanguage' => $locale,
                    'publisher' => ['@id' => $organizationId],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl . '#webpage',
                    'url' => $canonicalUrl,
                    'name' => $documentTitle,
                    'description' => $pageDescription,
                    'inLanguage' => $locale,
                    'isPartOf' => ['@id' => $websiteId],
                    'publisher' => ['@id' => $organizationId],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/css/site.css">
    <script src="/assets/js/site.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content"><?= h(tr('accessibility.skip')) ?></a>
    <?php require dirname(__DIR__) . '/components/header.php'; ?>
    <div id="main-content">
        <?= $content ?>
    </div>
    <?php require dirname(__DIR__) . '/components/footer.php'; ?>
    <a class="whatsapp-float" href="https://wa.me/35226123456" target="_blank" rel="noopener noreferrer" aria-label="<?= h(tr('contact.whatsapp_label')) ?>">
        <svg viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.04 3C8.86 3 3.02 8.78 3.02 15.9c0 2.27.6 4.49 1.75 6.46L3 29l6.86-1.78a13.1 13.1 0 0 0 6.18 1.55h.01c7.18 0 13.02-5.79 13.02-12.9 0-3.45-1.36-6.69-3.82-9.12A13 13 0 0 0 16.04 3zm0 23.58h-.01a10.8 10.8 0 0 1-5.5-1.5l-.4-.24-4.07 1.05 1.09-3.94-.26-.41a10.63 10.63 0 0 1-1.65-5.64c0-5.95 4.87-10.8 10.82-10.8 2.88 0 5.59 1.12 7.63 3.16a10.67 10.67 0 0 1 3.17 7.62c0 5.95-4.87 10.8-10.82 10.8zm5.94-8.09c-.32-.16-1.9-.94-2.2-1.05-.3-.1-.51-.16-.73.16-.21.32-.83 1.05-1.02 1.26-.19.22-.38.24-.7.08-.32-.16-1.36-.5-2.6-1.6-.96-.85-1.61-1.9-1.8-2.22-.19-.32-.02-.49.14-.65.15-.14.32-.38.48-.56.16-.19.21-.32.32-.54.1-.22.05-.4-.03-.56-.08-.16-.73-1.74-1-2.38-.26-.62-.52-.54-.72-.55l-.62-.01c-.21 0-.56.08-.86.4-.3.32-1.13 1.1-1.13 2.68s1.16 3.1 1.32 3.31c.16.21 2.28 3.47 5.52 4.86.77.33 1.37.53 1.84.68.77.24 1.47.21 2.02.13.62-.09 1.9-.77 2.17-1.51.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"/></svg>
    </a>
</body>
</html>
