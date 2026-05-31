# AI Implementation Prompts: Faith & Fitness Rally Lagos

## 1. Purpose

This document provides copy-ready prompts for using an AI coding assistant to implement Faith & Fitness Rally Lagos phase by phase from project setup through launch.

Use these prompts in order. Each phase assumes previous phases are complete and verified. The assistant should inspect the codebase before editing, preserve existing user changes, implement narrowly, run tests, and report blockers clearly.

## 2. Global AI Instructions

Use this at the beginning of every implementation session:

```text
You are acting as a senior full-stack PHP engineer for the Faith & Fitness Rally Lagos project.

Follow the project blueprint and docs in `docs/`:
- `docs/PROJECT-BLUEPRINT.md`
- `docs/PRD.md`
- `docs/MVP-SCOPE.md`
- `docs/SYSTEM-ARCHITECTURE.md`
- `docs/DATABASE-DESIGN.md`
- `docs/BACKEND-DESIGN-FLOW.md`
- `docs/FRONTEND-DESIGN-FLOW.md`
- `docs/IMPLEMENTATION-PHASES.md`

Use PHP 8+, PSR-4, PSR-12, custom MVC or Laravel-style MVC, MySQL/MariaDB, repositories, services, dependency injection, thin controllers, middleware, server-side validation, CSRF protection, secure sessions, Paystack as primary payment gateway (Flutterwave as optional fallback), database-backed email queue, PHPMailer or transactional mail, Tailwind CSS, Alpine.js, and mobile-first responsive design.

Core architectural requirements in every phase:
- All multi-step database operations must use transactions with rollback support.
- All outbound emails must be written to the `email_jobs` queue table, never sent inline.
- WhatsApp integration uses direct `wa.me` links only; no external API required.
- The floating WhatsApp support button must be present in the public layout template.
- Duplicate email and phone registrations must be detected server-side and trigger a warning response.
- Privacy policy consent must be captured with a timestamp on every registration.
- Sensitive fields (medical_note, emergency_contact) must be hidden from `checkin_staff` at the service/repository layer, not only in views.
- All critical admin actions must write an audit log entry.
- Ticket packages: Regular Pass = NGN 3,500; Premium Pass = NGN 9,500.

Before making changes:
1. Inspect the current repository structure.
2. Read the relevant docs.
3. Check git status.
4. Identify existing patterns.
5. Explain the immediate implementation plan.

During implementation:
- Keep changes scoped to the current phase.
- Do not overwrite unrelated work.
- Store secrets only in `.env`; never hardcode keys.
- Validate all inputs server-side.
- Escape output in views.
- Use prepared statements or query bindings.
- Keep payment confirmation idempotent.
- Do not store card data.
- Never send email directly; always enqueue via `EmailQueueService`.
- Add tests proportional to the risk of the change.

Before finishing:
- Run relevant syntax checks, tests, and asset/build checks.
- Summarize changed files.
- List any manual setup required.
- List any blockers or client decisions still pending.
```

## 3. Output Format For Each AI Session

Ask the assistant to close every phase with:

```text
Summary:
- What was implemented.

Changed files:
- File paths and purpose.

Verification:
- Commands run and results.

Manual setup:
- Any `.env`, database, Paystack, mail, queue worker, or hosting steps needed.

Risks or blockers:
- Any incomplete client decisions or technical issues.

Next phase:
- The next recommended prompt to run.
```

## 4. Phase 0 Prompt: Confirmation And Project Setup

### Goal

Create the development foundation: Composer, PSR-4 autoloading, environment config, routing skeleton, base MVC structure, database connection, CI, and local development support.

### Prompt

```text
Implement Phase 0 for Faith & Fitness Rally Lagos: confirmation and project setup.

Start by inspecting the workspace and docs. Then scaffold a PHP 8+ MVC application foundation using PSR-4 and PSR-12.

Required deliverables:
1. `composer.json` with PSR-4 autoloading.
2. Base app folders:
   - `app/Controllers`
   - `app/Controllers/Admin`
   - `app/Middleware`
   - `app/Repositories`
   - `app/Services`
   - `app/Support`
   - `app/Validation`
   - `bootstrap`
   - `config`
   - `database/migrations`
   - `database/seeders`
   - `resources/views`
   - `resources/views/layouts`
   - `resources/views/pages`
   - `resources/views/admin`
   - `resources/views/emails`
   - `routes`
   - `storage/cache`
   - `storage/logs`
   - `tests`
3. `.env.example` with the following variable groups:
   - App: `APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_URL`
   - Database: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - Mail: `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`
   - Paystack: `PAYSTACK_PUBLIC_KEY`, `PAYSTACK_SECRET_KEY`, `PAYSTACK_WEBHOOK_SECRET`
   - Flutterwave (optional fallback): `FLUTTERWAVE_PUBLIC_KEY`, `FLUTTERWAVE_SECRET_KEY`, `FLUTTERWAVE_WEBHOOK_SECRET`
   - WhatsApp: `WHATSAPP_GROUP_URL`, `WHATSAPP_SUPPORT_NUMBER`
   - Admin: `ADMIN_NOTIFICATION_EMAIL`
   - Queue: `QUEUE_DRIVER`, `QUEUE_MAX_ATTEMPTS`, `QUEUE_RETRY_AFTER`
   - Privacy: `PRIVACY_POLICY_VERSION`
4. `bootstrap/app.php` to load `.env`, config, dependencies, routes, and sessions.
5. Front controller at `public/index.php`.
6. Basic router with route registration for GET and POST.
7. Config files for app, database, mail, and payment.
8. Database connection class using PDO, singleton or container-managed, with prepared statement support and transaction helpers (`beginTransaction`, `commit`, `rollback`).
9. Error handling that hides stack traces when `APP_DEBUG=false`.
10. Basic logging support.
11. CI workflow that installs Composer dependencies, validates Composer, runs PHP syntax checks, and runs tests.
12. Optional Docker Compose for PHP, web server, and MySQL if appropriate.

Quality requirements:
- Keep controllers thin from the beginning.
- Use dependency injection or a small service container.
- Keep config environment-driven.
- Do not hardcode secrets.
- Make the app boot to a basic landing page or health response.
- Database connection must expose transaction management methods used by services.

Verification:
- Run `composer validate` if Composer is available.
- Run PHP syntax checks on created PHP files.
- Run the test command if a test framework is configured.
- Report any unavailable local tools.
```

