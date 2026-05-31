# Frontend Design Flow: Faith & Fitness Rally Lagos

## 1. Frontend Stack

- HTML5.
- Tailwind CSS.
- JavaScript with Alpine.js or jQuery.
- AJAX where it improves form submission and loading states.
- Server-rendered pages for speed and SEO.
- Lucide, Heroicons, or Font Awesome for icons.

## 2. Experience Principles

- Mobile-first.
- Clear registration CTA.
- Short forms.
- High trust around payment.
- Event details visible early.
- Loading states for registration and payment.
- Readable errors.
- Accessible controls.
- Fast page loads.

## 3. Information Architecture

Public pages:
- `/`
- `/pre-launch` (active when sales status is `pre_launch`)
- `/register`
- `/payment/{registrationCode}`
- `/payment/callback`
- `/registration/success/{registrationCode}`
- `/privacy-policy`

Admin pages:
- `/admin/login`
- `/admin/dashboard`
- `/admin/registrations`
- `/admin/registrations/{id}`
- `/admin/payments`
- `/admin/sponsors`
- `/admin/settings`
- `/admin/tickets`
- `/admin/faqs`
- `/admin/testimonials`
- `/admin/media`
- `/admin/leads`
- `/admin/audit-logs`
- `/admin/analytics`

## 4. Landing Page Flow

### 4.1 Header

Desktop:
- Logo/event name.
- Navigation links.
- Primary `Register Now` button.

Mobile:
- Logo/event name.
- Menu icon.
- Slide-down or drawer navigation.
- Prominent register action.

Behavior:
- Sticky header.
- Header becomes solid on scroll.
- Active section state optional.

### 4.2 Hero

Content:
- Event name.
- Tagline: "Strengthen Your Body. Renew Your Spirit. Connect With Purpose."
- Short event description.
- Date, time, venue cards.
- `Register Now` primary CTA.
- Sponsor/partner secondary CTA.

Design:
- Strong event-oriented image or background.
- Overlay for text readability.
- CTA buttons large enough for mobile.
- First viewport should show the event identity and hint of the next section.

### 4.3 What To Expect

Cards:
- Fitness Activities.
- Networking & Community.
- Faith & Inspiration.

Each card:
- Icon.
- Short heading.
- Concise benefits.

### 4.4 Schedule

Mobile:
- Vertical timeline.

Desktop:
- Timeline or structured table.

Schedule:
- 8:00 AM Registration & Check-In.
- 8:30 AM Warm Up Session.
- 9:00 AM Fitness Activities Begin.
- 10:30 AM Networking Break.
- 11:00 AM Inspirational Session.
- 12:00 PM Games & Engagement Activities.
- 1:00 PM Closing & Group Photos.

### 4.5 Ticket Pricing

Packages:
- Regular Pass, NGN 3,500.
- Premium Pass, NGN 9,500.

Behavior:
- Show disabled state when a package is inactive.
- Show sold-out state when sales limit is reached.
- Do not allow inactive packages to be selected.
- Highlight Regular as the affordable entry package.
- Highlight Premium as recommended/VIP.

### 4.6 Media Section

Render a media section on the landing page when at least one active media item exists.

Content:
- Section heading (e.g. "See The Energy").
- Grid or carousel of media items.
- Each item displays a title, description, and embedded video or image.
- Items are ordered by `sort_order`.

Behavior:
- Section is hidden when no active media items exist.
- Embedded video items use responsive iframe or video embeds.
- Image items use optimized img tags with descriptive alt text.
- Media section is placed between the What To Expect section and the Ticket Pricing section.

### 4.7 FAQ

Accordion behavior:
- One item can open at a time or multiple can remain open.
- Keyboard accessible.
- Default collapsed on mobile.

### 4.8 Sponsor CTA

Behavior:
- Opens sponsor enquiry form section or dedicated modal.
- Shows loading state during submission.
- Shows success or validation errors.

## 5. Registration Page Flow

### Form Sections

1. Contact information.
2. Ticket selection.
3. Safety and consent.
4. Privacy policy consent.
5. Review and submit.

Required UX:
- Inline validation messages.
- Loading spinner on submit.
- Disabled submit while request is in progress.
- Friendly error summary.
- Preserve entered values after validation error.
- Privacy policy consent checkbox linked to the `/privacy-policy` page (opens in new tab).

Ticket selection:
- Card/radio style.
- Price visible.
- Benefits visible.
- Inactive package disabled.

Duplicate detection UX:
- When the user blurs the email or phone field, an asynchronous check against `/register/check-duplicate` is made.
- If a duplicate is found, a visible warning is shown inline: "We found an existing registration with this [email/phone]. Would you like to continue or use your existing registration code instead?"
- Server-side duplicate check on form submission produces the same warning if the frontend check was skipped.
- User must explicitly confirm to proceed past a duplicate warning.

Submission behavior:
- Without JavaScript: standard POST and redirect.
- With JavaScript: AJAX submit and redirect based on JSON response.

Post-registration WhatsApp CTA:
- After successful registration creation (before payment), show a WhatsApp CTA:
  "Need help? Chat with us on WhatsApp" linking to the support WhatsApp number.
- This CTA appears on the payment page below the registration summary.

## 6. Payment Page Flow

Content:
- Event name.
- Registration summary.
- Selected package.
- Amount due.
- Payment status.
- `Proceed To Payment` CTA.
- Payment trust indicators (required, prominently placed above the payment CTA):
  - SSL / Secure Payment badge with padlock icon.
  - "Powered by Paystack" logo or "Powered by Flutterwave" logo depending on active gateway.
  - Visible support contact (phone number or email).
  - Refund and cancellation policy notice (one sentence or a link to the policy section).
- WhatsApp support CTA below the payment section.

