# Backend Design Flow: Faith & Fitness Rally Lagos

## 1. Backend Stack

- PHP 8+.
- PSR-4 autoloading.
- PSR-12 coding style.
- Custom MVC or Laravel-style modular MVC.
- MySQL/MariaDB with InnoDB.
- `vlucas/phpdotenv` for environment configuration.
- PHPMailer or transactional mail provider.
- Paystack payment gateway.
- Session-based admin authentication.
- PHPUnit or Pest for automated tests.
- GitHub Actions or equivalent CI/CD runner.

## 2. Backend Principles

- Thin controllers.
- Service-based business logic.
- Repository pattern for data access.
- Dependency injection.
- Middleware for auth, CSRF, rate limiting, and role checks.
- Structured JSON responses for AJAX/API endpoints.
- Server-side validation for every form.
- Idempotent payment confirmation.

## 3. Route Groups

### Public Web Routes

| Method | Route | Controller | Purpose |
|---|---|---|---|
| GET | `/` | `HomeController@index` | Landing page |
| GET | `/register` | `RegistrationController@create` | Registration form |
| POST | `/register` | `RegistrationController@store` | Submit registration |
| POST | `/register/check-duplicate` | `RegistrationController@checkDuplicate` | Check duplicate email/phone |
| GET | `/payment/{registrationCode}` | `PaymentController@show` | Payment page |
| POST | `/payment/initialize` | `PaymentController@initialize` | Initialize payment |
| GET | `/payment/callback` | `PaymentController@callback` | Gateway callback |
| POST | `/payment/webhook/paystack` | `PaymentWebhookController@paystack` | Paystack webhook |
| POST | `/payment/webhook/flutterwave` | `PaymentWebhookController@flutterwave` | Flutterwave webhook |
| GET | `/registration/success/{registrationCode}` | `RegistrationController@success` | Confirmation page |
| POST | `/sponsor-enquiry` | `SponsorEnquiryController@store` | Sponsor enquiry |
| POST | `/contact` | `ContactController@store` | Contact form |
| GET | `/pre-launch` | `LeadCaptureController@show` | Pre-launch lead capture form |
| POST | `/pre-launch` | `LeadCaptureController@store` | Submit lead capture |
| GET | `/privacy-policy` | `PageController@privacyPolicy` | Privacy policy page |

### Admin Routes

| Method | Route | Controller | Purpose |
|---|---|---|---|
| GET | `/admin/login` | `Admin\AuthController@showLogin` | Login form |
| POST | `/admin/login` | `Admin\AuthController@login` | Authenticate |
| POST | `/admin/logout` | `Admin\AuthController@logout` | Logout |
| GET | `/admin/dashboard` | `Admin\DashboardController@index` | Dashboard |
| GET | `/admin/registrations` | `Admin\RegistrationController@index` | Registration list |
| GET | `/admin/registrations/{id}` | `Admin\RegistrationController@show` | Registration detail |
| POST | `/admin/registrations/{id}/check-in` | `Admin\RegistrationController@checkIn` | Manual check-in |
| GET | `/admin/payments` | `Admin\PaymentController@index` | Payment list |
| GET | `/admin/sponsors` | `Admin\SponsorController@index` | Sponsor leads |
| POST | `/admin/sponsors/{id}/status` | `Admin\SponsorController@updateStatus` | Update lead |
| GET/POST | `/admin/settings` | `Admin\SettingsController` | Event settings |
| GET/POST | `/admin/tickets` | `Admin\TicketPackageController` | Tickets |
| GET/POST | `/admin/faqs` | `Admin\FaqController` | FAQs |
| GET/POST | `/admin/testimonials` | `Admin\TestimonialController` | Testimonials |
| GET | `/admin/export/registrations.csv` | `Admin\ExportController@registrations` | CSV export |
| GET/POST | `/admin/media` | `Admin\MediaController` | Media items |
| GET | `/admin/leads` | `Admin\LeadCaptureController@index` | Lead capture list |
| GET | `/admin/leads/export.csv` | `Admin\LeadCaptureController@export` | Lead CSV export |
| GET | `/admin/audit-logs` | `Admin\AuditLogController@index` | Audit log viewer |
| GET | `/admin/analytics` | `Admin\AnalyticsController@index` | Analytics widgets |

