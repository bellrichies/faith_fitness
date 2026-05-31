# UI/UX Revamp Prompt: Faith & Fitness Rally Lagos

## 1. Brief

You are a senior UI/UX designer and frontend engineer specialising in modern, high-conversion event websites for the African market. Your task is to revamp the complete public-facing frontend of **Faith & Fitness Rally Lagos** — a community fitness and faith rally taking place in Lagos, Nigeria.

The revamp must produce a design that is:
- **Unique** — it should feel custom-built for this event, not like a generic event template.
- **Sleek and minimalistic** — no visual clutter; every element earns its place.
- **Visually striking** — bold, confident, energetic but grounded in faith and community.
- **Mobile-first** — designed for a Nigerian audience that is predominantly on mobile data connections.
- **High-converting** — every design decision should reduce friction and move visitors towards registration and payment.

The tech stack is PHP with server-rendered Tailwind CSS and Alpine.js. All implementation must stay within these constraints.

---

## 2. Brand Identity Direction

### Event Identity

**Name:** Faith & Fitness Rally Lagos
**Tagline:** "Strengthen Your Body. Renew Your Spirit. Connect With Purpose."
**Audience:** Lagos-based community members interested in faith, fitness, wellness, networking, and personal growth. Predominantly mobile users aged 20–45.
**Tone:** Energetic, uplifting, purposeful, trustworthy, community-driven.

### Color System

Define a complete design token system. The palette must feel bold and modern, not generic. The following direction is a starting point — refine it to achieve maximum visual impact:

**Primary accent:** A deep, rich electric green (e.g. `#00E676` or `#22C55E` range) — representing vitality, growth, and health. Use for primary CTAs and key highlights.

**Secondary accent:** A warm deep gold/amber (e.g. `#F59E0B` range) — representing faith, warmth, and community. Use for secondary highlights and decorative accents.

**Base background:** Near-black charcoal (e.g. `#0A0A0A` or `#0F0F0F`) for sections that need drama, contrasted with pure white (`#FFFFFF`) and a very light off-white (`#F8F8F8`) for clean, breathable sections. Avoid a fully light-mode-only design — strategic dark sections create a striking visual rhythm.

**Text:** High-contrast white on dark sections; near-black `#111111` on light sections. No grey text below 4.5:1 contrast ratio.

**Trust / success state:** Muted green.
**Warning / pending state:** Amber.
**Error state:** Soft coral red.

Define CSS custom properties (variables) for every token so the palette can be updated from a single location.

### Typography

Choose one strong display typeface and one clean body typeface. Both must be available from Google Fonts and load efficiently.

**Display typeface (headings, hero, section labels):** A geometric sans-serif with strong personality. Suggestions: `Syne`, `Space Grotesk`, `Outfit`, or `Plus Jakarta Sans`. Must feel editorial and modern.

**Body typeface (body copy, forms, tables):** A clean, highly legible humanist sans-serif. Suggestions: `Inter`, `DM Sans`, or `Nunito Sans`.

**Type scale (define all in rem, base 16px):**
- Display / Hero H1: 3.5rem–5rem, weight 800, tight letter-spacing.
- Section H2: 2.25rem–3rem, weight 700.
- Sub-heading H3: 1.5rem–1.75rem, weight 600.
- Body large: 1.125rem, weight 400.
- Body default: 1rem, weight 400.
- Label / caption: 0.875rem, weight 500.
- Micro / badge: 0.75rem, weight 600, uppercase, tracked.

**Mobile type scale:** Reduce display H1 to 2.5rem–3rem. All other sizes scale down proportionally.

### Iconography

Use **Lucide Icons** exclusively. Stroke weight 1.5px. Size tokens: 16px (inline), 20px (UI), 24px (feature), 40px (section icons).

### Spacing System

Use Tailwind's default spacing scale but define layout spacing tokens:
- Section vertical padding: 6rem desktop, 4rem mobile.
- Container max-width: 1200px, horizontal padding 1.5rem mobile / 2rem tablet / auto desktop.
- Card internal padding: 1.5rem mobile, 2rem desktop.
- Form field gap: 1.25rem.
- CTA button padding: 1rem 2rem desktop, 0.875rem 1.5rem mobile.

### Motion & Animation

