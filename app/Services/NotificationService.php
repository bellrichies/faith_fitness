<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Support\Config;
use FaithFitness\Support\Logger;
use FaithFitness\Support\View;

/**
 * Sends emails. Called ONLY by the queue worker — never by controllers.
 */
final class NotificationService
{
    public function __construct(
        private readonly MailService $mail,
        private readonly View        $view,
        private readonly Config      $config,
        private readonly Logger      $logger,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function sendRegistrationConfirmation(array $payload): void
    {
        $html = $this->view->render('emails/registration-confirmation', $payload, null);
        $this->mail->send(
            ['email' => $payload['email'], 'name' => $payload['full_name'] ?? ''],
            'Your Registration is Confirmed — Faith & Fitness Rally Lagos',
            $html
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function sendAdminRegistrationAlert(array $payload): void
    {
        $adminEmail = (string) $this->config->get('app.contact.admin_notification_email');

        if ($adminEmail === '') {
            $this->logger->info('Admin notification email not configured. Skipping alert.');

            return;
        }

        $html = $this->view->render('emails/admin-new-registration', $payload, null);
        $this->mail->send(
            ['email' => $adminEmail, 'name' => 'Faith & Fitness Admin'],
            'New Registration: ' . ($payload['full_name'] ?? 'N/A'),
            $html
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function sendPaymentFailureAlert(array $payload): void
    {
        $adminEmail = (string) $this->config->get('app.contact.admin_notification_email');

        if ($adminEmail === '') {
            return;
        }

        $html = $this->view->render('emails/payment-failure-alert', $payload, null);
        $this->mail->send(
            ['email' => $adminEmail, 'name' => 'Faith & Fitness Admin'],
            'Payment Failed — ' . ($payload['registration_code'] ?? 'Unknown'),
            $html
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function sendSponsorEnquiryNotification(array $payload): void
    {
        $adminEmail = (string) $this->config->get('app.contact.admin_notification_email');

        if ($adminEmail === '') {
            return;
        }

        $html = $this->view->render('emails/sponsor-enquiry', $payload, null);
        $this->mail->send(
            ['email' => $adminEmail, 'name' => 'Faith & Fitness Admin'],
            'New Sponsorship Enquiry — ' . ($payload['organization_name'] ?? 'N/A'),
            $html
        );
    }
}
