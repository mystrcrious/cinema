<?php
// navbar.php — Include this at the top of every page
// Requires: $currentUser (from data.php)

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="navbar" id="navbar">
    <a href="index.php" class="navbar-logo">CINE<em>VERSE</em></a>

    <div class="navbar-nav">
        <a href="index.php"        class="<?= $currentPage === 'index'    ? 'active' : '' ?>">Beranda</a>
        <a href="index.php#nowshowing" >Now Showing</a>
        <a href="index.php#comingsoon" >Coming Soon</a>
        <a href="index.php#cinemas">Bioskop</a>
    </div>

    <div class="navbar-right">
        <?php if ($currentUser): ?>
            <div class="user-badge">
                <div class="user-avatar"><?= strtoupper(mb_substr($currentUser['name'],0,1)) ?></div>
                <span class="user-name"><?= htmlspecialchars($currentUser['name']) ?></span>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="admin.php" class="btn-nav btn-nav-outline btn-sm">Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-nav btn-nav-outline btn-sm">Keluar</a>
            </div>
        <?php else: ?>
            <a href="login.php"    class="btn-nav btn-nav-outline">Masuk</a>
            <a href="register.php" class="btn-nav btn-nav-fill">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<script>
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', scrollY > 60);
});
</script>
