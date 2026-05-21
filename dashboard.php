<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Statistik Produk
$stat_produk = $koneksi->query("
    SELECT 
        COUNT(*) as total,
        COUNT(CASE WHEN stok > 0 THEN 1 END) as tersedia,
        COUNT(CASE WHEN stok = 0 THEN 1 END) as habis,
        SUM(stok) as total_stok
    FROM produk
")->fetch_assoc();

// Statistik Pesanan
$stat_pesanan = $koneksi->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'dikonfirmasi' THEN 1 ELSE 0 END) as dikonfirmasi,
        SUM(CASE WHEN status = 'diproses' THEN 1 ELSE 0 END) as diproses,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
        SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan
    FROM pemesanan
")->fetch_assoc();

// Pesanan terbaru
$recent_orders = $koneksi->query("
    SELECT p.*, pr.nama_gaun, pr.harga, u.username 
    FROM pemesanan p 
    JOIN produk pr ON p.id_produk = pr.id_produk 
    JOIN users u ON p.id_user = u.id_user 
    ORDER BY p.tgl_pemesanan DESC, p.id_pemesanan DESC LIMIT 6
");

// Produk terbaru
$recent_products = $koneksi->query("
    SELECT * FROM produk ORDER BY id_produk DESC LIMIT 4
");

// Total revenue (estimasi)
$revenue = $koneksi->query("
    SELECT SUM(jumlah * harga) as total_revenue
    FROM pemesanan p
    JOIN produk pr ON p.id_produk = pr.id_produk
    WHERE p.status IN ('selesai', 'diproses')
")->fetch_assoc();

$status_colors = [
    'pending' => '#ff9800',
    'dikonfirmasi' => '#2196f3',
    'diproses' => '#9c27b0',
    'selesai' => '#4caf50',
    'dibatalkan' => '#f44336'
];

$status_labels = [
    'pending' => 'Menunggu',
    'dikonfirmasi' => 'Dikonfirmasi',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">GW</div>
                <div class="brand-text">
                    Galery Gaun
                    <small>Panel Admin</small>
                </div>
            </div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" class="active">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </span>
                    Dashboard
                </a></li>
                <li><a href="produk_admin.php">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    </span>
                    Kelola Produk
                </a></li>
                <li><a href="pesanan_admin.php">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </span>
                    Kelola Pesanan
                </a></li>
                <div class="divider"></div>
                <li><a href="index.php" target="_blank">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </span>
                    Lihat Website
                </a></li>
                <li><a href="logout.php">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    Logout
                </a></li>
            </ul>
            <div style="margin-top:auto; padding-top:24px; border-top:1px solid var(--border); margin-top:40px;">
                <div style="display:flex; align-items:center; gap:10px; padding:8px;">
                    <div style="width:32px;height:32px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#000;">
                        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($_SESSION['username']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div>
                    <h1>Dashboard</h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Selamat datang kembali, <span style="color:var(--accent);font-weight:600;"><?= htmlspecialchars($_SESSION['username']) ?></span>!</p>
                </div>
                <a href="tambah_produk.php" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Produk
                </a>
            </div>

            <!-- Main Stats Grid -->
            <div class="dashboard-grid">
                <!-- Produk Stats -->
                <div class="stat-card-large">
                    <div class="stat-card-header">
                        <div>
                            <h3>Produk</h3>
                            <p class="stat-subtitle">Total koleksi</p>
                        </div>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" opacity="0.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    </div>
                    <div class="stat-card-value"><?= $stat_produk['total'] ?></div>
                    <div class="stat-card-breakdown">
                        <div class="breakdown-item">
                            <span class="label">Tersedia</span>
                            <span class="value" style="color:#22c55e;"><?= $stat_produk['tersedia'] ?></span>
                        </div>
                        <div class="breakdown-item">
                            <span class="label">Habis</span>
                            <span class="value" style="color:#ef4444;"><?= $stat_produk['habis'] ?></span>
                        </div>
                        <div class="breakdown-item">
                            <span class="label">Stok Total</span>
                            <span class="value" style="color:#3b82f6;"><?= $stat_produk['total_stok'] ?></span>
                        </div>
                    </div>
                    <a href="produk_admin.php" class="stat-card-link">Kelola Produk →</a>
                </div>

                <!-- Pesanan Stats -->
                <div class="stat-card-large">
                    <div class="stat-card-header">
                        <div>
                            <h3>Pesanan</h3>
                            <p class="stat-subtitle">Total pesanan</p>
                        </div>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" opacity="0.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </div>
                    <div class="stat-card-value"><?= $stat_pesanan['total'] ?></div>
                    <div class="stat-card-breakdown">
                        <div class="breakdown-item">
                            <span class="label">Menunggu</span>
                            <span class="value" style="color:#ff9800;font-weight:600;"><?= $stat_pesanan['pending'] ?></span>
                        </div>
                        <div class="breakdown-item">
                            <span class="label">Selesai</span>
                            <span class="value" style="color:#4caf50;font-weight:600;"><?= $stat_pesanan['selesai'] ?></span>
                        </div>
                        <div class="breakdown-item">
                            <span class="label">Dalam Proses</span>
                            <span class="value" style="color:#9c27b0;font-weight:600;"><?= $stat_pesanan['diproses'] + $stat_pesanan['dikonfirmasi'] ?></span>
                        </div>
                    </div>
                    <a href="pesanan_admin.php" class="stat-card-link">Kelola Pesanan →</a>
                </div>

                <!-- Revenue Stats -->
                <div class="stat-card-large">
                    <div class="stat-card-header">
                        <div>
                            <h3>Omset</h3>
                            <p class="stat-subtitle">Selesai & Proses</p>
                        </div>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" opacity="0.5"><path d="M12 1v22m11-13H1"/><path d="M4.22 4.22l15.56 15.56M19.78 4.22L4.22 19.78"/></svg>
                    </div>
                    <div class="stat-card-value">Rp <?= $revenue['total_revenue'] ? number_format($revenue['total_revenue'], 0, ',', '.') : '0' ?></div>
                    <div class="stat-card-breakdown">
                        <div class="breakdown-item full-width">
                            <span class="label">Dari <?= $stat_pesanan['selesai'] + $stat_pesanan['diproses'] ?> pesanan</span>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $stat_pesanan['total'] > 0 ? (($stat_pesanan['selesai'] + $stat_pesanan['diproses']) / $stat_pesanan['total'] * 100) : 0 ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <a href="pesanan_admin.php" class="stat-card-link">Lihat Detail →</a>
                </div>

                <!-- Quick Actions -->
                <div class="stat-card-large" style="display:flex;flex-direction:column;justify-content:space-between;">
                    <div class="stat-card-header">
                        <div>
                            <h3>Aksi Cepat</h3>
                            <p class="stat-subtitle">Navigasi</p>
                        </div>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" opacity="0.5"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                    </div>
                    <div class="quick-actions">
                        <a href="tambah_produk.php" class="quick-action-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Produk Baru</span>
                        </a>
                        <a href="pesanan_admin.php" class="quick-action-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                            <span>Kelola Pesanan</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div style="margin-top:28px;display:grid;grid-template-columns:2fr 1fr;gap:20px;">
                <!-- Recent Orders -->
                <div class="card-section">
                    <div class="card-header">
                        <h3>📋 Pesanan Terbaru</h3>
                        <a href="pesanan_admin.php" class="link-secondary">Lihat Semua →</a>
                    </div>
                    <?php if ($recent_orders->num_rows > 0): ?>
                    <div class="activity-list">
                        <?php while ($row = $recent_orders->fetch_assoc()):
                            $total = $row['jumlah'] * $row['harga'];
                        ?>
                        <div class="activity-item">
                            <div class="activity-icon" style="background:<?= $status_colors[$row['status']] ?>;">
                                <?php if ($row['status'] === 'pending'): ?>
                                    ⏱
                                <?php elseif ($row['status'] === 'selesai'): ?>
                                    ✓
                                <?php elseif ($row['status'] === 'dibatalkan'): ?>
                                    ✕
                                <?php else: ?>
                                    ⚙
                                <?php endif; ?>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title"><?= htmlspecialchars($row['username']) ?> memesan <?= htmlspecialchars(substr($row['nama_gaun'], 0, 40)) ?></div>
                                <div class="activity-meta">
                                    <span><?= date('d M Y H:i', strtotime($row['tgl_pemesanan'])) ?></span>
                                    <span>•</span>
                                    <span><?= $row['jumlah'] ?>x • Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                            </div>
                            <span class="status-badge" style="background:<?= $status_colors[$row['status']] ?>15;color:<?= $status_colors[$row['status']] ?>;font-size:11px;padding:4px 8px;border-radius:4px;font-weight:600;">
                                <?= $status_labels[$row['status']] ?>
                            </span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-state" style="padding:40px 20px;">
                        <div class="icon">📋</div>
                        <p>Belum ada pesanan</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Products -->
                <div class="card-section">
                    <div class="card-header">
                        <h3>👗 Produk Terbaru</h3>
                        <a href="produk_admin.php" class="link-secondary">Lihat Semua →</a>
                    </div>
                    <?php if ($recent_products->num_rows > 0): ?>
                    <div class="mini-product-list">
                        <?php while ($row = $recent_products->fetch_assoc()):
                            $hasImg = $row['gambar'] && file_exists('uploads/' . $row['gambar']);
                        ?>
                        <div class="mini-product-item">
                            <div class="mini-product-image">
                                <?php if ($hasImg): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="">
                                <?php else: ?>
                                    <div style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;background:var(--bg-secondary);color:var(--text-muted);font-size:20px;">👗</div>
                                <?php endif; ?>
                            </div>
                            <div class="mini-product-info">
                                <div class="mini-product-name"><?= htmlspecialchars(substr($row['nama_gaun'], 0, 25)) ?></div>
                                <div class="mini-product-price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></div>
                                <div class="mini-product-stock" style="color:<?php
                                    if ($row['stok'] > 2) echo '#22c55e';
                                    elseif ($row['stok'] > 0) echo '#eab308';
                                    else echo '#ef4444';
                                ?>">
                                    <?= $row['stok'] ?> stok
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-state" style="padding:40px 20px;">
                        <div class="icon">👗</div>
                        <p>Belum ada produk</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <style>
                .dashboard-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                    gap: 20px;
                    margin-bottom: 28px;
                }

                .stat-card-large {
                    background: var(--bg-card);
                    border: 1px solid var(--border);
                    border-radius: var(--radius-lg);
                    padding: 24px;
                    transition: var(--transition);
                }

                .stat-card-large:hover {
                    border-color: var(--accent);
                    box-shadow: 0 12px 40px rgba(212,175,55,0.12);
                    transform: translateY(-4px);
                }

                .stat-card-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    margin-bottom: 16px;
                }

                .stat-card-header h3 {
                    font-size: 14px;
                    font-weight: 600;
                    color: var(--text-primary);
                }

                .stat-subtitle {
                    font-size: 12px;
                    color: var(--text-muted);
                    margin-top: 2px;
                }

                .stat-card-value {
                    font-size: 32px;
                    font-weight: 700;
                    color: var(--accent);
                    margin-bottom: 16px;
                    line-height: 1.2;
                }

                .stat-card-breakdown {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                    padding: 14px;
                    background: var(--bg-secondary);
                    border-radius: var(--radius-md);
                    margin-bottom: 12px;
                }

                .breakdown-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    font-size: 13px;
                }

                .breakdown-item.full-width {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }

                .breakdown-item .label {
                    color: var(--text-muted);
                }

                .breakdown-item .value {
                    font-weight: 600;
                }

                .progress-bar {
                    width: 100%;
                    height: 6px;
                    background: var(--border);
                    border-radius: 3px;
                    overflow: hidden;
                }

                .progress-fill {
                    height: 100%;
                    background: var(--accent);
                    transition: width 0.5s ease;
                }

                .stat-card-link {
                    font-size: 13px;
                    color: var(--accent);
                    font-weight: 600;
                    transition: color 0.2s ease;
                    display: inline-block;
                }

                .stat-card-link:hover {
                    color: var(--accent-hover);
                    text-decoration: underline;
                }

                .quick-actions {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                }

                .quick-action-btn {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    padding: 12px;
                    background: var(--bg-secondary);
                    border-radius: var(--radius-md);
                    color: var(--text-primary);
                    transition: var(--transition);
                    text-decoration: none;
                    font-weight: 500;
                    font-size: 14px;
                }

                .quick-action-btn:hover {
                    background: var(--accent);
                    color: #000;
                }

                .card-section {
                    background: var(--bg-card);
                    border: 1px solid var(--border);
                    border-radius: var(--radius-lg);
                    padding: 24px;
                }

                .card-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 20px;
                    padding-bottom: 14px;
                    border-bottom: 1px solid var(--border);
                }

                .card-header h3 {
                    font-size: 16px;
                    font-weight: 600;
                    color: var(--text-primary);
                }

                .link-secondary {
                    font-size: 13px;
                    color: var(--accent);
                    font-weight: 600;
                    text-decoration: none;
                    transition: color 0.2s ease;
                }

                .link-secondary:hover {
                    color: var(--accent-hover);
                }

                .activity-list {
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                }

                .activity-item {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    padding: 12px;
                    background: var(--bg-secondary);
                    border-radius: var(--radius-md);
                    transition: var(--transition);
                }

                .activity-item:hover {
                    background: var(--bg-card-hover);
                    transform: translateX(4px);
                }

                .activity-icon {
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 16px;
                    color: white;
                    flex-shrink: 0;
                }

                .activity-content {
                    flex: 1;
                    min-width: 0;
                }

                .activity-title {
                    font-size: 13px;
                    font-weight: 600;
                    color: var(--text-primary);
                    line-height: 1.3;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .activity-meta {
                    font-size: 11px;
                    color: var(--text-muted);
                    margin-top: 4px;
                    display: flex;
                    gap: 6px;
                }

                .mini-product-list {
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                }

                .mini-product-item {
                    display: flex;
                    gap: 12px;
                    padding: 10px;
                    background: var(--bg-secondary);
                    border-radius: var(--radius-md);
                    transition: var(--transition);
                }

                .mini-product-item:hover {
                    background: var(--bg-card-hover);
                }

                .mini-product-image {
                    width: 60px;
                    height: 60px;
                    border-radius: var(--radius-sm);
                    overflow: hidden;
                    flex-shrink: 0;
                    background: var(--bg-primary);
                }

                .mini-product-image img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }

                .mini-product-info {
                    flex: 1;
                    min-width: 0;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                }

                .mini-product-name {
                    font-size: 13px;
                    font-weight: 600;
                    color: var(--text-primary);
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .mini-product-price {
                    font-size: 12px;
                    color: var(--accent);
                    font-weight: 600;
                    margin-top: 2px;
                }

                .mini-product-stock {
                    font-size: 11px;
                    margin-top: 2px;
                    font-weight: 500;
                }

                @media (max-width: 768px) {
                    .dashboard-grid {
                        grid-template-columns: 1fr;
                    }

                    .stat-card-large:nth-child(4) {
                        display: none;
                    }

                    [style*="grid-template-columns: 2fr 1fr"] {
                        grid-template-columns: 1fr !important;
                    }
                }
            </style>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>