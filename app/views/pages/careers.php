<?php
$jobOffers = require dirname(__DIR__, 2) . '/data/job-offers.php';
$applicationOptions = require dirname(__DIR__, 2) . '/config/application-options.php';
$countryLabel = static function (string $code) use ($locale): string {
    $label = Locale::getDisplayRegion('und_' . $code, $locale);
    if ($label === '' || strtoupper($label) === $code) {
        $label = Locale::getDisplayRegion('und_' . $code, 'en');
    }

    return $label !== '' ? $label : $code;
};
$languageLabel = static function (string $code) use ($locale): string {
    $label = Locale::getDisplayLanguage($code, $locale);
    if ($label === '' || strtolower($label) === strtolower($code)) {
        $label = Locale::getDisplayLanguage($code, 'en');
    }

    return $label !== '' ? $label : $code;
};
$jobText = static function (array $offer, string $field) use ($locale): string {
    if (!isset($offer[$field][$locale]) || !is_string($offer[$field][$locale]) || trim($offer[$field][$locale]) === '') {
        throw new RuntimeException('Missing localized job offer field: ' . $field . ' (' . $locale . ')');
    }

    return $offer[$field][$locale];
};
?>
<main>
    <section class="page-hero page-hero--careers">
        <div class="container page-hero-content">
            <p class="eyebrow eyebrow--light"><?= h(tr('careers.eyebrow')) ?></p>
            <h1><?= h(tr('careers.title')) ?></h1>
            <p><?= h(tr('careers.lead')) ?></p>
            <a class="button button--gold careers-hero-button" href="#open-roles"><?= h(tr('careers.open_roles_button')) ?><span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <section class="section">
        <div class="container careers-intro">
            <div>
                <p class="eyebrow"><?= h(tr('careers.opportunities_eyebrow')) ?></p>
                <h2><?= h(tr('careers.opportunities_title')) ?></h2>
            </div>
            <div>
                <p><?= h(tr('careers.opportunities_body')) ?></p>
                <p><?= h(tr('careers.roles_body')) ?></p>
            </div>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><?= h(tr('careers.sectors_eyebrow')) ?></p>
                    <h2><?= h(tr('careers.sectors_title')) ?></h2>
                </div>
                <p><?= h(tr('careers.sectors_intro')) ?></p>
            </div>
            <div class="career-sector-grid">
                <?php foreach (['hospitality', 'catering', 'warehouse'] as $index => $sector): ?>
                    <article class="career-sector-card">
                        <span class="commitment-number">0<?= $index + 1 ?></span>
                        <h3><?= h(tr('careers.sector.' . $sector . '_title')) ?></h3>
                        <p><?= h(tr('careers.sector.' . $sector . '_body')) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container region-grid">
            <article class="region-card region-card--luxembourg">
                <p class="eyebrow"><?= h(tr('careers.luxembourg_eyebrow')) ?></p>
                <h2><?= h(tr('careers.luxembourg_title')) ?></h2>
                <p><?= h(tr('careers.luxembourg_body')) ?></p>
            </article>
            <article class="region-card">
                <p class="eyebrow"><?= h(tr('careers.europe_eyebrow')) ?></p>
                <h2><?= h(tr('careers.europe_title')) ?></h2>
                <p><?= h(tr('careers.europe_body')) ?></p>
            </article>
        </div>
    </section>

    <section class="section section--soft" id="open-roles">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><?= h(tr('careers.jobs_eyebrow')) ?></p>
                    <h2><?= h(tr('careers.jobs_title')) ?></h2>
                </div>
                <p><?= h(tr('careers.jobs_intro')) ?></p>
            </div>
            <?php if ($jobOffers !== []): ?>
                <div class="job-list">
                    <?php foreach ($jobOffers as $offer): ?>
                        <article class="job-card">
                            <div class="job-card-heading">
                                <div><p class="eyebrow"><?= h($jobText($offer, 'country')) ?> · <?= h($jobText($offer, 'region')) ?></p><h3><?= h($jobText($offer, 'position')) ?></h3></div>
                                <a class="button button--primary" href="#application-form" data-job-position="<?= h($jobText($offer, 'position')) ?>"><?= h(tr('careers.application_button')) ?><span aria-hidden="true">→</span></a>
                            </div>
                            <dl class="job-details">
                                <?php foreach (['employer', 'salary', 'contract_type', 'eligibility', 'work_authorization'] as $field): ?>
                                    <div><dt><?= h(tr('careers.job.' . $field)) ?></dt><dd><?= h($jobText($offer, $field)) ?></dd></div>
                                <?php endforeach; ?>
                            </dl>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="job-profile-groups">
                <?php foreach (array_keys($applicationOptions['positions']) as $sectorIndex => $sector): ?>
                    <?php $positions = $applicationOptions['positions'][$sector]; ?>
                    <section class="job-profile-group" aria-labelledby="job-profile-sector-<?= h($sector) ?>">
                        <header class="job-profile-group-heading">
                            <span class="job-profile-group-index" aria-hidden="true"><?= h(str_pad((string) ($sectorIndex + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                            <div>
                                <p class="eyebrow"><?= h(tr('careers.job_profile.sector_label')) ?></p>
                                <h3 id="job-profile-sector-<?= h($sector) ?>"><?= h(tr('contact.category.' . $sector)) ?></h3>
                                <p class="job-profile-group-description"><?= h(tr('careers.sector.' . $sector . '_body')) ?></p>
                            </div>
                        </header>
                        <div class="job-profile-grid">
                            <?php foreach ($positions as $positionIndex => $position): ?>
                                <a class="job-profile-card"
                                   href="#application-form"
                                   data-job-open
                                   data-job-position="<?= h($position) ?>"
                                   data-job-sector-title="<?= h(tr('contact.category.' . $sector)) ?>"
                                   data-job-sector-description="<?= h(tr('careers.sector.' . $sector . '_body')) ?>"
                                   aria-haspopup="dialog"
                                   aria-label="<?= h(tr('careers.job_profile.details') . ': ' . tr('careers.application.position.' . $position)) ?>">
                                    <span class="job-profile-card-index" aria-hidden="true"><?= h(str_pad((string) ($positionIndex + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                                    <span class="job-profile-card-title"><?= h(tr('careers.application.position.' . $position)) ?></span>
                                    <span class="job-profile-card-arrow" aria-hidden="true">↗</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
            <?php if ($jobOffers === []): ?>
                <aside class="jobs-availability-note">
                    <h3><?= h(tr('careers.no_jobs_title')) ?></h3>
                    <p><?= h(tr('careers.no_jobs_body')) ?></p>
                </aside>
            <?php endif; ?>
        </div>
    </section>

    <dialog class="job-offer-dialog" id="job-offer-modal" aria-labelledby="job-offer-modal-title">
        <div class="job-offer-dialog-content">
            <div class="job-offer-dialog-header">
                <p class="eyebrow" data-job-modal-eyebrow><?= h(tr('careers.job_profile.eyebrow')) ?></p>
                <button class="job-offer-dialog-close" type="button" data-job-modal-close aria-label="<?= h(tr('careers.job_profile.close')) ?>">×</button>
            </div>
            <h2 id="job-offer-modal-title" data-job-modal-title></h2>
            <p class="job-offer-dialog-sector" data-job-modal-sector></p>
            <section class="job-offer-dialog-section">
                <h3><?= h(tr('careers.job_profile.responsibilities')) ?></h3>
                <p data-job-modal-description></p>
            </section>
            <section class="job-offer-dialog-note">
                <h3><?= h(tr('careers.job_profile.conditions')) ?></h3>
                <p><?= h(tr('careers.job_profile.conditions_body')) ?></p>
            </section>
            <a class="button button--primary" href="#application-form" data-job-apply data-job-position="">
                <?= h(tr('careers.job_profile.apply')) ?><span aria-hidden="true">→</span>
            </a>
        </div>
    </dialog>

    <section class="section section--soft" id="application-form">
        <div class="container contact-forms-grid application-form-grid">
            <section class="contact-form-panel">
                <div class="form-panel-heading">
                    <p class="eyebrow"><?= h(tr('careers.application_eyebrow')) ?></p>
                    <h2><?= h(tr('careers.application_title')) ?></h2>
                    <p><?= h(tr('careers.application_description')) ?></p>
                </div>
                <form class="contact-form" id="application-form-fields" method="post" action="<?= h(route_url('careers', $locale)) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="form_type" value="application">
                    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                    <div hidden aria-hidden="true">
                        <label for="application-website">Website</label>
                        <input id="application-website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="application-full-name"><?= h(tr('contact.field.full_name')) ?> <span aria-hidden="true">*</span></label>
                            <input id="application-full-name" name="full_name" type="text" autocomplete="name" maxlength="120" required>
                        </div>
                        <div class="form-field">
                            <label for="application-email"><?= h(tr('contact.field.email')) ?> <span aria-hidden="true">*</span></label>
                            <input id="application-email" name="email" type="email" autocomplete="email" maxlength="254" required>
                        </div>
                        <div class="form-field">
                            <label for="application-phone"><?= h(tr('careers.application.phone')) ?> <span aria-hidden="true">*</span></label>
                            <input id="application-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" pattern="[+]?[0-9\s().-]{7,25}" title="<?= h(tr('careers.application.phone_help')) ?>" required>
                            <small><?= h(tr('careers.application.phone_help')) ?></small>
                        </div>
                        <div class="form-field">
                            <label for="application-nationality"><?= h(tr('careers.application.nationality')) ?> <span aria-hidden="true">*</span></label>
                            <select id="application-nationality" name="nationality" required>
                                <option value=""><?= h(tr('careers.application.select_country')) ?></option>
                                <?php foreach ($applicationOptions['countries'] as $countryCode): ?>
                                    <option value="<?= h($countryCode) ?>"><?= h($countryLabel($countryCode)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="application-residence-country"><?= h(tr('careers.application.residence_country')) ?> <span aria-hidden="true">*</span></label>
                            <select id="application-residence-country" name="residence_country" required>
                                <option value=""><?= h(tr('careers.application.select_country')) ?></option>
                                <?php foreach ($applicationOptions['countries'] as $countryCode): ?>
                                    <option value="<?= h($countryCode) ?>"><?= h($countryLabel($countryCode)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="application-address"><?= h(tr('careers.application.address')) ?> <span class="field-optional"><?= h(tr('careers.application.optional')) ?></span></label>
                            <input id="application-address" name="address" type="text" autocomplete="street-address" maxlength="250">
                        </div>
                        <div class="form-field form-field--full">
                            <label for="application-position"><?= h(tr('careers.application.desired_position')) ?> <span aria-hidden="true">*</span></label>
                            <select id="application-position" name="desired_position" required>
                                <option value=""><?= h(tr('careers.application.select_position')) ?></option>
                                <?php foreach ($applicationOptions['positions'] as $sector => $positions): ?>
                                    <optgroup label="<?= h(tr('contact.category.' . $sector)) ?>">
                                        <?php foreach ($positions as $position): ?>
                                            <option value="<?= h($position) ?>"><?= h(tr('careers.application.position.' . $position)) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="application-highest-diploma"><?= h(tr('careers.application.highest_diploma')) ?> <span class="field-optional"><?= h(tr('careers.application.optional')) ?></span></label>
                            <input id="application-highest-diploma" name="highest_diploma" type="text" maxlength="160">
                        </div>
                        <div class="form-field">
                            <label for="application-experience"><?= h(tr('careers.application.experience_years')) ?> <span aria-hidden="true">*</span></label>
                            <input id="application-experience" name="experience_years" type="number" min="0" max="60" step="1" required>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="application-languages"><?= h(tr('careers.application.languages')) ?> <span class="field-optional"><?= h(tr('careers.application.optional')) ?></span></label>
                            <select id="application-languages" name="languages">
                                <option value=""><?= h(tr('careers.application.select_language')) ?></option>
                                <?php foreach ($applicationOptions['languages'] as $languageCode): ?>
                                    <option value="<?= h($languageCode) ?>"><?= h($languageLabel($languageCode)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small><?= h(tr('careers.application.languages_help')) ?></small>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="application-cv"><?= h(tr('careers.application.cv')) ?> <span aria-hidden="true">*</span></label>
                            <input id="application-cv" name="cv" type="file" accept=".pdf,application/pdf" required>
                            <small><?= h(tr('careers.application.file_help')) ?></small>
                        </div>
                    </div>
                    <p class="application-document-notice"><?= h(tr('careers.application.documents_notice')) ?></p>
                    <div class="application-consents">
                        <label>
                            <input type="checkbox" name="data_consent" value="yes" required>
                            <span><?= h(tr('careers.application.data_consent')) ?></span>
                        </label>
                        <label>
                            <input type="checkbox" name="privacy_acceptance" value="yes" required>
                            <span><?= h(tr('careers.application.privacy_acceptance')) ?> <a href="<?= h(route_url('privacy', $locale)) ?>" target="_blank" rel="noopener noreferrer"><?= h(tr('contact.privacy_link')) ?></a></span>
                        </label>
                    </div>
                    <button class="button button--primary" type="submit"><?= h(tr('careers.application_submit')) ?><span aria-hidden="true">→</span></button>
                    <p class="form-required-note"><?= h(tr('careers.application_required_note')) ?> <a href="<?= h(route_url('privacy', $locale)) ?>"><?= h(tr('contact.privacy_link')) ?></a></p>
                    <?php if ($formSubmissionStatus !== null && $formSubmissionStatus['type'] === 'application'): ?>
                        <p class="form-status is-visible" role="status">
                            <?= h(tr($formSubmissionStatus['success'] ? 'careers.application_success' : 'careers.application_error')) ?>
                            <?php if ($formSubmissionStatus['success'] && !empty($formSubmissionStatus['reference'])): ?>
                                <br><strong><?= h(tr('careers.application.reference')) ?> : <?= h($formSubmissionStatus['reference']) ?></strong>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </form>
            </section>
        </div>
    </section>

    <section class="section">
        <div class="container process-layout">
            <div>
                <p class="eyebrow"><?= h(tr('careers.process_eyebrow')) ?></p>
                <h2><?= h(tr('careers.process_title')) ?></h2>
                <p class="process-note"><?= h(tr('careers.process_note')) ?></p>
            </div>
            <ol class="process-list">
                <?php for ($step = 1; $step <= 4; $step++): ?>
                    <li>
                        <span>0<?= $step ?></span>
                        <div>
                            <h3><?= h(tr('careers.process.step_' . $step . '_title')) ?></h3>
                            <p><?= h(tr('careers.process.step_' . $step . '_body')) ?></p>
                        </div>
                    </li>
                <?php endfor; ?>
            </ol>
        </div>
    </section>

    <section class="candidate-notice">
        <div class="container candidate-notice-inner">
            <div>
                <p class="eyebrow eyebrow--light"><?= h(tr('careers.international_eyebrow')) ?></p>
                <h2><?= h(tr('careers.international_title')) ?></h2>
                <p><?= h(tr('careers.international_body')) ?></p>
            </div>
            <a class="button button--gold" href="<?= h(route_url('contact', $locale)) ?>?sector=recruitment#inquiry"><?= h(tr('careers.contact_team')) ?><span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
