<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Support\Config;
use FaithFitness\Support\Logger;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

final class MailService
{
    public function __construct(
        private readonly Config $config,
        private readonly Logger $logger,
    ) {
    }

    /**
     * @param array<string, string> $to  Keys: email, name
     * @throws \RuntimeException on delivery failure
     */
    public function send(array $to, string $subject, string $htmlBody, string $textBody = ''): void
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = (string) $this->config->get('mail.host', 'localhost');
            $mail->SMTPAuth   = ! empty($this->config->get('mail.username'));
            $mail->Username   = (string) $this->config->get('mail.username', '');
            $mail->Password   = (string) $this->config->get('mail.password', '');
            $mail->SMTPSecure = $this->config->get('mail.encryption', 'tls') === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int) $this->config->get('mail.port', 587);
            $mail->Timeout    = 30;

            $mail->setFrom(
                (string) $this->config->get('mail.from.address', 'no-reply@example.com'),
                (string) $this->config->get('mail.from.name', 'Faith & Fitness Rally Lagos')
            );

            $mail->addAddress($to['email'], $to['name'] ?? '');
            $mail->isHTML(true);
            $mail->Subject  = $subject;
            $mail->Body     = $htmlBody;
            $mail->AltBody  = $textBody ?: strip_tags($htmlBody);
            $mail->CharSet  = PHPMailer::CHARSET_UTF8;

            $mail->send();

            $this->logger->info('Email sent.', ['to' => $to['email'], 'subject' => $subject]);
        } catch (Exception $e) {
            $this->logger->error('Email delivery failed.', ['to' => $to['email'], 'error' => $mail->ErrorInfo]);
            throw new \RuntimeException('Email delivery failed: ' . $mail->ErrorInfo);
        }
    }
}
