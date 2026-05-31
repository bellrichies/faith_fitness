# Disaster Recovery Runbook: Faith & Fitness Rally Lagos

## 1. Daily Backup Procedure

### Database Backup

Run the following command daily (preferably via a cron job scheduled at 2:00 AM server time):

```bash
mysqldump \
  --host=$DB_HOST \
  --user=$DB_USERNAME \
  --password=$DB_PASSWORD \
  --single-transaction \
  --routines \
  --triggers \
  $DB_DATABASE \
  | gzip > /backups/faith_fitness_$(date +%Y%m%d_%H%M%S).sql.gz
```

### Backup Storage Requirements

- Store backups in a **separate location from the application server** (e.g., cloud object storage: AWS S3, Google Cloud Storage, Backblaze B2, or an off-site server).
- Retain daily backups for **30 days**.
- Retain weekly backups (every Sunday) for **12 months**.
- Retain monthly backups for **7 years** (accounting/legal requirement for payment records).
- Test backup restoration at least **once per month**.

### Cron Job Example (crontab)

```cron
# Daily backup at 2:00 AM
0 2 * * * /usr/bin/mysqldump --host=127.0.0.1 --user=ffrl_user --password=SECRET --single-transaction faith_fitness | gzip > /backups/faith_fitness_$(date +\%Y\%m\%d).sql.gz && rclone copy /backups/ remote:ffrl-backups/
```

---

## 2. Database Restoration from Backup

### Step 1: Identify the correct backup

```bash
ls -lh /backups/ | grep faith_fitness
# Select the most recent file, e.g. faith_fitness_20260530_020000.sql.gz
```

### Step 2: Stop the application (optional but recommended during restoration)

Put the site into maintenance mode by temporarily returning a 503 from the web server, or rename `public/index.php` temporarily.

### Step 3: Restore the database

```bash
# Create a new database or drop and recreate the existing one
mysql -u root -p -e "DROP DATABASE IF EXISTS faith_fitness; CREATE DATABASE faith_fitness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Restore from backup
gunzip -c /backups/faith_fitness_20260530_020000.sql.gz | mysql -u ffrl_user -p faith_fitness
```

### Step 4: Verify table counts

```sql
SELECT table_name, table_rows
FROM information_schema.tables
WHERE table_schema = 'faith_fitness'
ORDER BY table_name;
```

Key tables to verify:
- `registrations` — attendee records
- `payments` — payment transactions
- `users` — admin users
- `email_jobs` — queue state

### Step 5: Run any missing migrations

```bash
php database/migrations/migrate.php
```

### Step 6: Clear application cache

```bash
rm -rf storage/cache/*
```

### Step 7: Resume application

Restore `public/index.php` or remove the maintenance mode configuration.

### Step 8: Verify

- Open the application homepage.
- Log in to the admin dashboard.
- Confirm registration counts match pre-incident records.
- Confirm queue worker is running.

---

## 3. Manual Payment Reconciliation (Gateway Outage)

If Paystack or Flutterwave is unreachable during a payment, registrations are left in `payment_processing` status.

### Step 1: Export affected registrations

```bash
php -r "
  // Connect and export pending/processing registrations
" 
# Or use the admin CSV export: /admin/export/registrations.csv?status=payment_processing
```

### Step 2: Cross-reference with gateway dashboard

