<?php
require_once 'data.php';
$nowShowing = nowShowingMovies($movies);
$comingSoon = comingSoonMovies($movies);
$featured   = $nowShowing[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CINEVERSE — Experience Cinema</title>
<link rel="stylesheet" href="styles.css">
<style>
/* ── HERO ─────────────────────────────────────────────────── */
.hero {
    position: relative; height: 100vh; min-height: 600px;
    display: flex; align-items: flex-end; overflow: hidden;
}
.hero-bg {
    position: absolute; inset: 0;
    background: url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1800&h=1000&fit=crop') center/cover no-repeat;
    transform: scale(1.06); transition: transform 10s ease-out;
    filter: brightness(0.38) saturate(0.65);
}
.hero:hover .hero-bg { transform: scale(1.0); }
.hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, transparent 30%, rgba(45,45,35,.55) 65%, var(--kimber) 100%);
}
.hero-content {
    position: relative; z-index: 2;
    padding: 0 5vw 9vh; max-width: 800px;
}
.hero-tag {
    font-family: var(--ff-mono); font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
    color: var(--autumn); background: rgba(133,70,40,.15); border: 1px solid rgba(133,70,40,.4);
    padding: 5px 14px; border-radius: 2px; display: inline-block; margin-bottom: 18px;
}
.hero-title {
    font-family: var(--ff-display); font-size: clamp(58px,9vw,108px);
    letter-spacing: 3px; line-height: 0.93; color: var(--blanket); margin-bottom: 18px;
}
.hero-title em { color: var(--autumn); font-style: normal; }
.hero-desc { font-size: 18px; font-weight: 300; color: var(--mushroom); max-width: 500px; margin-bottom: 34px; line-height: 1.75; }
.hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }

/* film ticker strip */
.ticker-bar {
    background: var(--autumn); overflow: hidden; padding: 10px 0;
}
.ticker-inner {
    display: flex; gap: 0; width: max-content;
    animation: ticker 30s linear infinite;
}
.ticker-item {
    font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
    color: var(--blanket); padding: 0 28px; white-space: nowrap; border-right: 1px solid rgba(242,224,207,.3);
}
@keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-tag anim-1">✦ Now Showing</div>
        <h1 class="hero-title anim-2">
            <?php
            $parts = explode(' ', $featured['title'], 2);
            echo strtoupper($parts[0]);
            if (isset($parts[1])) echo '<br><em>' . strtoupper($parts[1]) . '</em>';
            ?>
        </h1>
        <p class="hero-desc anim-3"><?= htmlspecialchars($featured['synopsis']) ?></p>
        <div class="hero-actions anim-4">
            <a href="movie.php?id=<?= $featured['id'] ?>" class="btn btn-primary">▶ Beli Tiket</a>
            <a href="#nowshowing" class="btn btn-secondary">Lihat Semua Film →</a>
        </div>
    </div>
</section>

<!-- TICKER -->
<div class="ticker-bar">
    <div class="ticker-inner">
        <?php
        $items = array_merge($nowShowing, $comingSoon, $nowShowing, $comingSoon);
        foreach ($items as $m) {
            echo '<span class="ticker-item">✦ ' . htmlspecialchars($m['title']) . '</span>';
        }
        ?>
    </div>
</div>

<!-- NOW SHOWING -->
<section class="section" id="nowshowing">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Sedang Tayang</div>
            <h2 class="section-title">NOW SHOWING</h2>
        </div>
        <a href="#" class="section-link">Lihat Semua →</a>
    </div>
    <div class="strip-wrapper">
        <div class="movie-strip" id="strip1">
            <?php foreach ($nowShowing as $m): ?>
            <div class="movie-card" onclick="location.href='movie.php?id=<?= $m['id'] ?>'">
                <img src="<?= $m['poster'] ?>" alt="<?= htmlspecialchars($m['title']) ?>" loading="lazy">
                <div class="movie-card-overlay">
                    <span class="card-badge"><?= htmlspecialchars($m['tag']) ?></span>
                    <div class="card-title"><?= htmlspecialchars($m['title']) ?></div>
                    <div class="card-meta"><?= $m['genre'] ?> · <?= $m['duration'] ?></div>
                    <div class="card-score">★ <?= $m['score'] ?></div>
                    <div class="card-actions">
                        <a href="movie.php?id=<?= $m['id'] ?>" class="btn-card btn-card-fill" onclick="event.stopPropagation()">Beli Tiket</a>
                        <a href="movie.php?id=<?= $m['id'] ?>" class="btn-card btn-card-outline" onclick="event.stopPropagation()">Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROMO -->
<div class="promo-banner">
    <div>
        <div class="promo-title">WEEKEND SPECIAL</div>
        <p class="promo-desc">Nikmati pengalaman sinema premium setiap Sabtu & Minggu. Kursi recliner, Dolby Atmos, layar IMAX — semua dengan harga spesial.</p>
    </div>
    <a href="<?= $currentUser ? '#nowshowing' : 'register.php' ?>" class="btn-promo">Dapatkan Promo →</a>
</div>

<!-- COMING SOON -->
<section class="section" id="comingsoon">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Segera Hadir</div>
            <h2 class="section-title">COMING SOON</h2>
        </div>
        <a href="#" class="section-link">Lihat Semua →</a>
    </div>
    <div class="strip-wrapper">
        <div class="movie-strip" id="strip2">
            <?php foreach ($comingSoon as $m): ?>
            <div class="movie-card" onclick="location.href='movie.php?id=<?= $m['id'] ?>'">
                <img src="<?= $m['poster'] ?>" alt="<?= htmlspecialchars($m['title']) ?>" loading="lazy">
                <div class="movie-card-overlay">
                    <span class="card-badge card-badge-soon">SOON</span>
                    <div class="card-title"><?= htmlspecialchars($m['title']) ?></div>
                    <div class="card-meta"><?= $m['genre'] ?> · <?= $m['duration'] ?></div>
                    <div class="card-score">★ <?= $m['score'] ?></div>
                    <div class="card-actions">
                        <a href="movie.php?id=<?= $m['id'] ?>" class="btn-card btn-card-fill" onclick="event.stopPropagation()">Pre-order</a>
                        <a href="movie.php?id=<?= $m['id'] ?>" class="btn-card btn-card-outline" onclick="event.stopPropagation()">Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CINEMAS -->
<section class="section" id="cinemas" style="background:rgba(212,199,180,.03);border-top:1px solid rgba(212,199,180,.08)">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Lokasi</div>
            <h2 class="section-title">BIOSKOP KAMI</h2>
        </div>
    </div>
    <div class="cinemas-grid">
        <?php foreach ($cinemas as $c): ?>
        <div class="cinema-card">
            <div class="cinema-name"><?= htmlspecialchars($c['name']) ?></div>
            <div class="cinema-addr"><?= htmlspecialchars($c['address']) ?></div>
            <div class="cinema-screens"><?= htmlspecialchars($c['screens']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
// Drag-to-scroll
document.querySelectorAll('.movie-strip').forEach(strip => {
    let down = false, startX, scrollLeft;
    strip.addEventListener('mousedown', e => { down=true; strip.style.cursor='grabbing'; startX=e.pageX-strip.offsetLeft; scrollLeft=strip.scrollLeft; });
    document.addEventListener('mouseup', () => { down=false; strip.style.cursor='grab'; });
    strip.addEventListener('mousemove', e => {
        if (!down) return; e.preventDefault();
        strip.scrollLeft = scrollLeft - (e.pageX - strip.offsetLeft - startX) * 1.3;
    });
});
</script>
</body>
</html>
