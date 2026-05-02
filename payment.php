<?php
require_once 'data.php';
if (!$currentUser) { header('Location: login.php'); exit; }

// Accept POST from seat form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seats     = json_decode($_POST['seats_json'] ?? '[]', true) ?: [];
    $seatCount = (int)($_POST['seat_count'] ?? 0);
    $total     = (int)($_POST['total'] ?? 0);
    $movieId   = (int)($_POST['movie_id'] ?? 0);
    $movie     = getMovieById($movies, $movieId);

    $_SESSION['booking'] = [
        'movie'       => $movie,
        'date'        => $_POST['date'] ?? '',
        'time'        => $_POST['time'] ?? '',
        'seats'       => $seats,
        'seat_count'  => $seatCount,
        'total'       => $total,
        'price_each'  => (int)($_POST['price_each'] ?? 0),
    ];
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_method'])) {
    $_SESSION['booking']['method'] = $_POST['pay_method'];
    $_SESSION['booking']['code']   = strtoupper(substr(md5(uniqid(rand(),true)), 0, 8));
    header('Location: confirmation.php');
    exit;
}

$b = $_SESSION['booking'] ?? null;
if (!$b || !$b['movie']) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pembayaran — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
<style>
.pay-wrap { padding: 100px 5vw 80px; max-width: 960px; margin: 0 auto; }
.pay-title { font-family: var(--ff-display); font-size: 52px; letter-spacing: 3px; margin-bottom: 6px; }
.pay-sub { font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); margin-bottom: 44px; }
.pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }

/* Order Summary */
.order-box {
    background: rgba(212,199,180,.04); border: 1px solid rgba(212,199,180,.1);
    border-radius: 8px; padding: 28px;
}
.box-title { font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); margin-bottom: 20px; }
.order-movie { display: flex; gap: 16px; margin-bottom: 22px; }
.order-movie img { width: 68px; border-radius: 4px; object-fit: cover; flex-shrink: 0; }
.order-movie-info {}
.order-movie-title { font-family: var(--ff-serif); font-size: 18px; font-weight: 600; margin-bottom: 4px; }
.order-movie-meta { font-family: var(--ff-mono); font-size: 12px; color: var(--khaki); }
.order-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(212,199,180,.07); font-size: 15px; }
.order-row:last-child { border-bottom: none; }
.order-label { color: var(--mushroom); }
.order-value { color: var(--blanket); }
.order-seats-list { font-family: var(--ff-mono); font-size: 12px; }
.order-total-row {
    display: flex; justify-content: space-between; align-items: center;
    margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(212,199,180,.18);
}
.order-total-label { font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); }
.order-total-val { font-family: var(--ff-display); font-size: 40px; color: var(--autumn); line-height: 1; }

/* Payment Method */
.method-tabs { display: flex; border: 1px solid rgba(212,199,180,.14); border-radius: var(--r); overflow: hidden; margin-bottom: 18px; }
.mtab {
    flex: 1; padding: 12px 8px; text-align: center; cursor: pointer;
    font-family: var(--ff-mono); font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--mushroom); background: transparent; transition: all 0.2s;
    border: none;
}
.mtab.active { background: var(--autumn); color: var(--blanket); }
.mpanel { display: none; }
.mpanel.active { display: block; }
.method-opt {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 16px; border: 1px solid rgba(212,199,180,.1);
    border-radius: var(--r); margin-bottom: 10px; cursor: pointer; transition: all 0.2s;
}
.method-opt:hover { border-color: rgba(133,70,40,.4); background: rgba(133,70,40,.04); }
.method-opt.sel   { border-color: var(--autumn); background: rgba(133,70,40,.1); }
.method-opt input[type="radio"] { accent-color: var(--autumn); flex-shrink: 0; }
.method-icon { font-size: 24px; }
.method-name { font-family: var(--ff-mono); font-size: 13px; color: var(--blanket); }
.method-desc { font-size: 13px; color: var(--khaki); }

