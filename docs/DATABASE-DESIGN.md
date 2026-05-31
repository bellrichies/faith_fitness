# Database Design: Faith & Fitness Rally Lagos

## 1. Database Principles

- MySQL or MariaDB.
- InnoDB engine.
- Foreign keys enabled.
- UTF-8 support with `utf8mb4`.
- Monetary amounts stored as `DECIMAL(12,2)`.
- Use UTC timestamps internally where possible.
- Keep payment records immutable except status and verification metadata updates.
- Use soft status changes instead of deleting important event records.

## 2. Entity Relationship Overview

```mermaid
erDiagram
    users ||--o{ admin_audit_logs : writes
    ticket_packages ||--o{ registrations : selected_by
    registrations ||--o{ payments : has
    registrations ||--o{ check_in_logs : has
    event_settings ||--o{ ticket_packages : configures

    users {
        bigint id PK
        string name
        string email
        string password_hash
        string role
        string status
    }

    ticket_packages {
        bigint id PK
        string name
        string slug
        decimal price
        json benefits
        boolean is_active
    }

    registrations {
        bigint id PK
        bigint ticket_package_id FK
        string registration_code
        string full_name
        string phone
        string email
        string status
        decimal amount
        datetime privacy_consent_at
    }

    payments {
        bigint id PK
        bigint registration_id FK
        string gateway
        string reference
        decimal amount
        string status
    }

    sponsor_enquiries {
        bigint id PK
        string organization_name
        string contact_name
        string email
        string phone
        string interest_type
        string status
    }

    lead_captures {
        bigint id PK
        string email
        string whatsapp_number
        timestamp created_at
    }

    media_items {
        bigint id PK
        string title
        string media_type
        text url
        string category
        boolean is_active
        int sort_order
    }

    email_jobs {
        bigint id PK
        string job_type
        json payload
        string status
        tinyint attempts
        datetime scheduled_at
    }
```

## 3. Core Tables

### 3.1 `users`

Admin users.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| name | VARCHAR(150) | NOT NULL | Admin name |
| email | VARCHAR(190) | NOT NULL, UNIQUE | Login email |
| password_hash | VARCHAR(255) | NOT NULL | `password_hash()` output |
| role | ENUM | NOT NULL | `super_admin`, `event_manager`, `checkin_staff` |
| status | ENUM | NOT NULL DEFAULT `active` | `active`, `inactive` |
| last_login_at | DATETIME | NULL | Last successful login |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Indexes:
- Unique index on `email`.
- Index on `role`.
- Index on `status`.

### 3.2 `event_settings`

Stores event-level public content and operational settings.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| event_name | VARCHAR(190) | NOT NULL | Faith & Fitness Rally Lagos |
| tagline | VARCHAR(255) | NULL | Hero tagline |
| description | TEXT | NULL | Event summary |
| event_date | DATE | NULL | Client confirmation required |
| event_time | TIME | NULL | Client confirmation required |
| venue | VARCHAR(255) | NULL | Client confirmation required |
| contact_phone | VARCHAR(50) | NULL | Public contact |
| contact_email | VARCHAR(190) | NULL | Public contact |
| whatsapp_group_url | TEXT | NULL | Show only after paid |
| capacity | INT UNSIGNED | NULL | Optional attendance cap |
| sales_status | ENUM | NOT NULL DEFAULT `open` | `draft`, `open`, `paused`, `closed`, `sold_out` |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

### 3.3 `ticket_packages`

Defines purchasable event passes.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| name | VARCHAR(100) | NOT NULL | Regular Pass, Premium Pass |
| slug | VARCHAR(120) | NOT NULL, UNIQUE | URL/API-safe code |
| price | DECIMAL(12,2) | NOT NULL | NGN amount |
| currency | VARCHAR(10) | NOT NULL DEFAULT `NGN` | Payment currency |
| benefits | JSON | NULL | Benefit list |
| is_active | BOOLEAN | NOT NULL DEFAULT true | Package availability |
| sales_limit | INT UNSIGNED | NULL | Optional package capacity |
| sort_order | INT | NOT NULL DEFAULT 0 | Display order |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Indexes:
- Unique index on `slug`.
- Index on `is_active`.
- Index on `sort_order`.