### Done When

- The app boots locally.
- Environment config loads including all new variable groups.
- Routes can be resolved.
- Database connection can be configured and exposes transaction methods.
- CI workflow exists.
- No secrets are committed.

## 5. Phase 1 Prompt: UI Foundation And Landing Page

### Goal

Build the public event-facing site including the landing page, floating WhatsApp button, media section, pre-launch lead capture page, and privacy policy page.

### Prompt

```text
Implement Phase 1 for Faith & Fitness Rally Lagos: UI foundation and landing page.

Use `docs/FRONTEND-DESIGN-FLOW.md` as the primary UX reference.

Required deliverables:
1. Base public layout (`resources/views/layouts/public.php`) with:
   - Semantic HTML: header, main, footer.
   - SEO and Open Graph slots.
   - Floating WhatsApp support button (fixed bottom-right, links to `wa.me/{WHATSAPP_SUPPORT_NUMBER}`, visible on every public page, mobile icon-only, desktop icon with label).
   - Slot for page-specific content and scripts.
2. Landing page view for `/`:
   - Responsive sticky header with desktop navigation, mobile hamburger menu, and `Register Now` CTA.
   - Hero section with event name, tagline, date, time, venue cards, and primary/secondary CTAs.
   - What To Expect section with three cards (Fitness, Networking, Faith & Inspiration).
   - Media section (conditionally rendered when active media items exist; initially hidden with a placeholder comment).
   - Event schedule section (vertical timeline on mobile, structured on desktop).
   - Ticket/pricing section: Regular Pass NGN 3,500 and Premium Pass NGN 9,500.
   - Registration CTA section.
   - Sponsorship/partner CTA section.
   - FAQ accordion.
   - Footer with contact, social, and event location placeholders.
3. Privacy Policy page at `/privacy-policy` with placeholder content clearly marked as pending client/legal review.
4. Pre-launch lead capture page at `/pre-launch`:
   - Event branding and hero.
   - Headline: "Registration Opens Soon."
   - Sub-headline: "Be the first to know when registration opens."
   - Form with email and WhatsApp number fields and a "Notify Me" CTA.
   - Privacy policy notice.
   - Success state shown inline after submission without page reload.
5. Tailwind CSS setup or stable compiled CSS strategy.
6. Alpine.js for mobile menu, FAQ accordion, and pre-launch form success state.
7. Lucide or equivalent icons.
8. Event schema JSON-LD.
9. Descriptive image alt text on all images.

Quality requirements:
- Mobile-first layout; no horizontal overflow on narrow viewports.
- CTA buttons are large enough for mobile touch targets.
- Floating WhatsApp button must not obscure other interactive elements.
- Pre-launch page: route controller must check `event_settings.sales_status`; if not `pre_launch`, redirect to `/`.
- Use placeholder text clearly marked `[PENDING: ...]` for unconfirmed client content.
- One H1 per page.
- Server-rendered pages; no client-side routing.

Verification:
- Open `/` on desktop and mobile viewport sizes; confirm no horizontal overflow.
- Confirm floating WhatsApp button is visible and links correctly.
- Confirm mobile menu works.
- Confirm FAQ accordion works.
- Open `/privacy-policy`; confirm it renders.
- Open `/pre-launch`; confirm form renders and success state works.
- Run syntax and template checks.
```

### Done When

- `/` renders the landing page with all sections including the media section placeholder.
- Floating WhatsApp button is present on all public pages.
- `/privacy-policy` is accessible.
- `/pre-launch` renders and shows success state after submission.
- Mobile and desktop views are usable.
- SEO and social metadata are present.

## 6. Phase 2 Prompt: Database And Registration

### Goal

Create the complete database schema, seed core event data, and implement attendee registration with validation, duplicate detection, privacy consent capture, and pending-payment state.

### Prompt

