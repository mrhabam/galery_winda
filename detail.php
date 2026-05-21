<?php
require 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produk.php');
    exit;
}

 $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
 $stmt->bind_param("i", $_GET['id']);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: produk.php');
    exit;
}

 $produk = $result->fetch_assoc();
 $imgSrc = $produk['gambar'] ? 'uploads/' . $produk['gambar'] : '';
 $hasImage = $produk['gambar'] && file_exists('uploads/' . $produk['gambar']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama_gaun']) ?> — Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-glow bg-glow-1"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="navbar-brand">
                <div class="brand-icon">GW</div>
                Galery Gaun <span>by Winda</span>
            </a>
            <ul class="navbar-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="produk.php" class="active">Produk</a></li>
                <li><a href="tentang.php">Tentang Kami</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
            <div class="navbar-actions">
                <a href="login.php" class="btn btn-secondary btn-sm">Admin</a>
                <button class="hamburger" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>

    <div class="mobile-overlay"></div>
    <div class="mobile-menu">
        <div class="mobile-menu-header">
            <span style="font-weight:600;">Menu</span>
            <button class="mobile-menu-close">✕</button>
        </div>
        <ul class="mobile-menu-nav">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="produk.php" class="active">Produk</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="kontak.php">Kontak</a></li>
        </ul>
    </div>

    <!-- Detail -->
    <section class="detail-section">
        <div class="container">
            <a href="produk.php" style="display:inline-flex; align-items:center; gap:8px; font-size:14px; color:var(--text-secondary); margin-bottom:32px; transition:var(--transition);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Katalog
            </a>

            <div class="detail-grid">
                <div class="detail-image">
                    <?php if ($hasImage): ?>
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($produk['nama_gaun']) ?>">
                    <?php else: ?>
                        <div class="img-placeholder">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Belum ada gambar</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="detail-info">
                    <span class="category-label"><?= htmlspecialchars($produk['kategori']) ?></span>
                    <h1><?= htmlspecialchars($produk['nama_gaun']) ?></h1>
                    <div class="price-big">
                        Rp <?= number_format($produk['harga'], 0, ',', '.') ?>
                        <small>/ hari sewa</small>
                    </div>
                    <div class="stock-badge">
                        <?php if ($produk['stok'] > 2): ?>
                            <span style="color:#22c55e;">● Tersedia</span> — Stok: <?= $produk['stok'] ?> unit
                        <?php elseif ($produk['stok'] > 0): ?>
                            <span style="color:#eab308;">● Terbatas</span> — Sisa: <?= $produk['stok'] ?> unit
                        <?php else: ?>
                            <span style="color:#ef4444;">● Habis</span> — Stok kosong
                        <?php endif; ?>
                    </div>
                    <p class="description"><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
                    <div class="detail-actions">
                        <a href="https://wa.me/6282339754334?text=Halo Bu Winda, saya tertarik dengan <?= urlencode($produk['nama_gaun']) ?> (Rp <?= number_format($produk['harga'], 0, ',', '.') ?>)" target="_blank" class="btn btn-primary btn-lg">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Pesan via WhatsApp
                        </a>
                        <a href="kontak.php" class="btn btn-secondary btn-lg">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>