1. Log in to the Paystack dashboard (or Flutterwave) at [dashboard.paystack.com](https://dashboard.paystack.com).
2. Export transactions for the affected time window.
3. Match the `reference` field in the `payments` table against gateway transaction references.

### Step 3: Manually confirm a payment (SQL)

> ⚠ Only do this when gateway verification has been manually confirmed.

```sql
BEGIN;

UPDATE payments
SET status = 'success', paid_at = NOW(), gateway_response = '{"manual_reconciliation": true}', updated_at = NOW()
WHERE reference = 'FFRL-XXXXXXXXXXXX'
  AND status != 'success';

UPDATE registrations
SET status = 'paid', paid_at = NOW(), updated_at = NOW()
WHERE id = (SELECT registration_id FROM payments WHERE reference = 'FFRL-XXXXXXXXXXXX')
  AND status NOT IN ('paid', 'checked_in');

COMMIT;
```

### Step 4: Queue confirmation email

After manually confirming, dispatch a confirmation email by inserting an `email_jobs` record:

```sql
INSERT INTO email_jobs (queue, job_type, payload, attempts, max_attempts, status, scheduled_at, created_at, updated_at)
VALUES (
  'default',
  'registration_confirmation',
  '{"registration_id": 123, "email": "attendee@example.com", "full_name": "Full Name", "registration_code": "FFRL-2026-ABCDEF", "amount": "3500.00", "package_name": "Regular Pass"}',
  0,
  3,
  'pending',
  NOW(),
  NOW(),
  NOW()
);
```

### Step 5: Record the reconciliation action in audit log

```sql
INSERT INTO admin_audit_logs (user_id, action, entity_type, entity_id, metadata, created_at)
VALUES (
  1,  -- admin user ID
  'payment.manual_reconciliation',
  'payment',
  <payment_id>,
  '{"reason": "Paystack outage on 2026-05-30, reference verified via dashboard"}',
  NOW()
);
```

---

## 4. Paystack Downtime Response

1. Monitor: Visit [status.paystack.com](https://status.paystack.com) to confirm the outage.
2. Notify: Post a notice on the event page or via WhatsApp support that payments may be temporarily unavailable.
3. Preserve: Registrations created during the outage remain in `pending_payment` or `payment_processing`. **Do not delete them.**
4. Queue workers: Ensure the email queue worker stays running so queued emails still go out.
5. Reconcile: After Paystack restores, perform manual reconciliation (see Section 3) for any registrations that completed payment but did not receive a confirmed callback.
6. Fallback: If Paystack is unavailable for more than 4 hours and a Flutterwave account is configured, update `PAYMENT_GATEWAY=flutterwave` in `.env` and restart the application.

---

## 5. Flutterwave Downtime Response

1. Monitor: Visit [status.flutterwave.com](https://status.flutterwave.com).
2. If Flutterwave is configured as fallback and goes down, switch `PAYMENT_GATEWAY=paystack` in `.env` and restart.
3. Perform the same reconciliation procedure as Section 3 for any in-progress transactions.

---

## 6. Email Queue Worker Failure

If emails stop being delivered:

```bash
# Check worker status
ps aux | grep queue-worker

# View recent failed jobs
mysql -u ffrl_user -p faith_fitness -e "
  SELECT id, job_type, attempts, error_message, created_at
  FROM email_jobs
  WHERE status = 'failed'
  ORDER BY created_at DESC
  LIMIT 20;
"

# Restart worker
nohup php /var/www/html/bin/queue-worker.php >> /var/log/ffrl-queue.log 2>&1 &

# Reset and retry failed jobs (only if errors are transient)
mysql -u ffrl_user -p faith_fitness -e "
  UPDATE email_jobs
  SET status = 'pending', attempts = 0, failed_at = NULL, error_message = NULL, scheduled_at = NOW()
  WHERE status = 'failed'
    AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR);
"
```

---

## 7. Restoration Test Record

| Date       | Backup Used                          | Tables Verified | Restored By | Result |
|------------|--------------------------------------|-----------------|-------------|--------|
| [PENDING]  | —                                    | —               | —           | —      |

> Complete this table after the first successful test restoration.

---

## 8. Emergency Contacts

| Role             | Contact       | Reach Via   |
|------------------|---------------|-------------|
| Lead Developer   | [PENDING]     | WhatsApp    |
| Event Organizer  | [PENDING]     | WhatsApp    |
| Hosting Provider | [PENDING]     | Support URL |
| Paystack Support | [paystack.com/support](https://paystack.com/support) | Web |

---

*Last reviewed: 2026-05-30. Review before each event launch.*
