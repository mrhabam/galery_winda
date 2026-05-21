<?php
require 'db.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['id_user']) && $_SESSION['role'] === 'admin') {
    header('Location: dashboard.php');
    exit;
}

 $error = '';
 $debug_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $debug_info = "Username input: '" . $username . "' | Password input: '" . $password . "'";

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
        if (!$stmt) {
            $error = 'Query error: ' . $koneksi->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            $debug_info .= " | Ditemukan: " . $result->num_rows . " row";

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $db_pass = $user['password'];

                $debug_info .= " | DB password: '" . $db_pass . "'";
                $debug_info .= " | MD5 input: '" . md5($password) . "'";

                // Cek password: plain text atau md5
                $password_ok = false;
                if ($password === $db_pass) {
                    $password_ok = true;
                    $debug_info .= " | Cocok: PLAIN TEXT";
                } elseif (md5($password) === $db_pass) {
                    $password_ok = true;
                    $debug_info .= " | Cocok: MD5";
                } else {
                    $debug_info .= " | TIDAK COCOK";
                }

                if ($password_ok) {
                    $_SESSION['id_user'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Password yang Anda masukkan salah.';
                }
            } else {
                $error = 'Username tidak ditemukan atau bukan admin.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-glow bg-glow-1" style="top:50%; left:50%; transform:translate(-50%,-50%);"></div>

    <div class="auth-wrapper">
        <div class="auth-card animate-in">
            <div class="logo">GW</div>
            <h2>Login Admin</h2>
            <p class="subtitle">Masuk ke panel administrasi Galery Gaun by Winda</p>

            <?php if ($error): ?>
                <div class="auth-error">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- DEBUG INFO -- hapus setelah berhasil -->
            <?php if ($debug_info): ?>
                <div style="background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.3);color:#93c5fd;padding:10px 16px;border-radius:8px;font-size:12px;margin-bottom:20px;text-align:left;word-break:break-all;font-family:monospace;">
                    🔍 DEBUG: <?= htmlspecialchars($debug_info) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Masuk</button>
            </form>

            <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);">
                <a href="index.php" style="font-size:13px; color:var(--text-muted); transition:var(--transition);">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>