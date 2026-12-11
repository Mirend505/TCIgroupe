<main>
    <section class="page-hero page-hero--legal">
        <div class="container page-hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('legal.eyebrow')) ?></p>
            <h1><?= h(tr('legal.title')) ?></h1>
            <p><?= h(tr('legal.lead')) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container policy-content">
            <p class="policy-updated"><?= h(tr('legal.status')) ?></p>
            <p class="policy-lead"><?= h(tr('legal.intro')) ?></p>
            <?php foreach (['publisher', 'registered_office', 'registration', 'publication_director', 'contact', 'hosting', 'intellectual_property'] as $section): ?>
                <section class="policy-section">
                    <h2><?= h(tr('legal.' . $section . '_title')) ?></h2>
                    <p><?= h(tr('legal.' . $section . '_body')) ?></p>
                </section>
            <?php endforeach; ?>
            <div class="policy-notice">
                <h2><?= h(tr('legal.publish_title')) ?></h2>
                <p><?= h(tr('legal.publish_body')) ?></p>
            </div>
        </div>
    </section>
</main>
