# Project Blueprint: Faith & Fitness Rally Lagos

## 1. Executive Summary

Faith & Fitness Rally Lagos is a mobile-first event website for promoting a Lagos-based community fitness and faith rally, collecting attendee registrations, processing ticket payments, confirming participants, and supporting event operations through an admin dashboard.

The first production release must prioritize conversion, payment reliability, attendee data security, mobile usability, and organizer visibility. The system should be simple enough for fast delivery while using architecture patterns that can support later enhancements such as QR check-in, group registration, coupons, media gallery, and multi-event support.

## 2. Source Of Truth

Primary source document:
- `C:\Users\CardinaPoints\Downloads\faith-fitness-rally-lagos-technical-brief.md`

Supporting project documents:
- `docs/PRD.md`
- `docs/MVP-SCOPE.md`
- `docs/SYSTEM-ARCHITECTURE.md`
- `docs/DATABASE-DESIGN.md`
- `docs/BACKEND-DESIGN-FLOW.md`
- `docs/FRONTEND-DESIGN-FLOW.md`
- `docs/IMPLEMENTATION-PHASES.md`
- `docs/AI-ASSISTANT-PROMPT.md`

Current template asset:
- `public/index.html`
- `public/assets/faith-fitness-hero.png`

## 3. Product Vision

Build a trusted event registration platform that helps visitors quickly understand the value of Faith & Fitness Rally Lagos, register from any device, pay securely, receive confirmation, and join the attendee community.

The product should feel energetic, uplifting, professional, and community-driven. Every public-facing page should guide users toward a clear next action: register, sponsor, contact, or confirm payment.

## 4. Business Objectives

1. Present Faith & Fitness Rally Lagos as professional, inspiring, and trustworthy.
2. Convert visitors into paid attendees with clear CTAs and a short registration flow.
3. Support Regular and Premium ticket packages.
4. Process secure online payments through Paystack first.
5. Verify all payments server-side before confirmation.
6. Send confirmation emails after successful payment.
7. Reveal the WhatsApp community CTA only to paid participants.
8. Capture sponsor and partner enquiries for organizer follow-up.
9. Provide an admin dashboard for registrations, payments, sponsors, ticket packages, event settings, exports, and launch readiness.
10. Establish a reusable codebase for future event editions.

## 5. MVP Scope

### Included

- Responsive landing page with media section, floating WhatsApp button, and privacy policy page.
- Pre-launch lead capture page.
- Event value proposition, schedule, tickets, FAQ, sponsor CTA, and footer.
- Registration form with required attendee details, duplicate detection, and privacy consent capture.
- Ticket package selection (Regular NGN 3,500; Premium NGN 9,500).
- Paystack payment initialization, callback, verification, and webhook processing.
- Payment page trust indicators (SSL notice, gateway branding, support contact, refund policy).
- Failure-state handling for gateway downtime, timeouts, and verification failures.
- Confirmation page with WhatsApp community CTA and support CTA.
- Participant and admin notification emails dispatched via asynchronous email queue.
- Email queue worker with retry and failure tracking.
- Paid-only WhatsApp community link.
- Sponsor enquiry form with sponsorship interest type field.
- Admin authentication.
- Admin dashboard operational metrics and analytics widgets.
- Registration and payment management with role-based field visibility.
- Sponsor enquiry management with interest type.
- Media item management.
- Lead capture list and export.
- CSV export with role-aware field exclusion.
- Audit log viewer.
- Event settings and ticket package management.
- FAQ and testimonial management.
- Security, validation, CSRF protection, rate limiting, and audit logging.
- CI checks for syntax, tests, and frontend asset verification.
- Disaster recovery backup procedure and runbook.

### Deferred

- Native mobile app.
- Multi-event management.
- Group registration.
- Coupon and discount codes.
- QR code check-in.
- WhatsApp Business API automated messaging.
- Advanced media gallery management.
- Blog or event updates.
- Advanced sponsor CRM.
- Referral tracking.
- Full external analytics integration.

## 6. Target Users

### Public Visitors

