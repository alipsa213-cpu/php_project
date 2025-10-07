<?php
// Koneksi ke database
$host = 'localhost';
$nama_db = 'toko_bunga';
$pengguna = 'root';
$kata_sandi = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$nama_db", $pengguna, $kata_sandi);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>