Use subtle, purposeful motion only. Nothing that delays content:
- Fade-in-up on scroll for section content (threshold 0.1, once only).
- Hover: 200ms ease-out scale(1.02) on cards and buttons.
- CTA button: soft glow pulse on the primary button to draw the eye.
- Page transitions: instant (server-rendered; no SPA transitions).
- Respect `prefers-reduced-motion`.

---

## 3. Design System Components

Define and implement the following reusable components before building any page. All components must be composable PHP view partials or Tailwind utility classes.

### Buttons

**Primary CTA:**
- Background: primary accent color.
- Text: white, semi-bold, 0.875rem–1rem.
- Border radius: 9999px (pill shape).
- Padding: 0.875rem 2rem.
- Hover: darken 8%, scale(1.02), shadow.
- Active: scale(0.98).
- Disabled: 40% opacity, cursor-not-allowed.
- Pulse animation on the hero CTA only.

**Secondary CTA:**
- Background: transparent.
- Border: 1.5px solid current accent color.
- Text: accent color.
- Same radius and padding as primary.
- Hover: fill to 10% opacity background.

**Ghost / text button:**
- No background, no border.
- Underline on hover.
- Used for low-emphasis actions.

**Icon button:**
- Square, border-radius 50%, 40px.
- Used for floating WhatsApp button and social icons.

### Form Elements

All form elements must be consistent and accessible:
- **Input / Textarea:** Full-width. Border: 1.5px solid `#E5E7EB`. Border radius: 10px. Focus: 2px ring using primary accent. Background: white. Height: 52px (inputs), auto (textarea).
- **Label:** 0.875rem, weight 600, `#374151`, sits above the field with 4px gap.
- **Helper text:** 0.8125rem, `#6B7280`, below field.
- **Error state:** Border color coral red, error message in coral red below field.
- **Select:** Custom styled with Lucide ChevronDown icon.
- **Checkbox:** Custom styled with accent color check. 20px square, border-radius 5px.
- **Radio card:** Full-card radio for ticket selection. Border 2px solid transparent; selected state border turns primary accent with a subtle accent-tinted background.

### Cards

**Feature card (What To Expect):**
- Background: white or dark-variant.
- Border radius: 16px.
- Soft shadow: `0 4px 24px rgba(0,0,0,0.07)`.
- Icon in a rounded accent-tinted container (48px).
- Heading + body copy.
- Hover: lift shadow, slight Y-translate.

**Ticket card (pricing):**
- Border radius: 20px.
- Regular card: white background with subtle border.
- Premium card: deep dark background (charcoal) with primary accent border and a "Recommended" badge.
- Price displayed large in display typeface.
- Benefit list with checkmark icons.
- Full-width CTA button at bottom.
- Selected state: 2px accent-colored border ring.

**Stat / metric card (admin dashboard):**
- Clean white card with a colored left-border accent.
- Large number in display typeface.
- Label below in small caps.
- Trend indicator (up/down arrow with percentage).

**Media card:**
- 16:9 aspect ratio thumbnail.
- Play button overlay for video.
- Title and category label below.
- Hover: overlay darkens, play icon scales.

**Admin data row:**
- Alternating subtle row backgrounds.
- Status badges as pill labels with color-coded backgrounds.
- Action icons at row end.

### Badges / Pills

- Status badges: pill shape, 0.75rem, weight 600, uppercase. Color variants: green (paid/active), amber (pending), red (failed/cancelled), grey (inactive), blue (processing).
- Category label: small pill, outlined, no fill.

### Floating WhatsApp Button