Seed data:
- Regular Pass, price `3500.00`.
- Premium Pass, price `9500.00`.

### 3.4 `registrations`

Stores attendee registration records.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| ticket_package_id | BIGINT UNSIGNED | FK, NOT NULL | Selected package |
| registration_code | VARCHAR(80) | NOT NULL, UNIQUE | Human-shareable ticket code |
| full_name | VARCHAR(190) | NOT NULL | Participant name |
| phone | VARCHAR(50) | NOT NULL | Participant phone |
| email | VARCHAR(190) | NOT NULL | Participant email |
| gender | VARCHAR(50) | NULL | Optional |
| age_range | VARCHAR(50) | NULL | Optional |
| emergency_contact | VARCHAR(100) | NULL | Optional |
| fitness_level | VARCHAR(50) | NULL | Optional |
| medical_note | TEXT | NULL | Optional safety note |
| waiver_accepted_at | DATETIME | NULL | Required if waiver enabled |
| consent_accepted_at | DATETIME | NULL | Required if communication consent enabled |
| privacy_consent_at | DATETIME | NULL | Privacy policy consent timestamp |
| status | ENUM | NOT NULL DEFAULT `pending_payment` | Registration status |
| amount | DECIMAL(12,2) | NOT NULL | Expected amount |
| currency | VARCHAR(10) | NOT NULL DEFAULT `NGN` | Currency |
| paid_at | DATETIME | NULL | Payment confirmed time |
| checked_in_at | DATETIME | NULL | Check-in time |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Statuses:
- `pending_payment`
- `payment_processing`
- `paid`
- `failed`
- `cancelled`
- `checked_in`

Indexes:
- Unique index on `registration_code`.
- Index on `email`.
- Index on `phone`.
- Index on `status`.
- Index on `ticket_package_id`.
- Composite index on `status, created_at`.

Foreign key:
- `ticket_package_id` references `ticket_packages(id)`.

### 3.5 `payments`

Stores payment transaction attempts.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| registration_id | BIGINT UNSIGNED | FK, NOT NULL | Related registration |
| gateway | ENUM | NOT NULL | `paystack`, `flutterwave` |
| reference | VARCHAR(190) | NOT NULL, UNIQUE | Gateway reference |
| amount | DECIMAL(12,2) | NOT NULL | Amount charged |
| currency | VARCHAR(10) | NOT NULL DEFAULT `NGN` | Currency |
| status | ENUM | NOT NULL DEFAULT `pending` | Transaction status |
| authorization_url | TEXT | NULL | Gateway checkout URL |
| gateway_response | JSON | NULL | Summary of verification response |
| paid_at | DATETIME | NULL | Successful payment time |
| failed_at | DATETIME | NULL | Failed payment time |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Statuses:
- `pending`
- `success`
- `failed`
- `abandoned`

Indexes:
- Unique index on `reference`.
- Index on `registration_id`.
- Index on `gateway`.
- Index on `status`.

Foreign key:
- `registration_id` references `registrations(id)`.

### 3.6 `sponsor_enquiries`

Stores sponsor and partner leads.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| organization_name | VARCHAR(190) | NOT NULL | Sponsor organization |
| contact_name | VARCHAR(190) | NOT NULL | Contact person |
| email | VARCHAR(190) | NOT NULL | Contact email |
| phone | VARCHAR(50) | NULL | Contact phone |
| message | TEXT | NULL | Lead message |
| interest_type | ENUM | NULL | Sponsorship interest type |
| status | ENUM | NOT NULL DEFAULT `new` | Lead status |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

`interest_type` values:
- `financial_sponsor`
- `product_sponsor`
- `fitness_partner`
- `media_partner`

Statuses:
- `new`
- `contacted`
- `converted`
- `closed`

Index on `interest_type` to support segmentation queries.

### 3.7 `contact_messages`

