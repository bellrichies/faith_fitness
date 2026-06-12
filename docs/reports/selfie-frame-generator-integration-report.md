# Selfie Frame Generator — Integration Report

**Branch:** `feature/selfie-frame-generator`
**Date:** 2026-06-12
**Author:** Claude Sonnet 4.6 (automated implementation)

---

## Summary

A complete **Selfie Frame Generator** has been integrated into the existing Faith & Fitness Rally Lagos website. The feature allows visitors to upload a photo, crop and reposition it, generate a branded 1080×1080 PNG frame, download it, share it on social media, and proceed to event registration — all without sending the user's photo to the server.

Admin users can enable/disable the generator, upload frame overlay templates, manage campaign texts, and view analytics.

---

## Files Created

### Database Migrations

| File | Description |
|------|-------------|
| `database/migrations/017_create_selfie_frame_settings_table.sql` | Generator settings (enabled flag, event info, text config) |
| `database/migrations/018_create_selfie_frame_templates_table.sql` | Frame overlay template records |
| `database/migrations/019_create_selfie_frame_campaign_texts_table.sql` | Admin-managed campaign text options |
| `database/migrations/020_create_selfie_frame_events_table.sql` | Analytics events table with indexes |
| `database/migrations/021_add_source_to_registrations.sql` | Adds `source` column to registrations table |

### Database Seeders

| File | Description |
|------|-------------|
| `database/seeders/selfie_frame_seeder.sql` | Default settings row + 4 default campaign texts |

### Repositories

| File | Description |
|------|-------------|
| `app/Repositories/SelfieFrameSettingsRepository.php` | Settings CRUD |
| `app/Repositories/SelfieFrameTemplateRepository.php` | Template CRUD, activate/deactivate |
| `app/Repositories/SelfieFrameCampaignTextRepository.php` | Campaign text CRUD |
| `app/Repositories/SelfieFrameEventRepository.php` | Analytics event recording and aggregation |

### Services

| File | Description |
|------|-------------|
| `app/Services/SelfieFrameConfigService.php` | Builds the public JSON config for the frontend |
| `app/Services/SelfieFrameTemplateService.php` | File upload validation, storage, activation, deletion |
| `app/Services/SelfieFrameAnalyticsService.php` | Event recording, dashboard stats, conversion rates |

### Controllers

| File | Description |
|------|-------------|
| `app/Controllers/SelfieFrameController.php` | Public page, config API, analytics API |
| `app/Controllers/Admin/SelfieFrameAdminController.php` | Admin settings, template upload/activate/delete, campaign text CRUD |

### Views

| File | Description |
|------|-------------|
| `resources/views/pages/selfie-frame.php` | Public generator page (hero, how-it-works, 4-step wizard) |
| `resources/views/admin/selfie-frame/index.php` | Admin management page (analytics cards, settings, templates, campaign texts) |

### Frontend Assets

| File | Description |
|------|-------------|
| `public/assets/js/selfie-frame.js` | Full client-side generator: config fetch, validation, Cropper.js integration, canvas generation, download, share, analytics tracking |
| `public/assets/selfie-frames/templates/` | Upload directory for admin-uploaded PNG overlays |

---

## Files Modified

| File | Change |
|------|--------|
| `routes/web.php` | Added public `/selfie-frame` route and all admin routes |
| `routes/api.php` | Added `GET /api/selfie-frame/config` and `POST /api/selfie-frame/events` |
| `bootstrap/app.php` | Registered 4 repositories and 3 services in the DI container |
| `resources/views/layouts/public.php` | Added `$pageBodyScripts` slot for page-specific external script tags |
| `resources/views/layouts/admin.php` | Added "Selfie Frame" nav item to sidebar |
| `resources/views/pages/home.php` | Added selfie frame promotional section (restored from git + new section inserted) |
| `resources/views/pages/privacy-policy.php` | Added Section 11: Selfie Frame Generator privacy statement |

---

## Database Tables Added

### `selfie_frame_settings`
Stores generator configuration: enabled flag, active template ID, event date/venue/URL, default campaign text, text selection toggle.

### `selfie_frame_templates`
Stores admin-uploaded frame overlay metadata: name, overlay filename, canvas dimensions, photo area JSON, text layout JSON, active flag, creator ID.

### `selfie_frame_campaign_texts`
Stores the list of selectable campaign messages with active flag and sort order.

### `selfie_frame_events`
Stores anonymous analytics events: session UUID, event type, template ID, campaign text, source, hashed IP, hashed user agent, metadata JSON.

### `registrations.source` (added column)
Tracks where a registration originated (e.g. `selfie-frame`, `selfie-frame-section`, `homepage`).

---

## Public Routes

| Method | Route | Handler |
|--------|-------|---------|
| GET | `/selfie-frame` | `SelfieFrameController::show` |
| GET | `/api/selfie-frame/config` | `SelfieFrameController::config` |
| POST | `/api/selfie-frame/events` | `SelfieFrameController::recordEvent` |

