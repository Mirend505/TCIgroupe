<main>
    <section class="page-hero page-hero--about">
        <div class="container page-hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('about.eyebrow')) ?></p>
            <h1><?= h(tr('about.title')) ?></h1>
            <p><?= h(tr('about.lead')) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container about-intro">
            <div class="about-image">
                <img src="/assets/images/teamwork.webp" alt="<?= h(tr('about.image_alt')) ?>" loading="lazy" width="1200" height="800">
                <span><?= h(tr('about.image_caption')) ?></span>
            </div>
            <div class="about-copy">
                <p class="eyebrow"><?= h(tr('about.identity_eyebrow')) ?></p>
                <h2><?= h(tr('about.identity_title')) ?></h2>
                <p><?= h(tr('about.identity_body_one')) ?></p>
                <p><?= h(tr('about.identity_body_two')) ?></p>
            </div>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container mission-grid">
            <article class="mission-card">
                <span class="mission-marker" aria-hidden="true">01</span>
                <p class="eyebrow"><?= h(tr('about.mission_eyebrow')) ?></p>
                <h2><?= h(tr('about.mission_title')) ?></h2>
                <p><?= h(tr('about.mission_body')) ?></p>
            </article>
            <article class="mission-card">
                <span class="mission-marker" aria-hidden="true">02</span>
                <p class="eyebrow"><?= h(tr('about.vision_eyebrow')) ?></p>
                <h2><?= h(tr('about.vision_title')) ?></h2>
                <p><?= h(tr('about.vision_body')) ?></p>
            </article>
        </div>
    </section>

    <section class="section" id="values">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><?= h(tr('about.values_eyebrow')) ?></p>
                    <h2><?= h(tr('about.values_title')) ?></h2>
                </div>
                <p><?= h(tr('about.values_intro')) ?></p>
            </div>
            <div class="values-grid">
                <?php foreach (['excellence', 'respect', 'integrity', 'teamwork'] as $index => $value): ?>
                    <article class="value-card">
                        <span class="commitment-number">0<?= $index + 1 ?></span>
                        <h3><?= h(tr('about.value.' . $value . '_title')) ?></h3>
                        <p><?= h(tr('about.value.' . $value . '_body')) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container commitment-layout">
            <div>
                <p class="eyebrow"><?= h(tr('about.commitments_eyebrow')) ?></p>
                <h2><?= h(tr('about.commitments_title')) ?></h2>
                <p class="commitment-lead"><?= h(tr('about.commitments_intro')) ?></p>
            </div>
            <ul class="check-list">
                <?php foreach (['quality', 'communication', 'adaptation', 'responsibility'] as $commitment): ?>
                    <li><span aria-hidden="true">+</span><div><h3><?= h(tr('about.professional.' . $commitment . '_title')) ?></h3><p><?= h(tr('about.professional.' . $commitment . '_body')) ?></p></div></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="section">
        <div class="container presence-panel">
            <div class="presence-marker" aria-hidden="true">TCI<br>EUROPE</div>
            <div>
                <p class="eyebrow"><?= h(tr('about.presence_eyebrow')) ?></p>
                <h2><?= h(tr('about.presence_title')) ?></h2>
                <p><?= h(tr('about.presence_body')) ?></p>
            </div>
            <a class="button button--primary" href="<?= h(route_url('contact', $locale)) ?>"><?= h(tr('about.contact_us')) ?><span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
