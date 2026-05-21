<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Hapus produk
if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Hapus gambar jika ada
    $img = $koneksi->query("SELECT gambar FROM produk WHERE id_produk = $id")->fetch_assoc();
    if ($img['gambar'] && file_exists('uploads/' . $img['gambar'])) {
        unlink('uploads/' . $img['gambar']);
    }
    $koneksi->query("DELETE FROM produk WHERE id_produk = $id");
    header('Location: produk_admin.php?msg=deleted');
    exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'added': $msg = 'Produk berhasil ditambahkan.'; break;
        case 'updated': $msg = 'Produk berhasil diperbarui.'; break;
        case 'deleted': $msg = 'Produk berhasil dihapus.'; break;
    }
}

// Filter & Search
$search_query = $_GET['search'] ?? '';
$filter_kat = $_GET['kategori'] ?? '';

$query = "SELECT * FROM produk WHERE 1=1";
if ($search_query) {
    $search_query = $koneksi->real_escape_string($search_query);
    $query .= " AND nama_gaun LIKE '%$search_query%'";
}
if ($filter_kat) {
    $filter_kat = $koneksi->real_escape_string($filter_kat);
    $query .= " AND kategori = '$filter_kat'";
}
$query .= " ORDER BY id_produk DESC";

$produk = $koneksi->query($query);

