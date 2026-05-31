# Product Requirements Document: Faith & Fitness Rally Lagos

## 1. Product Summary

Faith & Fitness Rally Lagos is a mobile-first event website for promoting, registering, and managing paid attendance for a Lagos-based faith, wellness, fitness, networking, and community event.

The product must help visitors understand the event, choose a ticket package, register, pay securely, receive confirmation, and join the post-payment WhatsApp community. It must also give organizers a practical admin dashboard for managing registrations, payments, sponsors, event content, exports, and check-in readiness.

## 2. Source Inputs

- Technical brief: `C:\Users\CardinaPoints\Downloads\faith-fitness-rally-lagos-technical-brief.md`
- Default project stack: PHP 8+, custom MVC or Laravel-style MVC, MySQL/MariaDB, RESTful JSON APIs, Tailwind CSS, Alpine.js or jQuery, PHPMailer, `vlucas/phpdotenv`, Paystack first.

## 3. Product Goals

1. Present Faith & Fitness Rally Lagos as professional, inspiring, and trustworthy.
2. Convert visitors into paid attendees through a clear registration and payment flow.
3. Support Regular and Premium ticket packages.
4. Verify payment server-side before confirming attendance.
5. Send confirmation emails and show a WhatsApp community CTA after successful payment.
6. Capture sponsor, partner, and contact enquiries.
7. Provide admin visibility into registrations, payments, revenue, sponsors, and attendee status.
8. Create a reusable foundation for future event editions.

## 4. Non-Goals

- No multi-event platform in MVP.
- No native mobile app in MVP.
- No QR check-in in MVP unless explicitly approved.
- No SMS or WhatsApp automation in MVP unless an approved provider is configured.
- No storing card data or sensitive payment details.
- No advanced CRM, referral, coupon, or blog module in MVP.
- No full media gallery management in MVP; basic media section with static or admin-uploaded content only.

## 5. Target Users

### Public Visitors

People interested in wellness, fitness, faith-based encouragement, networking, and Lagos community events.

Needs:
- Quickly understand date, time, venue, benefits, and pricing.
- Register from mobile without friction.
- Trust that payment is secure.
- Receive clear confirmation.

### Attendees

Registered participants who have paid or are completing payment.

Needs:
- Know payment and registration status.
- Access ticket/reference code.
- Join the WhatsApp community after payment.
- Receive preparation details.

### Sponsors and Partners

Organizations or individuals interested in supporting the event.

Needs:
- Understand sponsor benefits.
- Submit enquiry details.
- Receive organizer follow-up.

### Admin Users

Event organizers, managers, and check-in staff.

Needs:
- Manage event settings and ticket packages.
- View and export registrations.
- Monitor payment status and revenue.
- Manage sponsor enquiries.
- Perform check-in if enabled.

## 6. User Stories

### Visitor Stories

- As a visitor, I want to see the event value proposition immediately so I can decide if it is relevant to me.
- As a visitor, I want to compare Regular and Premium passes so I can choose the right package.
- As a visitor, I want to register from my phone quickly so I do not abandon the process.
- As a visitor, I want to pay through a trusted gateway so I feel safe.
- As a visitor, I want clear feedback if payment fails so I can retry.

### Attendee Stories

- As an attendee, I want a registration code so I can prove my registration.
- As an attendee, I want confirmation by email so I can keep event details.
- As an attendee, I want to join the WhatsApp group after payment so I can receive updates.

### Admin Stories

- As an admin, I want to see paid and pending registrations so I can plan attendance.
- As an admin, I want CSV export so I can work with registration data offline.
- As an admin, I want payment records tied to registrations so I can resolve payment issues.
- As an admin, I want to manage ticket availability so I can pause or sell out packages.
- As check-in staff, I want to search by name, email, phone, or registration code so I can admit attendees quickly.

## 7. Functional Requirements

### 7.1 Landing Page

