<?php
// login.php
require_once 'data.php';
if ($currentUser) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $found = null;
    foreach ($users as $u) {
        if ($u['email'] === $email && $u['password'] === $pass) { $found = $u; break; }
    }
    if ($found) {
        $_SESSION['user'] = $found;
        header('Location: ' . ($found['role'] === 'admin' ? 'admin.php' : 'index.php'));
        exit;
    }
    $error = 'Email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="auth-bg"></div>
<div class="auth-page">
    <div class="auth-card anim-1">
        <div class="auth-logo">CINE<em>VERSE</em></div>
        <div class="auth-sub-label">Portal Masuk</div>
        <?php if ($error): ?><div class="form-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <div class="auth-title">Selamat Datang Kembali</div>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full" style="margin-top:6px;">Masuk</button>
        </form>
        <div class="auth-divider">atau demo masuk</div>
        <div style="display:grid;gap:10px;">
            <form method="POST">
                <input type="hidden" name="email" value="admin@cineverse.com">
                <input type="hidden" name="password" value="admin123">
                <button type="submit" class="btn btn-full" style="background:rgba(124,116,88,.25);border:1px solid rgba(124,116,88,.4);color:var(--blanket);font-family:var(--ff-mono);font-size:12px;letter-spacing:2px;text-transform:uppercase;padding:13px;">🔑 Masuk sebagai Admin</button>
            </form>
            <form method="POST">
                <input type="hidden" name="email" value="john@example.com">
                <input type="hidden" name="password" value="user123">
                <button type="submit" class="btn btn-full" style="background:rgba(212,199,180,.07);border:1px solid rgba(212,199,180,.14);color:var(--mushroom);font-family:var(--ff-mono);font-size:12px;letter-spacing:2px;text-transform:uppercase;padding:13px;">👤 Masuk sebagai Customer</button>
            </form>
        </div>
        <div class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
    </div>
</div>
</body>
</html>