```text
Implement Phase 2 for Faith & Fitness Rally Lagos: database schema and registration flow.

Use `docs/DATABASE-DESIGN.md` and `docs/BACKEND-DESIGN-FLOW.md` as the source of truth.

Required deliverables:

1. Database migrations for ALL tables defined in `docs/DATABASE-DESIGN.md`:
   - `users` — with unique index on `email`.
   - `event_settings`
   - `ticket_packages` — with unique index on `slug`.
   - `registrations` — with unique index on `registration_code`, indexes on `email`, `phone`, `status`, `ticket_package_id`; foreign key to `ticket_packages(id)` with RESTRICT on delete.
   - `payments` — with unique index on `reference`; foreign key to `registrations(id)`.
   - `sponsor_enquiries` — with `interest_type` ENUM column (`financial_sponsor`, `product_sponsor`, `fitness_partner`, `media_partner`).
   - `contact_messages`
   - `testimonials`
   - `faqs`
   - `check_in_logs` — foreign keys to `registrations(id)` and `users(id)`.
   - `admin_audit_logs` — foreign key to `users(id)` nullable.
   - `rate_limits` — with unique index on `key_hash`.
   - `lead_captures` — indexes on `email` and `whatsapp_number`.
   - `media_items`
   - `email_jobs` — composite index on `status, scheduled_at`.
   All tables use InnoDB, utf8mb4, and UTC timestamps.

2. Seeders for:
   - Event settings with `sales_status = 'open'` and pending date/venue placeholders.
   - Regular Pass at NGN 3,500 (active).
   - Premium Pass at NGN 9,500 (active).
   - Initial FAQs.

3. `RegistrationRepository` with role-aware field selection:
   - `findWithSensitiveFields(int $id)` — returns all fields.
   - `findWithoutSensitiveFields(int $id)` — excludes `medical_note` and `emergency_contact`.
   - `existsByEmail(string $email): bool`
   - `existsByPhone(string $phone): bool`

4. `TicketPackageRepository`.

5. `RegistrationService`:
   - `checkDuplicate(string $email, string $phone): array` — returns detected duplicates.
   - `create(array $data): Registration` — wraps registration creation and initial payment record creation in a single database transaction.
   - `generateRegistrationCode(): string` — format `FFRL-YYYY-RANDOM`, uppercase, unique.

6. `PrivacyConsentService`:
   - `record(int $registrationId, string $policyVersion, DateTime $consentAt): void`

7. `LeadCaptureService` and `LeadCaptureRepository`:
   - Store email and WhatsApp number.
   - Handle duplicate submissions gracefully (no enumeration exposure).

8. `DuplicateRegistrationValidator`.

9. `RegistrationRequestValidator` — validates name, phone, email, package (active), waiver, communication consent, and privacy policy consent.

10. POST `/register/check-duplicate` — asynchronous duplicate check endpoint returning JSON.

11. GET `/register` — registration form with:
    - Contact information section.
    - Ticket selection (card/radio style, price and benefits visible, inactive packages disabled).
    - Safety and consent section.
    - Privacy policy consent checkbox linking to `/privacy-policy` (opens in new tab).
    - Inline duplicate warning when email or phone matches existing registration.
    - Confirmation prompt before proceeding past a duplicate warning.

12. POST `/register` — handler with:
    - CSRF check.
    - Server-side duplicate detection.
    - Validation.
    - Privacy consent timestamp capture.
    - Registration creation inside a database transaction.
    - Redirect to `/payment/{registrationCode}` on success.
    - JSON response support for AJAX submissions.

13. POST `/pre-launch` — lead capture handler.

Quality requirements:
- Never trust package amount from the frontend; copy from package record at creation time.
- Only active packages can be selected.
- Use prepared statements or query bindings.
- Escape all output in views.
- Preserve form values after validation errors.
- CSRF protection on all forms.
- Rate-limit public registration and lead capture submissions.
- Database transaction must roll back fully if any step fails.

Tests:
- Successful registration creates a pending registration with correct amount and privacy_consent_at set.
- Duplicate email returns a warning response.
- Duplicate phone returns a warning response.
- Invalid email fails validation.
- Missing waiver fails validation.
- Missing privacy consent fails validation.
- Inactive package fails validation.
- Registration code is unique.
- Amount is copied from package, not user input.
- Transaction rolls back if payment record creation fails after registration is created.
- Lead capture stores email and WhatsApp number.
- Duplicate lead capture does not error.
```

### Done When

- All 15 database tables are migrated with correct foreign keys and constraints.
- Both ticket packages are seeded at correct prices.
- A visitor can submit registration with duplicate detection and privacy consent.
- Invalid data returns readable errors.
- Registration is stored in a transaction with correct package, amount, and consent timestamp.
- User reaches payment page after registration.
- Lead capture stores entries correctly.

## 7. Phase 3 Prompt: Payment Integration

### Goal

Implement secure payment initialization, payment page with trust indicators, callback verification with transaction management, webhook processing, failure-state handling, and idempotent registration confirmation.

### Prompt

```text
Implement Phase 3 for Faith & Fitness Rally Lagos: payment integration.

Use Paystack as the primary gateway. Do not store card data. Always verify payments server-side. Handle all failure states gracefully.

Required deliverables:
1. `PaymentGatewayInterface`:
   - `initializePayment(PaymentInitializationData $data): PaymentInitializationResult`
   - `verifyPayment(string $reference): PaymentVerificationResult`
   - `verifyWebhookSignature(array $headers, string $payload): bool`

2. `PaystackGateway` adapter implementing the interface with configurable timeout.

3. `FlutterwaveGateway` adapter (stub implementation acceptable; include interface compliance and signature verification method).

4. `PaymentRepository`.

5. `PaymentService`:
   - `initialize(string $registrationCode): PaymentInitializationResult`
   - `handleCallback(string $reference): PaymentVerificationResult`
   - `handleWebhook(array $headers, string $rawBody, string $gateway): void`
   - All confirmation steps (marking payment `success` and registration `paid`) must run inside a database transaction.

6. `PaymentInitializeRequestValidator`.

7. GET `/payment/{registrationCode}` — payment page with:
   - Registration summary (participant name, package, amount due).
   - Payment status state machine (pending_payment, payment_processing, paid, failed, cancelled).
   - `Proceed To Payment` CTA.
   - Payment trust indicators (required, prominently placed above the CTA):
     - SSL / Secure Payment badge with padlock icon.
     - "Powered by Paystack" branding (or Flutterwave if active gateway).
     - Visible support contact (phone or email from event_settings).
     - Refund and cancellation policy notice (one sentence or link).
   - WhatsApp support CTA below the payment section (links to `wa.me/{WHATSAPP_SUPPORT_NUMBER}`).

8. POST `/payment/initialize` — creates payment record and redirects to gateway checkout.

9. GET `/payment/callback` — handles gateway redirect:
   - Load payment by reference.
   - Verify server-side via gateway API with timeout handling.
   - On success: mark payment and registration in a transaction; queue confirmation emails via `EmailQueueService`; redirect to confirmation page.
   - On failure: mark payment failed; log error; redirect to retry page with user-friendly message and support contact.
   - On gateway timeout/unreachable: do not change registration status; log error; show message "We were unable to confirm your payment. Please contact support with your registration code."

10. POST `/payment/webhook/paystack` — webhook endpoint:
    - Read raw request body.
    - Verify signature.
    - Verify transaction server-side.
    - Apply idempotent confirmation.
    - Return 200 only after safe processing.

11. POST `/payment/webhook/flutterwave` — stub or full webhook endpoint following the same pattern.

12. Payment retry flow: user can retry from the payment page when registration is in a payable state.

Business rules:
- A registration can have multiple payment attempts; only one successful payment confirms it.
- Payment amount and currency must match registration amount and currency.
- Late failed webhook events must not downgrade paid registrations.
- Duplicate webhook or callback processing must not resend confirmation emails.
- If payment fails, keep registration payable unless manually cancelled.

Security requirements:
- Read webhook raw request body; never parse before signature verification.
- Verify gateway signature before processing webhook.
- Never trust frontend status.
- Never expose payment secret keys.
- Hide gateway error details from users; log server-side.

Tests:
- Payment initialization creates payment record.
- Callback verifies successful payment and marks registration paid inside a transaction.
- Callback rolls back if transaction update fails.
- Failed verification does not mark paid.
- Gateway timeout shows correct user-facing message without changing registration status.
- Webhook rejects invalid signature.
- Duplicate successful webhook is idempotent.
- Paid registration is not downgraded by late failure event.
- Payment page displays all trust indicators.
```

