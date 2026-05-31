# Implementation Phases: Faith & Fitness Rally Lagos

## Phase 0: Confirmation And Setup

Goal:
- Confirm business details and prepare the development foundation.

Deliverables:
- Confirm event date.
- Confirm event time.
- Confirm venue.
- Confirm Premium Pass price or disable Premium.
- Confirm contact email and phone.
- Confirm social links.
- Confirm WhatsApp group URL.
- Confirm payment gateway, Paystack by default.
- Confirm brand assets and colors.
- Create `.env.example`.
- Set up Composer, PSR-4 autoloading, and base app structure.
- Add CI workflow for dependency install, syntax checks, tests, and frontend asset verification.
- Add Docker Compose for local PHP, web server, and MySQL where useful.

Done when:
- Required launch content is known or explicitly marked pending.
- Local app boots.
- Database connection works.
- CI workflow passes on the initial scaffold.

## Phase 1: UI Foundation And Landing Page

Goal:
- Build the public event-facing site.

Deliverables:
- Base layout with floating WhatsApp support button in public layout template.
- Header/navigation.
- Footer.
- Homepage hero.
- What To Expect section.
- Media section (conditionally rendered, hidden until active items exist).
- Schedule section.
- Ticket/pricing section (Regular NGN 3,500; Premium NGN 9,500).
- Registration CTA section.
- Sponsor CTA section.
- FAQ accordion.
- Privacy Policy page at `/privacy-policy`.
- Pre-launch lead capture page at `/pre-launch`.
- Responsive mobile layout.
- SEO and Open Graph metadata.

Done when:
- Homepage is complete on mobile, tablet, and desktop.
- Register and sponsor CTAs lead to correct flows.
- Floating WhatsApp button appears on all public pages.
- Privacy Policy page is accessible.
- Pre-launch lead capture page renders when sales status is `pre_launch`.
- Placeholder content is clearly marked where client data is pending.

## Phase 2: Database And Registration

Goal:
- Persist attendee registration and ticket selection.

Deliverables:
- Database migrations including: `registrations`, `payments`, `ticket_packages`, `sponsor_enquiries`, `lead_captures`, `media_items`, `email_jobs`, `admin_audit_logs`, `check_in_logs`, `rate_limits`, `users`, `event_settings`, `testimonials`, `faqs`, `contact_messages`.
- All foreign key relationships and unique constraints as defined in DATABASE-DESIGN.md.
- Seed event settings.
- Seed Regular (NGN 3,500) and Premium (NGN 9,500) package records.
- Registration form with privacy policy consent checkbox.
- Server-side validation.
- Duplicate email and phone detection with warning response.
- `DuplicateRegistrationValidator`.
- Registration service with database transaction wrapping creation steps.
- Registration repository.
- Registration code generation.
- Privacy consent timestamp capture.
- Pending payment state.
- Retry path for unpaid registrations.
- Lead capture form and `LeadCaptureService`.

Done when:
- Visitor can submit registration.
- Invalid data returns useful errors.
- Duplicate email or phone returns a warning that must be confirmed.
- Privacy consent is recorded with timestamp.
- Registration is stored with selected package and amount.
- Registration code is unique.
- Lead capture form stores email and WhatsApp number.

## Phase 3: Payment Integration

Goal:
- Process secure ticket payments.

Deliverables:
- Paystack configuration.
- Payment service.
- Paystack gateway adapter.
- Payment initialization.
- Callback handler with database transaction wrapping confirmation steps.
- Webhook endpoint with signature verification.
- Server-side verification.
- Idempotent confirmation.
- Failed payment retry handling.
- Payment gateway timeout and unreachable error handling.
- Payment page trust indicators (SSL notice, gateway branding, support contact, refund policy notice).
- Failure-state user messages for each failure scenario.
- Post-payment WhatsApp community CTA on confirmation page.

Done when:
- Test payment can be initialized.
- Successful test payment marks registration paid inside a transaction.
- Failed payment does not confirm registration.
- Gateway timeout shows a user-friendly message without changing registration status.
- Duplicate webhook does not duplicate confirmation actions.
- Payment page displays all trust indicators.
- WhatsApp community CTA appears only for paid registrations.

## Phase 4: Confirmation, Notifications, And Email Queue

Goal:
- Give paid attendees clear confirmation, set up asynchronous email delivery, and ensure organizer visibility.

Deliverables:
- Confirmation page with WhatsApp community CTA and support WhatsApp CTA.
- Paid-only WhatsApp community CTA.
- `EmailQueueService` that writes jobs to `email_jobs` table instead of sending directly.
- Queue worker CLI command that polls and processes pending email jobs.
- Participant confirmation email template (dispatched via queue).
- Admin successful registration notification email (dispatched via queue).
- Payment failure alert dispatched via queue where configured.
- Sponsor enquiry notification dispatched via queue.
- Failed job retry logic with `max_attempts` enforcement.
- Failed job visibility in admin dashboard.

Done when:
- Paid attendee sees correct event and ticket details.
- Confirmation email job is written to `email_jobs` table on successful payment.
- Queue worker processes and delivers the email.
- Failed jobs are retried up to `max_attempts` and then marked `failed`.
- WhatsApp community link is hidden from unpaid registrations.
- Admin receives expected notifications via queue.
- Admin dashboard shows count of failed email jobs.

## Phase 5: Admin Dashboard

Goal:
- Give organizers operational control.

