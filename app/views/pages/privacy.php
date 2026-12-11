<main>
    <section class="page-hero page-hero--legal">
        <div class="container page-hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('privacy.eyebrow')) ?></p>
            <h1><?= h(tr('privacy.title')) ?></h1>
            <p><?= h(tr('privacy.lead')) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container policy-content">
            <p class="policy-updated"><?= h(tr('privacy.status')) ?></p>
            <p class="policy-lead"><?= h(tr('privacy.intro')) ?></p>
            <?php foreach (['controller', 'forms', 'hosting', 'cookies', 'retention', 'rights', 'future'] as $section): ?>
                <section class="policy-section">
                    <h2><?= h(tr('privacy.' . $section . '_title')) ?></h2>
                    <p><?= h(tr('privacy.' . $section . '_body')) ?></p>
                </section>
            <?php endforeach; ?>
            <div class="policy-notice">
                <h2><?= h(tr('privacy.publish_title')) ?></h2>
                <p><?= h(tr('privacy.publish_body')) ?></p>
            </div>
        </div>
    </section>
</main>
