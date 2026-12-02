<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kode OTP</title></head>
<body style="font-family:Arial,sans-serif;color:#1e293b">
    <h2>Pemulihan Password Sim Obat</h2>
    <p>Halo {{ $name }},</p>
    <p>Gunakan kode OTP berikut untuk mengganti password Anda:</p>
    <div style="font-size:28px;font-weight:bold;letter-spacing:8px;background:#f1f5f9;padding:16px;text-align:center;border-radius:8px">{{ $otp }}</div>
    <p>Kode berlaku selama <strong>10 menit</strong>.</p>
    <p>Jika Anda tidak meminta pemulihan password, abaikan email ini.</p>
</body>
</html>