### Done When

- Test payment can be initialized.
- Successful verified payment marks registration paid inside a database transaction.
- Payment page shows SSL notice, gateway branding, support contact, and refund policy notice.
- Failed payment can be retried.
- Gateway timeout shows a user-friendly message without corrupting registration status.
- Webhook processing is secure and idempotent.
- WhatsApp support CTA appears on payment page.

## 8. Phase 4 Prompt: Confirmation, Notifications, And Email Queue

### Goal

Show clear confirmation to paid attendees, implement the asynchronous email queue with retry logic, send all notifications through the queue, and reveal the WhatsApp community CTA only after successful payment.

### Prompt

```text
Implement Phase 4 for Faith & Fitness Rally Lagos: confirmation, notifications, and email queue.

All email delivery must be asynchronous. Never call the mail adapter directly from a controller or payment callback — always write to the email queue.

Required deliverables:
1. GET `/registration/success/{registrationCode}` — confirmation page with:
   - Success heading.
   - Participant name, package, amount paid, payment status, registration code.
   - Event date, time, and venue.
   - WhatsApp community CTA (join group link — visible only for `paid` or `checked_in` status).
   - WhatsApp support CTA for any issues.
   - Email confirmation notice ("A confirmation email has been sent to your address").
   - Registration code styled for easy tap-to-copy on mobile.

2. `EmailQueueService`:
   - `dispatch(string $jobType, array $payload, ?DateTime $scheduledAt = null): void`
   - Writes a record to `email_jobs` with status `pending`.
   - Accepts job types: `registration_confirmation`, `admin_new_registration`, `payment_failure_alert`, `sponsor_enquiry_notification`.
   - Never sends email directly.

3. `NotificationService` — called only by the queue worker, not directly by controllers:
   - `sendRegistrationConfirmation(array $payload): void`
   - `sendAdminRegistrationAlert(array $payload): void`
   - `sendPaymentFailureAlert(array $payload): void`
   - `sendSponsorEnquiryNotification(array $payload): void`

4. Mail adapter using PHPMailer or configured transactional provider.

5. Email templates under `resources/views/emails/`:
   - `registration-confirmation.php` — full name, package, amount paid, registration code, event date/time/venue, WhatsApp group link, preparation guidance, organizer contact.
   - `admin-new-registration.php`
   - `payment-failure-alert.php`
   - `sponsor-enquiry.php`

6. Queue worker CLI command (`php queue:work` or equivalent):
   - Polls `email_jobs` for pending jobs where `scheduled_at <= NOW()`.
   - Marks job `processing` before attempting delivery.
   - On success: marks job `sent`.
   - On failure: increments `attempts`; if `attempts >= max_attempts`, marks job `failed` and records `error_message`.
   - Idempotent: safe to restart; stale `processing` jobs reset after configurable timeout.

7. Integration with Phase 3: replace any inline email calls in `PaymentService` callback/webhook handling with `EmailQueueService::dispatch()`.

8. Integration with Phase 2: add email dispatch for sponsor enquiry submission.

Rules:
- Do not show WhatsApp group URL to registrations without `paid` or `checked_in` status.
- Email queue failure must not affect the payment confirmation transaction or registration status.
- Confirmation page is the source of truth for attendees.
- Log all queue worker activity (job start, success, failure) to the application log.

Tests:
- Confirmation page rejects unpaid registration (shows retry or pending state, not success).
- Paid registration sees WhatsApp community CTA; unpaid does not.
- `EmailQueueService::dispatch()` writes a record to `email_jobs`; does not call `NotificationService` directly.
- Queue worker processes a pending job, calls `NotificationService`, and marks it `sent`.
- Queue worker increments `attempts` on failure and marks `failed` after `max_attempts`.
- Duplicate successful webhook does not dispatch duplicate confirmation email jobs.
- Queue worker restart does not redeliver already-sent jobs.
```

### Done When

- Paid attendee sees correct confirmation page with WhatsApp community CTA.
- WhatsApp community link is not shown to unpaid registrations.
- Confirmation email job is written to `email_jobs` on successful payment, not sent inline.
- Queue worker processes and delivers the email.
- Failed jobs are retried up to `max_attempts` and then marked `failed` with error details.
- Email delivery failure does not affect registration or payment state.

## 9. Phase 5 Prompt: Admin Dashboard

### Goal

Implement admin authentication, role-based access, dashboard metrics, analytics widgets, registration and payment management with role-aware field visibility, sponsor management with interest type, media management, lead capture, audit log viewer, and CSV export.

### Prompt