People interested in wellness, fitness, faith, networking, and Lagos community events.

Primary needs:
- Understand event date, time, venue, purpose, pricing, and benefits.
- Register quickly on mobile.
- Trust the payment process.
- Know what happens after payment.

### Paid Attendees

Registered participants with confirmed payment.

Primary needs:
- See registration code.
- Receive confirmation email.
- Access event details.
- Join the WhatsApp participant community.

### Sponsors And Partners

Organizations or individuals interested in supporting the event.

Primary needs:
- Understand sponsorship benefits.
- Submit enquiry details.
- Receive organizer follow-up.

### Admin Users

Event organizers, event managers, and check-in staff.

Primary needs:
- Manage event details.
- Monitor paid and pending registrations.
- Track revenue and package split.
- Export attendee data.
- Review sponsor enquiries.
- Resolve payment issues.
- Restrict access by role.

## 7. Recommended Technology Stack

### Backend

- PHP 8.2 or newer.
- PSR-4 autoloading.
- PSR-12 coding style.
- Custom MVC or Laravel-style modular MVC.
- RESTful JSON endpoints where needed.
- Service layer for business workflows.
- Repository layer for data access.
- Middleware for authentication, CSRF, rate limiting, authorization, and request handling.
- Dependency injection through a lightweight container or explicit constructor injection.

### Frontend

- HTML5.
- Tailwind CSS.
- JavaScript with Alpine.js for lightweight interactivity.
- AJAX for registration and sponsor forms where progressive enhancement improves UX.
- Server-rendered pages for SEO and speed.
- Lucide, Heroicons, or Font Awesome for icons.

### Database

- MySQL or MariaDB.
- InnoDB.
- Foreign keys enabled.
- `utf8mb4` character set.
- `DECIMAL(12,2)` for monetary amounts.

### Integrations

- Paystack as primary payment gateway.
- Flutterwave as optional future fallback.
- PHPMailer or transactional email provider.
- `.env` configuration through `vlucas/phpdotenv`.

### Delivery

- Composer for dependency management.
- PHPUnit or Pest for tests.
- GitHub Actions or equivalent CI/CD.
- Docker Compose for local development where useful.
- Shared hosting, VPS, or managed cloud for MVP deployment.

## 8. System Architecture

The application should run as a single PHP web application for MVP:

```mermaid
flowchart TD
    Visitor["Visitor / Attendee"] --> PublicUI["Public Web UI"]
    Admin["Admin User"] --> AdminUI["Admin Dashboard"]
    PublicUI --> Router["PHP Router"]
    AdminUI --> Router
    Router --> Middleware["Middleware"]
    Middleware --> Controllers["Controllers"]
    Controllers --> Validators["Request Validators"]
    Validators --> Services["Application Services"]
    Services --> Repositories["Repositories"]
    Repositories --> DB[("MySQL / MariaDB")]
    Services --> Payment["Payment Gateway Adapter"]
    Payment --> Paystack["Paystack API"]
    Paystack --> Webhook["Webhook Endpoint"]
    Webhook --> Services
    Services --> Mail["Notification Service"]
    Mail --> SMTP["SMTP / Transactional Email"]
```

### Layer Responsibilities

Presentation:
- Render public and admin pages.
- Keep forms accessible and mobile-friendly.
- Show validation, loading, empty, success, and error states.

Controllers:
- Accept HTTP requests.
- Call validators.
- Delegate work to services.
- Return views, redirects, or JSON.

Services:
- Own registration, payment, notification, export, ticket, sponsor, and admin workflows.
- Enforce business rules and idempotency.

Repositories:
- Isolate SQL queries and persistence.
- Use prepared statements or query builder bindings.

Infrastructure:
- Database connection.
- Payment gateway adapter.
- Mailer adapter.
- Logger.
- Cache.
- CSV writer.

## 9. Recommended Project Structure

```text
app/
  Controllers/
    Admin/
  Middleware/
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
docs/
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
  cache/
  logs/
tests/
  Feature/
  Unit/
.github/
  workflows/
.env.example
composer.json
docker-compose.yml
```

