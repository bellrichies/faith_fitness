<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Payment Failed</title>
<style>body{margin:0;padding:20px;background:#fff5f5;font-family:Arial,sans-serif;}.wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:10px;padding:32px;border-left:4px solid #dc2626;}</style>
</head>
<body>
<div class="wrap">
    <h2 style="color:#dc2626;margin:0 0 16px">⚠ Payment Failed</h2>
    <p>A payment attempt failed for registration <strong><?= e($registration_code ?? '') ?></strong>.</p>
    <table style="width:100%;border-collapse:collapse;">
        <tr><td style="color:#888;width:120px;padding:6px 0">Reference</td><td><?= e($reference ?? '') ?></td></tr>
        <tr><td style="color:#888;padding:6px 0">Email</td><td><?= e($email ?? '') ?></td></tr>
    </table>
    <p style="margin-top:20px;font-size:13px;color:#888;">Check the payment in <a href="<?= e(url('/admin/payments')) ?>">Admin Payments</a>.</p>
</div>
</body>
</html>