Optional general contact form submissions.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| name | VARCHAR(190) | NOT NULL | Sender name |
| email | VARCHAR(190) | NOT NULL | Sender email |
| phone | VARCHAR(50) | NULL | Sender phone |
| subject | VARCHAR(190) | NULL | Message subject |
| message | TEXT | NOT NULL | Message |
| status | ENUM | NOT NULL DEFAULT `new` | `new`, `read`, `closed` |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

### 3.8 `testimonials`

Public testimonials.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| name | VARCHAR(150) | NULL | Reviewer name |
| role_label | VARCHAR(150) | NULL | Optional role/context |
| quote | TEXT | NOT NULL | Testimonial |
| is_active | BOOLEAN | NOT NULL DEFAULT true | Public visibility |
| sort_order | INT | NOT NULL DEFAULT 0 | Display order |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

### 3.9 `faqs`

Public FAQ content.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| question | VARCHAR(255) | NOT NULL | FAQ question |
| answer | TEXT | NOT NULL | FAQ answer |
| is_active | BOOLEAN | NOT NULL DEFAULT true | Public visibility |
| sort_order | INT | NOT NULL DEFAULT 0 | Display order |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

### 3.10 `check_in_logs`

Optional MVP table if manual check-in is enabled.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| registration_id | BIGINT UNSIGNED | FK, NOT NULL | Registration checked in |
| checked_in_by | BIGINT UNSIGNED | FK, NULL | Admin user |
| checked_in_at | DATETIME | NOT NULL | Check-in time |
| method | ENUM | NOT NULL DEFAULT `manual` | `manual`, `qr` |
| notes | TEXT | NULL | Optional notes |

### 3.11 `admin_audit_logs`

Tracks important admin actions.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| user_id | BIGINT UNSIGNED | FK, NULL | Admin actor |
| action | VARCHAR(120) | NOT NULL | Action code |
| entity_type | VARCHAR(120) | NULL | Entity name |
| entity_id | BIGINT UNSIGNED | NULL | Entity ID |
| ip_address | VARCHAR(64) | NULL | Request IP |
| user_agent | VARCHAR(255) | NULL | Request user agent |
| metadata | JSON | NULL | Extra context |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |

### 3.12 `lead_captures`

Stores pre-launch lead interest before registration opens.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| email | VARCHAR(190) | NOT NULL | Lead email |
| whatsapp_number | VARCHAR(50) | NOT NULL | Lead WhatsApp number |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |

Indexes:
- Index on `email`.
- Index on `whatsapp_number`.

Note: Duplicate submissions are handled gracefully at the application layer. Unique constraints are intentionally not enforced to avoid enumeration; deduplication for export is handled in the application.

### 3.13 `media_items`

Stores promotional and content media for the landing page media section.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| title | VARCHAR(190) | NOT NULL | Media item title |
| description | TEXT | NULL | Short description |
| media_type | ENUM | NOT NULL | `video`, `image` |
| url | TEXT | NULL | Direct URL or embed URL |
| embed_code | TEXT | NULL | Raw embed code (mutually exclusive with url) |
| category | VARCHAR(100) | NULL | e.g. `promotional`, `fitness_clip`, `founder_message`, `event_highlights` |
| is_active | BOOLEAN | NOT NULL DEFAULT true | Public visibility |
| sort_order | INT | NOT NULL DEFAULT 0 | Display order |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Indexes:
- Index on `is_active`.
- Index on `sort_order`.

### 3.14 `email_jobs`

Database-backed queue for asynchronous email delivery.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| queue | VARCHAR(100) | NOT NULL DEFAULT `default` | Queue name |
| job_type | VARCHAR(120) | NOT NULL | e.g. `registration_confirmation`, `admin_notification`, `payment_failure_alert` |
| payload | JSON | NOT NULL | Email data and template parameters |
| attempts | TINYINT UNSIGNED | NOT NULL DEFAULT 0 | Number of delivery attempts |
| max_attempts | TINYINT UNSIGNED | NOT NULL DEFAULT 3 | Maximum allowed attempts |
| status | ENUM | NOT NULL DEFAULT `pending` | Job status |
| scheduled_at | DATETIME | NOT NULL | When to attempt delivery |
| attempted_at | DATETIME | NULL | Last attempt time |
| failed_at | DATETIME | NULL | Permanent failure time |
| error_message | TEXT | NULL | Last error details |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

