<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand brand--footer" href="<?= h(route_url('home', $locale)) ?>" aria-label="TCI GROUP — <?= h(tr('nav.home')) ?>">
                <img class="brand-logo" src="/assets/images/tci-group-logo.jpeg" width="565" height="146" alt="" loading="lazy">
            </a>
            <p><?= h(tr('footer.intro')) ?></p>
        </div>
        <div class="footer-links">
            <h2><?= h(tr('footer.navigation')) ?></h2>
            <a href="<?= h(route_url('about', $locale)) ?>"><?= h(tr('nav.about')) ?></a>
            <a href="<?= h(route_url('services', $locale)) ?>"><?= h(tr('nav.services')) ?></a>
            <a href="<?= h(route_url('careers', $locale)) ?>"><?= h(tr('nav.careers')) ?></a>
            <a href="<?= h(route_url('contact', $locale)) ?>"><?= h(tr('nav.contact')) ?></a>
        </div>
        <div class="footer-contact">
            <h2><?= h(tr('footer.contact')) ?></h2>
            <a class="footer-contact-item" href="https://www.google.com/maps/search/?api=1&amp;query=12+Av.+Pasteur%2C+2310+Limpertsberg+Luxembourg">12 Av. Pasteur<br>2310 Limpertsberg Luxembourg</a>
            <a class="footer-contact-item" href="mailto:contact@tci-group.lu">contact@tci-group.lu</a>
            <a class="footer-contact-item" href="tel:+35226123456">+352 26 12 34 56</a>
            <a class="footer-cta" href="<?= h(route_url('contact', $locale)) ?>"><?= h(tr('nav.quote')) ?> <span aria-hidden="true">→</span></a>
        </div>
        <div class="footer-links">
            <h2><?= h(tr('footer.legal')) ?></h2>
            <a href="<?= h(route_url('privacy', $locale)) ?>"><?= h(tr('footer.privacy')) ?></a>
            <a href="<?= h(route_url('legal', $locale)) ?>"><?= h(tr('footer.legal_notice')) ?></a>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>© <?= date('Y') ?> TCI GROUP. <?= h(tr('footer.rights')) ?></span>
            <span class="footer-slogan">Excellence in Service, Everywhere.</span>
        </div>
    </div>
</footer>
