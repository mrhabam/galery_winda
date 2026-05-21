<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produk_admin.php');
    exit;
}

 $id = (int)$_GET['id'];
 $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: produk_admin.php');
    exit;
}

 $produk = $result->fetch_assoc();
 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_gaun'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (int)str_replace('.', '', $_POST['harga'] ?? '0');
    $stok = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
    $kategori = $_POST['kategori'] ?? 'Gaun Pengantin';

    if ($nama === '') {
        $error = 'Nama gaun wajib diisi.';
    } elseif ($harga <= 0) {
        $error = 'Harga harus lebih dari 0.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh negatif.';
    } else {
        $gambar = $produk['gambar']; // Keep old image by default

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                // Delete old image
                if ($produk['gambar'] && file_exists('uploads/' . $produk['gambar'])) {
                    unlink('uploads/' . $produk['gambar']);
                }
                $gambar = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar);
            }
        }

        $stmt = $koneksi->prepare("UPDATE produk SET nama_gaun=?, deskripsi=?, harga=?, stok=?, gambar=?, kategori=? WHERE id_produk=?");
        $stmt->bind_param("ssdissi", $nama, $deskripsi, $harga, $stok, $gambar, $kategori, $id);

        if ($stmt->execute()) {
            header('Location: produk_admin.php?msg=updated');
            exit;
        } else {
            $error = 'Gagal memperbarui produk.';
        }
    }
}

 $hasImg = $produk['gambar'] && file_exists('uploads/' . $produk['gambar']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — Admin</title>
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
                <li><a href="dashboard.php"><span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>Dashboard</a></li>
                <li><a href="produk_admin.php" class="active"><span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>Kelola Produk</a></li>
                <li><a href="pesanan_admin.php"><span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg></span>Kelola Pesanan</a></li>
                <div class="divider"></div>
                <li><a href="logout.php"><span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>Logout</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <div>
                    <h1>✏️ Edit Produk</h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Mengupdate: <span style="color:var(--accent);font-weight:600;"><?= htmlspecialchars($produk['nama_gaun']) ?></span></p>
                </div>
                <a href="produk_admin.php" class="btn btn-secondary">← Kembali ke Daftar</a>
            </div>

            <?php if ($error): ?>
                <div style="background:rgba(220,38,38,0.1);border:1px solid rgba(220,38,38,0.3);color:#fca5a5;padding:14px 20px;border-radius:8px;font-size:14px;margin-bottom:24px;display:flex;align-items:center;gap:10px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:900px;">
                <form method="POST" action="" enctype="multipart/form-data" id="formEditProduk">
                    <!-- Main Info -->
                    <div style="margin-bottom:32px;">
                        <h3 style="font-size:16px;font-weight:600;color:var(--text-primary);margin-bottom:16px;">📝 Informasi Produk</h3>
                        
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group" style="grid-column:1/-1;">
                                <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                    Nama Gaun <span style="color:#ef4444;">*</span>
                                </label>
                                <input type="text" name="nama_gaun" class="form-control" required value="<?= htmlspecialchars($produk['nama_gaun']) ?>" minlength="3">
                            </div>
                            
                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                    Kategori <span style="color:#ef4444;">*</span>
                                </label>
                                <select name="kategori" class="form-control" required>
                                    <option value="Gaun Pengantin" <?= $produk['kategori'] === 'Gaun Pengantin' ? 'selected' : '' ?>>👰 Gaun Pengantin</option>
                                    <option value="Gaun Pesta" <?= $produk['kategori'] === 'Gaun Pesta' ? 'selected' : '' ?>>🎉 Gaun Pesta</option>
                                    <option value="Pakaian Formal" <?= $produk['kategori'] === 'Pakaian Formal' ? 'selected' : '' ?>>🎩 Pakaian Formal</option>
                                    <option value="Baju Wisuda" <?= $produk['kategori'] === 'Baju Wisuda' ? 'selected' : '' ?>>🎓 Baju Wisuda</option>
                                    <option value="Dekorasi" <?= $produk['kategori'] === 'Dekorasi' ? 'selected' : '' ?>>🎀 Dekorasi</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                    Harga Sewa (Rp) <span style="color:#ef4444;">*</span>
                                </label>
                                <input type="text" name="harga" class="form-control" required value="<?= number_format($produk['harga'], 0, ',', '.') ?>" inputmode="numeric" id="inputHarga">
                            </div>
                            
                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                    Stok <span style="color:#ef4444;">*</span>
                                </label>
                                <input type="number" name="stok" class="form-control" min="0" value="<?= $produk['stok'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Image Section -->
                    <div style="margin-bottom:32px;padding-bottom:32px;border-bottom:1px solid var(--border);">
                        <h3 style="font-size:16px;font-weight:600;color:var(--text-primary);margin-bottom:16px;">📸 Gambar Produk</h3>
                        
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
                            <div>
                                <label style="font-weight:600;color:var(--text-primary);margin-bottom:8px;display:block;">Upload Gambar Baru</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*" id="gambar">
                                <small style="font-size:12px;color:var(--text-muted);margin-top:6px;display:block;">Format: JPG, PNG, GIF, WebP. Maks 5MB.</small>
                            </div>
                            
                            <?php if ($hasImg): ?>
                            <div>
                                <label style="font-weight:600;color:var(--text-primary);margin-bottom:8px;display:block;">Gambar Saat Ini</label>
                                <img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" alt="" style="width:100%;max-width:200px;height:auto;object-fit:cover;border-radius:8px;border:1px solid var(--border);box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                            </div>
                            <?php else: ?>
                            <div style="background:var(--bg-secondary);border:2px dashed var(--border);border-radius:8px;padding:40px;text-align:center;color:var(--text-muted);">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto;opacity:0.5;"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                <p style="margin-top:12px;font-size:13px;">Belum ada gambar</p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div id="imagePreview" style="margin-top:16px;"></div>
                    </div>

                    <!-- Description -->
                    <div style="margin-bottom:24px;">
                        <h3 style="font-size:16px;font-weight:600;color:var(--text-primary);margin-bottom:16px;">📝 Deskripsi</h3>
                        
                        <label style="font-weight:600;color:var(--text-primary);margin-bottom:8px;display:block;">Detail Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="6" style="resize:vertical;" placeholder="Deskripsikan produk secara detail, bahan, ukuran, warna, fitur, dll..."><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                    </div>

                    <!-- Product ID Info -->
                    <div style="background:var(--bg-secondary);border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:24px;">
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center;">
                            <div>
                                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.02em;margin-bottom:4px;">ID Produk</div>
                                <div style="font-size:16px;font-weight:600;color:var(--accent);">#<?= $produk['id_produk'] ?></div>
                            </div>
                            <div>
                                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.02em;margin-bottom:4px;">Status Stok</div>
                                <div style="font-size:14px;font-weight:600;color:<?php
                                    if ($produk['stok'] > 2) echo '#22c55e';
                                    elseif ($produk['stok'] > 0) echo '#eab308';
                                    else echo '#ef4444';
                                ?>">
                                    <?php if ($produk['stok'] > 2): ?>
                                        ✓ Tersedia
                                    <?php elseif ($produk['stok'] > 0): ?>
                                        ⚠ Terbatas
                                    <?php else: ?>
                                        ✕ Habis
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.02em;margin-bottom:4px;">Kategori</div>
                                <div style="font-size:14px;font-weight:600;color:var(--accent);"><?= htmlspecialchars($produk['kategori']) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div style="display:flex;gap:12px;">
                        <button type="submit" class="btn btn-primary" style="padding:12px 32px;font-weight:600;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;margin-right:6px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Simpan Perubahan
                        </button>
                        <a href="produk_admin.php" class="btn btn-secondary" style="padding:12px 32px;">Batal</a>
                    </div>
                </form>
            </div>

            <style>
                .form-control {
                    width: 100%;
                    padding: 10px 14px;
                    border: 1px solid var(--border);
                    border-radius: var(--radius-sm);
                    background: var(--bg-primary);
                    color: var(--text-primary);
                    font-size: 14px;
                    font-family: inherit;
                    transition: var(--transition);
                }

                .form-control:focus {
                    outline: none;
                    border-color: var(--accent);
                    box-shadow: 0 0 0 3px rgba(212,175,55,0.1);
                }

                .form-control::placeholder {
                    color: var(--text-muted);
                }

                .form-group label {
                    font-size: 14px;
                    font-weight: 500;
                }

                #imagePreview {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                #imagePreview img {
                    max-width: 100%;
                    max-height: 300px;
                    border-radius: var(--radius-md);
                    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
                }
            </style>

            <script>
                // Format Harga Input
                const inputHarga = document.getElementById('inputHarga');
                if (inputHarga) {
                    inputHarga.addEventListener('input', function() {
                        let value = this.value.replace(/\D/g, '');
                        if (value) {
                            this.value = new Intl.NumberFormat('id-ID').format(value);
                        }
                    });
                }

                // Image Preview
                const gambarInput = document.getElementById('gambar');
                const imagePreview = document.getElementById('imagePreview');

                if (gambarInput) {
                    gambarInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                imagePreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                            };
                            reader.readAsDataURL(file);
                        } else {
                            imagePreview.innerHTML = '';
                        }
                    });
                }

                // Form validation
                document.getElementById('formEditProduk').addEventListener('submit', function(e) {
                    const nama = document.querySelector('input[name="nama_gaun"]').value.trim();
                    const harga = document.querySelector('input[name="harga"]').value.replace(/\D/g, '');
                    const stok = document.querySelector('input[name="stok"]').value;

                    if (!nama || nama.length < 3) {
                        e.preventDefault();
                        alert('Nama gaun minimal 3 karakter');
                        return false;
                    }

                    if (!harga || parseInt(harga) <= 0) {
                        e.preventDefault();
                        alert('Harga harus lebih dari 0');
                        return false;
                    }

                    if (parseInt(stok) < 0) {
                        e.preventDefault();
                        alert('Stok tidak boleh negatif');
                        return false;
                    }
                });
            </script>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>