Statuses:
- `pending`
- `processing`
- `sent`
- `failed`

Indexes:
- Index on `status, scheduled_at` for queue worker polling.
- Index on `job_type`.
- Index on `queue`.

### 3.15 `rate_limits`

Simple database-backed rate limiting if file/Redis cache is not used.

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK, auto increment | Primary key |
| key_hash | CHAR(64) | NOT NULL, UNIQUE | Hash of route/IP/user key |
| attempts | INT UNSIGNED | NOT NULL DEFAULT 0 | Attempts in window |
| expires_at | DATETIME | NOT NULL | Window expiry |
| created_at | TIMESTAMP | NOT NULL | Created timestamp |
| updated_at | TIMESTAMP | NOT NULL | Updated timestamp |

## 4. Registration Code Format

Recommended format:

```text
FFRL-YYYY-RANDOM
```

Example:

```text
FFRL-2026-8K2Q9Z
```

Requirements:
- Unique.
- Not sequential.
- Easy to read over phone.
- Stored in uppercase.

## 5. Data Integrity Rules

### Relational Integrity

- All InnoDB tables must have foreign keys defined and enforced.
- `payments.registration_id` must reference `registrations(id)`. A payment record must not exist without an associated registration.
- `registrations.ticket_package_id` must reference `ticket_packages(id)`.
- `check_in_logs.registration_id` must reference `registrations(id)`.
- `check_in_logs.checked_in_by` must reference `users(id)`.
- `admin_audit_logs.user_id` must reference `users(id)`.
- Deleting a `ticket_package` must be blocked (RESTRICT) when registrations are linked to it.

### Unique Constraints

- `registrations.registration_code` must have a unique index.
- `payments.reference` must have a unique index.
- `ticket_packages.slug` must have a unique index.
- `users.email` must have a unique index.
- `rate_limits.key_hash` must have a unique index.

### Business Logic Integrity

- A registration must reference an active package at creation time.
- Registration amount must be copied from package price at creation time; it must never be updated from a client-submitted value.
- A successful payment amount must match registration amount.
- A registration can have multiple payment attempts, but only one successful payment should confirm it.
- A paid registration must not be downgraded automatically by later failed webhook events.
- Check-in can happen only for `paid` or already `checked_in` registrations.
- Privacy policy consent timestamp (`privacy_consent_at`) must be recorded at registration time when consent is given.

### Transaction Management

- Multi-step operations that write to multiple tables must use database transactions with rollback support.
- Examples of transactional operations:
  - Creating a registration and its initial payment record.
  - Marking a payment `success` and simultaneously marking the registration `paid`.
  - Writing an audit log entry together with the admin action it records.
- If any step in a transaction fails, the entire operation must be rolled back.
- Transaction boundaries must be managed in the service layer, not the repository or controller layer.

## 6. Data Retention

Recommended retention:
- Registration and payment records: retain for accounting and audit requirements (minimum 7 years for financial records).
- Failed pending registrations: review after event, then archive or anonymize.
- Contact and sponsor enquiries: retain while business relationship is active.
- Lead capture records: retain for the duration of the marketing campaign; purge or anonymize after outreach is complete.
- Admin audit logs: retain for a minimum of 12 months.
- Email job records: retain failed jobs for 30 days for investigation; purge successfully sent jobs after 14 days.
- Media items: retain until removed by admin.
- Logs: rotate and retain based on hosting limits and privacy policy.

Sensitive field handling:
- `medical_note` and `emergency_contact` fields must be excluded from CSV exports accessible to `checkin_staff`.
- These fields should only appear in the registration detail view for `super_admin` and `event_manager` roles.
- Data anonymization procedures for post-event compliance must be documented in the operational runbook.

