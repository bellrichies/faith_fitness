<?php

declare(strict_types=1);

namespace FaithFitness\Controllers\Admin;

use FaithFitness\Repositories\EmailJobRepository;
use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\SponsorEnquiryRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Services\AnalyticsService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

final class DashboardController
{
    public function __construct(
        private readonly View                     $view,
        private readonly Config                   $config,
        private readonly Session                  $session,
        private readonly Database                 $db,
        private readonly RegistrationRepository   $registrationRepo,
        private readonly PaymentRepository        $paymentRepo,
        private readonly SponsorEnquiryRepository $sponsorRepo,
        private readonly EmailJobRepository       $emailJobRepo,
        private readonly EventSettingsRepository  $settingsRepo,
        private readonly TicketPackageRepository  $ticketRepo,
        private readonly AnalyticsService         $analyticsService,
    ) {
    }

    /** GET /admin/dashboard */
    public function index(Request $request): Response
    {
        $settings = $this->settingsRepo->first() ?? [];

        // Core metrics
        $totalRegs   = $this->db->selectOne('SELECT COUNT(*) AS cnt FROM registrations')['cnt'] ?? 0;
        $paidRegs    = $this->db->selectOne("SELECT COUNT(*) AS cnt FROM registrations WHERE status = 'paid' OR status = 'checked_in'")['cnt'] ?? 0;
        $pendingRegs = $this->db->selectOne("SELECT COUNT(*) AS cnt FROM registrations WHERE status IN ('pending_payment','payment_processing')")['cnt'] ?? 0;
        $failedPay   = $this->db->selectOne("SELECT COUNT(*) AS cnt FROM payments WHERE status = 'failed'")['cnt'] ?? 0;
        $totalRev    = $this->db->selectOne("SELECT COALESCE(SUM(amount),0) AS total FROM payments WHERE status = 'success'")['total'] ?? 0;

        $regByPackage = $this->db->select(
            "SELECT tp.name AS package_name, COUNT(r.id) AS cnt
             FROM registrations r
             JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE r.status IN ('paid','checked_in')
             GROUP BY r.ticket_package_id"
        );

        $checkinCount  = $this->db->selectOne("SELECT COUNT(*) AS cnt FROM registrations WHERE status = 'checked_in'")['cnt'] ?? 0;
        $sponsorCount  = $this->sponsorRepo->countNew();
        $failedEmails  = $this->emailJobRepo->countFailed();

        // Analytics
        $conversionRate    = $this->analyticsService->getConversionRate();
        $abandoned         = $this->analyticsService->getAbandonedRegistrations();
        $paymentSuccessRate = $this->analyticsService->getPaymentSuccessRate();
        $regsOverTime      = $this->analyticsService->getRegistrationsOverTime(30);

        // Payment health
        $recentFailed  = $this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM payments WHERE status = 'failed' AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        )['cnt'] ?? 0;
        $stalePending  = $this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM registrations WHERE status IN ('pending_payment','payment_processing') AND created_at < DATE_SUB(NOW(), INTERVAL 2 HOUR)"
        )['cnt'] ?? 0;

        // Launch readiness
        $readiness = $this->buildReadinessChecklist($settings);

        return Response::html($this->view->render('admin/dashboard', [
            'pageTitle'          => 'Dashboard | Faith & Fitness Admin',
            'adminName'          => $this->session->get('admin_name'),
            'adminRole'          => $this->session->get('admin_role'),
            'totalRegs'          => $totalRegs,
            'paidRegs'           => $paidRegs,
            'pendingRegs'        => $pendingRegs,
            'failedPayments'     => $failedPay,
            'totalRevenue'       => $totalRev,
            'regByPackage'       => $regByPackage,
            'checkinCount'       => $checkinCount,
            'sponsorCount'       => $sponsorCount,
            'failedEmails'       => $failedEmails,
            'conversionRate'     => $conversionRate,
            'abandonedCount'     => count($abandoned),
            'paymentSuccessRate' => $paymentSuccessRate,
            'regsOverTime'       => $regsOverTime,
            'recentFailed'       => $recentFailed,
            'stalePending'       => $stalePending,
            'readiness'          => $readiness,
            'settings'           => $settings,
        ], 'layouts/admin'));
    }

    private function buildReadinessChecklist(array $settings): array
    {
        $paystackKey    = $this->config->get('payment.paystack.secret_key');
        $paystackHook   = $this->config->get('payment.paystack.webhook_secret');
        $mailHost       = $this->config->get('mail.host');
        $adminEmail     = $this->config->get('app.contact.admin_notification_email');
        $whatsappGroup  = $this->config->get('app.contact.whatsapp_group_url');
        $whatsappSupport = $this->config->get('app.contact.whatsapp_support_number');
        $appUrl         = $this->config->get('app.url', '');

        return [
            ['label' => 'Event date configured',          'pass' => ! empty($settings['event_date'])],
            ['label' => 'Event time configured',          'pass' => ! empty($settings['event_time'])],
            ['label' => 'Venue configured',               'pass' => ! empty($settings['venue'])],
            ['label' => 'Regular Pass price (₦3,500)',    'pass' => $this->checkPackagePrice('regular-pass', 3500)],
            ['label' => 'Premium Pass price (₦9,500)',    'pass' => $this->checkPackagePrice('premium-pass', 9500)],
            ['label' => 'Paystack secret key configured', 'pass' => ! empty($paystackKey)],
            ['label' => 'Paystack webhook secret configured', 'pass' => ! empty($paystackHook)],
            ['label' => 'WhatsApp group URL configured',  'pass' => ! empty($whatsappGroup)],
            ['label' => 'WhatsApp support number configured', 'pass' => ! empty($whatsappSupport)],
            ['label' => 'Mail host configured',           'pass' => ! empty($mailHost)],
            ['label' => 'Admin notification email configured', 'pass' => ! empty($adminEmail)],
            ['label' => 'HTTPS enabled (production)',     'pass' => str_starts_with($appUrl, 'https://')],
        ];
    }

    private function checkPackagePrice(string $slug, float $expectedPrice): bool
    {
        try {
            $pkg = $this->db->selectOne('SELECT price FROM ticket_packages WHERE slug = ? AND is_active = 1 LIMIT 1', [$slug]);

            return $pkg !== null && abs((float) $pkg['price'] - $expectedPrice) < 0.01;
        } catch (\Throwable) {
            return false;
        }
    }
}
