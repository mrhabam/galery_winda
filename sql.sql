CREATE DATABASE IF NOT EXISTS galeri_gaun;
USE galeri_gaun;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_gaun VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 1,
    gambar VARCHAR(255) DEFAULT NULL,
    kategori ENUM('Gaun Pengantin', 'Gaun Pesta', 'Pakaian Formal', 'Baju Wisuda', 'Dekorasi') DEFAULT 'Gaun Pengantin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    tgl_pemesanan DATE NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    status ENUM('pending', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'pending',
    id_user INT NOT NULL,
    id_produk INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data Awal
INSERT INTO users (username, password, role) VALUES
('winda', MD5('winda123'), 'admin'),
('beby', MD5('bey100312'), 'customer');

INSERT INTO produk (nama_gaun, deskripsi, harga, stok, gambar, kategori) VALUES
('Gaun Brokat Elegan', 'Gaun ini sangat cantik dengan warna yang sangat bagus, detail brokat handmade premium. Cocok untuk acara pernikahan adat maupun modern.', 700000.00, 1, NULL, 'Gaun Pengantin'),
('Gaun Pesta Merah', 'Gaun pesta berwarna merah marun dengan detail payet dan batu permata. Sangat anggun dan memukau untuk pesta malam.', 350000.00, 2, NULL, 'Gaun Pesta'),
('Kostum Pelayan Putih', 'Kostum pelayan berwarna putih dengan aksen emas, nyaman dipakai dan terlihat rapi untuk acara formal.', 150000.00, 5, NULL, 'Pakaian Formal'),
('Gaun Wisuda Hitam', 'Gaun wisuda elegan berwarna hitam dengan aksen emas, cocok untuk acara wisuda sekolah maupun universitas.', 200000.00, 3, NULL, 'Baju Wisuda'),
('Gaun Pengantin Putih Mewah', 'Gaun pengantin putih full lace dengan trail panjang, detail mutiara dan kristal Swarovski. Gaun impian setiap pengantin.', 1200000.00, 1, NULL, 'Gaun Pengantin'),
('Dekorasi Panggung Minimalis', 'Dekorasi panggung minimalis modern dengan bunga segar dan lampu fairy, cocok untuk resepsi pernikahan indoor.', 2500000.00, 2, NULL, 'Dekorasi');