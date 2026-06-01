# Shared Hosting Deployment — faithfitness.cardinapoints.com.ng

Target: cPanel shared hosting where the subdomain **document root is the app
root** (cannot be repointed to `public/`). The MySQL database has already been
created and uploaded.

```
Live URL:  https://faithfitness.cardinapoints.com.ng/
Database:  divineas_faith_fitness   (user: divineas_faith_fitness)
```

---

## How root-URL routing works here

Because the document root is the project root, a project-root **`.htaccess`**
forwards every request into `public/index.php` and serves real files out of
`public/` (assets). It also blocks direct web access to `.env`, `app/`,
`vendor/`, `storage/`, etc. You do **not** need to change the document root.

```
docroot/                 ← subdomain points here
├── .htaccess            ← forwards all traffic into public/  (DO upload)
├── .env                 ← rename from .env.production         (DO upload, secret)
├── public/
│   ├── .htaccess
│   ├── index.php        ← front controller
│   └── assets/
├── app/ bootstrap/ config/ database/ resources/ routes/
├── storage/  (must be writable)
└── vendor/   (must be uploaded — Composer deps)
```

---

## One-time deployment steps

### 1. Upload the project
Upload the **entire** project into the subdomain's document root (the folder
the subdomain points at). Include `vendor/` — shared hosting usually has no
Composer. Make sure the **dotfiles are included**: `.htaccess` and the
`.htaccess` files inside `public/` and `storage/`.

> Many file managers and zip tools hide dotfiles. After extracting, confirm
> `.htaccess` exists in the document root. If it's missing, the root URL will
> show a directory listing or 403 instead of the site.

### 2. Create `.env`
Upload **`.env.production`** and rename it to **`.env`** in the document root.
It is already filled with the production URL, HTTPS/secure-session flags, and
your database credentials. (If your host's DB host is not `localhost`, set the
exact value cPanel shows under *MySQL Databases*.)

### 3. Permissions
Ensure the web user can write logs and cache:
```
storage/            → 755 (or 775)
storage/logs/       → writable
storage/cache/      → writable
```
In cPanel File Manager: right-click each → *Change Permissions* → 0755.

### 4. Verify the database is complete
The schema is already uploaded. Confirm these essential rows exist (the site
reads ticket prices from them — registration breaks if `ticket_packages` is
empty). In **phpMyAdmin**:
```sql
SELECT COUNT(*) FROM ticket_packages;   -- expect 2 (Regular, Premium)
SELECT COUNT(*) FROM event_settings;    -- expect 1
SELECT COUNT(*) FROM users WHERE role='super_admin';  -- expect >= 1
```
If `ticket_packages` / `event_settings` / `faqs` are empty, import the seed by
running `php database/seeders/seed.php` (cPanel Terminal) **or** insert the rows
shown in `database/seeders/seed.php` manually via phpMyAdmin.

If there is **no admin user**, create one (see *Admin login* below).

### 5. Smoke test
- `https://faithfitness.cardinapoints.com.ng/`  → homepage loads over HTTPS.
- `https://faithfitness.cardinapoints.com.ng/health` → `OK` / health JSON.
- `https://faithfitness.cardinapoints.com.ng/.env` → **403 Forbidden** (must be blocked).
- `https://faithfitness.cardinapoints.com.ng/admin/login` → admin login page.

---

## Admin login

If the uploaded DB already contains an admin user, log in at `/admin/login`.

To create one without a terminal, run this SQL in phpMyAdmin (replace the
email; generate the password hash below):

```sql
INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
VALUES ('Admin', 'admin@faithfitness.cardinapoints.com.ng',
        'PASTE_BCRYPT_HASH_HERE', 'super_admin', 1, NOW(), NOW());
```

Generate `PASTE_BCRYPT_HASH_HERE` from a chosen password:
- cPanel Terminal: `php -r "echo password_hash('YourStrongPass!', PASSWORD_BCRYPT);"`
- Or run `php bin/create-admin.php` (interactive) if you have terminal access.

---

## Email queue (registration confirmation emails)

Emails are queued in the `email_jobs` table and sent by a worker. On shared
hosting, run the worker on a **cron job** (cPanel → *Cron Jobs*), every 5 min:

```
*/5 * * * * /usr/bin/php /home/divineas/<docroot-path>/bin/queue-worker.php --once >/dev/null 2>&1
```

Replace `<docroot-path>` with the real absolute path (cPanel shows it in File
Manager). Until you set the real **SMTP credentials** in `.env`
(`MAIL_HOST/MAIL_USERNAME/MAIL_PASSWORD`), confirmation emails will fail — create
a mailbox like `no-reply@faithfitness.cardinapoints.com.ng` in cPanel first.

---

## Before taking real payments

1. Swap the Paystack keys in `.env` to **live** keys (`pk_live_…` / `sk_live_…`).
2. In the Paystack dashboard, set the webhook URL to:
   `https://faithfitness.cardinapoints.com.ng/payment/webhook/paystack`
   and put that webhook's signing secret in `PAYSTACK_WEBHOOK_SECRET`.
3. Do a ₦100 live test registration end-to-end, then refund it.

---

## Still pending (client input — fill via /admin/settings or .env)

- Event date, time, venue
- Contact phone/email, WhatsApp support number, WhatsApp community URL
- Real privacy & refund/cancellation policy text
- Social media links
- Live Paystack keys + real SMTP mailbox

---

## Troubleshooting

| Symptom | Fix |
|---|---|
| Root URL shows file list / 403 | `.htaccess` missing from docroot, or `AllowOverride` off. Re-upload `.htaccess`; ask host to enable `AllowOverride All`. |
| "Something went wrong" page | App error with debug off. Check `storage/logs/app-*.log`. |
| Infinite redirect | Host's HTTPS isn't detected. Comment out the *Force HTTPS* block in root `.htaccess`. |
| 500 on every page | Usually DB credentials or `storage/` not writable. Check `.env` DB values + permissions. |
| Assets 404 | Confirm `public/assets/` uploaded and the root `.htaccess` asset rule is intact. |
| Blank admin / can't log in | No admin row, or sessions not writable. Create admin (above); ensure `storage/` writable. |
```
