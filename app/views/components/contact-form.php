<?php
$formId = $formKind . '-form';
$fields = ['full_name', 'email', 'phone', 'subject'];
?>
<form
    class="contact-form"
    id="<?= h($formId) ?>"
    aria-describedby="<?= h($formId) ?>-notice"
    method="post"
    action="<?= h(route_url('contact', $locale)) ?>"
>
    <input type="hidden" name="form_type" value="contact">
    <input type="hidden" name="form_kind" value="<?= h($formKind) ?>">
    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
    <div hidden aria-hidden="true">
        <label for="<?= h($formId) ?>-website">Website</label>
        <input id="<?= h($formId) ?>-website" type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="form-grid">
        <?php foreach ($fields as $field): ?>
            <?php $required = $field !== 'phone'; ?>
            <div class="form-field <?= $field === 'subject' ? 'form-field--full' : '' ?>">
                <label for="<?= h($formId . '-' . $field) ?>"><?= h(tr('contact.field.' . $field)) ?><?= $required ? ' <span aria-hidden="true">*</span>' : '' ?></label>
                <input
                    id="<?= h($formId . '-' . $field) ?>"
                    name="<?= h($field) ?>"
                    type="<?= $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') ?>"
                    autocomplete="<?= $field === 'full_name' ? 'name' : ($field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'off')) ?>"
                    maxlength="<?= $field === 'full_name' ? '120' : ($field === 'email' ? '254' : ($field === 'phone' ? '40' : '150')) ?>"
                    <?= $required ? 'required' : '' ?>
                >
            </div>
        <?php endforeach; ?>
        <div class="form-field form-field--full">
            <label for="<?= h($formId) ?>-sector"><?= h(tr('contact.field.sector')) ?> <span aria-hidden="true">*</span></label>
            <select id="<?= h($formId) ?>-sector" name="sector" required>
                <option value=""><?= h(tr('contact.select_sector')) ?></option>
                <?php foreach (['hospitality', 'catering', 'warehouse', 'recruitment', 'partnership', 'other'] as $category): ?>
                    <option value="<?= h($category) ?>"><?= h(tr('contact.category.' . $category)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field form-field--full">
            <label for="<?= h($formId) ?>-message"><?= h(tr('contact.field.message')) ?> <span aria-hidden="true">*</span></label>
            <textarea id="<?= h($formId) ?>-message" name="message" rows="5" maxlength="10000" required></textarea>
        </div>
    </div>
    <p class="form-required-note"><?= h(tr('contact.required_note')) ?></p>
    <button class="button button--primary" type="submit"><?= h(tr('contact.form.' . $formKind . '.button')) ?><span aria-hidden="true">→</span></button>
    <?php if ($formSubmissionStatus !== null && $formSubmissionStatus['type'] === $formKind): ?>
        <p class="form-status is-visible" role="status"><?= h(tr($formSubmissionStatus['success'] ? 'contact.submit_success' : 'contact.submit_error')) ?></p>
    <?php endif; ?>
    <p class="form-status" id="<?= h($formId) ?>-notice" role="status" aria-live="polite"></p>
</form>
