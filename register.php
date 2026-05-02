<?php
require_once 'data.php';
if ($currentUser) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $conf  = $_POST['confirm'] ?? '';
    if (!$name || !$email || !$pass) { $error = 'Semua field harus diisi.'; }
    elseif ($pass !== $conf)          { $error = 'Konfirmasi password tidak cocok.'; }
    else {
        $_SESSION['user'] = ['id' => 99, 'name' => $name, 'email' => $email, 'role' => 'customer'];
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar — CINEVERSE</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="auth-bg"></div>
<div class="auth-page">
    <div class="auth-card anim-1">
        <div class="auth-logo">CINE<em>VERSE</em></div>
        <div class="auth-sub-label">Buat Akun Baru</div>
        <?php if ($error): ?><div class="form-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <div class="auth-title">Bergabung Bersama Kami</div>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="confirm" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full" style="margin-top:6px;">Buat Akun</button>
        </form>
        <div class="auth-switch">Sudah punya akun? <a href="login.php">Masuk</a></div>
    </div>
</div>
</body>
</html>