States:
- `pending_payment`: show payment CTA with full trust indicators.
- `payment_processing`: show refresh/retry note and support WhatsApp link.
- `paid`: redirect or link to confirmation.
- `failed`: show retry CTA, error message, and support contact with WhatsApp link.
- `cancelled`: show support contact and WhatsApp link.

## 7. Confirmation Page Flow

Content:
- Success heading.
- Participant name.
- Package.
- Registration code.
- Payment status.
- Date, time, venue.
- WhatsApp community CTA (join the event WhatsApp group).
- Email confirmation note.
- WhatsApp support CTA for issues.

Behavior:
- WhatsApp community CTA only shown for paid registrations.
- WhatsApp community CTA is prominent and clearly distinct from the support CTA.
- Registration code should be easy to copy (tap-to-copy behavior on mobile).
- Add support contact for issues.

## 7a. Pre-Launch Lead Capture Page Flow

Displayed at `/pre-launch` when `event_settings.sales_status` is `pre_launch`.

Content:
- Event branding and hero image.
- Headline: "Registration Opens Soon."
- Sub-headline: "Be the first to know when registration opens."
- Lead capture form with email and WhatsApp number fields.
- Submit CTA: "Notify Me."
- Privacy policy notice.

Behavior:
- Form submission shows a success message without navigating away.
- Duplicate submissions receive the same success message.
- Form is hidden after successful submission in the same session.

## 8. Admin UI Flow

### Dashboard

Operational metric cards:
- Total registrations.
- Paid registrations.
- Pending payments.
- Total revenue.
- Regular pass count.
- Premium pass count.
- Sponsor enquiries.
- Check-in count, if enabled.

Analytics dashboard widgets (lightweight, sourced from `AnalyticsService`):
- Registration conversion rate: percentage of registrations that resulted in a paid status.
- Abandoned registrations: count of registrations created but not paid, with trend over time.
- Payment success rate: percentage of payment attempts that succeeded.

Charts:
- Registrations over time.
- Package split.
- Payment status split.

### Registration List

Features:
- Search by name, email, phone, or registration code.
- Filter by status and package.
- Date range filter.
- Export CSV.
- Row status badges.

### Registration Detail

Display:
- Attendee details.
- Package.
- Payment attempts.
- Registration code.
- Status history if available.
- Manual check-in action if allowed.
- Sensitive fields (medical note, emergency contact) visible only to `super_admin` and `event_manager`; hidden for `checkin_staff`.

### Sponsor Enquiry List

Features:
- Search and filter by status and sponsorship interest type.
- Update lead status.
- Interest type displayed as a labeled badge.

### Media Management

Features:
- List all media items with preview, type badge, and active status.
- Create, edit, activate, deactivate, reorder, and delete items.
- Title, description, media type, URL or embed code, and category fields.

### Lead Capture List

Features:
- View email and WhatsApp number of pre-launch leads.
- Date range filter.
- CSV export.

### Audit Log Viewer

Features:
- Paginated list of audit events.
- Filter by admin user, action type, and date range.
- Display user, action, affected record, timestamp, and IP address.
- Read-only; no editing of audit log entries.

## 9. Components

Recommended reusable components:
- Button.
- Icon button.
- Alert.
- Badge.
- Modal.
- Form input.
- Select.
- Checkbox.
- Radio card.
- Loading spinner.
- Empty state.
- Data table.
- Pagination.
- Admin metric card.
- Analytics widget card.
- Accordion.
- Timeline.
- Media embed card.
- Floating WhatsApp button (rendered in public layout template on all public pages).
- Duplicate warning banner.
- Payment trust indicator block.

### Floating WhatsApp Button

The floating WhatsApp button is a persistent element in the public layout.

Specification:
- Fixed position, bottom-right corner.
- WhatsApp brand icon.
- Links to `wa.me/{WHATSAPP_SUPPORT_NUMBER}` with a pre-filled message (configurable).
- Tooltip label: "Chat with us on WhatsApp."
- Visible on all public pages: homepage, registration, payment, confirmation, pre-launch, privacy policy.
- Z-index above all other elements.
- On mobile: icon only.
- On desktop: icon with label.

## 10. Visual Direction

The site should feel:
- Energetic.
- Uplifting.
- Clean.
- Modern.
- Community-driven.
- Trustworthy.

Recommended palette direction:
- White or off-white base.
- Deep readable text color.
- Fitness-inspired accent color.
- Warm faith/community accent.
- Strong CTA color with accessible contrast.

Avoid:
- Overly decorative landing page patterns.
- Hard-to-read gradients.
- Text over busy images without overlay.
- Tiny mobile touch targets.
- Inconsistent button styles.

## 11. Accessibility Requirements

- Semantic landmarks: `header`, `main`, `section`, `footer`.
- One H1 per page.
- Form labels tied to inputs.
- Error messages tied to fields.
- Keyboard accessible menus and accordions.
- Visible focus states.
- Color contrast checked.
- Images include meaningful alt text.
- Buttons use real `button` elements for actions.

## 12. SEO Requirements

Public pages must include:
- Meta title.
- Meta description.
- Open Graph title, description, image, URL.
- Twitter/X card metadata.
- Canonical URL.
- Event schema markup.
- Descriptive alt text.

Suggested title:

```text
Faith & Fitness Rally Lagos | Fitness, Faith, Wellness & Community Event
```

Suggested description:

```text
Register for Faith & Fitness Rally Lagos, a powerful event combining fitness activities, faith, inspiration, networking, wellness, and community growth.
```

## 13. Analytics Events

Track:
- Homepage view.
- Register CTA click.
- Sponsor CTA click.
- Registration form start.
- Registration submit.
- Payment initialize.
- Payment success.
- Payment failure.
- WhatsApp CTA click.
- Sponsor enquiry submit.