## Admin Routes (auth + manager role + CSRF)

| Method | Route | Handler |
|--------|-------|---------|
| GET | `/admin/selfie-frame` | `SelfieFrameAdminController::index` |
| POST | `/admin/selfie-frame/settings` | `SelfieFrameAdminController::updateSettings` |
| POST | `/admin/selfie-frame/templates` | `SelfieFrameAdminController::uploadTemplate` |
| POST | `/admin/selfie-frame/templates/{id}/activate` | `SelfieFrameAdminController::activateTemplate` |
| POST | `/admin/selfie-frame/templates/{id}/delete` | `SelfieFrameAdminController::deleteTemplate` |
| POST | `/admin/selfie-frame/campaign-texts` | `SelfieFrameAdminController::storeCampaignText` |
| POST | `/admin/selfie-frame/campaign-texts/{id}` | `SelfieFrameAdminController::updateCampaignText` |
| POST | `/admin/selfie-frame/campaign-texts/{id}/delete` | `SelfieFrameAdminController::deleteCampaignText` |

---

## Admin Features

- Enable/disable the generator globally
- Upload transparent PNG frame overlays (validated: PNG only, exactly 1080×1080, max 5 MB)
- Set the active frame template
- Update event date (display text), venue, website URL
- Set default campaign text and toggle text selection for visitors
- Add, enable/disable, and delete campaign text options
- View 8-card analytics dashboard with conversion rate calculations

---

## Public Features

- Dedicated `/selfie-frame` page with hero, "how it works" steps, and 4-step wizard
- Step 1: Select campaign message (admin-configurable options)
- Step 2: Upload photo (JPG/JPEG/PNG, max 10 MB, SVG rejected, drag & drop supported)
- Step 3: Crop, zoom, reposition using Cropper.js (aspect ratio locked to 1:1)
- Step 4: Preview 1080×1080 generated PNG, download, share, or register
- Download as `faith-fitness-rally-selfie-frame.png`
- Share on WhatsApp, Facebook, X; Instagram instructions (no false direct-upload)
- Register CTA linking to `/register?source=selfie-frame`
- Homepage promotional section with "Generate My Selfie Frame" and "Register For Event" CTAs

---

## Security Measures

- Public user photos **never sent to the server** — all processing in-browser via Canvas API
- Frame overlays validated server-side: MIME type (`finfo`), dimensions (`getimagesize`), size, extension
- Randomized filenames for uploaded overlays (`bin2hex(random_bytes(16))`)
- Original filename never trusted or stored
- All admin routes protected by `AuthMiddleware` + `RoleMiddleware` + `CsrfMiddleware`
- Analytics endpoint validates event types against an allowlist; unknown types rejected with 422
- IP and user-agent stored as SHA-256 hashes only
- All view output escaped with `e()` helper (`htmlspecialchars`)
- Frame overlay storage inside `public/assets/selfie-frames/templates/` (validated PNG only)

---

## Analytics Events Tracked

| Event | Trigger |
|-------|---------|
| `page_view` | Page load |
| `photo_uploaded` | Valid file selected |
| `preview_generated` | Canvas generation complete |
| `download_clicked` | Download button clicked |
| `share_clicked` | WhatsApp/Facebook/X/Instagram button clicked |
| `register_clicked` | Register CTA clicked |
| `generation_failed` | Canvas error |

---

## Deployment Steps

1. Run migrations `017` through `021` via `php database/migrations/migrate.php`
2. Run seeder: `mysql -u USER -p DATABASE < database/seeders/selfie_frame_seeder.sql`
3. Ensure `public/assets/selfie-frames/templates/` is writable by the web server
4. Upload a 1080×1080 transparent PNG frame overlay via `/admin/selfie-frame`
5. Activate the uploaded template and verify `/selfie-frame` loads with the frame

---

## Known Limitations

- No server-side image generation fallback — requires a browser with Canvas API support (all modern browsers qualify)
- Cropper.js CDN dependency — a local copy should be bundled for production
- Frame overlay CORS: overlays must be served from the same origin (they are, via `/assets/selfie-frames/templates/`)
- No rate limiting on the analytics endpoint (relies on existing `RateLimitMiddleware` if globally applied)
- The default placeholder frame template must be uploaded manually by an admin; no default image ships in this commit
- `ALTER TABLE ... ADD COLUMN IF NOT EXISTS` requires MySQL 8.0+; on MySQL 5.7 the migration should check first

---

## Recommended Next Steps

1. Upload a branded transparent 1080×1080 PNG overlay in the admin panel
2. Add global rate limiting to `POST /api/selfie-frame/events` via `RateLimitMiddleware`
3. Bundle Cropper.js locally to remove CDN dependency
4. Add date range filtering to the admin analytics view
5. Consider a public gallery feature as a future campaign enhancement
6. Add participant name to frame as post-registration premium feature