- Fixed bottom-right: 24px from bottom, 24px from right.
- 56px circle on mobile, 56px circle + label on desktop.
- WhatsApp green (#25D366) background.
- White WhatsApp icon (Lucide MessageCircle or custom SVG).
- Subtle drop shadow.
- On hover: scale(1.08).
- Tooltip: "Chat with us on WhatsApp" on desktop hover.
- Must not overlap the mobile navigation bar or any interactive element.

### Navigation

**Public header (desktop):**
- Full-width sticky header.
- Transparent on hero viewport, transitions to solid dark/white on scroll (configurable per page).
- Left: Logo mark + event name in display typeface.
- Center: Navigation links (smooth scroll anchors on homepage, hard links on other pages).
- Right: "Register Now" primary CTA button.
- Backdrop blur when translucent.

**Public header (mobile):**
- Logo + event name on left.
- Hamburger icon on right.
- Full-height slide-in drawer from right. Dark overlay behind drawer.
- Drawer contains nav links stacked vertically, and a full-width "Register Now" button at bottom.
- Close icon at top-right of drawer.

**Admin sidebar (desktop):**
- Fixed left sidebar, 260px width.
- Dark background.
- Logo/project name at top.
- Navigation groups with section labels.
- Active link: accent-colored left border, accent-tinted background.
- Collapsed icon-only mode at 1024px breakpoint.

**Admin topbar (mobile):**
- Fixed top bar with hamburger + slide-out sidebar overlay.

### Accordion (FAQ)

- Fully closed by default.
- Question row: full-width clickable area, Lucide Plus/Minus icon animating on open/close.
- Answer: smooth height animation using Alpine.js `x-collapse`.
- Divider between items, no outer box.
- One open at a time or multi-open (configurable).

### Timeline (Schedule)

- Mobile: vertical line with circular nodes.
- Desktop: alternating left/right cards on a central line.
- Node color: primary accent on active item, grey on future items.
- Each node: time label + activity title + optional description.

### Toast / Alert

- Slide-in from top-right.
- Variants: success (green), warning (amber), error (red), info (blue).
- Auto-dismiss after 4 seconds with manual close button.
- Icon + short message.

---

## 4. Page-by-Page Design Specifications

### 4.1 Landing Page (`/`)

The landing page must work as a single continuous scroll with a clear visual hierarchy and natural section rhythm. Dark and light sections must alternate to create visual breathing room and section separation without relying on full-bleed dividers.

#### Hero Section

**Goal:** Communicate the event identity and drive registration within the first 5 seconds.

Layout:
- Full-viewport height on desktop (100vh), minimum 90vh on mobile.
- Background: full-bleed dark (near-black) with a high-quality event photograph or abstract fitness/faith imagery as an overlay. Apply a dark gradient from bottom-left to maintain text legibility: `linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 100%)`.
- Optional: abstract geometric shapes or particle-effect overlay using CSS only (no heavy JS libraries).

Content (left-aligned on desktop, center-aligned on mobile):
- Micro-label above the headline: pill-shaped badge in primary accent — e.g. `LAGOS · 2026` — in micro type, uppercase, tracked.
- H1 headline: large display type in 2–3 lines. Break deliberately for rhythm. Example:
  ```
  Faith.
  Fitness.
  Community.
  ```
  Or full tagline broken across lines.
- Sub-headline: 1.125rem body text, max 2 lines, `#D1D5DB` color.
- Event info strip: three horizontal cards (or pill tags) showing Date, Time, and Venue icons with labels. Use Lucide Calendar, Clock, MapPin icons.
- CTA group: "Register Now" primary pill button + "Become a Sponsor" ghost button. On mobile, stack vertically.
- Optional: a subtle countdown timer (days/hours) in monospace type below the CTAs.

Design details:
- Headline must use the display typeface at maximum weight.
- Animate: headline words fade-in sequentially on page load (200ms stagger, no delay on first word). Keep subtle — no dramatic effects that delay comprehension.
- The hero must load instantly; use a CSS gradient placeholder behind the image while it loads.

#### What To Expect Section

**Goal:** Build desire and justify attendance.

Layout:
- Light background section.
- Section heading centered: "What To Expect" with a short descriptor line below.
- Three cards in a row on desktop; single column stack on mobile.
- Each card: large accent-tinted icon container, bold heading, 2–3 lines of benefit copy.
- Cards animate in with a staggered fade-up on scroll.

Cards:
1. **Fitness & Movement** — icon: `Activity` or `Zap`. Body: group fitness sessions, warm-up, and high-energy workouts led by expert trainers.
2. **Faith & Inspiration** — icon: `Sun` or `Heart`. Body: powerful messages, spiritual encouragement, and a community grounded in purpose.
3. **Networking & Community** — icon: `Users`. Body: connect with like-minded Lagos professionals, wellness advocates, and community leaders.

#### Media Section (conditional)

**Goal:** Show social proof through video and imagery. Only rendered when active media items exist.

Layout:
- Dark background section for contrast against the preceding light section.
- Section heading: "See The Energy" or "Feel The Atmosphere".
- Grid of media cards: 3 columns on desktop, 2 on tablet, 1 on mobile.
- Each card: 16:9 ratio, rounded corners (16px), thumbnail or embed preview, title below.
- Video cards: clicking opens a lightweight modal with an embedded player (no full page navigation).
- Category filter pills above the grid (All, Fitness Clips, Highlights, Vision).

#### Event Schedule Section

**Goal:** Set expectations and build anticipation.

Layout:
- Light background.
- Section heading: "Event Day Schedule".
- Desktop: central vertical timeline with alternating left/right entry cards.
- Mobile: left-aligned vertical timeline.
- Each entry: time chip (primary accent background, white text, rounded, monospace), activity title, optional short description.
- Timeline line: 2px with primary accent color, nodes are filled circles.

Schedule entries:
- 8:00 AM — Registration & Check-In
- 8:30 AM — Warm Up Session
- 9:00 AM — Fitness Activities
- 10:30 AM — Networking Break
- 11:00 AM — Inspirational Session
- 12:00 PM — Games & Engagement
- 1:00 PM — Closing & Group Photos

#### Ticket Pricing Section

**Goal:** Drive ticket selection and immediate registration action.

Layout:
- Dark background for contrast and visual focus.
- Section heading centered: "Choose Your Pass" with sub-text "Join us for a day of energy, faith, and community."
- Two ticket cards side by side on desktop, stacked on mobile.
- Regular Pass card: light/white background.
- Premium Pass card: charcoal-dark background with primary accent border. Floating "Most Popular" or "Best Value" badge at top-right.

Regular Pass card:
- Name: "Regular Pass"
- Price: NGN 3,500 in display typeface, large.
- Benefits list with Lucide Check icons.
- CTA: "Register — Regular" (secondary style).

Premium Pass card:
- Name: "Premium Pass"
- Price: NGN 9,500 in display typeface, large, in primary accent color.
- Benefits list with accent-colored Check icons.
- CTA: "Register — Premium" (primary style).
- Subtle glow or accent shadow behind the card.

Both CTAs scroll to or link to `/register` with the respective package pre-selected.

#### Pre-Launch Mode Override

When `sales_status = pre_launch`, the Ticket Pricing section is replaced entirely by a "Registration Opening Soon" block with:
- A countdown timer to the registration open date (if known).
- A short message: "Secure your spot — be the first to know when registration opens."
- The lead capture form inline: email + WhatsApp number fields + "Notify Me" CTA.
- No ticket prices shown.

#### Social Proof / Testimonials Section (conditional)

**Goal:** Reduce hesitation through peer validation.

Layout:
- Light background.
- Only rendered when active testimonials exist.
- Section heading: "Voices From The Community."
- Horizontal scroll carousel on mobile. 3-column grid on desktop.
- Each testimonial card: quote mark in large accent color, quote text in italic, name and role label below, optional avatar.

#### Sponsor & Partner Section

**Goal:** Attract sponsorship enquiries.

Layout:
- Dark background.
- Section heading: "Partner With Us."
- Short paragraph on sponsorship value.
- Four sponsor interest type pills displayed as visual tags: Financial Sponsor, Product Sponsor, Fitness Partner, Media Partner.
- "Become a Sponsor" primary CTA that opens the sponsor enquiry form in a modal or scrolls to it.

Sponsor enquiry modal or inline form:
- Organization name, contact name, email, phone, sponsorship interest type (styled radio cards), and message.
- Submit button + loading state.
- Success message inline.

#### FAQ Section

Layout:
- Light background.
- Section heading: "Frequently Asked Questions."
- Max-width 800px centered accordion.
- Plus/minus icon rotates 45° on open.
- Smooth height transition.

#### Footer

Layout:
- Dark background.
- Three columns on desktop; stacked on mobile.
- Column 1: Logo + event name + tagline + social icon row (WhatsApp, Instagram, Twitter/X, Facebook).
- Column 2: Quick links (About, Schedule, Tickets, FAQ, Sponsor, Privacy Policy).
- Column 3: Contact details (phone, email, venue address with MapPin icon) + WhatsApp chat CTA link.
- Bottom bar: copyright line + "Powered by Paystack" micro-badge.

---

### 4.2 Pre-Launch Lead Capture Page (`/pre-launch`)

**Goal:** Collect early interest before registration opens.

Layout:
- Full-viewport single-column centered layout. Dark background.
- Top: event logo / name.
- Large display headline: "Registration Opens Soon."
- Sub-text: "Be the first to know and secure your place at Lagos's most energising community rally."
- Optional countdown timer.
- Card containing the form: white card, 480px max-width, centered, rounded 20px, shadow.
- Form fields: Email Address, WhatsApp Number.
- CTA: "Notify Me When Registration Opens" — full width primary button.
- Success state: form replaced by a check-circle animation + message: "You're on the list! We'll reach you on WhatsApp and email the moment registration opens."
- Privacy notice below form: small grey text linking to Privacy Policy.

---

### 4.3 Registration Page (`/register`)

**Goal:** Convert intent into a completed, paid registration with zero friction.

Layout:
- Light background page. Single column, max-width 640px, centered on desktop.
- Page heading: "Register for Faith & Fitness Rally Lagos."
- Sub-text: event date, time, venue in a horizontal info strip (same component as hero).

Form structure (single page, not stepped):

**Section 1 — Your Details**
- Full Name
- Phone Number
- Email Address

**Section 2 — Select Your Pass**
Two full-width radio cards stacked vertically. Each card shows the pass name, price, and 3 key benefits. Selected card highlighted with accent border.

**Section 3 — Safety & Consent** (collapsible if fields are optional)
- Gender (optional select)
- Age Range (optional select)
- Emergency Contact (optional)
- Fitness Level (optional select)
- Medical Note (optional textarea)

**Section 4 — Agreements**
- Waiver checkbox: "I agree to the physical activity waiver."
- Communication consent checkbox.
- Privacy policy consent: "I have read and agree to the [Privacy Policy]." Link opens in new tab.

**Submit button:** Full-width primary pill button. "Complete Registration →"

**Duplicate warning:**
When email or phone matches an existing registration, a banner appears between the form and the submit button:
- Amber background, warning icon.
- Message: "We found an existing registration with this [email / phone number]. [Continue with existing registration] or [Proceed anyway]."
- The submit button is disabled until the user explicitly acknowledges the warning.

**Error states:**
- Red border on invalid fields.
- Error message directly below each field.
- Shake animation on the submit button if unresolved errors exist on submit attempt.

**Loading state:**
- Submit button transitions to "Processing…" with a spinner.
- Form fields become disabled.

---

### 4.4 Payment Page (`/payment/{registrationCode}`)

**Goal:** Move from intent to completed payment with maximum trust and minimum doubt.

Layout:
- Light background. Two-column on desktop (summary left, action right). Single column on mobile.

**Left / top — Order Summary:**
- Event name and date.
- Attendee name.
- Selected package name and price.
- Amount due in large display type.
- A subtle dashed separator line.

**Right / bottom — Payment Action:**
- Trust indicator block (required, above the CTA):
  ```
  🔒  Secured by SSL Encryption
  Powered by [Paystack logo]
  Support: [phone] · [email]
  Refunds: [one-line policy]
  ```
  Style: grey bordered card, small type, soft background.
- "Proceed to Payment" primary full-width button.
- WhatsApp support link below button: "Need help? Chat with us →" (WhatsApp icon).

**Payment states:**
- `pending_payment`: show the full action panel above.
- `payment_processing`: replace CTA with a spinner + "Verifying your payment…" + "If this takes too long, [contact support]."
- `paid`: replace with a success banner + "View your confirmation →" link.
- `failed`: replace CTA with an error banner + "Retry Payment" button + support link.
- `cancelled`: show a neutral state + support contact.

---

### 4.5 Confirmation Page (`/registration/success/{registrationCode}`)

**Goal:** Celebrate the attendee, deliver everything they need, and activate the WhatsApp community.

Layout:
- White page. Single column max-width 600px centered.

**Hero area:**
- Large animated check-circle (CSS animation, no heavy library).
- H2: "You're In! 🎉" or "Registration Confirmed."
- Sub-text: "Welcome to Faith & Fitness Rally Lagos. See you there."

**Details card:**
- Clean white card, subtle shadow.
- Grid of: Attendee Name, Package, Amount Paid, Registration Code, Event Date, Time, Venue.
- Registration code styled as a monospace pill with a copy-to-clipboard icon. On tap: icon changes to a check for 2 seconds.

**WhatsApp community CTA block** (paid only):
- Section with a WhatsApp-green accent background strip.
- Icon: WhatsApp logo.
- Heading: "Join the Attendee Community."
- Body: "Get event updates, preparation tips, and connect with other attendees."
- Button: "Join WhatsApp Group" — WhatsApp green, full-width on mobile.

**Email notice:**
- Subtle grey text: "A confirmation email has been sent to [email address]."

**Support CTA:**
- Text link: "Questions? Chat with us on WhatsApp."

---

### 4.6 Privacy Policy Page (`/privacy-policy`)

Layout:
- White background. Single column prose layout. Max-width 720px. Comfortable reading line-length.
- Back link at top.
- H1 heading, last-updated date, structured sections with H2 headings.
- No distracting design elements; clean document feel.

---

### 4.7 Admin Dashboard

The admin interface must be a separate, distinct visual system from the public site. It should feel professional, data-dense but not overwhelming, and clearly role-segregated.

**Design language:**
- Sidebar navigation on desktop. Clean white main content area.
- Sidebar: dark background, grouped navigation links, role label chip at the bottom.
- Topbar: breadcrumb + page title on the left; user name + logout on the right.
- Cards with a single accent-colored left-border stripe to denote metric type.
- Tables: clean with alternating row shading, status badge pills, action icon buttons.
- Forms: same form component system as the public site.

**Analytics widget cards:**
- Three summary cards above the main metrics: Registration Conversion Rate, Abandoned Registrations, Payment Success Rate.
- Each card: large percentage/count in display type, label, small contextual chart (sparkline or mini bar).

**Status badges (consistent across all tables):**
- `paid` / `active` / `sent`: green pill.
- `pending_payment` / `processing` / `pending`: amber pill.
- `failed` / `cancelled` / `inactive`: red pill.
- `checked_in`: blue pill.
- `new` (sponsor lead): grey pill.
- `contacted`: teal pill.
- `converted`: green pill.
- `closed`: red pill.

---

## 5. Responsive Breakpoints

```
xs:  0px    (mobile portrait — primary design target)
sm:  480px  (mobile landscape)
md:  768px  (tablet portrait)
lg:  1024px (tablet landscape / small desktop)
xl:  1280px (standard desktop)
2xl: 1536px (wide desktop)
```

All layouts must be tested and verified at `xs`, `md`, `lg`, and `xl`. No horizontal overflow at any breakpoint.

---

## 6. Performance Requirements

- **Largest Contentful Paint (LCP):** < 2.5 seconds on a 4G mobile connection.
- **Cumulative Layout Shift (CLS):** < 0.1. Reserve space for images before they load using explicit width/height or aspect-ratio CSS.
- **First Input Delay (FID):** < 100ms. Minimal blocking JavaScript on page load.
- **Images:** Use WebP format. Lazy-load all images below the fold. Specify intrinsic width and height on all img tags. Hero image must be preloaded.
- **Fonts:** Use `font-display: swap`. Preconnect to Google Fonts. Subset fonts to Latin + Latin-Extended only.
- **CSS:** Tailwind purge/JIT mode only. No unused CSS shipped.
- **JavaScript:** Alpine.js loaded as a module. No jQuery. No heavy animation libraries.
- **Icons:** Lucide loaded as individual SVG imports, not a full icon bundle.

---

## 7. Accessibility Requirements

- Minimum WCAG 2.1 AA compliance.
- Color contrast ratio ≥ 4.5:1 for all body text; ≥ 3:1 for large text and UI components.
- All interactive elements reachable by keyboard (`Tab`, `Enter`, `Space`, `Escape`).
- Visible focus ring on every focusable element (2px, offset 2px, primary accent color).
- One `<h1>` per page with correct heading hierarchy.
- `<nav>` landmark with `aria-label`.
- Form inputs have associated `<label>` elements.
- Error messages are `aria-live` regions or associated to inputs via `aria-describedby`.
- Modal dialogs trap focus and close on `Escape`.
- FAQ accordion uses `<button>`, `aria-expanded`, and `aria-controls`.
- Images have descriptive `alt` text; purely decorative images use `alt=""`.
- WhatsApp floating button has `aria-label="Chat with us on WhatsApp"`.
- `prefers-reduced-motion`: all animations must be disabled or reduced when this media query is active.
- `prefers-color-scheme`: optionally support system dark mode. At minimum, do not break under dark mode forced by the OS.

---

## 8. Implementation Instructions For The AI Engineer

When implementing this design, follow this process:

### Step 1 — Design Token Setup
Before touching any page template, define all CSS custom properties in a single `resources/css/tokens.css` file (or Tailwind config `theme.extend`):
- Color palette (all variants).
- Typography scale.
- Spacing tokens.
- Border radius tokens.
- Shadow tokens.
- Transition tokens.

### Step 2 — Component Library
Build every component listed in Section 3 as a standalone PHP partial in `resources/views/components/`. Test each component in isolation before using it in pages.

### Step 3 — Public Layout
Build the base public layout (`resources/views/layouts/public.php`) including:
- HTML boilerplate with all SEO slots.
- Header (transparent + scrolled states).
- Floating WhatsApp button.
- Footer.
- Alpine.js initialization.
- Font loading with `preconnect` and `font-display: swap`.

### Step 4 — Page by Page
Build pages in this order:
1. Landing page (`/`).
2. Registration page (`/register`).
3. Payment page (`/payment/{code}`).
4. Confirmation page (`/registration/success/{code}`).
5. Pre-launch page (`/pre-launch`).
6. Privacy policy page (`/privacy-policy`).
7. Admin layout and dashboard.
8. Remaining admin pages.

### Step 5 — Quality Checks
After each page is built:
- Open in Chrome DevTools mobile emulator at 390px width (iPhone 14).
- Check no horizontal scrollbar.
- Check font sizes are legible (minimum 16px for body inputs).
- Check CTA buttons are at minimum 44px tall.
- Check floating WhatsApp button does not overlap any interactive element.
- Run Lighthouse on mobile mode; target Performance ≥ 85, Accessibility ≥ 90.
- Check keyboard navigation flows logically.

### Step 6 — Cross-Browser Check
Test in:
- Chrome mobile (Android)
- Safari mobile (iOS)
- Chrome desktop
- Firefox desktop

### Step 7 — Animation Polish
Add scroll-triggered animations last, after all layout and content is confirmed correct. Never use animation to mask layout problems.

---

## 9. What To Avoid

The following patterns are explicitly prohibited in this design:

- **Clip-art or stock-photo style icons** — use Lucide SVG icons only.
- **Generic event flyer aesthetic** — no cluttered posters, rainbow gradients, or excessive drop shadows.
- **Text over busy imagery without overlay** — hero image must always have a sufficient dark gradient overlay.
- **Tiny tap targets** — no interactive element below 44×44px on mobile.
- **Layout jank** — no elements that shift position after load (CLS must be < 0.1).
- **Font size below 14px** — nothing smaller than 14px visible to users.
- **Inconsistent border radii** — stick to the defined token set (10px inputs, 16px cards, 20px large cards, 9999px pills/buttons).
- **Multi-color button palette** — two button styles maximum on any given page.
- **Auto-playing video or audio** — media items must require user interaction to play.
- **Heavy JavaScript animation libraries** — no GSAP, Three.js, or particle engines on public pages.
- **Unoptimised images** — every image must be WebP and properly sized.
- **Placeholder text in production** — all `[PENDING: ...]` markers must be resolved before launch.

---

## 10. Deliverables Checklist

The revamp is complete when all of the following are verified:

- [ ] Design token file covers all colors, typography, spacing, radius, shadows, and transitions.
- [ ] All components in Section 3 are built as reusable partials.
- [ ] Landing page: all sections rendered, media section conditionally shown, pre-launch mode overrides ticket section.
- [ ] Landing page: floating WhatsApp button visible on all viewport sizes.
- [ ] Registration page: duplicate warning prompt works, privacy consent checkbox present.
- [ ] Payment page: all trust indicators visible, all status states styled.
- [ ] Confirmation page: WhatsApp community CTA only for paid status, registration code tap-to-copy.
- [ ] Pre-launch page: form success state renders inline.
- [ ] Privacy policy page: clean prose layout.
- [ ] Admin dashboard: sidebar navigation, analytics widgets, status badges consistent.
- [ ] All pages pass Lighthouse Accessibility ≥ 90.
- [ ] No horizontal overflow at 390px mobile viewport.
- [ ] Floating WhatsApp button does not overlap any interactive element at any breakpoint.
- [ ] All animations respect `prefers-reduced-motion`.
- [ ] All images are WebP, have explicit dimensions, and have descriptive alt text.
- [ ] No unused CSS or JavaScript shipped to the browser.
