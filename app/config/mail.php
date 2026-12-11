<?php
declare(strict_types=1);

$envFile = dirname(__DIR__, 2) . '/.env';
if (is_file($envFile)) {
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES);
    if ($envLines === false) {
        throw new RuntimeException('Unable to read the project .env file.');
    }

    foreach ($envLines as $lineNumber => $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            throw new RuntimeException('Invalid .env entry on line ' . ($lineNumber + 1) . '.');
        }

        $name = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $name) !== 1) {
            throw new RuntimeException('Invalid .env variable name on line ' . ($lineNumber + 1) . '.');
        }

        if (strlen($value) >= 2
            && (($value[0] === '"' && substr($value, -1) === '"')
                || ($value[0] === "'" && substr($value, -1) === "'"))) {
            $value = substr($value, 1, -1);
        }

        $currentValue = getenv($name);
        if ($currentValue === false || $currentValue === '') {
            putenv($name . '=' . $value);
        }
    }
}

$smtpPortValue = getenv('TCI_SMTP_PORT');
$smtpPort = $smtpPortValue === false ? 465 : filter_var($smtpPortValue, FILTER_VALIDATE_INT);
$smtpPort = $smtpPort === false ? 0 : $smtpPort;
$smtpHostValue = getenv('TCI_SMTP_HOST');
$smtpEncryptionValue = getenv('TCI_SMTP_ENCRYPTION');
$smtpUsernameValue = getenv('TCI_SMTP_USERNAME');
$smtpUsername = trim((string) ($smtpUsernameValue === false ? '' : $smtpUsernameValue));
$smtpPasswordValue = getenv('TCI_SMTP_PASSWORD');
$smtpFromValue = getenv('TCI_SMTP_FROM');

return [
    'host' => trim((string) ($smtpHostValue === false || $smtpHostValue === '' ? 'mail98.lwspanel.com' : $smtpHostValue)),
    'port' => $smtpPort,
    'encryption' => strtolower(trim((string) ($smtpEncryptionValue === false || $smtpEncryptionValue === '' ? ($smtpPort === 465 ? 'ssl' : 'tls') : $smtpEncryptionValue))),
    'username' => $smtpUsername,
    'password' => (string) ($smtpPasswordValue === false ? '' : $smtpPasswordValue),
    'from_address' => trim((string) ($smtpFromValue === false || $smtpFromValue === '' ? $smtpUsername : $smtpFromValue)),
    'to_address' => 'contact@tci-group.lu',
];
