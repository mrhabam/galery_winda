<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: pesanan_admin.php');
    exit;
}

 $id = (int)$_GET['id'];
 $stmt = $koneksi->prepare("
    SELECT p.*, pr.nama_gaun, pr.harga AS harga_produk, u.username 
    FROM pemesanan p 
    JOIN produk pr ON p.id_produk = pr.id_produk 
    JOIN users u ON p.id_user = u.id_user 
    WHERE p.id_pemesanan = ?
");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: pesanan_admin.php');
    exit;
}

 $pesanan = $result->fetch_assoc();
 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'pending';
    $jumlah = (int)($_POST['jumlah'] ?? 1);

    $allowed_status = ['pending', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan'];
    if (!in_array($status, $allowed_status)) {
        $error = 'Status tidak valid.';
    } elseif ($jumlah < 1) {
        $error = 'Jumlah minimal 1.';
    } else {
        $stmt = $koneksi->prepare("UPDATE pemesanan SET status = ?, jumlah = ? WHERE id_pemesanan = ?");
        $stmt->bind_param("sii", $status, $jumlah, $id);
        if ($stmt->execute()) {
            header('Location: pesanan_admin.php?msg=updated');
            exit;
        } else {
            $error = 'Gagal memperbarui pesanan.';
        }
    }
}

 $total = $pesanan['jumlah'] * $pesanan['harga_produk'];
 $status_list = ['pending', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan #<?= $pesanan['id_pemesanan'] ?> — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">GW</div>
                <div class="brand-text">Galery Gaun<small>Panel Admin</small></div>
            </div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
                    Dashboard
                </a></li>
                <li><a href="produk_admin.php">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
                    Kelola Produk
                </a></li>
                <li><a href="pesanan_admin.php" class="active">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg></span>
                    Kelola Pesanan
                </a></li>
                <div class="divider"></div>
                <li><a href="logout.php">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                    Logout
                </a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <div>
                    <h1>Edit Pesanan #<?= $pesanan['id_pemesanan'] ?></h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Ubah status dan detail pesanan.</p>
                </div>
                <a href="pesanan_admin.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <?php if ($error): ?>
                <div style="background:rgba(220,38,38,0.1);border:1px solid rgba(220,38,38,0.3);color:#fca5a5;padding:12px 20px;border-radius:8px;font-size:14px;margin-bottom:24px;">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Info Ringkasan Pesanan -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:28px;">
                <div class="stat-card">
                    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Pelanggan</div>
                    <div style="font-size:16px;font-weight:600;"><?= htmlspecialchars($pesanan['username']) ?></div>
                </div>
                <div class="stat-card">
                    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Produk</div>
                    <div style="font-size:16px;font-weight:600;"><?= htmlspecialchars($pesanan['nama_gaun']) ?></div>
                </div>
                <div class="stat-card">
                    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Tanggal</div>
                    <div style="font-size:16px;font-weight:600;"><?= date('d F Y', strtotime($pesanan['tgl_pemesanan'])) ?></div>
                </div>
                <div class="stat-card">
                    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Total</div>
                    <div style="font-size:16px;font-weight:600;color:var(--accent);">Rp <?= number_format($total, 0, ',', '.') ?></div>
                </div>
            </div>

            <!-- Form Edit -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:560px;">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Status Pesanan</label>
                        <select name="status" class="form-control" required>
                            <?php foreach ($status_list as $s): ?>
                            <option value="<?= $s ?>" <?= $pesanan['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="<?= $pesanan['jumlah'] ?>" required>
                    </div>
                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="pesanan_admin.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>