## 4. Registration Flow

1. User submits registration form.
2. `CsrfMiddleware` validates token.
3. `RegistrationRequestValidator` validates input.
4. `RegistrationService` checks for duplicate email registration.
5. `RegistrationService` checks for duplicate phone registration.
6. If duplicate is found, return a duplicate warning response; the frontend must display a confirmation prompt before the user can proceed.
7. `TicketPackageRepository` confirms package exists and is active.
8. `PrivacyConsentService` records consent timestamp.
9. `RegistrationService` creates registration with `pending_payment` inside a database transaction.
10. Registration code is generated.
11. User is redirected to payment page or payment initialization begins.

Important rules:
- Copy ticket price to registration amount at creation time.
- Do not rely on submitted amount from frontend.
- A confirmed duplicate (same email or phone with a `paid` status) must show a strong warning and require explicit user confirmation.
- An unpaid duplicate may be allowed to continue payment using the existing registration code.
- Duplicate detection must run server-side on every submission; frontend duplicate check via `/register/check-duplicate` is supplementary.
- Registration and its initial payment record must be created in a single database transaction.

## 4a. Lead Capture Flow

1. Visitor lands on `/pre-launch` when `event_settings.sales_status` is `pre_launch`.
2. User submits email and WhatsApp number.
3. `CsrfMiddleware` validates token.
4. `LeadCaptureRequestValidator` validates input.
5. `LeadCaptureService` stores the record.
6. System shows a success acknowledgement without revealing whether the email already exists.
7. Admin can view and export leads from `/admin/leads`.

## 5. Payment Initialization Flow

1. User opens payment page.
2. System loads registration by code.
3. System checks registration can be paid.
4. `PaymentService` creates payment record with unique reference.
5. `PaystackGateway` initializes checkout.
6. Payment record stores authorization URL.
7. User is redirected to Paystack checkout.

## 6. Payment Callback Flow

1. Paystack redirects to `/payment/callback?reference=...`.
2. System loads payment by reference.
3. `PaymentService` verifies payment through Paystack API.
4. If successful (all steps in a database transaction):
   - Mark payment `success`.
   - Mark registration `paid`.
   - Set `paid_at`.
   - Queue participant confirmation email via `EmailQueueService`.
   - Queue admin notification email via `EmailQueueService`.
   - Redirect to confirmation page.
5. If failed:
   - Mark payment `failed`.
   - Keep registration payable.
   - Log failure with reference, error, and timestamp.
   - Redirect to retry page with a user-friendly message and support contact.
6. If Paystack API is unreachable (timeout or network error):
   - Log the failure.
   - Do not change registration status.
   - Show a user-facing message: "We were unable to confirm your payment. Please contact support with your registration code."
   - Leave registration in `payment_processing` state for manual reconciliation.

## 7. Webhook Flow

1. Paystack sends webhook to `/payment/webhook/paystack`.
2. System reads raw request body.
3. System validates webhook signature.
4. System parses event.
5. System verifies transaction server-side using reference.
6. System applies idempotent payment confirmation.
7. System returns 200 only after safe processing.

Idempotency rules:
- If payment is already `success`, do not resend confirmation repeatedly.
- If registration is already `paid`, do not downgrade it because of late failed events.
- Log duplicate webhook events.

## 8. Admin Auth Flow

1. Admin submits email and password.
2. Rate limiter checks login attempts.
3. User is loaded by email.
4. Password is verified with `password_verify`.
5. Status must be `active`.
6. Session ID is regenerated.
7. Role is stored in session.
8. Login audit event is written.

## 9. API/JSON Response Shape

For AJAX endpoints:

```json
{
  "success": true,
  "message": "Registration created successfully.",
  "data": {
    "registration_code": "FFRL-2026-8K2Q9Z"
  }
}
```

Validation error:

```json
{
  "success": false,
  "message": "Please correct the highlighted fields.",
  "errors": {
    "email": ["Enter a valid email address."]
  }
}
```

## 10. Validation Classes

