<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Hapus pesanan
if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $koneksi->query("DELETE FROM pemesanan WHERE id_pemesanan = $id");
    header('Location: pesanan_admin.php?msg=deleted');
    exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'updated': $msg = 'Pesanan berhasil diperbarui.'; break;
        case 'deleted': $msg = 'Pesanan berhasil dihapus.'; break;
    }
}

// Filter & Search
$filter_status = $_GET['status'] ?? '';
$search_query = $_GET['search'] ?? '';

$query = "
    SELECT p.*, pr.nama_gaun, pr.harga AS harga_produk, u.username 
    FROM pemesanan p 
    JOIN produk pr ON p.id_produk = pr.id_produk 
    JOIN users u ON p.id_user = u.id_user 
    WHERE 1=1
";

if ($filter_status) {
    $filter_status = $koneksi->real_escape_string($filter_status);
    $query .= " AND p.status = '$filter_status'";
}

if ($search_query) {
    $search_query = $koneksi->real_escape_string($search_query);
    $query .= " AND (pr.nama_gaun LIKE '%$search_query%' OR u.username LIKE '%$search_query%' OR p.id_pemesanan LIKE '%$search_query%')";
}

$query .= " ORDER BY p.tgl_pemesanan DESC, p.id_pemesanan DESC";

$pesanan = $koneksi->query($query);

// Statistik
$stats = $koneksi->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'dikonfirmasi' THEN 1 ELSE 0 END) as dikonfirmasi,
        SUM(CASE WHEN status = 'diproses' THEN 1 ELSE 0 END) as diproses,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
        SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan
    FROM pemesanan
")->fetch_assoc();

