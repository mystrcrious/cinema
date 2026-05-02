<?php
require_once 'data.php';

$id = (int)($_GET['id'] ?? 0);
$m  = getMovieById($movies, $id);
if (!$m) { header('Location: index.php'); exit; }

// Handle step param
$step = $_GET['step'] ?? 'detail'; // detail | seats | review
$selectedDate = $_GET['date'] ?? $m['dates'][0];
$selectedTime = $_GET['time'] ?? $m['times'][0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($m['title']) ?> — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
<style>
/* ── DETAIL HERO ──────────────────────────────────────────── */
.detail-hero {
    position: relative; height: 52vh; min-height: 340px; overflow: hidden;
}
.detail-hero img { width: 100%; height: 100%; object-fit: cover; filter: brightness(.3) saturate(.5); }
.detail-hero-grad {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(45,45,35,.5) 0%, var(--kimber) 100%);
}
.back-link {
    position: absolute; top: 90px; left: 5vw; z-index: 10;
    font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
    color: var(--mushroom); display: flex; align-items: center; gap: 8px;
    transition: color var(--dur);
}
.back-link:hover { color: var(--blanket); }

/* ── CONTENT ──────────────────────────────────────────────── */
.detail-body { padding: 0 5vw 80px; }
.detail-grid {
    display: grid; grid-template-columns: 260px 1fr; gap: 48px;
    margin-top: -90px; position: relative; z-index: 2;
}
.detail-poster { border-radius: 8px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,.65); flex-shrink: 0; }
.detail-poster img { width: 100%; }
.detail-title { font-family: var(--ff-display); font-size: clamp(34px,5vw,62px); letter-spacing: 2px; line-height: .95; margin-bottom: 16px; }
.detail-tags { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
.tag {
    font-family: var(--ff-mono); font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
    padding: 5px 12px; border-radius: 2px;
}
.tag-genre  { background: rgba(124,116,88,.18); border: 1px solid rgba(124,116,88,.35); color: var(--mushroom); }
.tag-rating { background: rgba(133,70,40,.18); border: 1px solid rgba(133,70,40,.35); color: var(--autumn); }
.detail-meta-row { display: flex; gap: 28px; flex-wrap: wrap; margin-bottom: 18px; }
.meta-item { }
.meta-label { font-family: var(--ff-mono); font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); margin-bottom: 3px; }
.meta-value { font-size: 15px; color: var(--mushroom); }
.detail-synopsis { color: var(--mushroom); font-size: 17px; line-height: 1.78; margin-bottom: 32px; }

/* ── STEP INDICATOR ───────────────────────────────────────── */
.steps {
    display: flex; align-items: center; gap: 0;
    margin-bottom: 36px;
}
.step-item {
    display: flex; align-items: center; gap: 10px;
    font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
    color: var(--khaki);
}
.step-num {
    width: 30px; height: 30px; border-radius: 50%;
    border: 1px solid rgba(212,199,180,.2);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-display); font-size: 16px; flex-shrink: 0;
    transition: all var(--dur);
}
.step-item.active .step-num { background: var(--autumn); border-color: var(--autumn); color: var(--blanket); }
.step-item.done .step-num   { background: rgba(133,70,40,.3); border-color: var(--autumn); color: var(--autumn); }
.step-item.active { color: var(--blanket); }
.step-sep { flex: 1; height: 1px; background: rgba(212,199,180,.15); margin: 0 14px; max-width: 60px; }

/* ── DATE PICKER ──────────────────────────────────────────── */
.date-strip { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
.date-btn {
    border: 1px solid rgba(212,199,180,.18); background: var(--blanket-dim);
    border-radius: var(--r); padding: 12px 16px; text-align: center;
    cursor: pointer; transition: all 0.2s; min-width: 80px;
}
.date-btn:hover { border-color: rgba(133,70,40,.5); }
.date-btn.active { border-color: var(--autumn); background: rgba(133,70,40,.15); }
.date-btn .day  { font-family: var(--ff-mono); font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--khaki); }
.date-btn .num  { font-family: var(--ff-display); font-size: 28px; line-height: 1; color: var(--blanket); }
.date-btn .mon  { font-family: var(--ff-mono); font-size: 10px; color: var(--mushroom); }
.date-btn.active .day, .date-btn.active .mon { color: var(--autumn); }

/* ── TIME PICKER ──────────────────────────────────────────── */
.time-strip { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 28px; }
.time-btn {
    border: 1px solid rgba(212,199,180,.18); background: var(--blanket-dim);
    border-radius: var(--r); padding: 10px 20px;
    font-family: var(--ff-mono); font-size: 13px; letter-spacing: 1px;
    cursor: pointer; transition: all 0.2s; color: var(--mushroom);
}
.time-btn:hover { border-color: rgba(133,70,40,.5); color: var(--blanket); }
.time-btn.active { border-color: var(--autumn); background: rgba(133,70,40,.15); color: var(--blanket); }

