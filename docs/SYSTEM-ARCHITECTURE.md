# System Architecture: Faith & Fitness Rally Lagos

## 1. Architecture Summary

The system is a PHP 8+ MVC web application with server-rendered pages, RESTful JSON endpoints where needed, a MySQL/MariaDB database, Paystack payment integration, PHPMailer or transactional email, and an admin dashboard protected by session-based authentication.

The architecture favors thin controllers, service-based business logic, repositories for data access, middleware for cross-cutting concerns, and environment-based configuration.

## 2. High-Level Architecture

```mermaid
flowchart TD
    Visitor["Public Visitor / Attendee"] --> Browser["Responsive Web UI"]
    Admin["Admin User"] --> AdminUI["Admin Dashboard"]

    Browser --> Router["PHP Router"]
    AdminUI --> Router

    Router --> Middleware["Middleware: CSRF, Auth, Rate Limit"]
    Middleware --> Controllers["Controllers"]
    Controllers --> Services["Application Services"]
    Services --> Repositories["Repositories"]
    Repositories --> Database[("MySQL / MariaDB")]

    Services --> Payment["Payment Gateway Adapter"]
    Payment --> Paystack["Paystack API"]
    Payment --> Flutterwave["Flutterwave Optional"]

    Services --> EmailQueue["Email Queue"]
    EmailQueue --> QueueWorker["Queue Worker Process"]
    QueueWorker --> Mailer["Notification Service"]
    Mailer --> SMTP["SMTP / Transactional Mail"]

    Services --> WhatsApp["WhatsApp CTA Links wa.me"]

    Paystack --> Webhooks["Webhook Endpoint"]
    Webhooks --> Services

    Services --> AuditLog["Audit Log Repository"]
    AuditLog --> Database
```

## 3. Application Layers

### Presentation Layer

- Server-rendered HTML templates.
- Tailwind CSS for styling.
- Alpine.js or jQuery for lightweight interactivity.
- AJAX for forms where progressive enhancement improves UX.
- Accessible forms, accordions, modals, and loading states.

### Routing And Middleware Layer

Responsibilities:
- Match HTTP method and path.
- Apply CSRF checks.
- Apply authentication checks for admin routes.
- Apply role authorization.
- Apply rate limiting.
- Apply request size limits.
- Normalize JSON and form request handling.

### Controller Layer

Controllers must stay thin:
- Accept request input.
- Call validators.
- Delegate business logic to services.
- Return views, redirects, or JSON responses.

Example controllers:
- `HomeController`
- `RegistrationController`
- `PaymentController`
- `SponsorController`
- `Admin\AuthController`
- `Admin\DashboardController`
- `Admin\RegistrationController`
- `Admin\TicketPackageController`

### Service Layer

Services own business workflows:
- `RegistrationService`
- `PaymentService`
- `NotificationService`
- `EmailQueueService`
- `TicketPackageService`
- `SponsorEnquiryService`
- `AdminAuthService`
- `ExportService`
- `EventSettingsService`
- `OperationalFlagService`
- `LeadCaptureService`
- `MediaService`
- `AnalyticsService`
- `PrivacyConsentService`

### Repository Layer

Repositories isolate database access:
- `RegistrationRepository`
- `PaymentRepository`
- `TicketPackageRepository`
- `EventSettingsRepository`
- `SponsorEnquiryRepository`
- `UserRepository`
- `AuditLogRepository`
- `LeadCaptureRepository`
- `MediaItemRepository`
- `EmailJobRepository`

### Infrastructure Layer

Infrastructure integrations:
- Database connection singleton.
- Paystack adapter.
- Flutterwave adapter, optional.
- Mail adapter.
- CSV export writer.
- Logger.
- Cache adapter.

## 4. Recommended Project Structure

```text
app/
  Controllers/
    Admin/
  Middleware/
  Models/
  Repositories/
  Services/
  Support/
  Validation/
bootstrap/
  app.php
config/
  app.php
  database.php
  mail.php
  payment.php
database/
  migrations/
  seeders/
public/
  index.php
  assets/
resources/
  views/
    layouts/
    pages/
    admin/
routes/
  web.php
  api.php
storage/
  logs/
  cache/
tests/
.github/
  workflows/
vendor/
.env.example
composer.json
docker-compose.yml
```

## 5. Runtime Request Flow