```text
Implement Phase 5 for Faith & Fitness Rally Lagos: admin dashboard.

Use session-based authentication and role-based authorization. All critical admin actions must write an audit log entry. Sensitive registration fields must be hidden from `checkin_staff` at the repository/service layer, not only in views.

Required deliverables:

Authentication:
1. GET `/admin/login` — login page.
2. POST `/admin/login` — authenticate, regenerate session ID, store role in session, write audit log.
3. POST `/admin/logout` — destroy session, write audit log.
4. `password_hash()` and `password_verify()` for credential management.
5. Login rate limiting.
6. Auth middleware for all admin routes.
7. Role middleware for `super_admin`, `event_manager`, and `checkin_staff`.

Dashboard:
8. GET `/admin/dashboard` with:
   - Operational metric cards: total registrations, paid registrations, pending payments, failed payments, total revenue, Regular pass count, Premium pass count, sponsor enquiries, check-ins if enabled, failed email jobs count.
   - Analytics widgets computed by `AnalyticsService`:
     - Registration conversion rate: paid / total registrations as a percentage.
     - Abandoned registrations: count and list of registrations in `pending_payment` or `payment_processing` older than 24 hours.
     - Payment success rate: successful payments / total payment attempts as a percentage.
   - Charts: registrations over time, package split, payment status split.
   - Launch readiness checklist (see Phase 6 for details).

Registration management:
9. GET `/admin/registrations` — list with search (name, email, phone, code), filter by status and package, date range, pagination, status badges, CSV export link.
10. GET `/admin/registrations/{id}` — detail page:
    - For `super_admin` and `event_manager`: show all fields including `medical_note` and `emergency_contact` using `RegistrationRepository::findWithSensitiveFields()`.
    - For `checkin_staff`: use `RegistrationRepository::findWithoutSensitiveFields()`.
    - Show payment attempts.
    - Manual check-in action if staff role allows.
11. POST `/admin/registrations/{id}/status` — manual status update (audited).
12. POST `/admin/registrations/{id}/check-in` — manual check-in (audited).

Payment management:
13. GET `/admin/payments` — payment transaction list.

Sponsor management:
14. GET `/admin/sponsors` — sponsor enquiry list with filter by status and interest type (financial_sponsor, product_sponsor, fitness_partner, media_partner).
15. POST `/admin/sponsors/{id}/status` — update lead status (audited).

Settings and content management:
16. GET/POST `/admin/settings` — event settings (audited on save).
17. GET/POST `/admin/tickets` — ticket package management (audited on create/update/toggle).
18. GET/POST `/admin/faqs` — FAQ management.
19. GET/POST `/admin/testimonials` — testimonial management.

Media management:
20. GET `/admin/media` — list media items with preview, type badge, active status, and sort order.
21. POST `/admin/media` — create media item (audited).
22. POST `/admin/media/{id}` — update media item (audited).
23. POST `/admin/media/{id}/delete` — delete media item (audited); `MediaService` must check active/inactive state before allowing deletion of in-use items if business rules require.

Lead capture:
24. GET `/admin/leads` — paginated list of captured leads (email, WhatsApp number, date).
25. GET `/admin/leads/export.csv` — CSV export of lead capture records (audited).

Export:
26. GET `/admin/export/registrations.csv` — role-aware CSV export:
    - For `super_admin` and `event_manager`: include all fields.
    - For `checkin_staff`: exclude `medical_note` and `emergency_contact`.
    - All exports write an audit log entry.

Audit logs:
27. GET `/admin/audit-logs` — paginated read-only log viewer with filter by user, action, and date range.

Failed email jobs:
28. Display failed email job count on dashboard. Optionally provide a list view at `/admin/email-jobs` showing failed jobs with job type, error, and attempt count.

`AuditLogService` or `AuditLogRepository` must log:
- Admin login success and failure.
- Admin logout.
- Settings update.
- Ticket package create, update, activate, deactivate.
- Registration manual status update.
- Manual check-in.
- CSV export (registrations and leads).
- Sponsor status update.
- Media item create, update, delete.
Each entry captures: user_id, action, entity_type, entity_id, ip_address, user_agent, metadata, created_at.

Security requirements:
- CSRF on all admin forms.
- Role checks on all admin actions.
- `checkin_staff` can only search, view (without sensitive fields), and check in.
- Escape all admin table output.
- Confirm destructive actions.

Tests:
- Admin can log in with valid credentials; audit log is written.
- Invalid login is rejected and rate-limited.
- Unauthenticated users cannot access admin dashboard.
- `checkin_staff` cannot access settings, media, or leads pages.
- `checkin_staff` registration detail does not include `medical_note` or `emergency_contact`.
- CSV export for `checkin_staff` excludes sensitive fields.
- CSV export writes audit log entry.
- Settings update writes audit log entry.
- Analytics conversion rate and payment success rate compute correctly against seeded data.
- Media item create, update, delete write audit log entries.
```

### Done When

- Admin can manage event operations without database access.
- Roles are enforced throughout; sensitive fields are hidden from `checkin_staff` at the data layer.
- All critical actions write audit log entries.
- Analytics widgets display correct metrics.
- Media items can be created, updated, reordered, and deleted.
- Lead capture list is viewable and exportable.
- Failed email job count is visible on dashboard.
- CSV export excludes sensitive fields for restricted roles and is audited.

## 10. Phase 6 Prompt: Analytics And Operational Reporting

### Goal

Complete the analytics dashboard widgets, add launch readiness indicators, and add payment health monitoring. All metrics must derive from the existing database without requiring external analytics tools.

### Prompt

