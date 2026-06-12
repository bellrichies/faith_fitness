<?php

declare(strict_types=1);

use FaithFitness\Controllers\HomeController;
use FaithFitness\Controllers\RegistrationController;
use FaithFitness\Controllers\PaymentController;
use FaithFitness\Controllers\PaymentWebhookController;
use FaithFitness\Controllers\LeadCaptureController;
use FaithFitness\Controllers\SponsorEnquiryController;
use FaithFitness\Controllers\PageController;
use FaithFitness\Controllers\SelfieFrameController;
use FaithFitness\Controllers\Admin\AuthController;
use FaithFitness\Controllers\Admin\SelfieFrameAdminController;
use FaithFitness\Controllers\Admin\DashboardController;
use FaithFitness\Controllers\Admin\RegistrationController as AdminRegistrationController;
use FaithFitness\Controllers\Admin\PaymentController as AdminPaymentController;
use FaithFitness\Controllers\Admin\SponsorController;
use FaithFitness\Controllers\Admin\SettingsController;
use FaithFitness\Controllers\Admin\TicketPackageController;
use FaithFitness\Controllers\Admin\FaqController;
use FaithFitness\Controllers\Admin\MediaController;
use FaithFitness\Controllers\Admin\LeadCaptureController as AdminLeadCaptureController;
use FaithFitness\Controllers\Admin\AuditLogController;
use FaithFitness\Controllers\Admin\ExportController;
use FaithFitness\Middleware\AuthMiddleware;
use FaithFitness\Middleware\CsrfMiddleware;
use FaithFitness\Middleware\RoleMiddleware;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Router;

return static function (Router $router): void {

    // ── Public Routes ─────────────────────────────────────────
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/health', [HomeController::class, 'health']);
    $router->post('/health', static fn (Request $request): Response => Response::json(['success' => true]));

    $router->get('/pre-launch',  [LeadCaptureController::class, 'show']);
    $router->post('/pre-launch', [LeadCaptureController::class, 'store'], [CsrfMiddleware::class]);

    $router->get('/privacy-policy', [PageController::class, 'privacyPolicy']);

    $router->get('/register',                    [RegistrationController::class, 'create']);
    $router->post('/register',                   [RegistrationController::class, 'store'], [CsrfMiddleware::class]);
    $router->post('/register/check-duplicate',   [RegistrationController::class, 'checkDuplicate']);

    // Static payment routes MUST be registered before the dynamic
    // /payment/{registrationCode} route — otherwise "callback"/"initialize"
    // would be captured as a registration code and the Paystack callback
    // would be misrouted to the (not-found) registration page → homepage.
    $router->post('/payment/initialize',            [PaymentController::class, 'initialize'], [CsrfMiddleware::class]);
    $router->get('/payment/callback',               [PaymentController::class, 'callback']);
    $router->get('/payment/{registrationCode}',     [PaymentController::class, 'show']);

    // Webhook — no CSRF (raw body required)
    $router->post('/payment/webhook/paystack', [PaymentWebhookController::class, 'paystack']);

    $router->get('/registration/success/{registrationCode}', [RegistrationController::class, 'success']);

    $router->post('/sponsor-enquiry', [SponsorEnquiryController::class, 'store'], [CsrfMiddleware::class]);

    // ── Selfie Frame (public) ─────────────────────────────────────
    $router->get('/selfie-frame', [SelfieFrameController::class, 'show']);

    // ── Admin Routes ──────────────────────────────────────────
    $router->get('/admin/login',  [AuthController::class, 'showLogin']);
    $router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
    $router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Middleware stacks:
    //  $auth    — any authenticated admin (super_admin, event_manager, checkin_staff)
    //  $manager — super_admin + event_manager only (RoleMiddleware default roles)
    // checkin_staff is intentionally limited to viewing registrations and checking in.
    $auth    = [AuthMiddleware::class];
    $manager = [AuthMiddleware::class, RoleMiddleware::class];

    // Shared (all roles)
    $router->get('/admin/dashboard',          [DashboardController::class, 'index'], $auth);
    $router->get('/admin/registrations',      [AdminRegistrationController::class, 'index'], $auth);
    $router->get('/admin/registrations/{id}', [AdminRegistrationController::class, 'show'], $auth);
    $router->post('/admin/registrations/{id}/check-in', [AdminRegistrationController::class, 'checkIn'], [...$auth, CsrfMiddleware::class]);
    // Role-aware CSV (sensitive fields excluded for checkin_staff inside the controller).
    // Extension-less URLs avoid web-server static/MultiViews handling of dotted paths;
    // the .csv filename is set via Content-Disposition. Legacy .csv aliases kept for safety.
    $router->get('/admin/export/registrations',     [ExportController::class, 'registrations'], $auth);
    $router->get('/admin/export/registrations.csv', [ExportController::class, 'registrations'], $auth);

    // Manager + super_admin only
    $router->post('/admin/registrations/{id}/status', [AdminRegistrationController::class, 'updateStatus'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/payments', [AdminPaymentController::class, 'index'], $manager);

    $router->get('/admin/sponsors',              [SponsorController::class, 'index'], $manager);
    $router->post('/admin/sponsors/{id}/status', [SponsorController::class, 'updateStatus'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/settings',  [SettingsController::class, 'index'], $manager);
    $router->post('/admin/settings', [SettingsController::class, 'update'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/tickets',  [TicketPackageController::class, 'index'], $manager);
    $router->post('/admin/tickets', [TicketPackageController::class, 'store'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/tickets/{id}', [TicketPackageController::class, 'update'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/tickets/{id}/toggle', [TicketPackageController::class, 'toggle'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/faqs',      [FaqController::class, 'index'], $manager);
    $router->post('/admin/faqs',     [FaqController::class, 'store'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/faqs/{id}', [FaqController::class, 'update'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/media',          [MediaController::class, 'index'], $manager);
    $router->post('/admin/media',         [MediaController::class, 'store'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/media/{id}',    [MediaController::class, 'update'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/media/{id}/delete', [MediaController::class, 'delete'], [...$manager, CsrfMiddleware::class]);

    $router->get('/admin/leads',            [AdminLeadCaptureController::class, 'index'], $manager);
    $router->get('/admin/leads/export',     [ExportController::class, 'leads'], $manager);
    $router->get('/admin/leads/export.csv', [ExportController::class, 'leads'], $manager);

    $router->get('/admin/audit-logs',       [AuditLogController::class, 'index'], $manager);

    // ── Selfie Frame (admin) ──────────────────────────────────────
    $router->get('/admin/selfie-frame',    [SelfieFrameAdminController::class, 'index'],          $manager);
    $router->post('/admin/selfie-frame/settings', [SelfieFrameAdminController::class, 'updateSettings'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/templates', [SelfieFrameAdminController::class, 'uploadTemplate'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/templates/{id}/activate', [SelfieFrameAdminController::class, 'activateTemplate'], [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/templates/{id}/delete',   [SelfieFrameAdminController::class, 'deleteTemplate'],   [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/campaign-texts',          [SelfieFrameAdminController::class, 'storeCampaignText'],   [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/campaign-texts/{id}',     [SelfieFrameAdminController::class, 'updateCampaignText'],  [...$manager, CsrfMiddleware::class]);
    $router->post('/admin/selfie-frame/campaign-texts/{id}/delete', [SelfieFrameAdminController::class, 'deleteCampaignText'], [...$manager, CsrfMiddleware::class]);
};
