<?php
require 'db.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

 $error = '';
 $success = '';

$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_gaun'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga_input = $_POST['harga'] ?? '0';
    $harga = (float) str_replace(['.', ','], '', $harga_input);
    $stok = (int)($_POST['stok'] ?? 1);
    $kategori = $_POST['kategori'] ?? 'Gaun Pengantin';

    // Validasi
    if ($nama === '') {
        $error = 'Nama gaun wajib diisi.';
    } elseif (strlen($nama) < 3) {
        $error = 'Nama gaun minimal 3 karakter.';
    } elseif ($harga <= 0) {
        $error = 'Harga harus lebih dari 0.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh negatif.';
    } else {
        $gambar = '';
        $gambar_error = '';
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                $file_size = $_FILES['gambar']['size'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                if (!in_array($ext, $allowed)) {
                    $gambar_error = 'Format gambar tidak didukung. Gunakan: JPG, PNG, GIF, WebP.';
                } elseif ($file_size > $max_size) {
                    $gambar_error = 'Ukuran gambar terlalu besar. Maks 5MB.';
                } else {
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0755, true);
                    }
                    $gambar = uniqid('prod_', true) . '.' . $ext;
                    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar)) {
                        $gambar_error = 'Gagal mengupload gambar.';
                        $gambar = '';
                    }
                }
            } else {
                $gambar_error = 'Error saat upload gambar.';
            }
            
            if ($gambar_error) {
                $error = $gambar_error;
            }
        }

        if (!$error) {
            $stmt = $koneksi->prepare("INSERT INTO produk (nama_gaun, deskripsi, harga, stok, gambar, kategori) VALUES (?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                $error = 'Kesalahan database: ' . $koneksi->error;
            } else {
                $stmt->bind_param("ssdiss", $nama, $deskripsi, $harga, $stok, $gambar, $kategori);

                if ($stmt->execute()) {
                    $success_msg = '✓ Produk berhasil ditambahkan!';
                    $_POST = [];
                    // Redirect otomatis setelah 2 detik
                    echo "<script>
                        setTimeout(function() {
                            window.location.href = 'produk_admin.php?msg=added&id=' + " . $stmt->insert_id . ";
                        }, 1500);
                    </script>";
                } else {
                    $error = 'Gagal menyimpan produk ke database. ' . $stmt->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk — Admin</title>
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
                    <h1>Tambah Produk Baru</h1>
                    <p style="font-size:14px;color:var(--text-muted);margin-top:4px;">Isi form di bawah untuk menambahkan produk baru.</p>
                </div>
                <a href="produk_admin.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <?php if ($error): ?>
                <div style="background:rgba(220,38,38,0.1);border:1px solid rgba(220,38,38,0.3);color:#fca5a5;padding:12px 20px;border-radius:8px;font-size:14px;margin-bottom:24px;display:flex;align-items:center;gap:10px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success_msg): ?>
                <div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);color:#86efac;padding:12px 20px;border-radius:8px;font-size:14px;margin-bottom:24px;display:flex;align-items:center;gap:10px;animation:slideInDown 0.4s ease;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    <?= $success_msg ?>
                </div>
            <?php endif; ?>

            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:800px;">
                <form method="POST" action="" enctype="multipart/form-data" id="formTambahProduk">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                        <!-- Nama Gaun -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                Nama Gaun <span style="color:#ef4444;"></span>
                            </label>
                            <input type="text" name="nama_gaun" class="form-control" placeholder="Contoh: Gaun Brokat Elegan" required value="<?= htmlspecialchars($_POST['nama_gaun'] ?? '') ?>" minlength="3">
                            <small style="font-size:12px;color:var(--text-muted);margin-top:4px;display:block;">Minimal 3 karakter</small>
                        </div>

                        <!-- Kategori -->
                        <div class="form-group">
                            <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                Kategori <span style="color:#ef4444;"></span>
                            </label>
                            <select name="kategori" class="form-control" required>
                                <option value="Gaun Pengantin" <?= (($_POST['kategori'] ?? '') === 'Gaun Pengantin') ? 'selected' : '' ?>>Gaun Pengantin</option>
                                <option value="Gaun Pesta" <?= (($_POST['kategori'] ?? '') === 'Gaun Pesta') ? 'selected' : '' ?>>Gaun Pesta</option>
                                <option value="Pakaian Formal" <?= (($_POST['kategori'] ?? '') === 'Pakaian Formal') ? 'selected' : '' ?>>Pakaian Formal</option>
                                <option value="Baju Wisuda" <?= (($_POST['kategori'] ?? '') === 'Baju Wisuda') ? 'selected' : '' ?>>Baju Wisuda</option>
                                <option value="Dekorasi" <?= (($_POST['kategori'] ?? '') === 'Dekorasi') ? 'selected' : '' ?>>Dekorasi</option>
                            </select>
                        </div>

                        <!-- Harga -->
                        <div class="form-group">
                            <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                Harga Sewa (Rp) <span style="color:#ef4444;"></span>
                            </label>
                            <input type="text" name="harga" class="form-control" placeholder="700000" required value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" inputmode="numeric" id="inputHarga">
                        </div>

                        <!-- Stok -->
                        <div class="form-group">
                            <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                Stok <span style="color:#ef4444;"></span>
                            </label>
                            <input type="number" name="stok" class="form-control" min="0" value="<?= htmlspecialchars($_POST['stok'] ?? 1) ?>" required>
                        </div>

                        <!-- Gambar -->
                        <div class="form-group" style="grid-column:1/-1;">
                            <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                                 Gambar Produk
                            </label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" id="gambar">
                            <small style="font-size:12px;color:var(--text-muted);margin-top:4px;display:block;">Format: JPG, PNG, GIF, WebP. Maks 5MB.</small>
                        </div>

                        <!-- Image Preview -->
                        <div id="imagePreview" style="grid-column:1/-1;margin-top:12px;"></div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group" style="margin-top:20px;">
                        <label style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">
                             Deskripsi
                        </label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Deskripsikan produk secara detail, bahan, ukuran, warna, dst..." style="resize:vertical;"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <!-- Button Actions -->
                    <div style="display:flex;gap:12px;margin-top:24px;">
                        <button type="submit" class="btn btn-primary" style="padding:12px 32px;font-weight:600;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;margin-right:6px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Simpan Produk
                        </button>
                        <a href="produk_admin.php" class="btn btn-secondary" style="padding:12px 32px;">Batal</a>
                    </div>
                </form>
            </div>

            <style>
                @keyframes slideInDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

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
                    background: var(--bg-primary);
                    border: 2px dashed var(--border);
                    border-radius: var(--radius-md);
                    padding: 20px;
                    text-align: center;
                    min-height: 200px;
                }

                #imagePreview img {
                    max-width: 100%;
                    max-height: 300px;
                    border-radius: var(--radius-md);
                    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
                }

                #imagePreview.empty {
                    color: var(--text-muted);
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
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
                            imagePreview.classList.add('empty');
                        }
                    });
                }

                // Form validation sebelum submit
                document.getElementById('formTambahProduk').addEventListener('submit', function(e) {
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