```text
Implement Phase 6 for Faith & Fitness Rally Lagos: analytics and operational reporting.

Keep analytics privacy-aware and avoid exposing sensitive attendee or payment data.

Required deliverables:
1. `AnalyticsService` with efficient, indexed queries:
   - `getConversionRate(): float` — paid registrations / total registrations * 100.
   - `getAbandonedRegistrations(int $ageInHours = 24): array` — registrations with status `pending_payment` or `payment_processing` older than the threshold.
   - `getPaymentSuccessRate(): float` — payments with status `success` / total payment attempts * 100.
   - `getPackageSplit(): array` — count of paid registrations per package.
   - `getSponsorEnquirySplit(): array` — count of enquiries per status.
   - `getRegistrationsOverTime(int $days = 30): array` — daily registration counts.

2. Admin dashboard analytics widget cards (already wired in Phase 5):
   - Registration conversion rate with percentage and trend.
   - Abandoned registrations count with link to filtered registration list.
   - Payment success rate with percentage.

3. Launch readiness checklist on the admin dashboard:
   - Event date configured.
   - Event time configured.
   - Venue configured.
   - Regular price set (NGN 3,500).
   - Premium price set (NGN 9,500).
   - Paystack keys configured.
   - Paystack webhook secret configured.
   - WhatsApp group URL configured.
   - WhatsApp support number configured.
   - Mail host configured.
   - Admin notification email configured.
   - Privacy policy page has real content (not placeholder).
   - HTTPS enabled when `APP_ENV=production`.
   - Database backup procedure acknowledged (manual admin checkbox or config flag).

4. Payment health indicator on dashboard:
   - Flag if failed payment count in last 24 hours exceeds a configurable threshold.
   - Flag if pending payment count older than 2 hours exceeds a configurable threshold.

5. Client-side analytics event hooks (lightweight, no PII):
   - Homepage view.
   - Register CTA click.
   - Sponsor CTA click.
   - Registration form start.
   - Registration submit.
   - Payment initialize.
   - Payment success.
   - Payment failure.
   - WhatsApp CTA click (community and support buttons separately).
   - Sponsor enquiry submit.
   - Lead capture submit.
   Hook these to a configurable provider (Google Analytics 4 or similar) using `data-analytics` attributes so the provider can be swapped or disabled without code changes.

Quality requirements:
- Do not send PII to client-side analytics providers.
- Cache analytics metrics for short intervals (60–120 seconds) to prevent repeated heavy queries.
- Label any estimate or projection clearly.
- All analytics queries must use indexed columns and avoid full table scans.

Tests:
- Readiness checklist correctly flags missing config values.
- Conversion rate returns 0 when no paid registrations exist.
- Payment success rate returns 100 when all payments succeeded.
- Abandoned registration query excludes paid registrations.
- Analytics hooks do not break forms if provider is unavailable or blocked.
```

### Done When

- Admin can see registration conversion rate, abandoned registrations, and payment success rate.
- Launch readiness checklist flags all missing configuration.
- Payment health indicators alert on abnormal failure or pending volume.
- Analytics event hooks fire without PII.
- Missing launch items are displayed with recommended actions.

## 11. Phase 7 Prompt: QA, Security, And Launch

### Goal

Harden the application for production, verify the full end-to-end flow, complete data privacy compliance, test backup and restoration, and prepare deployment.

### Prompt

```text
Implement Phase 7 for Faith & Fitness Rally Lagos: QA, security hardening, and launch preparation.

Audit the full application against `docs/PROJECT-BLUEPRINT.md` sections 13 (Security And Privacy Requirements) and 20 (Launch Checklist).

Required deliverables:
1. Production `.env.example` reviewed; all required variables documented including Flutterwave, WhatsApp support number, queue config, and privacy policy version.
2. `APP_DEBUG=false` enforced in production config check.
3. HTTPS enforcement strategy documented and implemented.
4. Secure cookie flags review.
5. CSRF coverage review across all public and admin forms.
6. Rate limiting coverage review.
7. Admin authorization coverage review.
8. Role-based field visibility verification at service/repository layer (not only view layer).
9. Payment webhook signature verification review.
10. Payment idempotency review.
11. SQL injection sanity check.
12. XSS and output escaping sanity check.
13. Error page and logging review.
14. Audit log coverage check: verify all actions listed in `docs/PRD.md` section 7.6 are logged.
15. Sensitive field exclusion check: verify `checkin_staff` CSV export and detail view exclude `medical_note` and `emergency_contact`.
16. Privacy consent check: verify `privacy_consent_at` is populated on all paid registration records.
17. Disaster recovery documentation: write or verify `docs/DISASTER-RECOVERY-RUNBOOK.md` containing:
    - Daily backup procedure and storage location.
    - Steps to restore the database from the most recent backup.
    - Manual payment reconciliation procedure for gateway outages.
    - Operational response steps for Paystack downtime and Flutterwave downtime.
18. NDPR compliance checklist:
    - Privacy Policy page contains real content.
    - Consent is captured with timestamp and policy version.
    - Data minimization is applied (no unnecessary fields collected).
    - Data subject access/deletion request procedure is documented.
19. Database backup test: perform a test backup and restore to confirm recoverability.
20. Deployment checklist.
21. Final test run with all tests passing.
22. README updates with local setup, test, deploy, queue worker setup, and admin bootstrap instructions.

Manual QA checklist:
- Landing page: mobile and desktop, floating WhatsApp button visible, media section conditional render.
- Pre-launch lead capture page: form submission and success state.
- Privacy Policy page: renders with real content.
- Registration form: validation, duplicate email warning, duplicate phone warning, privacy consent checkbox, preserved values after error.
- Registration: successful submission redirects to payment page.
- Payment page: trust indicators visible (SSL notice, gateway branding, support contact, refund policy).
- Payment page: WhatsApp support CTA visible.
- Payment initialize: redirects to gateway checkout.
- Payment success callback: marks paid, queues emails, redirects to confirmation.
- Payment failure callback: shows retry, does not change registration status.
- Payment gateway timeout: shows user-friendly message, does not change status.
- Duplicate webhook: idempotent, no duplicate email jobs created.
- Confirmation page: WhatsApp community CTA visible only for paid registrations; registration code copyable.
- Email queue: confirmation email delivered after worker processes job.
- Sponsor enquiry: form with interest type submits correctly.
- Admin login: rate limiting, audit log written.
- Admin dashboard: analytics widgets show correct values; launch checklist flags correctly.
- Admin registration list: search, filters, and pagination work.
- Admin registration detail: `checkin_staff` cannot see sensitive fields.
- Admin CSV export: `checkin_staff` export excludes sensitive fields; audit log written.
- Admin media management: create, reorder, activate, delete; media section renders on landing page.
- Admin lead capture list: entries visible and exportable.
- Admin audit log viewer: entries visible and filterable.
- Accessibility sanity check: keyboard navigation, visible focus states, correct heading hierarchy.
- SEO metadata and Event schema present and correct.

Security checklist:
- `.env` not committed.
- No secrets in repository.
- Production errors hidden.
- Passwords hashed.
- Sessions secure (HttpOnly, Secure, SameSite flags).
- Webhook signature verified before processing.
- Payment verified server-side only.
- Admin roles enforced.
- Sensitive fields excluded from restricted-role data access.
- CSRF tokens present on all state-changing forms.

Verification:
- Run all automated tests.
- Run PHP syntax checks.
- Run frontend build/check if applicable.
- Document any production-only checks that cannot run locally.
```