Recommended validators:
- `RegistrationRequestValidator`
- `DuplicateRegistrationValidator`
- `PaymentInitializeRequestValidator`
- `SponsorEnquiryRequestValidator`
- `ContactRequestValidator`
- `AdminLoginRequestValidator`
- `TicketPackageRequestValidator`
- `EventSettingsRequestValidator`
- `LeadCaptureRequestValidator`
- `MediaItemRequestValidator`

## 11. Services

### `RegistrationService`

Responsibilities:
- Create registration.
- Generate registration code.
- Update registration status.
- Mark check-in.
- Enforce registration business rules.

### `PaymentService`

Responsibilities:
- Create transaction.
- Initialize payment.
- Verify payment.
- Confirm payment idempotently.
- Handle callback and webhook outcomes.

### `NotificationService`

Responsibilities:
- Send participant confirmation email (called by queue worker).
- Send admin successful registration email (called by queue worker).
- Send sponsor enquiry notification (called by queue worker).
- Send payment failure alert where needed (called by queue worker).

### `EmailQueueService`

Responsibilities:
- Write email job records to the `email_jobs` table.
- Accept job type, payload, and optional scheduled time.
- Never send email directly; always defer to the queue worker.

### Queue Worker (`queue:work` CLI command or equivalent)

Responsibilities:
- Poll `email_jobs` for pending jobs where `scheduled_at <= NOW()`.
- Mark job as `processing` before attempting delivery.
- Call `NotificationService` to perform actual email delivery.
- On success, mark job `sent`.
- On failure, increment `attempts`; if `attempts >= max_attempts`, mark job `failed` and record `error_message`.
- Worker must be safe to restart; in-progress jobs left in `processing` state must be reset after a configurable timeout.

### `LeadCaptureService`

Responsibilities:
- Store email and WhatsApp number from the pre-launch form.
- Handle duplicate submissions gracefully (store or silently skip, do not expose enumeration information).
- Provide paginated list and CSV export for admin.

### `MediaService`

Responsibilities:
- Create, update, activate, deactivate, reorder, and delete media items.
- Return ordered active media items for public rendering.
- Write audit log entries for media mutations performed by admins.

### `AnalyticsService`

Responsibilities:
- Compute registration conversion rate: `paid registrations / registrations created`.
- Compute abandoned registrations: registrations with `pending_payment` or `payment_processing` status older than a configurable threshold.
- Compute payment success rate: `payments with status success / total payment attempts`.
- Return precomputed metrics for the admin dashboard without running expensive real-time queries on every page load.

### `ExportService`

Responsibilities:
- Stream CSV exports.
- Apply filters.
- Escape CSV values safely.
- Audit export action.

## 12. Error Handling

- Show friendly messages to users.
- Log technical details server-side.
- Hide stack traces in production.
- Return structured validation errors.
- For payment errors, show retry action and support contact.

## 13. Testing

Minimum test coverage:
- Registration validation.
- Registration creation.
- Duplicate email detection.
- Duplicate phone detection.
- Privacy consent capture.
- Payment initialization.
- Payment verification success.
- Payment verification failure.
- Payment gateway timeout handling.
- Webhook signature rejection.
- Idempotent duplicate webhook handling.
- Email job queuing (assert job record created, not email sent).
- Email queue worker delivery success and failure.
- Email queue worker retry and max-attempts exhaustion.
- Admin login.
- Role access checks.
- Sensitive field exclusion for `checkin_staff`.
- CSV export.
- Lead capture submission.
- Analytics metric computation.
- Media item CRUD.

## 14. CI/CD Flow

Recommended automation:
1. Install dependencies with `composer install --no-interaction --prefer-dist`.
2. Run PHP syntax checks across `app`, `config`, `routes`, `database`, and `tests`.
3. Run the automated test suite.
4. Build or verify frontend assets.
5. Deploy only from protected branches or tagged releases.
6. Run post-deployment smoke checks against `/`, `/register`, `/admin/login`, and payment callback health.

Deployment safeguards:
- Use CI/CD secrets for database, mail, and payment credentials.
- Run migrations only after a database backup.
- Keep production `APP_DEBUG=false`.
- Roll back code without deleting attendee or payment data.