Required sections:
- Hero with event name, tagline, date, time, venue, and CTAs.
- What To Expect section covering fitness, community, networking, faith, and inspiration.
- Event schedule.
- Ticket/pricing section.
- Registration CTA.
- Testimonials, hidden when no active testimonials exist.
- Sponsorship section and CTA.
- FAQ accordion.
- Footer with social links, contact details, event location, and copyright.

Primary CTA:
- `Register Now`

Secondary CTAs:
- `Become a Partner`
- `Sponsor This Event`

### 7.2 Registration

Required fields:
- Full name
- Phone number
- Email address
- Ticket package

Recommended fields:
- Gender, optional
- Age range, optional
- Emergency contact, optional
- Fitness level, optional
- Medical note, optional
- Event communication consent
- Terms and physical activity waiver agreement
- Privacy policy consent

Validation:
- Full name required.
- Phone required and must match valid Nigerian or international format.
- Email required, valid, and unique per event where applicable.
- Package required and must be active.
- Waiver required when physical activities are included.
- Consent required if marketing/event communication is enabled.
- Privacy policy consent must be captured and stored with timestamp.

Duplicate Registration Protection:
- The system must detect if an email address already has a registration for the same event.
- The system must detect if a phone number already has a registration for the same event.
- When a duplicate is detected, a warning message must be shown to the user before they can proceed.
- The user must confirm intent before the system creates or continues a duplicate registration.
- Duplicate detection must run on both frontend and server-side validation.

Statuses:
- `pending_payment`
- `payment_processing`
- `paid`
- `failed`
- `cancelled`
- `checked_in`

### 7.3 Payment

Primary provider:
- Paystack

Optional fallback:
- Flutterwave

Payment requirements:
- Create registration before initializing payment.
- Create payment transaction before redirecting to gateway.
- Verify payment server-side after callback.
- Verify webhook signatures.
- Use idempotency checks before marking a registration as paid.
- Never trust frontend payment status.
- Never store card details.

Payment Trust Indicators:
The payment page must prominently display the following trust elements to reduce abandonment in the Nigerian market where payment trust directly impacts conversion:
- SSL / Secure Payment notice with padlock icon.
- "Powered by Paystack" branding and/or "Powered by Flutterwave" branding based on active gateway.
- Visible customer support contact information (phone number or email).
- Refund and cancellation policy notice where applicable.

Failure-State Requirements:
The system must handle common payment failure scenarios gracefully:
- Paystack downtime: display a clear user-facing message and offer the Flutterwave fallback if configured.
- Flutterwave downtime: display a clear user-facing message if Flutterwave is the active gateway.
- Payment verification failure: show a retry action and the support contact; log the failure server-side.
- Webhook processing delays: treat webhook as supplementary; callback verification must not depend solely on webhook delivery.
- Request timeouts: surface a friendly timeout message and allow the user to check their registration status.
- Recovery mechanisms: the system must allow a registered user to retry payment using their registration code at any time while the registration is in a payable state.

### 7.4 Confirmation

After successful payment, show:
- Participant name
- Selected package
- Payment status
- Registration/ticket code
- Event date
- Venue
- Time
- WhatsApp community CTA

The WhatsApp group link must only be shown after successful server-side payment confirmation.

WhatsApp Integration:
WhatsApp is treated as a core communication channel, not an optional feature.
- Automatic WhatsApp redirection or prominent CTA after successful payment.
- Post-registration WhatsApp CTA directing the user to contact support or join the pre-event channel.
- Floating WhatsApp support button displayed across all public pages.
- Quick support chat functionality via the floating button linking to the organizer's WhatsApp number.

### 7.5 Notifications

Participant confirmation email must include:
- Full name
- Selected package
- Amount paid
- Registration code
- Event date
- Time
- Venue
- WhatsApp community link
- Basic preparation instructions

Admin notifications:
- New successful registration.
- New sponsor enquiry.
- Payment verification failure.

Email Queue Processing:
All outbound email must be dispatched through an asynchronous queue to prevent delivery delays from affecting user-facing actions.
- Registration confirmation emails enter the queue immediately after registration status is marked `paid`.
- Payment confirmation emails are queued after successful payment verification.
- Administrative notification emails are queued separately and do not block the user response.
- Failed email jobs must support configurable retry attempts.
- Failed jobs must be logged with enough context to support manual investigation.
- Queue processing must be runnable via a scheduled task or background worker process.

