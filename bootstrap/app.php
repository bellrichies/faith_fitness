<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use FaithFitness\Middleware\AuthMiddleware;
use FaithFitness\Middleware\CsrfMiddleware;
use FaithFitness\Middleware\SecurityHeadersMiddleware;
use FaithFitness\Repositories\AuditLogRepository;
use FaithFitness\Repositories\EmailJobRepository;
use FaithFitness\Repositories\EventSettingsRepository;
use FaithFitness\Repositories\FaqRepository;
use FaithFitness\Repositories\LeadCaptureRepository;
use FaithFitness\Repositories\MediaItemRepository;
use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\RateLimitRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\SelfieFrameCampaignTextRepository;
use FaithFitness\Repositories\SelfieFrameEventRepository;
use FaithFitness\Repositories\SelfieFrameSettingsRepository;
use FaithFitness\Repositories\SelfieFrameTemplateRepository;
use FaithFitness\Repositories\SponsorEnquiryRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Repositories\UserRepository;
use FaithFitness\Services\AnalyticsService;
use FaithFitness\Services\AuditLogService;
use FaithFitness\Services\SelfieFrameAnalyticsService;
use FaithFitness\Services\SelfieFrameConfigService;
use FaithFitness\Services\SelfieFrameTemplateService;
use FaithFitness\Services\EmailQueueService;
use FaithFitness\Services\LeadCaptureService;
use FaithFitness\Services\MailService;
use FaithFitness\Services\NotificationService;
use FaithFitness\Services\Payment\PaystackGateway;
use FaithFitness\Services\PaymentService;
use FaithFitness\Services\RegistrationService;
use FaithFitness\Services\SponsorEnquiryService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Container;
use FaithFitness\Support\Database;
use FaithFitness\Support\ErrorHandler;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Router;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;
use FaithFitness\Validation\AdminLoginRequestValidator;
use FaithFitness\Validation\LeadCaptureRequestValidator;
use FaithFitness\Validation\RegistrationRequestValidator;
use FaithFitness\Validation\SponsorEnquiryRequestValidator;

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