## 10. Core Public Flows

### Registration And Payment

1. Visitor lands on homepage.
2. Visitor reviews event details and packages.
3. Visitor submits registration form.
4. Server validates attendee and package data.
5. Server creates registration with `pending_payment`.
6. Server creates payment transaction with unique reference.
7. Server initializes Paystack checkout.
8. Visitor completes payment on gateway.
9. Gateway redirects to callback URL.
10. Server verifies payment by gateway reference.
11. Server marks payment `success` and registration `paid`.
12. Server sends confirmation email.
13. Server shows confirmation page.
14. Paid attendee sees WhatsApp community CTA.

### Sponsor Enquiry

1. Visitor opens sponsor section.
2. Visitor submits organization and contact details.
3. Server validates and stores enquiry.
4. System shows success message.
5. Admin receives notification email.
6. Admin updates enquiry status from dashboard.

### Payment Retry

1. User opens payment page with registration code.
2. System checks registration status.
3. If not paid or cancelled, user can retry payment.
4. New payment transaction is created for the retry.
5. Successful retry confirms the same registration.

## 11. Admin Flows

### Authentication

- Email and password login.
- Password verification through `password_verify()`.
- Session ID regeneration after login.
- Session timeout.
- Login rate limiting.
- Role stored in session.
- Audit log written for login success and failure.

### Dashboard

Metrics:
- Total registrations.
- Paid registrations.
- Pending payments.
- Failed payments.
- Total revenue.
- Regular pass count.
- Premium pass count.
- Sponsor enquiries.
- Check-in count if enabled.

### Registration Management

Features:
- Search by name, email, phone, or registration code.
- Filter by package, status, and date.
- View attendee details.
- View related payment attempts.
- Export CSV.
- Optional manual check-in.

### Content Management

Admin-editable:
- Event date.
- Event time.
- Venue.
- Contact phone.
- Contact email.
- WhatsApp group URL.
- Ticket package prices and availability.
- FAQs.
- Testimonials.

## 12. Data Model Summary

Core tables:
- `users`
- `event_settings`
- `ticket_packages`
- `registrations`
- `payments`
- `sponsor_enquiries`
- `contact_messages`
- `testimonials`
- `faqs`
- `check_in_logs`
- `admin_audit_logs`
- `rate_limits`
- `lead_captures`
- `media_items`
- `email_jobs`

Registration statuses:
- `pending_payment`
- `payment_processing`
- `paid`
- `failed`
- `cancelled`
- `checked_in`

Payment statuses:
- `pending`
- `success`
- `failed`
- `abandoned`

Sponsor enquiry statuses:
- `new`
- `contacted`
- `converted`
- `closed`

Sponsorship interest types:
- `financial_sponsor`
- `product_sponsor`
- `fitness_partner`
- `media_partner`

Email job statuses:
- `pending`
- `processing`
- `sent`
- `failed`

Registration code format:

```text
FFRL-YYYY-RANDOM
```

Example:

```text
FFRL-2026-8K2Q9Z
```

## 13. Security And Privacy Requirements

Required security controls:
- HTTPS in production.
- `.env` excluded from git.
- `APP_DEBUG=false` in production.
- Server-side validation for every request.
- CSRF protection for state-changing forms.
- Output escaping in views.
- Prepared statements or query binding.
- Password hashing with `password_hash()`.
- Secure session cookie flags.
- Login and public-form rate limiting.
- Role-based access control for admin routes.
- Webhook signature verification.
- Server-side payment verification only.
- No card data storage.
- Production-safe error pages.
- Audit logs for all critical admin actions.

Payment-specific:
- Never trust frontend payment status.
- Verify callback reference through Paystack API.
- Verify webhook signature before processing.
- Apply idempotency before marking paid.
- Do not downgrade a paid registration because of a late failed event.
- Confirm payment amount and currency match registration amount.

