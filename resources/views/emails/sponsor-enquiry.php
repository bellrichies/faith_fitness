<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Sponsor Enquiry</title>
<style>body{margin:0;padding:20px;background:#f5f7f1;font-family:Arial,sans-serif;}.wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:10px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);}</style>
</head>
<body>
<div class="wrap">
    <h2 style="color:#0f3d2e;margin:0 0 16px">New Sponsorship Enquiry</h2>
    <table style="width:100%;border-collapse:collapse;">
        <tr><td style="color:#888;width:160px;padding:6px 0">Organization</td><td><?= e($organization_name ?? '') ?></td></tr>
        <tr><td style="color:#888;padding:6px 0">Contact</td><td><?= e($contact_name ?? '') ?></td></tr>
        <tr><td style="color:#888;padding:6px 0">Email</td><td><?= e($email ?? '') ?></td></tr>
        <tr><td style="color:#888;padding:6px 0">Interest Type</td><td><?= e(str_replace('_', ' ', ucfirst($interest_type ?? ''))) ?></td></tr>
    </table>
    <p style="margin-top:20px;font-size:13px;color:#888;">Manage in <a href="<?= e(url('/admin/sponsors')) ?>">Admin Sponsors</a>.</p>
</div>
</body>
</html>
