<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Confirmed</title>
<style>
body { margin: 0; padding: 0; background: #f5f7f1; font-family: Arial, sans-serif; color: #17211f; }
.wrap { max-width: 600px; margin: 32px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 16px rgba(0,0,0,.08); }
.header { background: #0f3d2e; padding: 32px 40px; text-align: center; }
.header h1 { margin: 0; color: #f4b84a; font-size: 22px; }
.header p { margin: 8px 0 0; color: rgba(255,255,255,.75); font-size: 14px; }
.body { padding: 40px; }
.body h2 { margin: 0 0 8px; font-size: 20px; }
.code-box { margin: 24px 0; background: #f0faf5; border: 2px solid #0f3d2e; border-radius: 8px; padding: 16px 24px; text-align: center; }
.code-box p { margin: 0 0 4px; font-size: 12px; color: #666; text-transform: uppercase; letter-spacing: .08em; }
.code-box span { font-size: 28px; font-weight: 900; color: #0f3d2e; letter-spacing: .1em; }
.info-grid { display: table; width: 100%; margin: 20px 0; border-collapse: collapse; }
.info-row { display: table-row; }
.info-label { display: table-cell; padding: 8px 12px 8px 0; font-size: 13px; color: #666; width: 130px; vertical-align: top; }
.info-value { display: table-cell; padding: 8px 0; font-size: 14px; font-weight: 600; vertical-align: top; }
.whatsapp-btn { display: block; background: #25d366; color: #fff !important; text-decoration: none; text-align: center; padding: 14px 24px; border-radius: 8px; font-weight: 700; font-size: 15px; margin: 24px 0; }
.footer { background: #f5f7f1; padding: 24px 40px; text-align: center; font-size: 12px; color: #999; }
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h1>Faith &amp; Fitness Rally Lagos</h1>
        <p>Registration Confirmed</p>
    </div>
    <div class="body">
        <h2>You're registered, <?= e($full_name ?? 'Attendee') ?>!</h2>
        <p style="color:#555;line-height:1.6;">Thank you for registering for Faith &amp; Fitness Rally Lagos. Your spot is secured. Please save your registration code below — you will need it at check-in.</p>

        <div class="code-box">
            <p>Your Registration Code</p>
            <span><?= e($registration_code ?? '') ?></span>
        </div>

        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Package</span>
                <span class="info-value"><?= e($package_name ?? '') ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Amount Paid</span>
                <span class="info-value">₦<?= e(number_format((float) ($amount ?? 0))) ?> NGN</span>
            </div>
            <?php if (! empty($event_date)): ?>
            <div class="info-row">
                <span class="info-label">Event Date</span>
                <span class="info-value"><?= e($event_date) ?></span>
            </div>
            <?php endif; ?>
            <?php if (! empty($event_time)): ?>
            <div class="info-row">
                <span class="info-label">Time</span>
                <span class="info-value"><?= e($event_time) ?></span>
            </div>
            <?php endif; ?>
            <?php if (! empty($event_venue)): ?>
            <div class="info-row">
                <span class="info-label">Venue</span>
                <span class="info-value"><?= e($event_venue) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <h3 style="margin-top:28px;">Preparing for the Event</h3>
        <ul style="color:#555;line-height:2;padding-left:20px;">
            <li>Wear comfortable sportswear and trainers.</li>
            <li>Bring a water bottle.</li>
            <li>Arrive by 8:00 AM for registration and check-in.</li>
            <li>Bring your registration code for entry.</li>
        </ul>

        <?php if (! empty($whatsapp_group_url)): ?>
        <a href="<?= e($whatsapp_group_url) ?>" class="whatsapp-btn">
            📱 Join the Event WhatsApp Community
        </a>
        <?php endif; ?>

        <p style="color:#555;font-size:13px;">If you have any questions, please contact us at <a href="mailto:<?= e($contact_email ?? '') ?>"><?= e($contact_email ?? 'our support team') ?></a>.</p>
    </div>
    <div class="footer">
        &copy; <?= date('Y') ?> Faith &amp; Fitness Rally Lagos. All rights reserved.
    </div>
</div>
</body>
</html>
