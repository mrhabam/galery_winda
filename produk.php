<?php require 'db.php'; ?>

<?php
// Ambil kategori yang aktif dari URL
 $active_category = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';

// Validasi kategori — cek apakah benar-benar ada di database
if ($active_category !== 'semua') {
    $cek = $koneksi->prepare("SELECT DISTINCT kategori FROM produk WHERE kategori = ?");
    $cek->bind_param("s", $active_category);
    $cek->execute();
    $hasil = $cek->get_result();
    if ($hasil->num_rows === 0) {
        $active_category = 'semua';
    }
    $cek->close();
}

// Query produk berdasarkan kategori
if ($active_category === 'semua') {
    $query = "SELECT * FROM produk ORDER BY id_produk DESC";
    $stmt = $koneksi->prepare($query);
} else {
    $query = "SELECT * FROM produk WHERE kategori = ? ORDER BY id_produk DESC";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $active_category);
}
 $stmt->execute();
 $result = $stmt->get_result();
 $total_produk = $result->num_rows;

// Ambil daftar kategori unik untuk ditampilkan di tab
 $kat_result = $koneksi->query("SELECT DISTINCT kategori FROM produk WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori");
 $daftar_kategori = [];
while ($k = $kat_result->fetch_assoc()) {
    $daftar_kategori[] = $k['kategori'];
}
 $kat_result->free_result();

