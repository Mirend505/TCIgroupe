<?php
declare(strict_types=1);

function redirect_form_submission(string $page, string $locale, string $type, bool $success, ?string $reference = null): void
{
    $_SESSION['form_submission_status'] = [
        'page' => $page,
        'type' => $type,
        'success' => $success,
        'reference' => $success ? $reference : null,
    ];
    session_write_close();

    $anchor = $type === 'application'
        ? '#application-form'
        : ($type === 'quote' ? '#quote' : '#inquiry');
    header('Location: ' . route_url($page, $locale) . $anchor, true, 303);
    exit;
}

function read_submission_field(string $key, int $maxLength, bool $required = true, bool $allowLineBreaks = false): ?string
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return $required ? null : '';
    }

    $value = trim($_POST[$key]);
    $controlCharacters = $allowLineBreaks
        ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/'
        : '/[\x00-\x1F\x7F]/';
    if (($required && $value === '')
        || strlen($value) > $maxLength
        || preg_match($controlCharacters, $value) === 1) {
        return null;
    }

    return $value;
}

function read_pdf_upload(string $key, bool $required): ?array
{
    if (!isset($_FILES[$key]) || !is_array($_FILES[$key])) {
        return $required ? null : [];
    }

    $upload = $_FILES[$key];
    if (!isset($upload['error'], $upload['size'], $upload['tmp_name'], $upload['name'])
        || !is_int($upload['error'])
        || !is_int($upload['size'])
        || !is_string($upload['tmp_name'])
        || !is_string($upload['name'])) {
        return null;
    }

    if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
        return $required ? null : [];
    }

    if ($upload['error'] !== UPLOAD_ERR_OK
        || $upload['size'] < 1
        || $upload['size'] > 5 * 1024 * 1024
        || strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION)) !== 'pdf'
        || !is_uploaded_file($upload['tmp_name'])) {
        return null;
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
    if ($mimeType !== 'application/pdf') {
        return null;
    }

    $attachmentNames = ['cv' => 'CV.pdf'];
    if (!isset($attachmentNames[$key])) {
        throw new RuntimeException('Unsupported application document field.');
    }

    return [
        'path' => $upload['tmp_name'],
        'name' => $attachmentNames[$key],
    ];
}

function is_valid_phone_number(string $value): bool
{
    if (preg_match('/^\+?[0-9\s().-]{7,25}$/D', $value) !== 1) {
        return false;
    }

    $digits = preg_replace('/\D/', '', $value);
    return is_string($digits) && strlen($digits) >= 7 && strlen($digits) <= 15;
}

