# MVP Scope: Faith & Fitness Rally Lagos

## 1. MVP Objective

Launch a focused, production-ready event website that promotes Faith & Fitness Rally Lagos, captures attendee registrations, processes ticket payments securely, confirms paid attendees, and gives organizers enough admin tools to manage the event.

The MVP must be simple enough to deliver quickly, but strong enough to handle real payments, attendee data, and organizer operations.

## 2. Included In MVP

### Public Website

- Responsive landing page.
- Hero section with event name, tagline, date, time, venue, and CTAs.
- What To Expect section.
- Event schedule.
- Ticket/pricing section for Regular and Premium passes.
- Media section (conditionally rendered when active media items exist).
- Sponsor/partner CTA.
- Sponsor enquiry form with sponsorship interest type field.
- FAQ accordion.
- Footer with contact and social details.
- SEO metadata and Open Graph tags.
- Privacy Policy page.
- Floating WhatsApp support button across all public pages.
- Pre-launch lead capture page (active when sales status is `pre_launch`).

### Registration Flow

- Registration form.
- Required attendee fields.
- Optional safety fields where approved.
- Privacy policy consent capture with timestamp.
- Ticket package selection.
- Server-side validation.
- Duplicate email detection with warning prompt.
- Duplicate phone number detection with warning prompt.
- Registration record creation.
- Pending payment state.
- Retry flow for unpaid registrations.

### Payment Flow

- Paystack payment initialization.
- Payment callback handling.
- Server-side payment verification.
- Paystack webhook endpoint.
- Idempotent transaction confirmation.
- Payment retry support.
- Failed payment handling.
- Payment trust indicators on payment page (SSL notice, gateway branding, support contact, refund policy).
- Failure-state handling for gateway downtime, timeouts, and verification failures.

### Confirmation Flow

- Confirmation page for paid attendees.
- Registration/ticket reference generation.
- Participant confirmation email (dispatched via queue).
- Admin notification email for successful registration (dispatched via queue).
- WhatsApp community CTA after successful payment only.
- Post-registration WhatsApp CTA directing user to support or community channel.
- Automatic WhatsApp redirection or prominent CTA after payment.

### Admin Dashboard

- Session-based admin login/logout.
- Role-based access control.
- Dashboard metrics.
- Analytics dashboard widgets (conversion rate, abandoned registrations, payment success rate).
- Registration list.
- Registration detail view.
- Payment transaction list.
- Sponsor enquiry list with sponsorship interest type.
- Ticket package management.
- Event settings management.
- Media section management.
- Lead capture list and export.
- CSV registration export.
- Audit log viewer.
- Role-based field visibility (sensitive fields hidden from `checkin_staff`).

### Security

- CSRF protection.
- Password hashing.
- Rate limiting on login and public forms.
- Secure sessions.
- Input validation.
- Output escaping.
- Prepared statements or query binding.
- Environment-based secrets.
- Production-safe error handling.

## 3. Excluded From MVP

- Native mobile app.
- Multi-event management.
- QR code check-in.
- Automated SMS/WhatsApp messaging (direct `wa.me` links are included; API-based automation is excluded).
- Advanced sponsor package CRM.
- Blog or event updates module.
- Referral tracking.
- Coupon or discount codes.
- Group registration.
- Multi-event administration.

## 4. MVP User Journeys

### Journey 1: Visitor Registers And Pays

1. Visitor lands on homepage.
2. Visitor reviews event details and packages.
3. Visitor clicks `Register Now`.
4. Visitor fills registration form.
5. System validates data and creates registration.
6. System initializes Paystack transaction.
7. Visitor pays on Paystack checkout.
8. Paystack redirects back to callback URL.
9. System verifies transaction server-side.
10. System marks registration as paid.
11. Visitor sees confirmation page.
12. Visitor receives confirmation email.
13. Visitor can join WhatsApp group.

### Journey 2: Visitor Submits Sponsor Enquiry

1. Visitor clicks `Become a Partner` or `Sponsor This Event`.
2. Sponsor form opens or page section scrolls into view.
3. Visitor submits organization and contact details.
4. System validates and stores enquiry.
5. System shows success message.
6. Admin receives notification email.

### Journey 3: Admin Reviews Registrations

1. Admin logs in.
2. Admin views dashboard metrics.
3. Admin filters registrations by package or status.
4. Admin opens registration detail when needed.
5. Admin exports CSV for planning.

## 5. MVP Data Captured

### Attendee Data

- Full name.
- Phone.
- Email.
- Selected ticket package.
- Optional gender, age range, emergency contact, fitness level, and medical note.
- Waiver acceptance.
- Communication consent.
- Registration status.
- Registration code.

### Payment Data

- Gateway.
- Gateway reference.
- Amount.
- Currency.
- Status.
- Verification response summary.
- Paid timestamp.

### Sponsor Data

- Organization name.
- Contact name.
- Email.
- Phone.
- Message.
- Sponsorship interest type.
- Lead status.

### Lead Capture Data

- Email address.
- WhatsApp number.
- Capture timestamp.

### Media Data

- Title.
- Description.
- Media type (video, image).
- URL or embed code.
- Active flag.
- Sort order.

## 6. MVP Release Criteria

The MVP can launch when:

- Event details are confirmed.
- Regular price is set to NGN 3,500.
- Premium price is set to NGN 9,500.
- Live Paystack keys are configured.
- Payment page displays SSL notice, gateway branding, and support contact.
- Duplicate registration warning prompt works on email and phone.
- Confirmation email works and is dispatched via queue.
- Email queue processor runs without errors.
- Floating WhatsApp button is visible on all public pages.
- Admin can export registration data.
- Audit logging records admin login and export actions.
- Analytics dashboard widgets display correct metrics.
- Privacy Policy page is accessible and consent is captured on registration.
- Sensitive fields are hidden from `checkin_staff` role.
- Disaster recovery backup procedure is documented and tested.
- Production environment has HTTPS.
- `APP_DEBUG=false`.
- Database backup procedure is in place.
- Payment callback and webhook are tested.
- Mobile registration flow is tested end to end.
- CI checks pass for syntax, tests, and build assets.

## 7. Post-MVP Backlog

Priority enhancements after launch:

1. QR code check-in.
2. WhatsApp Business API automated messaging (reminders, confirmations).
3. Group registration.
4. Coupon/discount codes.
5. Referral tracking.
6. Advanced media gallery management.
7. Blog/event updates.
8. Advanced sponsor package management.
9. Multi-event support.
10. Attendance and revenue trend reporting.
11. Full external analytics integration (e.g., Google Analytics 4).
