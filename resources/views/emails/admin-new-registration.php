<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>New Registration</title>
<style>body{margin:0;padding:20px;background:#f5f7f1;font-family:Arial,sans-serif;color:#17211f;}.wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:10px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);}.badge{display:inline-block;background:#0f3d2e;color:#f4b84a;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:16px;}table{width:100%;border-collapse:collapse;}td{padding:8px 4px;font-size:14px;border-bottom:1px solid #eee;}.label{color:#888;width:140px;}</style>
</head>
<body>
<div class="wrap">
    <span class="badge">New Registration</span>
    <h2 style="margin:0 0 20px">New Attendee Registered</h2>
    <table>
        <tr><td class="label">Name</td><td><?= e($full_name ?? '') ?></td></tr>
        <tr><td class="label">Email</td><td><?= e($email ?? '') ?></td></tr>
        <tr><td class="label">Code</td><td><strong><?= e($registration_code ?? '') ?></strong></td></tr>
        <tr><td class="label">Amount</td><td>₦<?= e(number_format((float)($amount ?? 0))) ?></td></tr>
    </table>
    <p style="margin-top:20px;font-size:13px;color:#888;">View in admin: <a href="<?= e(url('/admin/registrations')) ?>">Admin Dashboard</a></p>
</div>
</body>
</html>