### 7.6 Admin Dashboard

Minimum dashboard features:
- Login/logout.
- Overview metrics.
- Event settings management.
- Ticket package management.
- Registration list and detail view.
- Payment transaction list.
- Sponsor enquiry list.
- FAQ management.
- Testimonial management.
- Media section management.
- CSV registration export.
- Audit log viewer.
- Analytics dashboard widgets.

Roles:
- `super_admin`
- `event_manager`
- `checkin_staff`

Audit Logging:
All critical administrative actions must be logged. Applicable roles are `super_admin`, `event_manager`, and `checkin_staff`.
Actions to track:
- Admin logins (success and failure).
- Settings updates.
- Ticket package changes (create, update, activate, deactivate).
- Manual registration status updates.
- Ticket status changes.
- CSV exports.
- Sponsor enquiry status updates.
- Media item uploads, edits, and deletions.
- Any other critical administrative action.

Each audit log entry must capture:
- The user performing the action.
- The action performed.
- The timestamp.
- The affected record type and ID.
- The IP address and user agent of the request.

Analytics Dashboard Widgets:
The admin dashboard must include a lightweight analytics section providing operational insights without requiring a full external analytics platform.
Required metrics:
- Registration conversion rate (visitors who started registration vs. completed payment).
- Abandoned registrations (registrations created but not paid, segmented by time).
- Payment success rate (successful payments vs. total payment attempts).
These metrics must be computed from existing database records and displayed as summary cards or simple charts on the dashboard.

### 7.7 Sponsor Enquiries

Sponsor form fields:
- Organization name.
- Contact name.
- Email.
- Phone.
- Message.
- Sponsorship interest type (required for pipeline qualification).

Sponsorship interest type values:
- `financial_sponsor`
- `product_sponsor`
- `fitness_partner`
- `media_partner`

Statuses:
- `new`
- `contacted`
- `converted`
- `closed`

### 7.8 Pre-Launch Lead Capture

Before full registration opens, the system must collect early interest data to build a launch audience.
A lead capture form must be available at a dedicated route when sales status is `draft` or `pre_launch`.
Required fields:
- Email address.
- WhatsApp number.

Behaviour:
- Duplicate email or WhatsApp submissions should be handled gracefully (acknowledge without error to prevent enumeration).
- Captured leads are stored separately from registration records.
- Admin can view and export lead capture records.
- When registration opens, leads may be notified via email or WhatsApp outreach.

### 7.9 Media Section

An optional media section supports marketing and engagement efforts.
Content types:
- Promotional videos (embedded or uploaded).
- Workout and fitness clips.
- Founder or vision message video.
- Previous community event highlights and moments (images or videos).

Behaviour:
- Media items are managed through the admin dashboard.
- Media section is conditionally rendered on the public landing page when at least one active media item exists.
- Media items have a title, description, media type, URL or embed code, and active flag.
- Admin can activate, deactivate, reorder, and delete media items.

### 7.10 Data Privacy and Consent

Since attendee records may contain sensitive information including phone numbers, medical notes, and emergency contact details, the following privacy requirements apply.

Requirements:
- A Privacy Policy page must be available at a public URL.
- Registration form must present a privacy policy consent checkbox linked to the Privacy Policy page.
- Privacy policy consent timestamp must be captured and stored alongside the registration record.
- Access to sensitive fields (medical notes, emergency contact) must be restricted by role; `checkin_staff` must not have access to these fields.
- Role-based visibility controls must be enforced at the data layer, not only the UI layer.
- The platform must comply with applicable Nigerian data protection requirements (NDPR).
- Data retention policies must be documented and implemented.

## 8. Non-Functional Requirements

### Disaster Recovery