// Statistik
$stats = $koneksi->query("
    SELECT 
        COUNT(*) as total,
        COUNT(CASE WHEN stok > 0 THEN 1 END) as tersedia,
        COUNT(CASE WHEN stok = 0 THEN 1 END) as habis,
        SUM(stok) as total_stok,
        GROUP_CONCAT(DISTINCT kategori) as kategori_list
    FROM produk
")->fetch_assoc();

$kategori_list = ['Gaun Pengantin', 'Gaun Pesta', 'Pakaian Formal', 'Baju Wisuda', 'Dekorasi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="admin-layout">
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
                <li><a href="produk_admin.php" class="active">
                    <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
                    Kelola Produk
                </a></li>
                <li><a href="pesanan_admin.php">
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

        <main class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div>
                    <h1>Kelola Produk</h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Kelola dan tampilkan koleksi produk Anda</p>
                </div>
                <a href="tambah_produk.php" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Produk
                </a>
            </div>

            <?php if ($msg): ?>
                <div class="toast success show" style="position:relative; transform:none; margin-bottom:20px;">✓ <?= $msg ?></div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid" style="margin-bottom:28px;">
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Total Produk</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    </div>
                    <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Tersedia</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="stat-value" style="color:#22c55e;"><?= $stats['tersedia'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Habis</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    </div>
                    <div class="stat-value" style="color:#ef4444;"><?= $stats['habis'] ?? 0 ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <h3>Total Stok</h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </div>
                    <div class="stat-value" style="color:#3b82f6;"><?= $stats['total_stok'] ?? 0 ?></div>
                </div>
            </div>

            <!-- Filter & Search -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);padding:20px;margin-bottom:24px;">
                <form method="get" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                    <div style="flex:1;min-width:250px;">
                        <input type="text" name="search" placeholder="Cari nama produk..." value="<?= htmlspecialchars($search_query) ?>" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:14px;color:var(--text-primary);background:var(--bg-primary);">
                    </div>
                    <div style="min-width:180px;">
                        <select name="kategori" style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:14px;color:var(--text-primary);background:var(--bg-primary);cursor:pointer;">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategori_list as $k): ?>
                            <option value="<?= $k ?>" <?= $filter_kat === $k ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:10px 24px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Cari
                    </button>
                    <?php if ($search_query || $filter_kat): ?>
                    <a href="produk_admin.php" class="btn btn-secondary" style="padding:10px 24px;">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Product Grid -->
            <?php if ($produk->num_rows > 0): ?>
            <div class="product-grid-admin">
                <?php while ($row = $produk->fetch_assoc()):
                    $hasImg = $row['gambar'] && file_exists('uploads/' . $row['gambar']);
                    $stok_status = $row['stok'] > 2 ? 'tersedia' : ($row['stok'] > 0 ? 'limited' : 'habis');
                ?>
                <div class="product-card-admin">
                    <div class="product-image-wrapper">
                        <?php if ($hasImg): ?>
                            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_gaun']) ?>" class="product-image">
                        <?php else: ?>
                            <div class="product-image-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                <p>No Image</p>
                            </div>
                        <?php endif; ?>
                        <div class="product-badge" style="background:<?php
                            if ($stok_status === 'tersedia') echo '#22c55e';
                            elseif ($stok_status === 'limited') echo '#eab308';
                            else echo '#ef4444';
                        ?>;">
                            <?php
                                if ($stok_status === 'tersedia') echo '✓ Tersedia';
                                elseif ($stok_status === 'limited') echo '⚠ Terbatas';
                                else echo '✕ Habis';
                            ?>
                        </div>
                    </div>

                    <div class="product-info">
                        <div class="product-header">
                            <h3 class="product-name"><?= htmlspecialchars($row['nama_gaun']) ?></h3>
                            <span class="product-id">#<?= $row['id_produk'] ?></span>
                        </div>

                        <p class="product-category"><?= htmlspecialchars($row['kategori']) ?></p>

                        <div class="product-details">
                            <div class="detail-item">
                                <span class="detail-label">Harga</span>
                                <span class="detail-value">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Stok</span>
                                <span class="detail-value" style="font-weight:600;color:<?php
                                    if ($row['stok'] > 2) echo '#22c55e';
                                    elseif ($row['stok'] > 0) echo '#eab308';
                                    else echo '#ef4444';
                                ?>"><?= $row['stok'] ?> unit</span>
                            </div>
                        </div>

                        <?php if ($row['deskripsi']): ?>
                        <p class="product-desc"><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) ?>...</p>
                        <?php endif; ?>

                        <div class="product-actions">
                            <a href="edit_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-secondary btn-sm">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                            <button onclick="showConfirm('Yakin ingin menghapus produk &quot;<?= addslashes($row['nama_gaun']) ?>&quot;?', function(){ window.location.href='produk_admin.php?hapus=<?= $row['id_produk'] ?>'; })" class="btn btn-danger btn-sm">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="icon">👗</div>
                <p>Belum ada produk yang ditemukan.</p>
                <?php if ($search_query || $filter_kat): ?>
                <p style="font-size:13px;color:var(--text-muted);margin-top:8px;">Coba ubah pencarian atau filter Anda</p>
                <?php else: ?>
                <a href="tambah_produk.php" class="btn btn-primary" style="margin-top:16px;">+ Tambah Produk Pertama</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <style>
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                    gap: 16px;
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
                    font-size: 12px;
                    font-weight: 500;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.02em;
                }

                .stat-header svg {
                    opacity: 0.6;
                }

                .stat-value {
                    font-size: 28px;
                    font-weight: 700;
                    color: var(--accent);
                }

                /* Product Grid */
                .product-grid-admin {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                    gap: 20px;
                }

                .product-card-admin {
                    background: var(--bg-card);
                    border: 1px solid var(--border);
                    border-radius: var(--radius-lg);
                    overflow: hidden;
                    transition: var(--transition);
                    display: flex;
                    flex-direction: column;
                }

                .product-card-admin:hover {
                    border-color: var(--accent);
                    box-shadow: 0 12px 40px rgba(212,175,55,0.12);
                    transform: translateY(-4px);
                }

                .product-image-wrapper {
                    position: relative;
                    width: 100%;
                    padding-top: 100%;
                    background: var(--bg-primary);
                    overflow: hidden;
                }

                .product-image,
                .product-image-placeholder {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }

                .product-image-placeholder {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: var(--text-muted);
                    font-size: 12px;
                    gap: 8px;
                }

                .product-badge {
                    position: absolute;
                    top: 12px;
                    right: 12px;
                    background: rgba(0,0,0,0.7);
                    color: white;
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                    backdrop-filter: blur(8px);
                }

                .product-info {
                    padding: 20px;
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                }

                .product-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    gap: 10px;
                    margin-bottom: 8px;
                }

                .product-name {
                    font-size: 16px;
                    font-weight: 600;
                    color: var(--text-primary);
                    line-height: 1.3;
                }

                .product-id {
                    font-size: 12px;
                    color: var(--text-muted);
                    white-space: nowrap;
                    padding: 4px 8px;
                    background: var(--bg-secondary);
                    border-radius: 4px;
                }

                .product-category {
                    font-size: 12px;
                    color: var(--accent);
                    font-weight: 500;
                    text-transform: uppercase;
                    letter-spacing: 0.02em;
                    margin-bottom: 12px;
                }

                .product-details {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 12px;
                    padding: 12px;
                    background: var(--bg-secondary);
                    border-radius: var(--radius-sm);
                    margin-bottom: 12px;
                }

                .detail-item {
                    display: flex;
                    flex-direction: column;
                    gap: 4px;
                }

                .detail-label {
                    font-size: 11px;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.02em;
                    font-weight: 500;
                }

                .detail-value {
                    font-size: 14px;
                    font-weight: 600;
                    color: var(--text-primary);
                }

                .product-desc {
                    font-size: 13px;
                    color: var(--text-secondary);
                    line-height: 1.4;
                    margin-bottom: 12px;
                    flex: 1;
                }

                .product-actions {
                    display: flex;
                    gap: 8px;
                }

                .btn-sm {
                    padding: 8px 12px;
                    font-size: 13px;
                    flex: 1;
                    justify-content: center;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                }

                .empty-state {
                    text-align: center;
                    padding: 60px 20px;
                    background: var(--bg-card);
                    border: 2px dashed var(--border);
                    border-radius: var(--radius-lg);
                }

                .empty-state .icon {
                    font-size: 56px;
                    margin-bottom: 16px;
                }

                .empty-state p {
                    font-size: 16px;
                    color: var(--text-primary);
                    font-weight: 500;
                    margin-bottom: 8px;
                }

                @media (max-width: 768px) {
                    .product-grid-admin {
                        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                        gap: 16px;
                    }

                    .product-details {
                        grid-template-columns: 1fr;
                    }

                    .product-actions {
                        flex-direction: column;
                    }

                    .btn-sm {
                        width: 100%;
                    }
                }
            </style>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>