/* ── SEAT MAP ─────────────────────────────────────────────── */
.seat-section { margin-top: 8px; }
.screen-label {
    text-align: center; margin-bottom: 24px;
}
.screen-bar {
    height: 6px; background: linear-gradient(to right, transparent, var(--mushroom) 20%, var(--mushroom) 80%, transparent);
    border-radius: 3px; margin: 0 auto 8px; max-width: 520px; opacity: .4;
}
.screen-text { font-family: var(--ff-mono); font-size: 10px; letter-spacing: 3px; text-transform: uppercase; color: var(--khaki); }

.seat-map {
    display: flex; flex-direction: column; gap: 8px;
    align-items: center; margin-bottom: 24px;
}
.seat-row { display: flex; align-items: center; gap: 6px; }
.seat-row-label { font-family: var(--ff-display); font-size: 16px; color: var(--khaki); width: 18px; text-align: center; flex-shrink: 0; margin-right: 4px; }
.seat {
    width: 34px; height: 30px; border-radius: 4px 4px 2px 2px;
    border: 1px solid rgba(212,199,180,.2); background: rgba(212,199,180,.07);
    cursor: pointer; transition: all 0.18s;
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-mono); font-size: 9px; color: transparent;
    position: relative;
}
.seat::before {
    content: ''; position: absolute; bottom: -5px; left: 4px; right: 4px; height: 4px;
    background: rgba(212,199,180,.12); border-radius: 0 0 3px 3px;
}
.seat:hover:not(.taken) { background: rgba(133,70,40,.3); border-color: var(--autumn); }
.seat.selected { background: var(--autumn); border-color: var(--autumn); color: var(--blanket); }
.seat.taken    { background: rgba(212,199,180,.08); border-color: rgba(212,199,180,.1); cursor: not-allowed; opacity: .4; }
.seat.taken::after { content: '✕'; position: absolute; font-size: 11px; color: var(--khaki); }
.seat-gap { width: 14px; }

/* Legend */
.seat-legend { display: flex; gap: 20px; justify-content: center; margin-bottom: 24px; flex-wrap: wrap; }
.legend-item { display: flex; align-items: center; gap: 8px; font-family: var(--ff-mono); font-size: 11px; color: var(--khaki); }
.legend-box { width: 24px; height: 20px; border-radius: 3px; border: 1px solid; }
.legend-avail  { background: rgba(212,199,180,.07); border-color: rgba(212,199,180,.25); }
.legend-sel    { background: var(--autumn); border-color: var(--autumn); }
.legend-taken  { background: rgba(212,199,180,.08); border-color: rgba(212,199,180,.1); opacity: .4; }

/* Selection summary */
.seat-summary {
    background: rgba(133,70,40,.1); border: 1px solid rgba(133,70,40,.25);
    border-radius: var(--r); padding: 18px 22px;
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;
    margin-bottom: 20px;
}
.seat-summary-left {}
.seat-summary-label { font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--khaki); margin-bottom: 4px; }
.seat-summary-seats { font-size: 15px; color: var(--blanket); min-height: 22px; }
.seat-summary-price { font-family: var(--ff-display); font-size: 38px; color: var(--autumn); line-height: 1; }
.price-per { font-family: var(--ff-mono); font-size: 11px; color: var(--khaki); margin-top: 2px; }

/* ── AUTH PROMPT ──────────────────────────────────────────── */
.auth-prompt {
    background: rgba(133,70,40,.08); border: 1px solid rgba(133,70,40,.25);
    border-radius: var(--r); padding: 18px 22px;
    font-family: var(--ff-mono); font-size: 13px; color: var(--mushroom);
}
.auth-prompt a { color: var(--autumn); border-bottom: 1px solid rgba(133,70,40,.4); }

@media (max-width: 768px) {
    .detail-grid { grid-template-columns: 1fr; }
    .detail-poster { max-width: 230px; }
}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="detail-hero">
    <img src="<?= $m['banner'] ?>" alt="">
    <div class="detail-hero-grad"></div>
    <a href="index.php" class="back-link">← Kembali</a>
</div>

