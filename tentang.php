<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <nav class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="navbar-brand">
                <div class="brand-icon">GW</div>
                Galery Gaun <span>by Winda</span>
            </a>
            <ul class="navbar-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="produk.php">Produk</a></li>
                <li><a href="tentang.php" class="active">Tentang Kami</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
            <div class="navbar-actions">
                <a href="login.php" class="btn btn-secondary btn-sm">Admin</a>
                <button class="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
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
            <li><a href="produk.php">Produk</a></li>
            <li><a href="tentang.php" class="active">Tentang Kami</a></li>
            <li><a href="kontak.php">Kontak</a></li>
        </ul>
    </div>

    <section class="detail-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <div class="img-placeholder">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Foto Galery Gaun by Winda</span>
                    </div>
                </div>
                <div class="about-text">
                    <span class="hero-badge" style="margin-bottom:20px; display:inline-flex;">
                        <span class="dot"></span> Sejak 2024
                    </span>
                    <h2>Tentang Galery Gaun by Winda</h2>
                    <p>
                        Galery Gaun by Winda adalah usaha kecil menengah yang bergerak di bidang penyewaan pakaian pengantin, kostum pelayan, baju wisuda, dan dekorasi panggung. Berlokasi di Jl. Woloare, Kabupaten Ende, usaha ini telah melayani masyarakat Ende dan sekitarnya sejak tahun 2024.
                    </p>
                    <p>
                        Berawal dari penyewaan gaun pengantin dan pelayan secara kecil-kecilan, kini Galery Gaun by Winda telah berkembang menjadi butik yang menyediakan berbagai layanan untuk memenuhi kebutuhan penampilan di berbagai acara spesial Anda.
                    </p>
                    <p>
                        Kami berkomitmen untuk memberikan pelayanan terbaik dengan menyediakan koleksi gaun yang berkualitas, bersih, dan terawat dengan harga yang terjangkau.
                    </p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <span class="number">2+</span>
                            <span class="label">Tahun Melayani</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">50+</span>
                            <span class="label">Pelanggan</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">5</span>
                            <span class="label">Kategori</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan -->
    <section class="section" style="background:var(--bg-secondary);">
        <div class="container">
            <div class="section-header">
                <span class="label">Layanan Kami</span>
                <h2>Apa yang Kami Tawarkan</h2>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap:24px;">
                <div class="stat-card">
                    <div class="stat-icon">👰</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Gaun Pengantin</h3>
                    <p style="font-size:14px; color:var(--text-secondary);">Koleksi gaun pengantin adat dan modern dengan detail premium.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💃</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Gaun Pesta</h3>
                    <p style="font-size:14px; color:var(--text-secondary);">Gaun pesta elegan untuk berbagai jenis acara formal.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🤵</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Kostum Pelayan</h3>
                    <p style="font-size:14px; color:var(--text-secondary);">Kostum pelayan rapi dan berkualitas untuk acara resepsi.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🎓</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Baju Wisuda</h3>
                    <p style="font-size:14px; color:var(--text-secondary);">Pakaian wisuda untuk sekolah dan universitas.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🌺</div>
                    <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Dekorasi Panggung</h3>
                    <p style="font-size:14px; color:var(--text-secondary);">Dekorasi panggung minimalis dan modern untuk resepsi.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>