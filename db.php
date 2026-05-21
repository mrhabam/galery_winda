<?php
// TAMPILKAN SEMUA ERROR (untuk debugging, nanti bisa dihapus)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

 $host = 'localhost';
 $user = 'root';
 $pass = '';
 $dbname = 'galeri_gaun';

 $koneksi = new mysqli($host, $user, $pass, $dbname);

if ($koneksi->connect_error) {
    die('Koneksi database gagal: ' . $koneksi->connect_error);
}

session_start();
?>