Data privacy requirements (NDPR compliance):
- Privacy Policy page accessible at `/privacy-policy`.
- Privacy policy consent captured with timestamp on registration.
- Sensitive fields (medical_note, emergency_contact) restricted to `super_admin` and `event_manager`.
- Role-based field exclusion enforced at service and repository layer, not only the UI.
- CSV exports for restricted roles must exclude sensitive fields.
- Data minimization: only collect fields necessary for event operations.
- Data retention policy documented and followed.
- Operational procedure documented for handling data subject access and deletion requests.

Payment-specific:
- Never trust frontend payment status.
- Verify callback reference through Paystack API.
- Verify webhook signature before processing.
- Apply idempotency before marking paid.
- Do not downgrade a paid registration because of a late failed event.
- Confirm payment amount and currency match registration amount.

## 14. Frontend UX Requirements

Public website:
- Mobile-first layout.
- Prominent `Register Now` CTA.
- Sponsor CTA visible but secondary.
- Event date, time, and venue visible early.
- Touch-friendly controls.
- Accessible navigation and FAQ accordion.
- Form labels and inline validation.
- Loading states on submission.
- Success and error notifications.
- Payment trust indicators on payment page: SSL notice, gateway branding, support contact, refund policy.
- Floating WhatsApp support button on all public pages.
- Post-registration WhatsApp support CTA on payment page.
- WhatsApp community CTA on confirmation page (paid only).
- Duplicate registration warning prompt.
- Privacy policy consent checkbox on registration form.
- Media section on landing page (conditional).
- Pre-launch lead capture page (conditional on sales status).
- SEO metadata and Event schema.

Admin dashboard:
- Clear metric cards.
- Dense but readable tables.
- Search and filters.
- Empty states.
- Status badges.
- Pagination.
- Export action.
- Confirmation prompts for sensitive changes.

## 15. Accessibility Requirements

- Semantic `header`, `main`, `section`, `nav`, and `footer`.
- One H1 per page.
- Correct heading hierarchy.
- Form labels linked to inputs.
- Field errors associated with fields.
- Keyboard-accessible navigation, buttons, and accordions.
- Visible focus states.
- Sufficient color contrast.
- Descriptive image alt text.
- No text overlap on mobile or desktop.

## 16. SEO Requirements

Required:
- Unique meta title and description.
- Canonical URL.
- Open Graph metadata.
- Twitter/X card metadata.
- Event schema.
- Descriptive image alt text.
- Clean URLs.
- Fast-loading assets.

Suggested meta title:

```text
Faith & Fitness Rally Lagos | Fitness, Faith, Wellness & Community Event
```

Suggested meta description:

```text
Register for Faith & Fitness Rally Lagos, a powerful event combining fitness activities, faith, inspiration, networking, wellness, and community growth.
```

## 17. CI/CD And Delivery

Minimum CI pipeline:
1. Check out code.
2. Install Composer dependencies.
3. Validate Composer files.
4. Run PHP syntax checks.
5. Run automated tests.
6. Build or verify frontend assets.
7. Upload deployable artifact.

Deployment flow:
1. Deploy to staging.
2. Run migrations against staging.
3. Smoke-test public homepage, registration, admin login, and payment callback route.
4. Back up production database.
5. Deploy production artifact.
6. Run migrations with rollback plan.
7. Clear cache.
8. Smoke-test production.

## 18. Testing Strategy

Unit tests:
- Registration code generation.
- Validators.
- Payment verification result mapping.
- Idempotency rules.
- Role authorization rules.

Feature tests:
- Registration form success and failure.
- Payment initialization.
- Payment callback success.
- Payment callback failure.
- Paystack webhook signature rejection.
- Duplicate webhook processing.
- Admin login.
- Admin role restrictions.
- CSV export.
- Sponsor enquiry submission.

Manual QA:
- Mobile layout.
- Desktop layout.
- Keyboard navigation.
- Form validation.
- Paystack test transaction.
- Confirmation email.
- Admin export.
- Production environment checks.

## 19. Environment Variables