Deliverables:
- Admin login/logout.
- Password hashing.
- Session security.
- Role-based access control.
- Dashboard operational metrics.
- Analytics dashboard widgets (conversion rate, abandoned registrations, payment success rate).
- Registration list and filters.
- Registration detail with sensitive field visibility by role.
- Payment list.
- Sponsor enquiry list with interest type filter.
- Event settings management.
- Ticket package management.
- FAQ management.
- Testimonial management.
- Media item management.
- Lead capture list and CSV export.
- CSV export (role-based field exclusion).
- Audit log viewer.
- Failed email job list.
- Audit logging for all critical admin actions.

Done when:
- Admin can manage event operations without database access.
- Check-in staff have restricted access and cannot see sensitive fields.
- CSV export works, excludes sensitive fields for restricted roles, and is audited.
- Analytics widgets show correct metrics.
- Audit log records login, settings changes, exports, and status updates.
- Media items can be created and reordered.
- Lead capture list is viewable and exportable.

## Phase 6: Analytics And Operational Reporting

Goal:
- Give organizers basic visibility into event performance and launch readiness.

Deliverables:
- Track page views and CTA clicks where analytics provider is configured.
- Track registration starts, completed payments, failed payments, and sponsor submissions.
- Dashboard cards for total registrations, paid registrations, pending payments, revenue, package split, sponsor enquiries, and check-ins if enabled.
- Launch readiness checklist for missing event date, venue, contact details, payment keys, email settings, and WhatsApp group URL.
- Payment health indicator based on failed verification and pending payment volume.

Done when:
- Admin can see core conversion and operations metrics.
- Missing launch requirements are visible with recommended actions.
- Analytics tracking does not expose sensitive attendee or payment data.

## Phase 7: QA, Security, And Launch

Goal:
- Verify production readiness.

Deliverables:
- Cross-browser testing.
- Mobile responsiveness testing.
- Payment gateway live key testing.
- Webhook live test.
- Confirmation email queue test (submit registration and confirm email delivered).
- Sponsor enquiry test.
- Admin role test including sensitive field visibility check.
- Rate limiting test.
- CSRF test.
- SQL injection and XSS sanity checks.
- Duplicate registration detection test.
- Privacy consent capture test.
- Floating WhatsApp button test across all public pages.
- Payment trust indicator verification on payment page.
- Analytics widget accuracy check.
- Audit log entry verification.
- Backup test and documented restoration steps.
- NDPR compliance checklist.
- Disaster recovery runbook review.
- Deployment checklist.

Done when:
- Production environment uses HTTPS.
- `APP_DEBUG=false`.
- `.env` is not public or committed.
- Payment and email queue flows work in production.
- Backup procedure is confirmed and restoration test completed.
- Disaster recovery runbook is complete.
- Database backup procedure is confirmed.

## Phase 8: Post-MVP Enhancements

Recommended order:

1. QR code check-in.
2. WhatsApp Business API automated messaging.
3. Group registration.
4. Coupon/discount codes.
5. Referral tracking.
6. Advanced sponsor CRM with package management.
7. Advanced media gallery management.
8. Blog/event updates.
9. Multi-event support.
10. Full external analytics integration (Google Analytics 4 or equivalent).
11. Native mobile companion app, if future demand justifies it.

## Suggested Milestone Grouping

Milestone 1:
- Phases 0 to 2.

Milestone 2:
- Phases 3 to 4.

Milestone 3:
- Phase 5.

Milestone 4:
- Phases 6 to 7.

Post-launch:
- Phase 8.

## Key Risks

### Payment Risk

Risk:
- Payment callback or webhook misconfigured, or gateway is temporarily unavailable.

Mitigation:
- Test with Paystack test keys first, then live keys.
- Log every payment verification attempt.
- Make confirmation idempotent.
- Implement failure-state handling for timeouts and unreachable gateway.
- Document manual payment reconciliation procedure.

### Content Risk

Risk:
- Event date, venue, or pricing is not confirmed.

Mitigation:
- Keep missing items visible in the admin launch readiness checklist.
- Regular price is NGN 3,500; Premium price is confirmed at NGN 9,500.
- Disable packages with incomplete pricing.

### Email Risk

Risk:
- Confirmation emails fail or go to spam.

Mitigation:
- Use authenticated SMTP.
- Test deliverability.
- Show confirmation page as source of truth.
- Email queue with retry ensures failed sends are retried automatically.
- Failed email jobs visible in admin dashboard for manual follow-up.

### Mobile UX Risk

Risk:
- Visitors abandon registration on mobile.

Mitigation:
- Keep form short.
- Use large touch targets.
- Preserve form input after errors.
- Show clear loading states.
- Floating WhatsApp button provides an easy fallback support channel.

### Trust And Conversion Risk

Risk:
- Nigerian visitors abandon payment due to distrust.

Mitigation:
- Display SSL notice, gateway branding, support contact, and refund policy on payment page.
- Floating WhatsApp button provides a human touchpoint throughout the flow.

### Data Privacy Risk

Risk:
- Sensitive attendee data is exposed to unauthorized roles or external parties.

Mitigation:
- Role-based field visibility enforced at service and repository layer.
- Privacy policy consent captured with timestamp.
- Sensitive fields excluded from exports accessible to restricted roles.
- Data retention policy documented and followed.

### Security Risk

Risk:
- Admin or payment endpoints are exposed incorrectly.

Mitigation:
- Enforce middleware.
- Add role checks.
- Verify webhook signatures.
- Use secure environment configuration.
- Audit log all critical admin actions.

### Disaster Recovery Risk

Risk:
- Database corruption or server failure results in data loss.

Mitigation:
- Daily automated backup to a remote location.
- Backup restoration tested before launch.
- Disaster recovery runbook documented and reviewed.