/* QRIS box */
.qris-card { background: white; border-radius: 8px; padding: 22px; text-align: center; margin-top: 10px; }
.qris-card svg { display: block; margin: 0 auto 8px; }
.qris-label { font-family: var(--ff-mono); font-size: 11px; color: #555; }

@media (max-width: 768px) { .pay-grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="pay-wrap">
    <div class="pay-title anim-1">PEMBAYARAN</div>
    <div class="pay-sub">Selesaikan pembayaran untuk mengamankan kursi Anda</div>

    <div class="pay-grid">
        <!-- ORDER SUMMARY -->
        <div class="order-box anim-2">
            <div class="box-title">Ringkasan Pesanan</div>
            <div class="order-movie">
                <img src="<?= htmlspecialchars($b['movie']['poster']) ?>" alt="">
                <div class="order-movie-info">
                    <div class="order-movie-title"><?= htmlspecialchars($b['movie']['title']) ?></div>
                    <div class="order-movie-meta"><?= htmlspecialchars($b['movie']['genre']) ?></div>
                </div>
            </div>
            <div class="order-row">
                <span class="order-label">Tanggal</span>
                <span class="order-value"><?= date('D, d M Y', strtotime($b['date'])) ?></span>
            </div>
            <div class="order-row">
                <span class="order-label">Jam Tayang</span>
                <span class="order-value"><?= htmlspecialchars($b['time']) ?> WIB</span>
            </div>
            <div class="order-row">
                <span class="order-label">Kursi</span>
                <span class="order-value order-seats-list"><?= implode(', ', $b['seats'] ?? []) ?></span>
            </div>
            <div class="order-row">
                <span class="order-label">Jumlah Kursi</span>
                <span class="order-value"><?= $b['seat_count'] ?> Kursi</span>
            </div>
            <div class="order-row">
                <span class="order-label">Harga / Kursi</span>
                <span class="order-value"><?= formatRupiah($b['price_each']) ?></span>
            </div>
            <div class="order-total-row">
                <span class="order-total-label">Total</span>
                <span class="order-total-val"><?= formatRupiah($b['total']) ?></span>
            </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div class="anim-3">
            <div class="box-title" style="font-family:var(--ff-mono);font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--khaki);margin-bottom:16px;">Metode Pembayaran</div>
            <form method="POST">
                <div class="method-tabs">
                    <button type="button" class="mtab active" onclick="switchTab('ewallet',this)">E-Wallet</button>
                    <button type="button" class="mtab"        onclick="switchTab('bank',this)">Transfer Bank</button>
                    <button type="button" class="mtab"        onclick="switchTab('qris',this)">QRIS</button>
                </div>

                <!-- E-WALLET -->
                <div class="mpanel active" id="tab-ewallet">
                    <?php
                    $ewallets = [
                        ['gopay',     '💚', 'GoPay',     'Bayar dengan saldo GoPay'],
                        ['ovo',       '💜', 'OVO',       'Gunakan OVO Points Anda'],
                        ['dana',      '💙', 'DANA',      'Dompet digital DANA'],
                        ['shopeepay', '🧡', 'ShopeePay', 'Bayar via ShopeePay'],
                        ['linkaja',   '❤️', 'LinkAja',   'Bayar dengan LinkAja'],
                    ];
                    foreach ($ewallets as $e): ?>
                    <label class="method-opt" onclick="selectOpt(this)">
                        <input type="radio" name="pay_method" value="<?= $e[0] ?>" required>
                        <span class="method-icon"><?= $e[1] ?></span>
                        <div>
                            <div class="method-name"><?= $e[2] ?></div>
                            <div class="method-desc"><?= $e[3] ?></div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>

                <!-- BANK -->
                <div class="mpanel" id="tab-bank">
                    <?php
                    $banks = [
                        ['bca',     '🏦', 'Bank BCA',     'Transfer via ATM/m-Banking BCA'],
                        ['mandiri', '🏛️', 'Bank Mandiri', 'Virtual Account Mandiri'],
                        ['bni',     '🏢', 'Bank BNI',     'Transfer ke Virtual Account BNI'],
                        ['bri',     '🏪', 'Bank BRI',     'Virtual Account BRI'],
                        ['bsm',     '🏩', 'Bank Syariah', 'Transfer BSI/Syariah'],
                    ];
                    foreach ($banks as $bk): ?>
                    <label class="method-opt" onclick="selectOpt(this)">
                        <input type="radio" name="pay_method" value="<?= $bk[0] ?>">
                        <span class="method-icon"><?= $bk[1] ?></span>
                        <div>
                            <div class="method-name"><?= $bk[2] ?></div>
                            <div class="method-desc"><?= $bk[3] ?></div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>

                <!-- QRIS -->
                <div class="mpanel" id="tab-qris">
                    <label class="method-opt sel" onclick="selectOpt(this)">
                        <input type="radio" name="pay_method" value="qris" checked>
                        <span class="method-icon">📱</span>
                        <div>
                            <div class="method-name">QRIS</div>
                            <div class="method-desc">Scan dengan semua aplikasi pembayaran</div>
                        </div>
                    </label>
                    <div class="qris-card">
                        <svg width="160" height="160" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
                            <rect width="160" height="160" fill="white"/>
                            <rect x="10" y="10" width="52" height="52" fill="none" stroke="#2D2D23" stroke-width="5"/>
                            <rect x="18" y="18" width="36" height="36" fill="#2D2D23"/>
                            <rect x="98" y="10" width="52" height="52" fill="none" stroke="#2D2D23" stroke-width="5"/>
                            <rect x="106" y="18" width="36" height="36" fill="#2D2D23"/>
                            <rect x="10" y="98" width="52" height="52" fill="none" stroke="#2D2D23" stroke-width="5"/>
                            <rect x="18" y="106" width="36" height="36" fill="#2D2D23"/>
                            <!-- dots -->
                            <?php
                            $dots = [
                                [68,10],[78,10],[88,10],[68,20],[88,20],[78,30],[68,40],[78,40],[88,40],
                                [68,68],[78,68],[88,68],[98,68],[108,68],[118,68],[128,68],[138,68],[148,68],
                                [68,78],[88,78],[108,78],[128,78],[148,78],
                                [68,88],[78,88],[98,88],[118,88],[138,88],
                                [68,98],[88,98],[108,98],[128,98],[148,98],
                                [68,108],[78,108],[98,108],[118,108],[138,108],
                                [68,118],[88,118],[108,118],[128,118],
                                [68,128],[78,128],[98,128],[118,128],[148,128],
                                [68,138],[88,138],[108,138],[138,138],
                                [68,148],[78,148],[88,148],[118,148],[138,148],[148,148],
                            ];
                            foreach ($dots as $d) echo "<rect x=\"{$d[0]}\" y=\"{$d[1]}\" width=\"8\" height=\"8\" fill=\"#2D2D23\"/>\n";
                            ?>
                        </svg>
                        <div class="qris-label">Total: <?= formatRupiah($b['total']) ?><br>Berlaku 15 menit</div>
                    </div>
                </div>

                <div style="margin-top:22px;">
                    <button type="submit" class="btn btn-primary btn-full">
                        Bayar Sekarang — <?= formatRupiah($b['total']) ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script>
function switchTab(tab, btn) {
    document.querySelectorAll('.mpanel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.mtab').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-'+tab).classList.add('active');
    btn.classList.add('active');
}
function selectOpt(lbl) {
    document.querySelectorAll('.method-opt').forEach(o => o.classList.remove('sel'));
    lbl.classList.add('sel');
}
</script>
</body>
</html>