1. Request enters `public/index.php`.
2. Application bootstrap loads `.env`, config, routes, container bindings, and session.
3. Router resolves route.
4. Middleware runs in order.
5. Controller receives validated request or delegates validation.
6. Service performs business logic.
7. Repository reads or writes database records.
8. Service triggers payment or notification adapters when needed.
9. Controller returns response.
10. Logs and audit records are written for important events.

## 6. Payment Architecture

Payment integration must be adapter-based:

```text
PaymentGatewayInterface
  initializePayment(PaymentInitializationData $data): PaymentInitializationResult
  verifyPayment(string $reference): PaymentVerificationResult
  verifyWebhookSignature(array $headers, string $payload): bool
```

Implementations:
- `PaystackGateway`
- `FlutterwaveGateway`, optional future fallback

Payment principles:
- One gateway reference per payment transaction.
- Server verifies all payment outcomes.
- Webhook and callback can both trigger verification.
- Payment confirmation must be idempotent.
- Registration is marked `paid` only after successful verification.

## 7. Data Storage

Primary store:
- MySQL or MariaDB.
- InnoDB tables.
- Foreign keys enabled.
- UTC timestamps recommended, with display localized to event timezone.

Sensitive data:
- Store only needed attendee and payment metadata.
- Do not store card details.
- Store gateway responses as summarized JSON, not unrestricted payload dumps.

## 8. Caching Strategy

Cache low-change public content:
- Event settings.
- Active ticket packages.
- FAQs.
- Testimonials.

Cache invalidation:
- Clear relevant cache when admin updates content.
- Use file cache or database cache for MVP.
- Redis can be added later if traffic requires it.

## 9. Security Architecture

Required controls:
- HTTPS enforcement in production.
- Secure cookie settings.
- CSRF tokens on forms.
- Role-based admin access.
- Password hashing.
- Login rate limiting.
- Public form rate limiting.
- Server-side validation.
- Output escaping.
- Prepared statements or ORM binding.
- Payment webhook signature verification.
- Audit logs for admin actions.

## 10. Deployment Architecture

MVP deployment options:
- Shared hosting with PHP 8+ and MySQL.
- VPS with Nginx or Apache, PHP-FPM, and MySQL.
- Managed cloud server.
- Docker Compose for repeatable local or VPS deployment.
- Kubernetes only if future traffic or operations justify orchestration.

Recommended production services:
- Web server with HTTPS.
- MySQL/MariaDB database.
- SMTP or transactional email provider.
- Scheduled daily database backup.
- Log rotation.

## 11. CI/CD Architecture

Recommended pipeline stages:
- Install Composer dependencies.
- Run PHP syntax checks.
- Run unit and feature tests.
- Build or verify Tailwind assets.
- Package deployable artifact.
- Deploy to staging first, then production after approval.

Deployment rules:
- Never commit `.env`.
- Use environment secrets in the CI/CD provider.
- Run database migrations with backup and rollback plan.
- Keep payment live keys restricted to production.
- Run smoke tests after deployment for landing page, registration, payment callback, and admin login.

## 12. Observability

Log events:
- Registration created.
- Duplicate registration detected (email or phone).
- Payment initialized.
- Payment verified successfully.
- Payment verification failed.
- Payment gateway timeout or unreachable.
- Webhook received.
- Webhook signature rejected.
- Admin login success/failure.
- Admin settings update.
- Admin ticket package change.
- Admin manual registration status update.
- Admin exports.
- Sponsor enquiry submitted.
- Email job queued.
- Email job sent.
- Email job failed.
- Lead capture submitted.
- Media item created, updated, or deleted.

Metrics:
- Registration starts.
- Paid registrations.
- Registration conversion rate.
- Abandoned registrations.
- Pending payments.
- Failed payments.
- Payment success rate.
- Revenue.
- Sponsor enquiries by interest type.
- Admin login failures.
- Email queue depth.
- Email delivery failure rate.
- Lead capture count.

## 13. WhatsApp Integration Architecture

WhatsApp is treated as a core communication channel in the MVP.

Implementation approach:
- All WhatsApp interactions in MVP use direct `wa.me` deep links targeting the organizer's WhatsApp number or group invite URL.
- No WhatsApp Business API or third-party automation provider is required for MVP.
- The floating WhatsApp button is a persistent UI element rendered in the public layout template.
- The WhatsApp support number and community group URL are stored in `event_settings` and retrieved at render time.
- Post-payment WhatsApp CTA is rendered on the confirmation page and in the confirmation email.
- Post-registration WhatsApp CTA appears on the payment page and after form submission.

