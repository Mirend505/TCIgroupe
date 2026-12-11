<main>
    <section class="page-hero page-hero--services">
        <div class="container page-hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('services.eyebrow')) ?></p>
            <h1><?= h(tr('services.title')) ?></h1>
            <p><?= h(tr('services.lead')) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><?= h(tr('services.overview_eyebrow')) ?></p>
                    <h2><?= h(tr('services.overview_title')) ?></h2>
                </div>
                <p><?= h(tr('services.overview_intro')) ?></p>
            </div>
            <div class="services-list">
                <?php
                $serviceCards = [
                    ['hospitality', 'service-hospitality', 'hotel-room.webp'],
                    ['catering', 'service-catering', 'catering.webp'],
                    ['warehouse', 'service-warehouse', 'warehouse.webp'],
                ];
                foreach ($serviceCards as $index => [$service, $pageKey, $photoId]):
                ?>
                    <article class="service-overview-card">
                        <div class="service-overview-image">
                            <img src="/assets/images/<?= h($photoId) ?>" alt="<?= h(tr('services.image_alt.' . $service)) ?>" loading="lazy" width="1100" height="733">
                            <span class="service-image-number">0<?= $index + 1 ?></span>
                        </div>
                        <div class="service-overview-copy">
                            <p class="eyebrow"><?= h(tr('services.card.' . $service . '_eyebrow')) ?></p>
                            <h2><?= h(tr('sector.' . $service . '_title')) ?></h2>
                            <p><?= h(tr('services.card.' . $service . '_body')) ?></p>
                            <a class="text-link" href="<?= h(route_url($pageKey, $locale)) ?>"><?= h(tr('services.learn_more')) ?><span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="service-contact-band">
        <div class="container service-contact-inner">
            <div>
                <p class="eyebrow eyebrow--light"><?= h(tr('services.contact_eyebrow')) ?></p>
                <h2><?= h(tr('services.contact_title')) ?></h2>
                <p><?= h(tr('services.contact_body')) ?></p>
            </div>
            <a class="button button--gold" href="<?= h(route_url('contact', $locale)) ?>#quote"><?= h(tr('nav.quote')) ?><span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