### Done When

- Full registration → payment → confirmation → email queue flow passes.
- Admin operations pass including role restrictions and field visibility.
- Security checklist passes.
- Privacy consent and NDPR requirements are met.
- Disaster recovery runbook is complete.
- Backup restoration test is complete.
- Deployment checklist is complete.

## 12. Phase 8 Prompt: Post-MVP Enhancements

### Goal

Add future features only after the MVP is stable in production.

### Prompt

```text
Plan and implement one post-MVP enhancement for Faith & Fitness Rally Lagos.

Before coding, inspect production feedback, MVP metrics, and current docs. Select only one enhancement per implementation cycle.

Available enhancements (recommended order):
1. QR code check-in.
2. WhatsApp Business API automated messaging (reminders, confirmations, broadcasts).
3. Group registration.
4. Coupon and discount codes.
5. Referral tracking.
6. Advanced sponsor CRM with package management.
7. Advanced media gallery management.
8. Blog or event updates.
9. Multi-event support.
10. Full external analytics integration (Google Analytics 4 or equivalent).
11. Native mobile companion app.

For the selected enhancement:
1. Write a short mini-PRD.
2. Identify schema changes and new migrations.
3. Identify routes, controllers, services, and repositories.
4. Identify UI changes.
5. Identify security and privacy risks.
6. Identify tests.
7. Implement behind a feature flag or clear admin setting where appropriate.
8. Ensure all email delivery still goes through `EmailQueueService`.
9. Ensure all new admin actions write audit log entries.
10. Update relevant docs.

Do not refactor unrelated MVP code unless necessary for the selected enhancement.
```

### Done When

- One enhancement is implemented and tested.
- Existing MVP behavior still passes all tests.
- Documentation is updated.
- Email queue and audit log integration are maintained.

## 13. Specialized Prompts

### Code Review Prompt

```text
Review the Faith & Fitness Rally Lagos codebase for bugs, security issues, payment risks, data integrity problems, privacy violations, missing tests, and UX regressions.

Focus on:
- Registration validation including duplicate detection.
- Privacy consent capture and storage.
- Payment verification and idempotency.
- Database transaction boundaries.
- Webhook signature handling.
- Email queue correctness (no inline sends; proper retry logic).
- Admin authorization and role-based field visibility.
- Sensitive field exclusion for restricted roles.
- CSRF and rate limiting.
- Output escaping.
- Database constraints and foreign keys.
- CSV export safety and field exclusion.
- Audit log coverage.
- WhatsApp link correctness and security.
- Mobile form usability.

Return findings ordered by severity with file and line references. If no issues are found, say so and list residual risks.
```

### Payment Debug Prompt

```text
Debug the Faith & Fitness Rally Lagos payment flow.

Inspect:
- Payment initialization request and gateway call.
- Payment record creation.
- Paystack reference generation.
- Callback handling and transaction management.
- Webhook signature verification.
- Server-side verification request and timeout handling.
- Amount and currency checks.
- Idempotent confirmation logic.
- Registration status transitions.
- Email queue dispatch (confirm job is written to `email_jobs`, not sent inline).
- Failure-state handling for gateway downtime and timeouts.

Do not mark a registration paid unless gateway verification succeeds server-side inside a successful database transaction.
```

### Email Queue Debug Prompt

```text
Debug the Faith & Fitness Rally Lagos email queue.

Inspect:
- `EmailQueueService::dispatch()` — confirm it writes to `email_jobs` and does not call `NotificationService` directly.
- `email_jobs` table — check status of pending, processing, sent, and failed records.
- Queue worker — confirm it polls correctly, marks jobs `processing` before attempting, and marks `sent` or `failed` after.
- Retry logic — confirm `attempts` increments and `failed_at` is set after `max_attempts`.
- Stale `processing` jobs — confirm worker resets them after timeout.
- Mail adapter — test SMTP connectivity and credentials.
- Email templates — confirm they render correctly with the provided payload.

Report the current state of the queue, any stuck jobs, and the corrective action taken.
```

### Duplicate Registration Debug Prompt

```text
Debug duplicate registration detection in Faith & Fitness Rally Lagos.

Inspect:
- `RegistrationRepository::existsByEmail()` and `existsByPhone()` — confirm they query correctly and return accurate results.
- `RegistrationService::checkDuplicate()` — confirm it calls both checks and returns the correct response.
- POST `/register/check-duplicate` — confirm it returns the duplicate warning JSON response.
- Registration form — confirm the frontend duplicate check fires on email and phone field blur.
- Server-side duplicate detection on POST `/register` — confirm it runs even if the frontend check is skipped.
- Duplicate warning UX — confirm the confirmation prompt must be explicitly dismissed before the form can be submitted.

Report any case where a duplicate registration was created without a warning.
```

### Mobile UX Audit Prompt

```text
Audit the Faith & Fitness Rally Lagos public website on mobile.

Check:
- Header and menu visibility and usability.
- Hero copy fit and CTA button size.
- No horizontal scrolling on any page.
- Floating WhatsApp button: visible, not overlapping interactive elements, links correctly.
- Registration form: field sizing, duplicate warning visibility, privacy consent checkbox, inline validation messages, loading states.
- Payment page: trust indicators visible, WhatsApp support CTA visible.
- Confirmation page: WhatsApp community CTA visible and distinct from support CTA, registration code copyable.
- Pre-launch lead capture page: form usability and success state.
- Media section: embeds load and play correctly on mobile.
- FAQ accordion: keyboard and touch accessible.

Fix layout issues using mobile-first CSS and report what was changed.
```

