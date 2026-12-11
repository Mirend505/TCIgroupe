<?php
$serviceMenu = [
    ['service-hospitality', 'nav.hospitality'],
    ['service-catering', 'nav.catering'],
    ['service-warehouse', 'nav.warehouse'],
];
?>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= h(route_url('home', $locale)) ?>" aria-label="TCI GROUP — <?= h(tr('nav.home')) ?>">
            <img class="brand-logo" src="/assets/images/tci-group-logo.jpeg" width="565" height="146" alt="" fetchpriority="high">
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="visually-hidden"><?= h(tr('nav.toggle')) ?></span>
            <span class="menu-toggle-lines" aria-hidden="true"></span>
        </button>
        <div class="header-navigation" id="primary-navigation">
            <nav aria-label="<?= h(tr('nav.label')) ?>">
                <ul class="primary-menu">
                    <li><a href="<?= h(route_url('home', $locale)) ?>"><?= h(tr('nav.home')) ?></a></li>
                    <li class="menu-item--dropdown">
                        <details>
                            <summary><?= h(tr('nav.about')) ?></summary>
                            <ul class="submenu">
                                <li><a href="<?= h(route_url('about', $locale)) ?>"><?= h(tr('nav.about_company')) ?></a></li>
                                <li><a href="<?= h(route_url('about', $locale)) ?>#values"><?= h(tr('nav.values')) ?></a></li>
                            </ul>
                        </details>
                    </li>
                    <li class="menu-item--dropdown">
                        <details>
                            <summary><?= h(tr('nav.services')) ?></summary>
                            <ul class="submenu">
                                <li><a href="<?= h(route_url('services', $locale)) ?>"><?= h(tr('nav.all_services')) ?></a></li>
                                <?php foreach ($serviceMenu as [$servicePage, $labelKey]): ?>
                                    <li><a href="<?= h(route_url($servicePage, $locale)) ?>"><?= h(tr($labelKey)) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                    <li class="menu-item--dropdown">
                        <details>
                            <summary><?= h(tr('nav.careers')) ?></summary>
                            <ul class="submenu">
                                <li><a href="<?= h(route_url('careers', $locale)) ?>"><?= h(tr('nav.career_page')) ?></a></li>
                                <li><a href="<?= h(route_url('careers', $locale)) ?>#open-roles"><?= h(tr('nav.job_offers')) ?></a></li>
                            </ul>
                        </details>
                    </li>
                    <li><a href="<?= h(route_url('contact', $locale)) ?>"><?= h(tr('nav.contact')) ?></a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="language-switch" role="group" aria-label="<?= h(tr('nav.language')) ?>">
                    <?php foreach (['fr', 'en', 'de'] as $language): ?>
                        <a href="<?= h(route_url($page, $language)) ?>" lang="<?= h($language) ?>" <?= $locale === $language ? 'aria-current="true"' : '' ?>><?= strtoupper($language) ?></a>
                    <?php endforeach; ?>
                </div>
                <a class="button button--small button--primary" href="<?= h(route_url('contact', $locale)) ?>#quote"><?= h(tr('nav.quote')) ?></a>
            </div>
        </div>
    </div>
</header>
