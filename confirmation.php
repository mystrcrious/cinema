<?php
require_once 'data.php';
if (!$currentUser) { header('Location: login.php'); exit; }
$b = $_SESSION['booking'] ?? null;
if (!$b || !$b['movie']) { header('Location: index.php'); exit; }

$methods = [
    'gopay'=>'GoPay','ovo'=>'OVO','dana'=>'DANA','shopeepay'=>'ShopeePay','linkaja'=>'LinkAja',
    'bca'=>'Bank BCA','mandiri'=>'Bank Mandiri','bni'=>'Bank BNI','bri'=>'Bank BRI','bsm'=>'Bank Syariah',
    'qris'=>'QRIS',
];
$methodName = $methods[$b['method'] ?? ''] ?? 'Pembayaran';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking Berhasil — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
<style>
.confirm-page {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    padding: 100px 20px 60px; position: relative;
}
.confirm-bg {
    position: fixed; inset: 0; z-index: 0;
    background: url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1400&h=900&fit=crop') center/cover;
    filter: brightness(.1) saturate(.3);
}
.confirm-card {
    position: relative; z-index: 1;
    background: rgba(45,45,35,.97); backdrop-filter: blur(20px);
    border: 1px solid rgba(212,199,180,.13); border-radius: 10px;
    padding: 52px 48px; max-width: 560px; width: 100%; text-align: center;
}
.confirm-icon { font-size: 52px; margin-bottom: 20px; }
.confirm-title { font-family: var(--ff-display); font-size: 50px; letter-spacing: 4px; margin-bottom: 6px; }
.confirm-sub { font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); margin-bottom: 36px; }

.ticket-stub {
    background: rgba(133,70,40,.1); border: 1px dashed rgba(133,70,40,.35);
    border-radius: 8px; padding: 22px; margin-bottom: 28px;
    position: relative; overflow: hidden;
}
.ticket-stub::before, .ticket-stub::after {
    content: ''; position: absolute; top: 50%; transform: translateY(-50%);
    width: 20px; height: 20px; background: var(--kimber); border-radius: 50%;
}
.ticket-stub::before { left: -10px; }
.ticket-stub::after  { right: -10px; }
.ticket-code-label { font-family: var(--ff-mono); font-size: 10px; letter-spacing: 2.5px; text-transform: uppercase; color: var(--khaki); margin-bottom: 6px; }
.ticket-code { font-family: var(--ff-display); font-size: 46px; letter-spacing: 8px; color: var(--autumn); line-height: 1; }

.confirm-rows { text-align: left; margin-bottom: 28px; }
.conf-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(212,199,180,.07); font-size: 15px; }
.conf-row:last-child { border-bottom: none; }
.conf-label { color: var(--mushroom); }
.conf-value { color: var(--blanket); text-align: right; font-size: 14px; max-width: 200px; word-break: break-all; }
.conf-note { font-family: var(--ff-mono); font-size: 12px; color: var(--khaki); line-height: 1.7; margin-bottom: 24px; }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="confirm-bg"></div>
<div class="confirm-page">
    <div class="confirm-card anim-1">
        <div class="confirm-icon">🎬</div>
        <div class="confirm-title">BERHASIL!</div>
        <div class="confirm-sub">Tiket Anda telah dikonfirmasi</div>

        <div class="ticket-stub">
            <div class="ticket-code-label">Kode Booking</div>
            <div class="ticket-code"><?= htmlspecialchars($b['code'] ?? 'XXXXXXXX') ?></div>
        </div>

        <div class="confirm-rows">
            <div class="conf-row">
                <span class="conf-label">Film</span>
                <span class="conf-value"><?= htmlspecialchars($b['movie']['title']) ?></span>
            </div>
            <div class="conf-row">
                <span class="conf-label">Tanggal</span>
                <span class="conf-value"><?= date('D, d M Y', strtotime($b['date'])) ?></span>
            </div>
            <div class="conf-row">
                <span class="conf-label">Jam Tayang</span>
                <span class="conf-value"><?= htmlspecialchars($b['time']) ?> WIB</span>
            </div>
            <div class="conf-row">
                <span class="conf-label">Kursi</span>
                <span class="conf-value"><?= implode(', ', $b['seats'] ?? []) ?></span>
            </div>
            <div class="conf-row">
                <span class="conf-label">Metode Bayar</span>
                <span class="conf-value"><?= htmlspecialchars($methodName) ?></span>
            </div>
            <div class="conf-row">
                <span class="conf-label">Total</span>
                <span class="conf-value" style="color:var(--autumn);font-family:var(--ff-display);font-size:22px;"><?= formatRupiah($b['total']) ?></span>
            </div>
        </div>

        <p class="conf-note">
            Tunjukkan kode booking ini atau e-ticket di e-gate bioskop.<br>
            E-tiket dikirim ke email terdaftar Anda.
        </p>

        <a href="index.php" class="btn btn-primary btn-full">← Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
