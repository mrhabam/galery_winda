<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galery Gaun by Winda — Sewa Gaun Pengantin & Pesta</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ========== FILTER TABS ========== */
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }
        .filter-tab {
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            background: transparent;
            color: rgba(255,255,255,0.5);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s ease;
            white-space: nowrap;
        }
        .filter-tab:hover {
            border-color: rgba(255,255,255,0.25);
            color: rgba(255,255,255,0.8);
            background: rgba(255,255,255,0.03);
        }
        .filter-tab.active {
            background: #fff;
            color: #171717;
            border-color: #fff;
            font-weight: 600;
        }

        /* ========== PRODUCT GRID ========== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        @media (max-width: 1024px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .product-grid { grid-template-columns: 1fr; }
        }

        /* ========== PRODUCT CARD ========== */
        .product-card-enhanced {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25,1,0.5,1);
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .product-card-enhanced.hidden-card {
            display: none;
        }
        .product-card-enhanced:hover {
            border-color: rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.04);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0,0,0,0.4);
        }

        /* Image Container */
        .product-image-container {
            position: relative;
            width: 100%;
            aspect-ratio: 3/4;
            overflow: hidden;
            background: rgba(0,0,0,0.3);
        }
        .product-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25,1,0.5,1);
        }
        .product-card-enhanced:hover .product-image-container img {
            transform: scale(1.05);
        }
        .img-placeholder-enhanced {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(255,255,255,0.02), rgba(255,255,255,0.06));
            color: rgba(255,255,255,0.15);
        }

        /* Badges */
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.02em;
            backdrop-filter: blur(8px);
        }
        .category-badge {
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

        /* Details */
        .product-details-enhanced {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .product-header-enhanced {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }
        .product-title {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            line-height: 1.4;
            flex: 1;
        }
        .product-id {
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.04);
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .product-desc-short {
            font-size: 13px;
            color: rgba(255,255,255,0.45);
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Price */
        .product-price-section {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            padding-top: 4px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .price-label {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            font-weight: 400;
        }
        .price-value {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.02em;
        }

        /* Stok */
        .product-stok-info {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .stok-available {
            font-size: 12px;
            color: #22c55e;
            font-weight: 500;
        }
        .stok-limited {
            font-size: 12px;
            color: #eab308;
            font-weight: 500;
        }
        .stok-empty {
            font-size: 12px;
            color: #ef4444;
            font-weight: 500;
        }

        /* Actions */
        .product-actions-enhanced {
            display: flex;
            gap: 8px;
            padding-top: 4px;
        }
        .product-actions-enhanced .btn {
            font-size: 13px;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        .product-actions-enhanced .btn-wa {
            background: #25D366;
            color: #fff;
            flex-shrink: 0;
        }
        .product-actions-enhanced .btn-wa:hover {
            background: #1fb855;
            transform: translateY(-1px);
        }
        .product-actions-enhanced .btn-wa svg {
            width: 15px;
            height: 15px;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: rgba(255,255,255,0.4);
        }
        .empty-state .icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .empty-state p {
            font-size: 15px;
        }

        /* ========== NO RESULTS STATE ========== */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.4);
            display: none;
        }
        .no-results.show {
            display: block;
        }
        .no-results .icon {
            font-size: 42px;
            margin-bottom: 12px;
            opacity: 0.5;
        }
        .no-results p {
            font-size: 15px;
            margin-bottom: 16px;
        }
        .no-results .btn {
            display: inline-flex;
        }

        /* ========== STAT CARD FIX ========== */
        .stat-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 28px 24px;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            border-color: rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.04);
            transform: translateY(-2px);
        }
        .stat-icon {
            font-size: 28px;
            margin-bottom: 16px;
            display: block;
        }

        /* ========== TOAST ========== */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }
        .toast {
            background: rgba(23,23,23,0.95);
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            color: #fff;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            transform: translateX(120%);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.25,1,0.5,1);
            pointer-events: auto;
            max-width: 340px;
        }
        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }
        .toast-icon {
            font-size: 18px;
            flex-shrink: 0;
        }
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
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="produk.php">Produk</a></li>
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
            <li><a href="index.php" class="active">Beranda</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="kontak.php">Kontak</a></li>
            <li><a href="login.php">Login Admin</a></li>
        </ul>
    </div>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge animate-in">
                <span class="dot"></span>
                Sewa Gaun Premium di Ende
            </div>
            <h1 class="animate-in animate-in-delay-1">
                Tampil Anggun di Hari<br>
                Spesial Anda dengan<br>
                <span class="accent">Gaun Terbaik</span>
            </h1>
            <p class="animate-in animate-in-delay-2">
                Galery Gaun by Winda menyediakan koleksi gaun pengantin, gaun pesta, pakaian formal, baju wisuda, dan dekorasi panggung untuk berbagai acara istimewa Anda.
            </p>
            <div class="hero-buttons animate-in animate-in-delay-3">
                <a href="produk.php" class="btn btn-primary btn-lg">
                    Lihat Koleksi
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="https://wa.me/6282339754334?text=Halo%20Winda%2C%20saya%20ingin%20bertanya%20tentang%20sewa%20gaun" target="_blank" rel="noopener" class="btn btn-secondary btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section" id="produkSection">
        <div class="container">
            <div class="section-header">
                <span class="label">✨ Koleksi Unggulan</span>
                <h2>Produk Terbaru Kami</h2>
                <p>Pilihan gaun terbaik yang siap membuat penampilan Anda semakin memukau di setiap acara.</p>
            </div>
            
            <!-- Category Filter Tabs -->
            <div class="filter-tabs" id="filterTabs" style="margin-bottom: 36px;">
                <button class="filter-tab active" data-category="semua">Semua Kategori</button>
            </div>
            
            <div class="product-grid" id="productGrid">
                <?php
                $featured = $koneksi->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT 6");
                if ($featured && $featured->num_rows > 0):
                    while ($row = $featured->fetch_assoc()):
                        $hasImage = !empty($row['gambar']) && file_exists('uploads/' . $row['gambar']);
                        $stok = intval($row['stok']);
                        if ($stok > 2) {
                            $stok_status = 'tersedia';
                            $stok_class = 'stok-available';
                            $stok_text = '📦 ' . $stok . ' unit tersedia';
                            $badge_bg = '#22c55e';
                            $badge_text = '✓ Tersedia';
                        } elseif ($stok > 0) {
                            $stok_status = 'limited';
                            $stok_class = 'stok-limited';
                            $stok_text = '⚠️ Hanya ' . $stok . ' unit tersisa';
                            $badge_bg = '#eab308';
                            $badge_text = '⚠ Terbatas';
                        } else {
                            $stok_status = 'habis';
                            $stok_class = 'stok-empty';
                            $stok_text = 'Stok habis';
                            $badge_bg = '#ef4444';
                            $badge_text = '✕ Habis';
                        }

                        // WhatsApp link dengan nomor yang benar
                        $wa_message = urlencode("Halo Bu Winda, saya tertarik dengan sewa gaun:\n\nNama: " . $row['nama_gaun'] . "\nHarga: Rp " . number_format($row['harga'], 0, ',', '.') . "\n\nApakah masih tersedia?");
                        $wa_link = "https://wa.me/6282339754334?text=" . $wa_message;

                        $desc = !empty($row['deskripsi']) ? $row['deskripsi'] : 'Tidak ada deskripsi.';
                ?>
                <div class="product-card-enhanced" data-category="<?= htmlspecialchars($row['kategori']) ?>">
                    <div class="product-image-container">
                        <?php if ($hasImage): ?>
                            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_gaun']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="img-placeholder-enhanced">
                                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            </div>
                        <?php endif; ?>
                        <span class="product-badge" style="background:<?= $badge_bg ?>;"><?= $badge_text ?></span>
                        <span class="category-badge"><?= htmlspecialchars($row['kategori']) ?></span>
                    </div>
                    
                    <div class="product-details-enhanced">
                        <div class="product-header-enhanced">
                            <h3 class="product-title"><?= htmlspecialchars($row['nama_gaun']) ?></h3>
                            <span class="product-id">#<?= str_pad($row['id_produk'], 3, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        
                        <p class="product-desc-short"><?= htmlspecialchars(mb_substr($desc, 0, 90)) ?><?= mb_strlen($desc) > 90 ? '...' : '' ?></p>
                        
                        <div class="product-price-section">
                            <span class="price-label">Sewa mulai dari</span>
                            <span class="price-value">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                        </div>
                        
                        <div class="product-stok-info">
                            <span class="<?= $stok_class ?>"><?= $stok_text ?></span>
                        </div>
                        
                        <div class="product-actions-enhanced">
                            <a href="detail.php?id=<?= $row['id_produk'] ?>" class="btn btn-primary btn-sm" style="flex:1;">
                                Lihat Detail
                            </a>
                            <?php if ($stok > 0): ?>
                            <a href="<?= $wa_link ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm" title="Tanya via WhatsApp">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-sm" style="flex-shrink:0; background:rgba(255,255,255,0.05); color:rgba(255,255,255,0.3); cursor:not-allowed; border:1px solid rgba(255,255,255,0.06);" disabled>
                                Habis
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <div class="icon">👗</div>
                    <p>Belum ada produk yang ditambahkan.</p>
                </div>
                <?php endif; ?>

                <!-- No Results for Filter -->
                <div class="no-results" id="noResults">
                    <div class="icon">🔍</div>
                    <p>Tidak ada produk dalam kategori ini.</p>
                    <button class="btn btn-secondary btn-sm" id="resetFilterBtn">Tampilkan Semua</button>
                </div>
            </div>
            
            <div style="text-align:center; margin-top:44px;">
                <a href="produk.php" class="btn btn-secondary btn-lg" style="display:inline-flex; align-items:center; gap:8px;">
                    Lihat Semua Produk
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section" style="background: var(--bg-secondary);">
        <div class="container">
            <div class="section-header">
                <span class="label">Mengapa Kami</span>
                <h2>Keunggulan Galery Gaun by Winda</h2>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap:24px;">
                <a href="produk.php" class="stat-card" style="text-decoration:none; color:inherit; display:block;">
                    <div class="stat-icon">✨</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px; color:#fff;">Koleksi Premium</h3>
                    <p style="font-size:14px; color:var(--text-secondary); line-height:1.6;">Gaun-gaun berkualitas tinggi dengan detail brokat dan payet yang halus.</p>
                </a>
                <a href="produk.php" class="stat-card" style="text-decoration:none; color:inherit; display:block;">
                    <div class="stat-icon">💰</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px; color:#fff;">Harga Terjangkau</h3>
                    <p style="font-size:14px; color:var(--text-secondary); line-height:1.6;">Sewa gaun mulai dari Rp 150.000 dengan kualitas yang tetap terjaga.</p>
                </a>
                <a href="kontak.php" class="stat-card" style="text-decoration:none; color:inherit; display:block;">
                    <div class="stat-icon">📍</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px; color:#fff;">Lokasi Strategis</h3>
                    <p style="font-size:14px; color:var(--text-secondary); line-height:1.6;">Berlokasi di Jl. Woloare, Ende — mudah dijangkau dari berbagai arah.</p>
                </a>
                <a href="https://wa.me/6282339754334?text=Halo%20Bu%20Winda%2C%20saya%20ingin%20konsultasi%20sewa%20gaun" target="_blank" rel="noopener" class="stat-card" style="text-decoration:none; color:inherit; display:block;">
                    <div class="stat-icon">📞</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px; color:#fff;">Konsultasi Gratis</h3>
                    <p style="font-size:14px; color:var(--text-secondary); line-height:1.6;">Tanyakan kebutuhan gaun Anda melalui WhatsApp tanpa biaya konsultasi.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
    (function() {
        'use strict';

        // ===== MOBILE MENU =====
        var hamburger = document.getElementById('hamburgerBtn');
        var mobileMenu = document.getElementById('mobileMenu');
        var mobileOverlay = document.getElementById('mobileOverlay');
        var mobileClose = document.getElementById('mobileCloseBtn');
        var mobileLinks = mobileMenu.querySelectorAll('a');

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
        mobileLinks.forEach(function(link) {
            link.addEventListener('click', closeMobile);
        });

        // ===== FILTER TABS =====
        var filterTabs = document.querySelectorAll('#filterTabs .filter-tab');
        var productCards = document.querySelectorAll('#productGrid .product-card-enhanced');
        var noResults = document.getElementById('noResults');
        var resetFilterBtn = document.getElementById('resetFilterBtn');

        filterTabs.forEach(function(tab) {
            tab.addEventListener('click', function() {
                filterTabs.forEach(function(t) { t.classList.remove('active'); });
                tab.classList.add('active');

                var category = tab.getAttribute('data-category');
                var visibleCount = 0;

                productCards.forEach(function(card) {
                    if (category === 'semua' || card.getAttribute('data-category') === category) {
                        card.classList.remove('hidden-card');
                        card.style.animation = 'fadeInUp 0.4s ease forwards';
                        visibleCount++;
                    } else {
                        card.classList.add('hidden-card');
                    }
                });

                if (visibleCount === 0) {
                    noResults.classList.add('show');
                } else {
                    noResults.classList.remove('show');
                }

                var label = category === 'semua' ? 'Semua Kategori' : category;
                showToast('📁 Menampilkan: ' + label, 'info');
            });
        });

        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', function() {
                filterTabs.forEach(function(t) { t.classList.remove('active'); });
                filterTabs[0].classList.add('active');
                productCards.forEach(function(card) {
                    card.classList.remove('hidden-card');
                    card.style.animation = 'fadeInUp 0.4s ease forwards';
                });
                noResults.classList.remove('show');
                showToast('📁 Menampilkan: Semua Kategori', 'info');
            });
        }

        // ===== TOAST NOTIFICATION =====
        var toastContainer = document.getElementById('toastContainer');
        var toastTimeout = null;

        function showToast(message, type) {
            var existing = toastContainer.querySelector('.toast');
            if (existing) {
                existing.remove();
                clearTimeout(toastTimeout);
            }

            var icons = { info: 'ℹ️', success: '✅', warning: '⚠️', error: '❌' };

            var toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = '<span class="toast-icon">' + (icons[type] || icons.info) + '</span><span>' + message + '</span>';
            toastContainer.appendChild(toast);

            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    toast.classList.add('show');
                });
            });

            toastTimeout = setTimeout(function() {
                toast.classList.remove('show');
                setTimeout(function() {
                    if (toast.parentNode) toast.parentNode.removeChild(toast);
                }, 350);
            }, 2500);
        }

        // ===== SCROLL REVEAL =====
        var revealElements = document.querySelectorAll('.product-card-enhanced, .stat-card, .section-header');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        revealElements.forEach(function(el, i) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(24px)';
            el.style.transition = 'opacity 0.6s ease ' + (i % 4) * 0.08 + 's, transform 0.6s ease ' + (i % 4) * 0.08 + 's';
            observer.observe(el);
        });

        // ===== SMOOTH SCROLL =====
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                var target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // ===== INJECT KEYFRAME =====
        var styleSheet = document.createElement('style');
        styleSheet.textContent = '@keyframes fadeInUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }';
        document.head.appendChild(styleSheet);

    })();
    </script>
</body>
</html>