### Security Hardening Prompt

```text
Harden the Faith & Fitness Rally Lagos application.

Review and improve:
- `.env` handling; no secrets in repository.
- Production error handling; no stack traces exposed.
- HTTPS enforcement.
- CSRF coverage on all state-changing forms including admin and public.
- Session cookie flags (HttpOnly, Secure, SameSite).
- Password hashing.
- Login rate limiting.
- Public form rate limiting (registration, lead capture, contact, sponsor enquiry).
- Admin role middleware coverage.
- SQL query bindings; no string interpolation in queries.
- Output escaping in all views.
- Payment webhook signature verification.
- Payment amount and currency validation.
- Sensitive field access controls at repository/service layer.
- Audit log coverage for all critical admin actions listed in `docs/PRD.md` section 7.6.
- Privacy consent timestamp captured on all registrations.

Add or update tests where possible. Report any gap found.
```

### Data Privacy Audit Prompt

```text
Audit the Faith & Fitness Rally Lagos platform for data privacy compliance (NDPR).

Inspect:
- Privacy Policy page: confirm real content is present at `/privacy-policy`.
- Consent capture: confirm `privacy_consent_at` and `PRIVACY_POLICY_VERSION` are recorded on every registration.
- Sensitive field access: confirm `medical_note` and `emergency_contact` are excluded from `checkin_staff` views, API responses, and CSV exports at the service/repository layer.
- Data minimization: confirm only necessary fields are collected.
- Email queue payloads: confirm no unnecessary PII is stored in the `email_jobs` payload.
- Audit log: confirm sensitive field values are not stored in audit log metadata.
- Data retention: confirm retention policy is documented and there is a procedure for handling data subject access and deletion requests.

Report any violation and the corrective action required.
```

### Disaster Recovery Verification Prompt

```text
Verify disaster recovery readiness for Faith & Fitness Rally Lagos.

Perform the following checks:
1. Confirm `docs/DISASTER-RECOVERY-RUNBOOK.md` exists and covers:
   - Daily backup procedure and storage location.
   - Database restoration steps from most recent backup.
   - Manual payment reconciliation procedure for gateway outages.
   - Operational response for Paystack downtime.
   - Operational response for Flutterwave downtime.
2. Execute a test backup using the documented procedure.
3. Restore the test backup to a separate database and verify table counts match.
4. Confirm backup files are stored separately from the application server.
5. Confirm the restoration test result and date are recorded.

Report the result of each step and any gap found.
```

## 14. Suggested Implementation Order

Run phases in this order:

1. Phase 0: Confirmation And Project Setup.
2. Phase 1: UI Foundation And Landing Page.
3. Phase 2: Database And Registration.
4. Phase 3: Payment Integration.
5. Phase 4: Confirmation, Notifications, And Email Queue.
6. Phase 5: Admin Dashboard.
7. Phase 6: Analytics And Operational Reporting.
8. Phase 7: QA, Security, And Launch.
9. Phase 8: Post-MVP Enhancements.

Do not proceed to a later phase if the previous phase has unresolved security, payment, data integrity, or privacy issues.

## 15. Client Confirmation Prompt

Use this prompt when client information is missing:

```text
Before implementation or launch, confirm the following Faith & Fitness Rally Lagos details:

1. Final event date.
2. Final event time.
3. Final venue.
4. Regular Pass price (documented as NGN 3,500 — confirm or update).
5. Premium Pass price (documented as NGN 9,500 — confirm or update).
6. Contact phone number (for public display and payment trust indicator).
7. Contact email address.
8. WhatsApp community group link (revealed to paid attendees only).
9. WhatsApp support number (for floating button and support CTAs across the site).
10. Paystack as primary gateway — confirm live key availability.
11. Flutterwave as fallback — confirm whether to activate or leave as stub.
12. Sponsor package details and interest type categories.
13. Parking details for FAQ.
14. Event logo and brand colors.
15. Confirmation email wording and preparation guidance.
16. Privacy policy content (must be provided by client or legal counsel before launch).
17. Refund and cancellation policy statement (one sentence for payment page).
18. Whether pre-launch lead capture mode is needed before registration opens.
19. Whether attendee check-in is required in MVP.
20. Whether group registration is required in MVP.
21. Social media links for footer.
```

## 16. Final Launch Prompt

Use this when all phases are complete:

```text
Prepare Faith & Fitness Rally Lagos for production launch.

Perform a final launch audit:
1. Read all docs in `docs/` including the disaster recovery runbook.
2. Check git status; confirm no secrets are committed.
3. Run all automated tests.
4. Run PHP syntax checks.
5. Run frontend build/check if applicable.
6. Verify `.env.example` is complete including WHATSAPP_SUPPORT_NUMBER, Flutterwave keys, queue config, and PRIVACY_POLICY_VERSION.
7. Verify no secrets are hardcoded.
8. Verify production launch checklist from `docs/PROJECT-BLUEPRINT.md` section 20.
9. Verify registration flow end to end including duplicate detection and privacy consent.
10. Verify Paystack test or live flow as configured.
11. Verify payment page displays all trust indicators.
12. Verify floating WhatsApp button is present on all public pages.
13. Verify webhook handling and idempotency.
14. Verify email queue worker is running and delivers confirmation email.
15. Verify admin login, audit log, and CSV export with role restrictions.
16. Verify analytics widgets show correct values.
17. Verify `checkin_staff` cannot see sensitive fields.
18. Verify privacy policy page has real content and consent is recorded.
19. Verify disaster recovery backup procedure and confirm restoration test was completed.
20. Verify mobile and desktop UI end to end.
21. Produce a concise launch readiness report including any open items.

Do not deploy unless the user explicitly asks you to deploy.
```