function handle_form_submission(string $page, string $locale): void
{
    $formType = isset($_POST['form_type']) && is_string($_POST['form_type']) ? $_POST['form_type'] : '';
    $formKind = isset($_POST['form_kind']) && is_string($_POST['form_kind']) ? $_POST['form_kind'] : '';
    $type = $formType === 'application' ? 'application' : $formKind;
    if (($page === 'contact' && !in_array($type, ['inquiry', 'quote'], true))
        || ($page === 'careers' && $type !== 'application')) {
        http_response_code(400);
        exit;
    }

    if (!isset($_POST['csrf_token'], $_SESSION['form_csrf_token'])
        || !is_string($_POST['csrf_token'])
        || !hash_equals($_SESSION['form_csrf_token'], $_POST['csrf_token'])
        || !empty($_POST['website'])) {
        redirect_form_submission($page, $locale, $type, false);
    }

    try {
        require_once __DIR__ . '/mail.php';

        if ($type === 'application') {
            $applicationOptions = require __DIR__ . '/config/application-options.php';
            $fullName = read_submission_field('full_name', 120);
            $email = read_submission_field('email', 254);
            $phone = read_submission_field('phone', 40);
            $nationality = read_submission_field('nationality', 2);
            $residenceCountry = read_submission_field('residence_country', 2);
            $address = read_submission_field('address', 250, false);
            $desiredPosition = read_submission_field('desired_position', 120);
            $highestDiploma = read_submission_field('highest_diploma', 160, false);
            $experienceYears = read_submission_field('experience_years', 2);
            $languages = read_submission_field('languages', 10, false);
            $dataConsent = read_submission_field('data_consent', 3);
            $privacyAcceptance = read_submission_field('privacy_acceptance', 3);
            $cv = read_pdf_upload('cv', true);
            $industry = null;
            if ($desiredPosition !== null) {
                foreach ($applicationOptions['positions'] as $sector => $positions) {
                    if (in_array($desiredPosition, $positions, true)) {
                        $industry = $sector;
                        break;
                    }
                }
            }

            if ($fullName === null
                || $email === null
                || filter_var($email, FILTER_VALIDATE_EMAIL) === false
                || $phone === null
                || !is_valid_phone_number($phone)
                || $nationality === null
                || !in_array($nationality, $applicationOptions['countries'], true)
                || $residenceCountry === null
                || !in_array($residenceCountry, $applicationOptions['countries'], true)
                || $address === null
                || $desiredPosition === null
                || $industry === null
                || $highestDiploma === null
                || $experienceYears === null
                || preg_match('/^\d{1,2}$/D', $experienceYears) !== 1
                || (int) $experienceYears > 60
                || $languages === null
                || ($languages !== '' && !in_array($languages, $applicationOptions['languages'], true))
                || $dataConsent !== 'yes'
                || $privacyAcceptance !== 'yes'
                || $cv === null) {
                redirect_form_submission($page, $locale, $type, false);
            }

            $reference = 'TCI-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $positionLabel = tr('careers.application.position.' . $desiredPosition);
            $countryName = static function (string $code) use ($locale): string {
                $label = Locale::getDisplayRegion('und_' . $code, $locale);
                if ($label === '' || strtoupper($label) === $code) {
                    $label = Locale::getDisplayRegion('und_' . $code, 'en');
                }

                return $label !== '' ? $label : $code;
            };
            $lines = [
                tr('careers.application_title'),
                tr('careers.application.reference') . ': ' . $reference,
                tr('contact.field.full_name') . ': ' . $fullName,
                tr('contact.field.email') . ': ' . $email,
                tr('careers.application.phone') . ': ' . $phone,
                tr('careers.application.nationality') . ': ' . $countryName($nationality),
                tr('careers.application.residence_country') . ': ' . $countryName($residenceCountry),
                tr('careers.application.address') . ': ' . ($address !== '' ? $address : '—'),
                tr('careers.application.desired_position') . ': ' . $positionLabel,
                tr('careers.application.industry') . ': ' . tr('contact.category.' . $industry),
                tr('careers.application.highest_diploma') . ': ' . ($highestDiploma !== '' ? $highestDiploma : '—'),
                tr('careers.application.experience_years') . ': ' . $experienceYears,
                tr('careers.application.languages') . ': ' . ($languages !== '' ? Locale::getDisplayLanguage($languages, $locale) : '—'),
                tr('careers.application.data_consent') . ': ' . tr('careers.application.accepted'),
                tr('careers.application.privacy_acceptance') . ': ' . tr('careers.application.accepted'),
            ];
            send_tci_email(
                tr('email.application_subject') . ' [' . $reference . '] : ' . $positionLabel,
                implode("\n", $lines),
                $email,
                [$cv]
            );
            send_tci_email(
                tr('email.application_confirmation_subject'),
                implode("\n", [
                    tr('email.application_confirmation_body'),
                    tr('careers.application.reference') . ': ' . $reference,
                    tr('careers.application.desired_position') . ': ' . $positionLabel,
                ]),
                null,
                [],
                $email
            );
            redirect_form_submission($page, $locale, $type, true, $reference);
        } else {
            $fullName = read_submission_field('full_name', 120);
            $email = read_submission_field('email', 254);
            $phone = read_submission_field('phone', 40, false);
            $subject = read_submission_field('subject', 150);
            $sector = read_submission_field('sector', 30);
            $message = read_submission_field('message', 10000, true, true);
            $sectors = ['hospitality', 'catering', 'warehouse', 'recruitment', 'partnership', 'other'];

            if ($fullName === null
                || $email === null
                || filter_var($email, FILTER_VALIDATE_EMAIL) === false
                || $phone === null
                || $subject === null
                || $sector === null
                || !in_array($sector, $sectors, true)
                || $message === null) {
                redirect_form_submission($page, $locale, $type, false);
            }

            $lines = [
                tr('contact.form.' . $type . '.title'),
                tr('contact.field.full_name') . ': ' . $fullName,
                tr('contact.field.email') . ': ' . $email,
                tr('contact.field.phone') . ': ' . ($phone !== '' ? $phone : '—'),
                tr('contact.field.subject') . ': ' . $subject,
                tr('contact.field.sector') . ': ' . tr('contact.category.' . $sector),
                tr('contact.field.message') . ':',
                $message,
            ];
            send_tci_email(
                tr($type === 'quote' ? 'email.quote_subject' : 'email.contact_subject'),
                implode("\n", $lines),
                $email
            );
        }

        redirect_form_submission($page, $locale, $type, true);
    } catch (\PHPMailer\PHPMailer\Exception $error) {
        error_log('TCI SMTP delivery failed: ' . $error->getMessage());
        redirect_form_submission($page, $locale, $type, false);
    } catch (RuntimeException $error) {
        error_log('TCI form email could not be sent: ' . $error->getMessage());
        redirect_form_submission($page, $locale, $type, false);
    }
}
