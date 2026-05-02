<?php
require_once 'data.php';
if (!$currentUser || $currentUser['role'] !== 'admin') {
    header('Location: login.php'); exit;
}
$nowShowing = nowShowingMovies($movies);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
<style>
.admin-tabs { display: flex; gap: 0; border-bottom: 1px solid rgba(212,199,180,.1); margin-bottom: 28px; }
.atab {
    font-family: var(--ff-mono); font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
    padding: 12px 24px; color: var(--khaki); cursor: pointer; transition: all .2s;
    border-bottom: 2px solid transparent; margin-bottom: -1px;
}
.atab.active { color: var(--autumn); border-bottom-color: var(--autumn); }
.atab-panel { display: none; }
.atab-panel.active { display: block; }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="admin-wrap anim-1">
    <div class="admin-title">ADMIN PANEL</div>
    <div class="label" style="margin-bottom:36px;">Dashboard Manajemen CINEVERSE</div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Film</div>
            <div class="stat-value"><?= count($movies) ?></div>
            <div class="stat-note"><?= count($nowShowing) ?> sedang tayang</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Bioskop Aktif</div>
            <div class="stat-value"><?= count($cinemas) ?></div>
            <div class="stat-note">Di seluruh Indonesia</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tiket Terjual</div>
            <div class="stat-value">1.247</div>
            <div class="stat-note">Bulan ini</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pendapatan</div>
            <div class="stat-value" style="font-size:32px;">74,8jt</div>
            <div class="stat-note">IDR bulan ini</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total User</div>
            <div class="stat-value"><?= count($users) ?></div>
            <div class="stat-note">Terdaftar</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Rating Rata-rata</div>
            <div class="stat-value" style="font-size:36px;">
                <?= number_format(array_sum(array_column($movies,'score'))/count($movies),1) ?>
            </div>
            <div class="stat-note">Dari semua film</div>
        </div>
    </div>

    <!-- TABS -->
    <div class="admin-tabs">
        <button class="atab active" onclick="switchAdmin('films',this)">Daftar Film</button>
        <button class="atab"        onclick="switchAdmin('users',this)">Pengguna</button>
        <button class="atab"        onclick="switchAdmin('cinemas',this)">Bioskop</button>
    </div>

    <!-- FILMS -->
    <div class="atab-panel active" id="adm-films">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Film</th><th>Genre</th><th>Durasi</th><th>Rating</th><th>Skor</th><th>Harga</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $m): ?>
                    <tr>
                        <td><strong style="color:var(--blanket);"><?= htmlspecialchars($m['title']) ?></strong></td>
                        <td><?= htmlspecialchars($m['genre']) ?></td>
                        <td><?= $m['duration'] ?></td>
                        <td><?= $m['rating'] ?></td>
                        <td style="color:var(--autumn);">★ <?= $m['score'] ?></td>
                        <td><?= formatRupiah($m['price']) ?></td>
                        <td>
                            <span class="badge <?= $m['now_showing'] ? 'badge-showing' : 'badge-soon' ?>">
                                <?= $m['now_showing'] ? 'Now Showing' : 'Coming Soon' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- USERS -->
    <div class="atab-panel" id="adm-users">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><strong style="color:var(--blanket);"><?= htmlspecialchars($u['name']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge <?= $u['role']==='admin' ? 'badge-admin' : 'badge-user' ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td><span class="badge badge-soon">Aktif</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CINEMAS -->
    <div class="atab-panel" id="adm-cinemas">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nama Bioskop</th><th>Alamat</th><th>Fasilitas</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($cinemas as $c): ?>
                    <tr>
                        <td><strong style="color:var(--blanket);"><?= htmlspecialchars($c['name']) ?></strong></td>
                        <td><?= htmlspecialchars($c['address']) ?></td>
                        <td><?= htmlspecialchars($c['screens']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script>
function switchAdmin(tab, btn) {
    document.querySelectorAll('.atab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.atab').forEach(b => b.classList.remove('active'));
    document.getElementById('adm-'+tab).classList.add('active');
    btn.classList.add('active');
}
</script>
</body>
</html>