<div class="detail-body">
    <div class="detail-grid">
        <!-- POSTER -->
        <div>
            <div class="detail-poster">
                <img src="<?= $m['poster'] ?>" alt="<?= htmlspecialchars($m['title']) ?>">
            </div>
        </div>

        <!-- INFO -->
        <div>
            <h1 class="detail-title anim-1"><?= htmlspecialchars($m['title']) ?></h1>
            <div class="detail-tags anim-2">
                <?php foreach (explode('·', $m['genre']) as $g): ?>
                    <span class="tag tag-genre"><?= trim($g) ?></span>
                <?php endforeach; ?>
                <span class="tag tag-rating"><?= $m['rating'] ?></span>
                <span class="tag tag-genre"><?= $m['duration'] ?></span>
                <span class="tag tag-rating">★ <?= $m['score'] ?></span>
            </div>
            <div class="detail-meta-row anim-2">
                <div class="meta-item">
                    <div class="meta-label">Sutradara</div>
                    <div class="meta-value"><?= htmlspecialchars($m['director']) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Pemeran</div>
                    <div class="meta-value"><?= htmlspecialchars($m['cast']) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Harga/kursi</div>
                    <div class="meta-value" style="color:var(--autumn);font-family:var(--ff-display);font-size:20px;"><?= formatRupiah($m['price']) ?></div>
                </div>
            </div>
            <p class="detail-synopsis anim-3"><?= htmlspecialchars($m['synopsis']) ?></p>

            <?php if (!$currentUser): ?>
            <div class="auth-prompt anim-4">
                Silakan <a href="login.php">masuk</a> atau <a href="register.php">daftar</a> untuk membeli tiket.
            </div>

            <?php else: ?>
            <!-- BOOKING STEPS -->
            <div class="steps anim-4">
                <div class="step-item <?= $step === 'detail' ? 'active' : 'done' ?>">
                    <span class="step-num"><?= $step === 'detail' ? '1' : '✓' ?></span>
                    <span>Jadwal</span>
                </div>
                <div class="step-sep"></div>
                <div class="step-item <?= $step === 'seats' ? 'active' : ($step === 'review' ? 'done' : '') ?>">
                    <span class="step-num"><?= $step === 'review' ? '✓' : '2' ?></span>
                    <span>Pilih Kursi</span>
                </div>
                <div class="step-sep"></div>
                <div class="step-item <?= $step === 'review' ? 'active' : '' ?>">
                    <span class="step-num">3</span>
                    <span>Konfirmasi</span>
                </div>
            </div>

            <!-- STEP 1: DATE & TIME -->
            <?php if ($step === 'detail'): ?>
            <div class="label" style="margin-bottom:12px;">Pilih Tanggal</div>
            <div class="date-strip" id="dateStrip">
                <?php foreach ($m['dates'] as $d):
                    $ts  = strtotime($d);
                    $act = ($d === $selectedDate) ? 'active' : '';
                ?>
                <button class="date-btn <?= $act ?>" onclick="selectDate('<?= $d ?>')" type="button">
                    <div class="day"><?= date('D', $ts) ?></div>
                    <div class="num"><?= date('d', $ts) ?></div>
                    <div class="mon"><?= date('M', $ts) ?></div>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="label" style="margin-bottom:12px;">Pilih Jam Tayang</div>
            <div class="time-strip" id="timeStrip">
                <?php foreach ($m['times'] as $t):
                    $act = ($t === $selectedTime) ? 'active' : '';
                ?>
                <button class="time-btn <?= $act ?>" onclick="selectTime('<?= $t ?>')" type="button"><?= $t ?></button>
                <?php endforeach; ?>
            </div>

            <a id="nextBtn" href="movie.php?id=<?= $m['id'] ?>&step=seats&date=<?= urlencode($selectedDate) ?>&time=<?= urlencode($selectedTime) ?>" class="btn btn-primary">
                Pilih Kursi →
            </a>

            <!-- STEP 2: SEAT MAP -->
            <?php elseif ($step === 'seats'):
                // Generate a pseudo-random but consistent set of "taken" seats
                $taken = [];
                srand($m['id'] + strtotime($selectedDate) + intval(str_replace(':','',$selectedTime)));
                $rows  = ['A','B','C','D','E','F','G','H'];
                $cols  = 10;
                foreach ($rows as $r) {
                    for ($c = 1; $c <= $cols; $c++) {
                        if (rand(0,100) < 30) $taken[] = $r.$c;
                    }
                }
            ?>
            <div style="font-family:var(--ff-mono);font-size:12px;color:var(--khaki);margin-bottom:18px;">
                <?= htmlspecialchars($m['title']) ?> &nbsp;·&nbsp;
                <?= date('D, d M Y', strtotime($selectedDate)) ?> &nbsp;·&nbsp;
                <?= $selectedTime ?> WIB
            </div>

            <div class="seat-section">
                <div class="screen-label">
                    <div class="screen-bar"></div>
                    <div class="screen-text">LAYAR</div>
                </div>

                <div class="seat-legend">
                    <div class="legend-item"><div class="legend-box legend-avail"></div>Tersedia</div>
                    <div class="legend-item"><div class="legend-box legend-sel"></div>Dipilih</div>
                    <div class="legend-item"><div class="legend-box legend-taken"></div>Terisi</div>
                </div>

                <div class="seat-map" id="seatMap">
                    <?php foreach ($rows as $r): ?>
                    <div class="seat-row">
                        <div class="seat-row-label"><?= $r ?></div>
                        <?php for ($c = 1; $c <= $cols; $c++):
                            $sid   = $r . $c;
                            $isTaken = in_array($sid, $taken);
                            $cls   = $isTaken ? 'taken' : '';
                            if ($c == 4) echo '<div class="seat-gap"></div>';
                            if ($c == 8) echo '<div class="seat-gap"></div>';
                        ?>
                        <div class="seat <?= $cls ?>"
                             id="seat-<?= $sid ?>"
                             data-id="<?= $sid ?>"
                             <?= $isTaken ? '' : 'onclick="toggleSeat(this)"' ?>
                             title="<?= $sid ?>">
                        </div>
                        <?php endfor; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="seat-summary">
                    <div class="seat-summary-left">
                        <div class="seat-summary-label">Kursi Dipilih</div>
                        <div class="seat-summary-seats" id="selectedSeatsDisplay">—</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="seat-summary-price" id="priceDisplay">Rp 0</div>
                        <div class="price-per"><?= formatRupiah($m['price']) ?> / kursi</div>
                    </div>
                </div>

                <button class="btn btn-primary btn-full" id="confirmSeatBtn" onclick="confirmSeats()" disabled
                    style="opacity:.4;pointer-events:none;">
                    Konfirmasi Kursi →
                </button>
            </div>

            <!-- hidden form to POST -->
            <form method="POST" action="payment.php" id="seatForm">
                <input type="hidden" name="movie_id"   value="<?= $m['id'] ?>">
                <input type="hidden" name="date"        value="<?= htmlspecialchars($selectedDate) ?>">
                <input type="hidden" name="time"        value="<?= htmlspecialchars($selectedTime) ?>">
                <input type="hidden" name="seats_json"  id="seatsJsonInput" value="">
                <input type="hidden" name="seat_count"  id="seatCountInput"  value="0">
                <input type="hidden" name="total"        id="totalInput"       value="0">
                <input type="hidden" name="price_each"  value="<?= $m['price'] ?>">
                <input type="hidden" name="movie_title" value="<?= htmlspecialchars($m['title']) ?>">
                <input type="hidden" name="movie_poster" value="<?= htmlspecialchars($m['poster']) ?>">
            </form>

            <script>
            const PRICE = <?= $m['price'] ?>;
            let selected = [];

            function toggleSeat(el) {
                const id = el.dataset.id;
                if (el.classList.contains('selected')) {
                    el.classList.remove('selected');
                    selected = selected.filter(s => s !== id);
                } else {
                    if (selected.length >= 8) { alert('Maksimal 8 kursi per transaksi.'); return; }
                    el.classList.add('selected');
                    selected.push(id);
                }
                updateSummary();
            }

            function updateSummary() {
                const total = selected.length * PRICE;
                document.getElementById('selectedSeatsDisplay').textContent = selected.length ? selected.sort().join(', ') : '—';
                document.getElementById('priceDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
                const btn = document.getElementById('confirmSeatBtn');
                btn.disabled = selected.length === 0;
                btn.style.opacity = selected.length ? '1' : '.4';
                btn.style.pointerEvents = selected.length ? 'auto' : 'none';
            }

            function confirmSeats() {
                if (!selected.length) return;
                const total = selected.length * PRICE;
                document.getElementById('seatsJsonInput').value = JSON.stringify(selected.sort());
                document.getElementById('seatCountInput').value = selected.length;
                document.getElementById('totalInput').value = total;
                document.getElementById('seatForm').submit();
            }
            </script>
            <?php endif; ?>
            <?php endif; // end auth check ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
let curDate = '<?= $selectedDate ?>';
let curTime = '<?= $selectedTime ?>';

function selectDate(d) {
    curDate = d;
    document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('active'));
    event.currentTarget.classList.add('active');
    updateNextBtn();
}
function selectTime(t) {
    curTime = t;
    document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
    event.currentTarget.classList.add('active');
    updateNextBtn();
}
function updateNextBtn() {
    const nb = document.getElementById('nextBtn');
    if (nb) nb.href = `movie.php?id=<?= $m['id'] ?>&step=seats&date=${encodeURIComponent(curDate)}&time=${encodeURIComponent(curTime)}`;
}
</script>
</body>
</html>