if (is_file(BASE_PATH . DIRECTORY_SEPARATOR . '.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

$config = new Config(BASE_PATH);
$config->load();

date_default_timezone_set((string) $config->get('app.timezone', 'Africa/Lagos'));

$logger = new Logger(storage_path('logs'), (string) $config->get('app.logging.level', 'debug'));
(new ErrorHandler($config, $logger))->register();

// ── Container ─────────────────────────────────────────────────
$container = new Container();

$container->instance(Config::class, $config);
$container->instance(Logger::class, $logger);

$container->singleton(View::class, fn (Container $c): View =>
    new View(BASE_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views')
);

$container->singleton(Session::class, fn (Container $c): Session =>
    new Session($c->get(Config::class))
);

$container->singleton(Database::class, function (Container $c): Database {
    $cfg = $c->get(Config::class);
    $defaultConn   = (string) $cfg->get('database.default', 'mysql');
    $databaseConfig = $cfg->get('database.connections.' . $defaultConn, []);

    return new Database(is_array($databaseConfig) ? $databaseConfig : [], $c->get(Logger::class));
});

// ── Repositories ──────────────────────────────────────────────
$repos = [
    AuditLogRepository::class,
    EmailJobRepository::class,
    EventSettingsRepository::class,
    FaqRepository::class,
    LeadCaptureRepository::class,
    MediaItemRepository::class,
    PaymentRepository::class,
    RateLimitRepository::class,
    RegistrationRepository::class,
    SelfieFrameCampaignTextRepository::class,
    SelfieFrameEventRepository::class,
    SelfieFrameSettingsRepository::class,
    SelfieFrameTemplateRepository::class,
    SponsorEnquiryRepository::class,
    TicketPackageRepository::class,
    UserRepository::class,
];

foreach ($repos as $repoClass) {
    $container->singleton($repoClass, fn (Container $c) =>
        new $repoClass($c->get(Database::class))
    );
}

// ── Validators ────────────────────────────────────────────────
foreach ([AdminLoginRequestValidator::class, LeadCaptureRequestValidator::class,
          RegistrationRequestValidator::class, SponsorEnquiryRequestValidator::class] as $v) {
    $container->singleton($v, fn () => new $v());
}

// ── Services ──────────────────────────────────────────────────
$container->singleton(AuditLogService::class, fn (Container $c): AuditLogService =>
    new AuditLogService($c->get(AuditLogRepository::class), $c->get(Logger::class))
);

$container->singleton(EmailQueueService::class, fn (Container $c): EmailQueueService =>
    new EmailQueueService(
        $c->get(EmailJobRepository::class),
        $c->get(Logger::class),
        (int) $c->get(Config::class)->get('queue.max_attempts', 3)
    )
);

$container->singleton(MailService::class, fn (Container $c): MailService =>
    new MailService($c->get(Config::class), $c->get(Logger::class))
);

$container->singleton(NotificationService::class, fn (Container $c): NotificationService =>
    new NotificationService(
        $c->get(MailService::class),
        $c->get(View::class),
        $c->get(Config::class),
        $c->get(Logger::class)
    )
);

$container->singleton(LeadCaptureService::class, fn (Container $c): LeadCaptureService =>
    new LeadCaptureService($c->get(LeadCaptureRepository::class))
);

$container->singleton(SponsorEnquiryService::class, fn (Container $c): SponsorEnquiryService =>
    new SponsorEnquiryService(
        $c->get(SponsorEnquiryRepository::class),
        $c->get(EmailQueueService::class)
    )
);

$container->singleton(RegistrationService::class, fn (Container $c): RegistrationService =>
    new RegistrationService(
        $c->get(Database::class),
        $c->get(RegistrationRepository::class),
        $c->get(TicketPackageRepository::class),
        $c->get(PaymentRepository::class),
        $c->get(Logger::class)
    )
);

// Payment gateway — Paystack is the sole provider.
$container->singleton(PaystackGateway::class, fn (Container $c): PaystackGateway =>
    new PaystackGateway(
        (string) $c->get(Config::class)->get('payment.paystack.secret_key', ''),
        (string) $c->get(Config::class)->get('payment.paystack.webhook_secret', ''),
        $c->get(Logger::class),
        (int) $c->get(Config::class)->get('payment.paystack.timeout', 30),
        (string) $c->get(Config::class)->get('payment.paystack.base_url', 'https://api.paystack.co')
    )
);

// Bind the gateway interface directly to Paystack.
$container->singleton(\FaithFitness\Services\Payment\PaymentGatewayInterface::class, fn (Container $c) =>
    $c->get(PaystackGateway::class)
);

$container->singleton(PaymentService::class, fn (Container $c): PaymentService =>
    new PaymentService(
        $c->get(Database::class),
        $c->get(PaymentRepository::class),
        $c->get(RegistrationRepository::class),
        $c->get(\FaithFitness\Services\Payment\PaymentGatewayInterface::class),
        $c->get(EmailQueueService::class),
        $c->get(Config::class),
        $c->get(Logger::class)
    )
);

$container->singleton(AnalyticsService::class, fn (Container $c): AnalyticsService =>
    new AnalyticsService($c->get(Database::class))
);

$container->singleton(SelfieFrameConfigService::class, fn (Container $c): SelfieFrameConfigService =>
    new SelfieFrameConfigService(
        $c->get(SelfieFrameSettingsRepository::class),
        $c->get(SelfieFrameTemplateRepository::class),
        $c->get(SelfieFrameCampaignTextRepository::class)
    )
);

$container->singleton(SelfieFrameTemplateService::class, fn (Container $c): SelfieFrameTemplateService =>
    new SelfieFrameTemplateService(
        $c->get(SelfieFrameTemplateRepository::class),
        $c->get(SelfieFrameSettingsRepository::class),
        $c->get(Logger::class)
    )
);

$container->singleton(SelfieFrameAnalyticsService::class, fn (Container $c): SelfieFrameAnalyticsService =>
    new SelfieFrameAnalyticsService($c->get(SelfieFrameEventRepository::class))
);

// ── Middleware ────────────────────────────────────────────────
$container->singleton(AuthMiddleware::class, fn (Container $c): AuthMiddleware =>
    new AuthMiddleware($c->get(Session::class))
);

// Manager-level gate: super_admin + event_manager (checkin_staff excluded).
$container->singleton(\FaithFitness\Middleware\RoleMiddleware::class, fn (Container $c): \FaithFitness\Middleware\RoleMiddleware =>
    new \FaithFitness\Middleware\RoleMiddleware($c->get(Session::class), ['super_admin', 'event_manager'])
);

$container->singleton(CsrfMiddleware::class, fn (Container $c): CsrfMiddleware =>
    new CsrfMiddleware()
);

$container->singleton(SecurityHeadersMiddleware::class, fn (Container $c): SecurityHeadersMiddleware =>
    new SecurityHeadersMiddleware($c->get(Config::class))
);

// ── Session start ─────────────────────────────────────────────
$session = $container->get(Session::class);
$session->start();

// ── Router ────────────────────────────────────────────────────
$router = new Router($container, $logger);
$router->middleware(SecurityHeadersMiddleware::class);

(require BASE_PATH . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'web.php')($router);
(require BASE_PATH . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'api.php')($router);

return [
    'config'    => $config,
    'container' => $container,
    'router'    => $router,
];
