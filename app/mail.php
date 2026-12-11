<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function send_tci_email(string $subject, string $body, ?string $replyTo, array $attachments = [], ?string $recipient = null): void
{
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('Composer dependencies are not installed.');
    }

    require_once $autoload;
    $config = require __DIR__ . '/config/mail.php';

    if ($config['host'] === ''
        || $config['username'] === ''
        || $config['password'] === ''
        || filter_var($config['from_address'], FILTER_VALIDATE_EMAIL) === false
        || filter_var($config['to_address'], FILTER_VALIDATE_EMAIL) === false
        || ($recipient !== null && filter_var($recipient, FILTER_VALIDATE_EMAIL) === false)
        || !in_array($config['port'], [465, 587], true)
        || !in_array($config['encryption'], ['ssl', 'tls'], true)
        || ($config['port'] === 465 && $config['encryption'] !== 'ssl')
        || ($config['port'] === 587 && $config['encryption'] !== 'tls')) {
        throw new RuntimeException('SMTP configuration is incomplete or invalid.');
    }

    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $config['host'];
    $mailer->SMTPAuth = true;
    $mailer->Username = $config['username'];
    $mailer->Password = $config['password'];
    $mailer->SMTPSecure = $config['encryption'] === 'ssl'
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mailer->Port = $config['port'];
    $mailer->Timeout = 20;
    $mailer->CharSet = PHPMailer::CHARSET_UTF8;
    $mailer->setFrom($config['from_address'], 'TCI GROUP Website');
    $mailer->addAddress($recipient ?? $config['to_address']);
    if ($replyTo !== null) {
        $mailer->addReplyTo($replyTo);
    }
    $mailer->Subject = $subject;
    $mailer->Body = $body;
    $mailer->isHTML(false);

    foreach ($attachments as $attachment) {
        $mailer->addAttachment($attachment['path'], $attachment['name']);
    }

    $mailer->send();
}
