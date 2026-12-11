<?php
$serviceName = substr($page, strlen('service-'));
$servicePhotos = [
    'hospitality' => 'hotel-room.webp',
    'catering' => 'catering.webp',
    'warehouse' => 'warehouse.webp',
];
?>
<main>
    <section class="service-detail-hero">
        <img src="/assets/images/<?= h($servicePhotos[$serviceName]) ?>" alt="<?= h(tr('detail.' . $serviceName . '.image_alt')) ?>" fetchpriority="high" width="1100" height="733">
        <div class="service-detail-shade"></div>
        <div class="container service-detail-hero-content">
            <a class="back-link" href="<?= h(route_url('services', $locale)) ?>">← <?= h(tr('services.back_to_all')) ?></a>
            <p class="eyebrow eyebrow--light"><?= h(tr('detail.' . $serviceName . '.eyebrow')) ?></p>
            <h1><?= h(tr('sector.' . $serviceName . '_title')) ?></h1>
            <p><?= h(tr('detail.' . $serviceName . '.lead')) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container detail-intro">
            <div>
                <p class="eyebrow"><?= h(tr('detail.common.eyebrow')) ?></p>
                <h2><?= h(tr('detail.' . $serviceName . '.intro_title')) ?></h2>
            </div>
            <p><?= h(tr('detail.' . $serviceName . '.intro_body')) ?></p>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container detail-offerings">
            <div class="detail-offerings-heading">
                <p class="eyebrow"><?= h(tr('detail.common.scope_eyebrow')) ?></p>
                <h2><?= h(tr('detail.' . $serviceName . '.scope_title')) ?></h2>
                <p><?= h(tr('detail.' . $serviceName . '.scope_intro')) ?></p>
            </div>
            <ul class="offering-list">
                <?php for ($item = 1; $item <= 5; $item++): ?>
                    <li><span>0<?= $item ?></span><?= h(tr('detail.' . $serviceName . '.item_' . $item)) ?></li>
                <?php endfor; ?>
            </ul>
        </div>
    </section>

    <section class="section">
        <div class="container detail-cta">
            <div>
                <p class="eyebrow"><?= h(tr('detail.common.contact_eyebrow')) ?></p>
                <h2><?= h(tr('detail.' . $serviceName . '.cta_title')) ?></h2>
                <p><?= h(tr('detail.' . $serviceName . '.cta_body')) ?></p>
            </div>
            <a class="button button--primary" href="<?= h(route_url('contact', $locale)) ?>#quote"><?= h(tr('detail.common.cta_button')) ?><span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