Future enhancement:
- WhatsApp Business API integration for automated reminders, confirmations, and broadcast messages is deferred to post-MVP.

## 14. Email Queue Architecture

All outbound email is dispatched asynchronously through a database-backed queue to decouple email delivery from request-response cycles.

Architecture:
- `EmailQueueService` writes a job record to `email_jobs` instead of sending directly.
- A queue worker process (PHP CLI script or scheduled task) polls `email_jobs` for `pending` jobs with `scheduled_at <= NOW()`.
- The worker updates job status to `processing`, attempts delivery via `NotificationService`, then marks the job `sent` or increments attempts.
- Jobs that exceed `max_attempts` are marked `failed` and an error message is stored.
- Failed jobs must be visible in the admin dashboard for manual investigation.
- Worker process must be idempotent; if the same job is picked up twice, only one delivery should succeed.

Queue worker invocation options:
- Cron job: `php artisan queue:work` or equivalent scheduled to run every minute.
- Long-running daemon with process supervisor (Supervisor, systemd).

## 15. Failure-State Architecture

The system must handle common failure scenarios and provide graceful recovery.

Payment gateway failures:
- If Paystack is unreachable during initialization, the system catches the exception, logs the error, and presents a user-friendly message with the option to retry or contact support.
- If Flutterwave is configured as a fallback, the system can offer the user the option to switch gateways.
- If payment verification fails after callback, the system logs the failure, keeps the registration in `payment_processing`, and directs the user to contact support with their registration code.
- Webhook delivery delays are handled by allowing the callback verification to confirm payment independently.

Email delivery failures:
- If SMTP delivery fails, the email job is retried up to `max_attempts` times with exponential backoff.
- After all retries are exhausted, the failure is logged and flagged in the admin dashboard.
- The confirmation page is treated as the source of truth for attendees; email delivery failure must not affect the registration status.

Request timeouts:
- Operations that call external APIs (Paystack, SMTP) must use configurable timeouts.
- Timeout exceptions must be caught and presented to the user as a recoverable error with a retry option.

Database failures:
- If a database transaction fails, a full rollback is performed.
- The error is logged and a generic error message is shown to the user.

## 16. Data Privacy Architecture

Sensitive attendee fields (medical_note, emergency_contact) must be protected at multiple layers:
- Repository layer: role-aware query methods that exclude sensitive fields for `checkin_staff`.
- API/view layer: sensitive fields must not be included in any response or view rendered for `checkin_staff`.
- CSV export: role-based export profiles that omit sensitive columns for restricted roles.
- Audit layer: access to sensitive fields by `super_admin` and `event_manager` must be logged.

Privacy policy consent:
- `PrivacyConsentService` records consent with a timestamp and the privacy policy version at time of consent.
- Consent is a prerequisite for registration submission.

NDPR compliance notes:
- Data minimization: only collect fields necessary for event operations.
- Purpose limitation: attendee data collected for the event must not be used for unrelated commercial purposes without further consent.
- Data subject rights: an operational procedure must exist for handling access and deletion requests.

## 17. Disaster Recovery Architecture

Backup strategy:
- Daily automated database backup to a remote or off-server location.
- Backup files must include a timestamp and be verified for integrity after creation.
- Backup restoration must be tested at least once before the event launch.

Recovery procedures:
- A runbook must document the steps to restore the database from the most recent backup.
- A runbook must document manual payment reconciliation steps for use during payment provider outages (matching gateway transaction records against local payment records).
- A runbook must document the operational response for Paystack downtime and Flutterwave downtime, including how to pause ticket sales and communicate with attendees.

Business continuity:
- If the primary server fails, the `event_settings`, `registrations`, and `payments` tables from the most recent backup provide enough data to manually verify attendees and process refunds.
- Registration codes must be human-readable and communicable by phone for manual check-in if the application is unavailable.

## 18. Scalability Notes

The MVP can run as a single PHP application. Future scaling options:
- Add Redis for cache/session storage.
- Migrate email queue from database-backed to Redis-backed (Laravel Horizon or equivalent).
- Add worker process for notifications.
- Add CDN for static assets.
- Add read replica for reporting if needed.
- Split admin and public route groups if operational load grows.
