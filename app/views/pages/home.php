<main>
    <section class="hero">
        <img class="hero-image" src="/assets/images/hero-hospitality.webp" srcset="/assets/images/hero-hospitality-800.webp 800w, /assets/images/hero-hospitality.webp 2000w" sizes="100vw" alt="<?= h(tr('home.hero_alt')) ?>" fetchpriority="high" width="2000" height="1333">
        <div class="hero-shade"></div>
        <div class="container hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('home.hero_eyebrow')) ?></p>
            <h1>TCI GROUP</h1>
            <p class="hero-slogan">Excellence in Service,<br>Everywhere.</p>
            <p class="hero-description"><?= h(tr('home.hero_description')) ?></p>
            <div class="button-row">
                <a class="button button--gold" href="<?= h(route_url('services', $locale)) ?>"><?= h(tr('home.discover_services')) ?><span aria-hidden="true">→</span></a>
                <a class="button button--outline-light" href="<?= h(route_url('careers', $locale)) ?>"><?= h(tr('home.join_team')) ?></a>
            </div>
        </div>
        <div class="hero-caption"><?= h(tr('home.hero_caption')) ?></div>
    </section>

    <section class="section section-intro">
        <div class="container intro-grid">
            <div>
                <p class="eyebrow"><?= h(tr('home.intro_eyebrow')) ?></p>
                <h2><?= h(tr('home.intro_title')) ?></h2>
            </div>
            <div class="intro-copy">
                <p><?= h(tr('home.intro_body')) ?></p>
                <a class="text-link" href="<?= h(route_url('about', $locale)) ?>"><?= h(tr('home.learn_about')) ?><span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><?= h(tr('home.sectors_eyebrow')) ?></p>
                    <h2><?= h(tr('home.sectors_title')) ?></h2>
                </div>
                <p><?= h(tr('home.sectors_intro')) ?></p>
            </div>
            <div class="sector-grid">
                <?php
                $sectors = [
                    ['service-hospitality', 'hospitality', 'hotel-room.webp'],
                    ['service-catering', 'catering', 'catering.webp'],
                    ['service-warehouse', 'warehouse', 'warehouse.webp'],
                ];
                foreach ($sectors as $index => [$pageKey, $key, $photoId]):
                ?>
                    <article class="sector-card">
                        <a class="sector-image" href="<?= h(route_url($pageKey, $locale)) ?>">
                            <img src="/assets/images/<?= h($photoId) ?>" alt="<?= h(tr('home.sector_' . $key . '_alt')) ?>" loading="lazy" width="1100" height="733">
                        </a>
                        <div class="sector-card-content">
                            <p class="sector-index"><?= h(tr('home.sector_label')) ?> 0<?= $index + 1 ?></p>
                            <h3><?= h(tr('sector.' . $key . '_title')) ?></h3>
                            <p><?= h(tr('sector.' . $key . '_summary')) ?></p>
                            <a class="text-link" href="<?= h(route_url($pageKey, $locale)) ?>"><?= h(tr('home.discover_sector')) ?><span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="recruitment-band">
        <div class="container recruitment-grid">
            <div>
                <p class="eyebrow eyebrow--light"><?= h(tr('home.recruitment_eyebrow')) ?></p>
                <h2><?= h(tr('home.recruitment_title')) ?></h2>
                <p><?= h(tr('home.recruitment_body')) ?></p>
            </div>
            <div class="recruitment-action">
                <p><?= h(tr('home.recruitment_sectors')) ?></p>
                <a class="button button--gold" href="<?= h(route_url('careers', $locale)) ?>"><?= h(tr('home.view_jobs')) ?><span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--center">
                <div>
                    <p class="eyebrow"><?= h(tr('home.why_eyebrow')) ?></p>
                    <h2><?= h(tr('home.why_title')) ?></h2>
                </div>
                <p><?= h(tr('home.why_intro')) ?></p>
            </div>
            <div class="commitment-grid">
                <?php foreach (['quality', 'people', 'reliability', 'flexibility'] as $index => $commitment): ?>
                    <article class="commitment-card">
                        <span class="commitment-number">0<?= $index + 1 ?></span>
                        <h3><?= h(tr('commitment.' . $commitment . '_title')) ?></h3>
                        <p><?= h(tr('commitment.' . $commitment . '_body')) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-panel">
        <div class="container cta-panel-inner">
            <div>
                <p class="eyebrow eyebrow--light"><?= h(tr('home.cta_eyebrow')) ?></p>
                <h2><?= h(tr('home.cta_title')) ?></h2>
            </div>
            <div class="cta-actions">
                <a class="button button--gold" href="<?= h(route_url('contact', $locale)) ?>#quote"><?= h(tr('nav.quote')) ?><span aria-hidden="true">→</span></a>
                <a class="button button--outline-light" href="<?= h(route_url('careers', $locale)) ?>"><?= h(tr('nav.careers')) ?></a>
            </div>
        </div>
    </section>
</main>