// Ikon untuk setiap kategori
 $ikon_kategori = [
    'Gaun Pengantin' => '👰',
    'Gaun Pesta' => '🎉',
    'Pakaian Formal' => '🎩',
    'Baju Wisuda' => '🎓',
    'Dekorasi' => '🎀',
    'Kebaya' => '🌺',
    'Aksesoris' => '💍',
    'Jas' => '🤵',
    'Rok' => '💃',
    'Setelan' => '👗',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk — Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ========== PAGE HEADER ========== */
        .page-header {
            padding: 140px 24px 48px;
            text-align: center;
            position: relative;
        }
        .page-header h1 {
            font-size: 40px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.03em;
            margin-bottom: 12px;
            line-height: 1.15;
        }
        @media (max-width: 768px) {
            .page-header { padding: 120px 20px 36px; }
            .page-header h1 { font-size: 28px; }
        }
        .page-header p {
            font-size: 16px;
            color: rgba(255,255,255,0.5);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .page-header .breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: rgba(255,255,255,0.35);
        }
        .page-header .breadcrumb a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.2s;
        }
        .page-header .breadcrumb a:hover {
            color: #fff;
        }
        .page-header .breadcrumb span.sep {
            opacity: 0.3;
        }

        /* ========== FILTER BAR ========== */
        .filter-bar {
            position: sticky;
            top: 64px;
            z-index: 50;
            background: rgba(15,15,15,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 16px 0;
            transition: box-shadow 0.3s;
        }
        .filter-bar.scrolled {
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .filter-bar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            flex: 1;
        }
        .filter-tab {
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.08);
            background: transparent;
            color: rgba(255,255,255,0.45);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            text-decoration: none;
            display: inline-block;
        }
        .filter-tab:hover {
            border-color: rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.75);
            background: rgba(255,255,255,0.03);
        }
        .filter-tab.active {
            background: #fff;
            color: #171717;
            border-color: #fff;
            font-weight: 600;
        }
        .product-count {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            white-space: nowrap;
            font-weight: 500;
            flex-shrink: 0;
        }
        .product-count strong {
            color: rgba(255,255,255,0.7);
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .filter-bar { top: 56px; }
            .filter-bar-inner { justify-content: center; }
        }

        /* ========== PRODUCT GRID ========== */
        .product-section {
            padding: 40px 0 80px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        @media (max-width: 1024px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .product-grid { grid-template-columns: 1fr; gap: 16px; }
        }

        /* ========== PRODUCT CARD ========== */
        .product-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25,1,0.5,1);
            animation: cardIn 0.5s ease both;
        }
        .product-card:hover {
            border-color: rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.04);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0,0,0,0.4);
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .product-card .img-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 3/4;
            overflow: hidden;
            background: rgba(0,0,0,0.3);
        }
        .product-card .img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25,1,0.5,1);
        }
        .product-card:hover .img-wrap img {
            transform: scale(1.05);
        }
        .img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(255,255,255,0.02), rgba(255,255,255,0.05));
            color: rgba(255,255,255,0.12);
        }

        /* Badges */
        .badge-stok {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            backdrop-filter: blur(8px);
        }
        .badge-kategori {
            position: absolute;
            bottom: 12px;
            right: 12px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.08);
        }

        /* Card Body */
        .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }
        .card-top h3 {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            line-height: 1.4;
            flex: 1;
            margin: 0;
        }
        .card-top .id-tag {
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.03);
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .card-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }
        .card-price {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .card-price .label {
            font-size: 11px;
            color: rgba(255,255,255,0.3);
        }
        .card-price .price {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.02em;
        }
        .card-stok {
            font-size: 12px;
            font-weight: 500;
        }
        .card-stok.ok { color: #22c55e; }
        .card-stok.limited { color: #eab308; }
        .card-stok.empty { color: #ef4444; }

        /* Card Actions */
        .card-actions {
            display: flex;
            gap: 8px;
            padding-top: 4px;
        }
        .card-actions a,
        .card-actions button {
            font-size: 13px;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }
        .btn-detail {
            flex: 1;
            background: #fff;
            color: #171717;
        }
        .btn-detail:hover {
            background: #e5e5e5;
            transform: translateY(-1px);
        }
        .btn-wa {
            background: #25D366;
            color: #fff;
            flex-shrink: 0;
            padding: 10px 14px !important;
        }
        .btn-wa:hover {
            background: #1fb855;
            transform: translateY(-1px);
        }
        .btn-wa svg { width: 16px; height: 16px; }
        .btn-disabled {
            flex-shrink: 0;
            background: rgba(255,255,255,0.04);
            color: rgba(255,255,255,0.25);
            cursor: not-allowed;
            border: 1px solid rgba(255,255,255,0.05) !important;
            padding: 10px 14px !important;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 24px;
        }
        .empty-state .icon {
            font-size: 52px;
            margin-bottom: 16px;
            opacity: 0.4;
        }
        .empty-state h3 {
            font-size: 20px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 14px;
            color: rgba(255,255,255,0.35);
            margin-bottom: 24px;
            max-width: 360px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        .empty-state .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* ========== BACK TO TOP ========== */
        .back-top {
            position: fixed;
            bottom: 28px;
            right: 28px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 90;
        }
        .back-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .back-top:hover {
            background: rgba(255,255,255,0.18);
            transform: translateY(-2px);
        }
        .back-top svg { width: 20px; height: 20px; }
    </style>
</head>
<body>

    <!-- Background Glow -->
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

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
                <a href="login.php" class="btn btn-secondary btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Admin
                </a>
                <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-overlay" id="mobileOverlay"></div>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <span style="font-weight:600;">Menu</span>
            <button class="mobile-menu-close" id="mobileCloseBtn">✕</button>
        </div>
        <ul class="mobile-menu-nav">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="produk.php" class="active">Produk</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="kontak.php">Kontak</a></li>
            <li><a href="login.php">Login Admin</a></li>
        </ul>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <div class="breadcrumb">
            <a href="index.php">Beranda</a>
            <span class="sep">/</span>
            <span style="color:rgba(255,255,255,0.7);">Produk</span>
            <?php if ($active_category !== 'semua'): ?>
                <span class="sep">/</span>
                <span style="color:#fff;"><?= htmlspecialchars($active_category) ?></span>
            <?php endif; ?>
        </div>
        <h1>
            <?php if ($active_category === 'semua'): ?>
                Semua Koleksi Gaun
            <?php else: ?>
                <?= isset($ikon_kategori[$active_category]) ? $ikon_kategori[$active_category] . ' ' : '' ?><?= htmlspecialchars($active_category) ?>
            <?php endif; ?>
        </h1>
        <p>
            <?php if ($active_category === 'semua'): ?>
                Jelajahi seluruh koleksi gaun dan dekorasi dari Galery Gaun by Winda untuk acara spesial Anda.
            <?php else: ?>
                Temukan pilihan terbaik kategori <?= strtolower($active_category) ?> yang siap mempercantik hari istimewa Anda.
            <?php endif; ?>
        </p>
    </div>

    <!-- Filter Bar (Sticky) -->
    <div class="filter-bar" id="filterBar">
        <div class="filter-bar-inner">
            <div class="filter-tabs" id="filterTabs">
                <!-- Tab "Semua" -->
                <a href="produk.php" class="filter-tab <?= $active_category === 'semua' ? 'active' : '' ?>">
                    Semua Kategori
                </a>
                <!-- Tab per kategori dari database -->
                <?php foreach ($daftar_kategori as $kat): ?>
                    <a href="produk.php?kategori=<?= urlencode($kat) ?>" class="filter-tab <?= $active_category === $kat ? 'active' : '' ?>">
                        <?= isset($ikon_kategori[$kat]) ? $ikon_kategori[$kat] . ' ' : '' ?><?= htmlspecialchars($kat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="product-count">
                <strong><?= $total_produk ?></strong> produk
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <section class="product-section">
        <div class="container">
            <div class="product-grid" id="productGrid">

                <?php if ($total_produk > 0): ?>
                    <?php $delay = 0; ?>
                    <?php while ($row = $result->fetch_assoc()):
                        $hasImage = !empty($row['gambar']) && file_exists('uploads/' . $row['gambar']);
                        $stok = intval($row['stok']);

                        if ($stok > 2) {
                            $stok_class = 'ok';
                            $stok_text = '📦 ' . $stok . ' unit tersedia';
                            $badge_bg = '#22c55e';
                            $badge_text = '✓ Tersedia';
                        } elseif ($stok > 0) {
                            $stok_class = 'limited';
                            $stok_text = '⚠️ Hanya ' . $stok . ' unit tersisa';
                            $badge_bg = '#eab308';
                            $badge_text = '⚠ Terbatas';
                        } else {
                            $stok_class = 'empty';
                            $stok_text = '❌ Stok habis';
                            $badge_bg = '#ef4444';
                            $badge_text = '✕ Habis';
                        }

                        $wa_msg = urlencode("Halo Bu Winda, saya tertarik dengan sewa:\n\nNama: " . $row['nama_gaun'] . "\nKategori: " . $row['kategori'] . "\nHarga: Rp " . number_format($row['harga'], 0, ',', '.') . "\n\nApakah masih tersedia?");
                        $wa_link = "https://wa.me/6282339754334?text=" . $wa_msg;

                        $desc = !empty($row['deskripsi']) ? $row['deskripsi'] : 'Tidak ada deskripsi tersedia untuk produk ini.';
                    ?>
                    <div class="product-card" style="animation-delay: <?= $delay ?>s;">
                        <div class="img-wrap">
                            <?php if ($hasImage): ?>
                                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_gaun']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="img-placeholder">
                                    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                </div>
                            <?php endif; ?>
                            <span class="badge-stok" style="background:<?= $badge_bg ?>;"><?= $badge_text ?></span>
                            <span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="card-top">
                                <h3><?= htmlspecialchars($row['nama_gaun']) ?></h3>
                                <span class="id-tag">#<?= str_pad($row['id_produk'], 3, '0', STR_PAD_LEFT) ?></span>
                            </div>
                            <p class="card-desc"><?= htmlspecialchars(mb_substr($desc, 0, 90)) ?><?= mb_strlen($desc) > 90 ? '...' : '' ?></p>
                            <div class="card-price">
                                <span class="label">Sewa mulai dari</span>
                                <span class="price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                            </div>
                            <div class="card-stok <?= $stok_class ?>"><?= $stok_text ?></div>
                            <div class="card-actions">
                                <a href="detail.php?id=<?= $row['id_produk'] ?>" class="btn-detail">
                                    Lihat Detail
                                </a>
                                <?php if ($stok > 0): ?>
                                <a href="<?= $wa_link ?>" target="_blank" rel="noopener" class="btn-wa" title="Tanya via WhatsApp">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                </a>
                                <?php else: ?>
                                <button class="btn-disabled" disabled>Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $delay += 0.08; ?>
                    <?php endwhile; ?>

                <?php else: ?>
                    <!-- EMPTY STATE -->
                    <div class="empty-state">
                        <div class="icon">🔍</div>
                        <h3>Belum Ada Produk</h3>
                        <p>
                            <?php if ($active_category !== 'semua'): ?>
                                Kategori <strong style="color:rgba(255,255,255,0.6);"><?= htmlspecialchars($active_category) ?></strong> belum memiliki produk. Coba pilih kategori lain atau lihat semua koleksi.
                            <?php else: ?>
                                Belum ada produk yang ditambahkan ke dalam sistem. Silakan hubungi admin untuk informasi lebih lanjut.
                            <?php endif; ?>
                        </p>
                        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                            <?php if ($active_category !== 'semua'): ?>
                                <a href="produk.php" class="btn btn-primary btn-sm">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                    Tampilkan Semua
                                </a>
                            <?php endif; ?>
                            <a href="https://wa.me/6282339754334?text=Halo%20Bu%20Winda%2C%20saya%20ingin%20bertanya%20tentang%20koleksi%20gaun" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Back to Top -->
    <button class="back-top" id="backTop" aria-label="Kembali ke atas">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
    </button>

    <script>
    (function() {
        'use strict';

        // ===== MOBILE MENU =====
        var hamburger = document.getElementById('hamburgerBtn');
        var mobileMenu = document.getElementById('mobileMenu');
        var mobileOverlay = document.getElementById('mobileOverlay');
        var mobileClose = document.getElementById('mobileCloseBtn');

        function openMobile() {
            mobileMenu.classList.add('open');
            mobileOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeMobile() {
            mobileMenu.classList.remove('open');
            mobileOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        hamburger.addEventListener('click', openMobile);
        mobileClose.addEventListener('click', closeMobile);
        mobileOverlay.addEventListener('click', closeMobile);
        mobileMenu.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', closeMobile);
        });

        // ===== STICKY FILTER BAR SHADOW =====
        var filterBar = document.getElementById('filterBar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 200) {
                filterBar.classList.add('scrolled');
            } else {
                filterBar.classList.remove('scrolled');
            }
        });

        // ===== BACK TO TOP =====
        var backTop = document.getElementById('backTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                backTop.classList.add('show');
            } else {
                backTop.classList.remove('show');
            }
        });
        backTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // ===== CARD REVEAL ON SCROLL =====
        var cards = document.querySelectorAll('.product-card');
        var cardObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    cardObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05, rootMargin: '0px 0px -30px 0px' });

        cards.forEach(function(card) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            cardObserver.observe(card);
        });

    })();
    </script>
</body>
</html>