Basic disaster recovery planning must be documented and implemented.
Requirements:
- Daily automated database backup procedure must be in place before launch.
- Backup restoration must be tested periodically to confirm recoverability.
- Data recovery process must be documented for the most recent backup.
- Manual payment reconciliation procedure must be documented for use during payment provider outages.
- Operational response procedures must be documented for Paystack downtime and Flutterwave downtime.
- Backup files must be stored in a location separate from the primary application server.

### Performance

- Mobile-first page load.
- Optimized images.
- Minified CSS and JavaScript.
- Server-side rendered public pages.
- Cache event settings, FAQs, testimonials, and ticket package data.

### Security

- HTTPS only in production.
- CSRF protection on all state-changing forms.
- Server-side validation.
- Escaped output.
- Prepared statements or ORM binding.
- Password hashing with `password_hash()`.
- Rate limiting for login and public forms.
- Secure sessions.
- Hidden production errors.
- `.env` excluded from git.
- Payment webhook signature verification.

### Accessibility

- Semantic HTML.
- Keyboard-accessible navigation and accordions.
- Visible focus states.
- Sufficient color contrast.
- Descriptive image alt text.
- Form labels and error messages tied to inputs.

### SEO

- Unique meta title and description.
- Open Graph and Twitter/X card metadata.
- Event schema markup.
- SEO-friendly URLs.
- Proper heading hierarchy.

### Delivery And Operations

- Source-controlled deployment workflow.
- Automated checks for PHP syntax and test suite.
- Environment-specific configuration through `.env`.
- Repeatable deployment to shared hosting, VPS, or containerized infrastructure.
- Daily database backup procedure before launch.

## 9. Success Metrics

- Landing page conversion rate.
- Registration starts.
- Completed paid registrations.
- Registration conversion rate (started vs. paid).
- Abandoned registration count.
- Payment success rate.
- Payment retry recovery rate.
- Sponsor enquiry submissions.
- Lead capture submissions (pre-launch).
- Admin export usage.
- Check-in count if enabled.
- Mobile form completion rate.
- WhatsApp CTA click-through rate.

## 10. Assumptions

- Event date, time, venue, contact details, social links, WhatsApp group URL, and brand assets are pending client confirmation.
- Premium Pass price is confirmed at ₦9,500.
- Paystack is the default payment gateway.
- Admin dashboard is required for MVP because the event needs practical operations management.
- The MVP is a single-event system but should be structured to support future event editions.
- WhatsApp integration uses direct `wa.me` links; automated WhatsApp messaging is deferred to post-MVP.
- Email queue processing will use a database-backed queue unless Redis is available.
- Privacy policy content must be provided by the client or legal counsel before launch.

## 11. Acceptance Criteria

The product is ready for MVP launch when:

1. Landing page accurately displays approved event content.
2. Registration form validates all required fields.
3. Visitors can select an active Regular or Premium pass.
4. Payment initializes through the configured gateway.
5. Payment is verified server-side before confirmation.
6. Confirmation page displays the registration code and event details.
7. Paid participants receive confirmation email where mail is configured.
8. WhatsApp CTA appears only after payment confirmation.
9. Floating WhatsApp support button is visible across all public pages.
10. Payment page displays SSL notice, gateway branding, and support contact.
11. Duplicate email and phone registrations trigger a warning prompt before proceeding.
12. Sponsor enquiry form stores leads with sponsorship interest type and notifies admin.
13. Admin can view, filter, and export registrations.
14. Admin can view payment statuses.
15. Audit logs record all critical admin actions.
16. Analytics dashboard widgets display conversion rate, abandoned registrations, and payment success rate.
17. Media section renders on the landing page when active media items exist.
18. Pre-launch lead capture form collects email and WhatsApp number when sales status is pre-launch.
19. Privacy Policy page is accessible and consent is captured with a timestamp on registration.
20. Sensitive registration fields are hidden from `checkin_staff` role.
21. Email queue processes confirmation and notification emails asynchronously.
22. Disaster recovery backup procedure is documented and tested.
23. Website is responsive on mobile, tablet, and desktop.
24. SEO and social sharing metadata are configured.
25. Production uses HTTPS, secure `.env`, and `APP_DEBUG=false`.