```env
APP_NAME="Faith & Fitness Rally Lagos"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=faith_fitness
DB_USERNAME=root
DB_PASSWORD=

MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="Faith & Fitness Rally Lagos"

PAYSTACK_PUBLIC_KEY=
PAYSTACK_SECRET_KEY=
PAYSTACK_WEBHOOK_SECRET=

FLUTTERWAVE_PUBLIC_KEY=
FLUTTERWAVE_SECRET_KEY=
FLUTTERWAVE_WEBHOOK_SECRET=

WHATSAPP_GROUP_URL=
WHATSAPP_SUPPORT_NUMBER=
ADMIN_NOTIFICATION_EMAIL=

QUEUE_DRIVER=database
QUEUE_MAX_ATTEMPTS=3
QUEUE_RETRY_AFTER=90

PRIVACY_POLICY_VERSION=1.0
```

## 20. Launch Checklist

Content:
- Event date confirmed.
- Event time confirmed.
- Venue confirmed.
- Regular price set to NGN 3,500.
- Premium price set to NGN 9,500.
- Contact phone confirmed.
- Contact email confirmed.
- WhatsApp support number confirmed.
- Social links confirmed.
- WhatsApp group link confirmed.
- Sponsor terms confirmed.
- Brand assets confirmed.
- Privacy policy content reviewed and published.

Technical:
- HTTPS enabled.
- Production `.env` configured including `WHATSAPP_SUPPORT_NUMBER` and `FLUTTERWAVE_*` if applicable.
- `APP_DEBUG=false`.
- Database migrated with all foreign keys and unique constraints.
- Admin user created.
- Paystack live keys configured.
- Webhook URL configured in Paystack.
- SMTP configured.
- Confirmation email tested end to end via queue.
- Email queue worker process running or scheduled via cron.
- Sponsor enquiry tested.
- CSV export tested with role-based field exclusion verified.
- Duplicate registration detection tested.
- Privacy consent timestamp captured correctly on registration.
- Audit log records admin login and export actions.
- Analytics widgets displaying correct metrics.
- Floating WhatsApp button visible on all public pages.
- Payment trust indicators visible on payment page.
- Database backup tested and restoration confirmed.
- Disaster recovery runbook reviewed.
- CI passing.

UX:
- Mobile registration tested end to end.
- Desktop registration tested end to end.
- Duplicate warning prompt tested.
- Payment retry tested.
- Confirmation page tested.
- WhatsApp community CTA hidden from unpaid users.
- Floating WhatsApp support button tested.
- Pre-launch lead capture page tested.
- Media section renders correctly when active items exist.
- Accessibility sanity check completed.
- SEO metadata and schema verified.

## 21. Phase Roadmap

Phase 0:
- Confirmation and setup.

Phase 1:
- UI foundation and landing page.

Phase 2:
- Database and registration.

Phase 3:
- Payment integration.

Phase 4:
- Confirmation and notifications.

Phase 5:
- Admin dashboard.

Phase 6:
- Analytics and operational reporting.

Phase 7:
- QA, security, and launch.

Phase 8:
- Post-MVP enhancements.

## 22. Definition Of Done

A phase is done only when:
- Code follows PSR-4 and PSR-12.
- Controllers are thin.
- Business rules live in services.
- Database access is isolated in repositories.
- Inputs are validated server-side.
- Views escape output.
- Required tests pass.
- Errors are logged without exposing secrets.
- Mobile and desktop UX are checked.
- Documentation is updated when behavior changes.

## 23. Open Client Decisions

The following must be confirmed before final launch:
- Final event date.
- Final event time.
- Final venue.
- Contact phone.
- Contact email.
- WhatsApp support number (for floating button and support CTAs).
- Social media links.
- WhatsApp community group link (revealed only to paid attendees).
- Payment gateway final choice (Paystack confirmed; Flutterwave as optional fallback).
- Sponsor package details.
- Parking details.
- Event logo and brand colors.
- Final confirmation email copy.
- Privacy policy content (must be provided by client or legal counsel).
- Refund and cancellation policy content.
- Whether check-in is required in MVP.
- Whether group registration is required in MVP.
- Whether pre-launch lead capture mode is needed before registration opens.
