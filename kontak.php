<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak — Galery Gaun by Winda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-glow bg-glow-1"></div>

    <nav class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="navbar-brand">
                <div class="brand-icon">GW</div>
                Galery Gaun <span>by Winda</span>
            </a>
            <ul class="navbar-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="produk.php">Produk</a></li>
                <li><a href="tentang.php">Tentang Kami</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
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
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="kontak.php" class="active">Kontak</a></li>
        </ul>
    </div>

    <section class="detail-section">
        <div class="container">
            <div class="section-header" style="margin-bottom:48px;">
                <span class="label">Hubungi Kami</span>
                <h2>Ada Pertanyaan? <span style="color:var(--accent);">Kami Siap Membantu</span></h2>
                <p>Jangan ragu untuk menghubungi kami melalui berbagai kanal berikut.</p>
            </div>

            <div class="contact-grid">
                <div style="display:flex; flex-direction:column; gap:16px;">
                    <div class="contact-info-card">
                        <div class="icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <h3>Alamat</h3>
                            <p>Jl. Woloare, Kabupaten Ende, NTT</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                        </div>
                        <div>
                            <h3>Telepon / WhatsApp</h3>
                            <p>+62 823-3975-4334</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </div>
                        <div>
                            <h3>Instagram</h3>
                            <p>@sewagaunpengantin.ende</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <h3>Jam Operasional</h3>
                            <p>Senin – Sabtu: 08:00 - 21:00 WITA</p>
                        </div>
                    </div>
                </div>

                <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:32px;">
                    <h3 style="font-size:18px; font-weight:600; margin-bottom:24px;">Kirim Pesan</h3>
                    <form action="https://wa.me/6282339754334" method="get" target="_blank" onsubmit="return prepareWhatsApp(this)">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label>No. WhatsApp</label>
                            <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="form-group">
                            <label>Pesan</label>
                            <textarea name="pesan" class="form-control" placeholder="Tuliskan kebutuhan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            Kirim via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script>
        function prepareWhatsApp(form) {
            const nama = form.nama.value;
            const phone = form.phone.value;
            const pesan = form.pesan.value;
            const text = `Halo Bu Winda, saya ${nama}.\n\n${pesan}\n\nNo. HP saya: ${phone}`;
            window.open(`https://wa.me/6282339754334?text=${encodeURIComponent(text)}`, '_blank');
            return false;
        }
    </script>
    <script src="script.js"></script>
</body>
</html>