$status_list = ['pending', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan'];
$status_labels = [
    'pending' => 'Menunggu',
    'dikonfirmasi' => 'Dikonfirmasi',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];
$status_colors = [
    'pending' => '#ff9800',
    'dikonfirmasi' => '#2196f3',
    'diproses' => '#9c27b0',
    'selesai' => '#4caf50',
    'dibatalkan' => '#f44336'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan — Admin</title>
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
                <li><a href="index.php" target="_blank">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></span>
                    Lihat Website
                </a></li>
                <li><a href="logout.php">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                    Logout
                </a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div>
                    <h1>Kelola Pesanan</h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Kelola dan pantau semua pesanan pelanggan</p>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="toast success show" style="position:relative; transform:none; margin-bottom:20px;">✓ <?= $msg ?></div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Total Pesanan</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </div>
                    <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Menunggu</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="stat-value" style="color:#ff9800;"><?= $stats['pending'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Diproses</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2196f3" stroke-width="2"><path d="M3 12a9 9 0 010-18 9 9 0 0110 8m0 8a9 9 0 010 18"/></svg>
                    </div>
                    <div class="stat-value" style="color:#2196f3;"><?= ($stats['dikonfirmasi'] ?? 0) + ($stats['diproses'] ?? 0) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Selesai</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4caf50" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="stat-value" style="color:#4caf50;"><?= $stats['selesai'] ?? 0 ?></div>
                </div>
            </div>

            <!-- Filter & Search Section -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);padding:20px;margin-bottom:24px;">
                <form method="get" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                    <div style="flex:1;min-width:250px;">
                        <input type="text" name="search" placeholder="Cari pelanggan, produk, atau ID pesanan..." value="<?= htmlspecialchars($search_query) ?>" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:14px;color:var(--text-primary);background:var(--bg-primary);">
                    </div>
                    <div style="min-width:200px;">
                        <select name="status" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:14px;color:var(--text-primary);background:var(--bg-primary);cursor:pointer;">
                            <option value="">Semua Status</option>
                            <?php foreach ($status_list as $s): ?>
                            <option value="<?= $s ?>" <?= $filter_status === $s ? 'selected' : '' ?>>
                                <?= $status_labels[$s] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:10px 24px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Cari
                    </button>
                    <?php if ($filter_status || $search_query): ?>
                    <a href="pesanan_admin.php" class="btn btn-secondary" style="padding:10px 24px;">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Data Table -->
            <div class="table-wrapper">
                <?php if ($pesanan->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">ID</th>
                            <th style="width:140px;">Pelanggan</th>
                            <th style="width:180px;">Produk</th>
                            <th style="width:100px;">Tanggal</th>
                            <th style="width:70px;">Qty</th>
                            <th style="width:130px;">Total</th>
                            <th style="width:120px;">Status</th>
                            <th style="width:90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $pesanan->fetch_assoc()):
                            $total = $row['jumlah'] * $row['harga_produk'];
                        ?>
                        <tr class="table-row">
                            <td><span style="font-weight:600;color:var(--accent);">#<?= $row['id_pemesanan'] ?></span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div style="width:32px;height:32px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#000;">
                                        <?= strtoupper(substr($row['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:500;color:var(--text-primary);"><?= htmlspecialchars($row['username']) ?></div>
                                        <div style="font-size:12px;color:var(--text-muted);">ID: <?= $row['id_user'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="color:var(--text-primary);font-weight:500;"><?= htmlspecialchars($row['nama_gaun']) ?></div>
                                <div style="font-size:12px;color:var(--text-muted);">Rp <?= number_format($row['harga_produk'], 0, ',', '.') ?></div>
                            </td>
                            <td>
                                <div style="color:var(--text-primary);"><?= date('d M Y', strtotime($row['tgl_pemesanan'])) ?></div>
                                <div style="font-size:12px;color:var(--text-muted);"><?= date('H:i', strtotime($row['tgl_pemesanan'])) ?></div>
                            </td>
                            <td style="text-align:center;font-weight:600;color:var(--text-primary);"><?= $row['jumlah'] ?></td>
                            <td style="font-weight:600;color:var(--accent);">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td>
                                <span class="status-badge status-<?= $row['status'] ?>" style="background-color:<?= $status_colors[$row['status']] ?>15;color:<?= $status_colors[$row['status']] ?>;font-weight:600;padding:6px 12px;border-radius:6px;display:inline-flex;align-items:center;gap:6px;font-size:13px;">
                                    <span style="width:8px;height:8px;background:<?= $status_colors[$row['status']] ?>;border-radius:50%;"></span>
                                    <?= $status_labels[$row['status']] ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions" style="display:flex;gap:6px;">
                                    <a href="edit_pesanan.php?id=<?= $row['id_pemesanan'] ?>" class="btn btn-secondary btn-icon" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <button onclick="showConfirm('Yakin ingin menghapus pesanan #<?= $row['id_pemesanan'] ?>?', function(){ window.location.href='pesanan_admin.php?hapus=<?= $row['id_pemesanan'] ?>'; })" class="btn btn-danger btn-icon" title="Hapus">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <div class="icon">📋</div>
                    <p>Belum ada pesanan yang masuk.</p>
                    <?php if ($filter_status || $search_query): ?>
                    <p style="font-size:13px;color:var(--text-muted);margin-top:8px;">Coba ubah filter atau pencarian Anda</p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <style>
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 16px;
                    margin-bottom: 24px;
                }
                .stat-card {
                    background: var(--bg-card);
                    border: 1px solid var(--border);
                    border-radius: var(--radius-md);
                    padding: 20px;
                    transition: var(--transition);
                }
                .stat-card:hover {
                    transform: translateY(-4px);
                    border-color: var(--border-hover);
                    box-shadow: 0 8px 24px rgba(212,175,55,0.08);
                }
                .stat-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 12px;
                }
                .stat-header h3 {
                    font-size: 13px;
                    font-weight: 500;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.02em;
                }
                .stat-header svg {
                    opacity: 0.5;
                }
                .stat-value {
                    font-size: 28px;
                    font-weight: 700;
                    color: var(--accent);
                }
                .status-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                }
                .table-row {
                    transition: background 0.2s ease;
                }
                .table-row:hover {
                    background: var(--bg-card-hover);
                }
            </style>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>