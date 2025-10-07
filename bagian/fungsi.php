<?php
// Mulai sesi dan sertakan koneksi database
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../konfigurasi/database.php';

// =============================
// FUNGSI PRODUK & KATALOG
// =============================
if (!function_exists('ambilProduk')) {
    function ambilProduk($pdo, $id_kategori = null, $batas = null) {
        $sql = "SELECT p.*, k.nama as kategori 
                FROM produk p 
                LEFT JOIN kategori k ON p.id_kategori = k.id";
        if ($id_kategori) $sql .= " WHERE p.id_kategori = :kategori";
        if ($batas) $sql .= " LIMIT :batas";

        $stmt = $pdo->prepare($sql);
        if ($id_kategori) $stmt->bindParam(':kategori', $id_kategori);
        if ($batas) $stmt->bindParam(':batas', $batas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('ambilProdukTerbaru')) {
    function ambilProdukTerbaru($pdo) {
        return $pdo->query("SELECT * FROM produk ORDER BY dibuat_pada DESC LIMIT 4")->fetchAll();
    }
}

if (!function_exists('ambilProdukTerlaris')) {
    function ambilProdukTerlaris($pdo) {
        $sql = "SELECT p.*, SUM(pj.jumlah) as jumlah_terjual 
                FROM produk p 
                JOIN penjualan pj ON p.id = pj.id_produk 
                GROUP BY p.id 
                ORDER BY jumlah_terjual DESC 
                LIMIT 5";
        return $pdo->query($sql)->fetchAll();
    }
}

// =============================
// FUNGSI KERANJANG
// =============================
if (!function_exists('tambahKeKeranjang')) {
    function tambahKeKeranjang($pdo, $id_produk, $jumlah = 1) {
        $id_sesi = session_id();
        $cek_produk = $pdo->prepare("SELECT stok FROM produk WHERE id = ?");
        $cek_produk->execute([$id_produk]);
        $stok = $cek_produk->fetch()['stok'];
        if ($stok < $jumlah) {
            return false; // stok tidak cukup
        }

        $cek_keranjang = $pdo->prepare("SELECT id FROM keranjang WHERE id_sesi = ? AND id_produk = ?");
        $cek_keranjang->execute([$id_sesi, $id_produk]);

        if ($cek_keranjang->rowCount()) {
            $perbarui = $pdo->prepare("UPDATE keranjang SET jumlah = jumlah + ? WHERE id_sesi = ? AND id_produk = ?");
            $perbarui->execute([$jumlah, $id_sesi, $id_produk]);
        } else {
            $simpan = $pdo->prepare("INSERT INTO keranjang (id_sesi, id_produk, jumlah) VALUES (?, ?, ?)");
            $simpan->execute([$id_sesi, $id_produk, $jumlah]);
        }
        return true;
    }
}

if (!function_exists('ambilKeranjang')) {
    function ambilKeranjang($pdo) {
        $id_sesi = session_id();
        $sql = "SELECT k.*, p.nama, p.harga, p.gambar 
                FROM keranjang k 
                JOIN produk p ON k.id_produk = p.id 
                WHERE k.id_sesi = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_sesi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('perbaruiItemKeranjang')) {
    function perbaruiItemKeranjang($pdo, $id_keranjang, $jumlah) {
        $stmt = $pdo->prepare("UPDATE keranjang SET jumlah = ? WHERE id = ?");
        $stmt->execute([$jumlah, $id_keranjang]);
    }
}

if (!function_exists('hapusDariKeranjang')) {
    function hapusDariKeranjang($pdo, $id_keranjang) {
        $stmt = $pdo->prepare("DELETE FROM keranjang WHERE id = ?");
        $stmt->execute([$id_keranjang]);
    }
}

// =============================
// FUNGSI PESANAN
// =============================
if (!function_exists('prosesPesanan')) {
    function prosesPesanan($pdo, $nama, $alamat, $telepon, $metode) {
        $keranjang = ambilKeranjang($pdo);
        if (empty($keranjang)) return false;

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }
        $total += 25000; // biaya kirim flat

        $simpan_pesanan = $pdo->prepare("INSERT INTO pesanan (nama_pengguna, alamat, telepon, total, metode_pembayaran) VALUES (?, ?, ?, ?, ?)");
        $simpan_pesanan->execute([$nama, $alamat, $telepon, $total, $metode]);
        $id_pesanan = $pdo->lastInsertId();

        foreach ($keranjang as $item) {
            $simpan_detail = $pdo->prepare("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga) VALUES (?, ?, ?, ?)");
            $simpan_detail->execute([$id_pesanan, $item['id_produk'], $item['jumlah'], $item['harga']]);

            $perbarui_stok = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
            $perbarui_stok->execute([$item['jumlah'], $item['id_produk']]);

            $catat_penjualan = $pdo->prepare("INSERT INTO penjualan (id_produk, jumlah, id_pesanan) VALUES (?, ?, ?)");
            $catat_penjualan->execute([$item['id_produk'], $item['jumlah'], $id_pesanan]);
        }

        $pdo->prepare("DELETE FROM keranjang WHERE id_sesi = ?")->execute([session_id()]);

        $id_pelacakan = 'TRK' . str_pad($id_pesanan, 6, '0', STR_PAD_LEFT);
        $perbarui_pelacakan = $pdo->prepare("UPDATE pesanan SET id_pelacakan = ? WHERE id = ?");
        $perbarui_pelacakan->execute([$id_pelacakan, $id_pesanan]);

        return $id_pelacakan;
    }
}

if (!function_exists('ambilStatusPesanan')) {
    function ambilStatusPesanan($pdo, $id_pelacakan) {
        $stmt = $pdo->prepare("SELECT * FROM pesanan WHERE id_pelacakan = ?");
        $stmt->execute([$id_pelacakan]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// =============================
// FUNGSI ULASAN
// =============================
if (!function_exists('tambahUlasan')) {
    function tambahUlasan($pdo, $id_pesanan, $nama, $rating, $komentar) {
        $stmt = $pdo->prepare("INSERT INTO ulasan (id_pesanan, nama_pengguna, rating, komentar) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_pesanan, $nama, $rating, $komentar]);
    }
}

if (!function_exists('ambilUlasan')) {
    function ambilUlasan($pdo, $id_pesanan) {
        $stmt = $pdo->prepare("SELECT * FROM ulasan WHERE id_pesanan = ? ORDER BY dibuat_pada DESC");
        $stmt->execute([$id_pesanan]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// =============================
// FUNGSI PROMO / BERANDA
// =============================
if (!function_exists('ambilPromo')) {
    function ambilPromo($pdo) {
        return $pdo->query("SELECT * FROM promo LIMIT 3")->fetchAll();
    }
}

// =============================
// FUNGSI ADMIN
// =============================
if (!function_exists('ambilSemuaPesanan')) {
    function ambilSemuaPesanan($pdo) {
        $stmt = $pdo->query("SELECT p.*, COUNT(dp.id) as jumlah_item 
                             FROM pesanan p 
                             LEFT JOIN detail_pesanan dp ON p.id = dp.id_pesanan 
                             GROUP BY p.id 
                             ORDER BY p.dibuat_pada DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('perbaruiStatusPesanan')) {
    function perbaruiStatusPesanan($pdo, $id_pesanan, $status_baru) {
        $stmt = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
        return $stmt->execute([$status_baru, $id_pesanan]);
    }
}

if (!function_exists('ambilSemuaProduk')) {
    function ambilSemuaProduk($pdo) {
        return $pdo->query("SELECT p.*, k.nama as kategori 
                            FROM produk p 
                            LEFT JOIN kategori k ON p.id_kategori = k.id 
                            ORDER BY p.dibuat_pada DESC")->fetchAll();
    }
}

if (!function_exists('tambahProdukBaru')) {
    function tambahProdukBaru($pdo, $nama, $deskripsi, $harga, $stok, $gambar, $id_kategori) {
        $target_dir = "../aset/gambar/";
        $target_file = $target_dir . basename($gambar);
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $stmt = $pdo->prepare("INSERT INTO produk (nama, deskripsi, harga, stok, gambar, id_kategori) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$nama, $deskripsi, $harga, $stok, $gambar, $id_kategori]);
        }
        return false;
    }
}

if (!function_exists('perbaruiProduk')) {
    function perbaruiProduk($pdo, $id, $nama, $deskripsi, $harga, $stok, $gambar = null, $id_kategori) {
        if ($gambar) {
            $target_dir = "../aset/gambar/";
            $target_file = $target_dir . basename($gambar);
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
            $stmt = $pdo->prepare("UPDATE produk SET nama=?, deskripsi=?, harga=?, stok=?, gambar=?, id_kategori=? WHERE id=?");
            return $stmt->execute([$nama, $deskripsi, $harga, $stok, $gambar, $id_kategori, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE produk SET nama=?, deskripsi=?, harga=?, stok=?, id_kategori=? WHERE id=?");
            return $stmt->execute([$nama, $deskripsi, $harga, $stok, $id_kategori, $id]);
        }
    }
}

if (!function_exists('hapusProduk')) {
    function hapusProduk($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

if (!function_exists('ambilKategori')) {
    function ambilKategori($pdo) {
        return $pdo->query("SELECT * FROM kategori")->fetchAll();
    }
}

// =============================
// FUNGSI PROMO (CRUD ADMIN) - Disesuaikan dengan Tabel Anda
// =============================
if (!function_exists('ambilSemuaPromo')) {
    function ambilSemuaPromo($pdo) {
        return $pdo->query("SELECT * FROM promo ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('tambahPromoBaru')) {
    function tambahPromoBaru($pdo, $judul, $deskripsi, $diskon, $gambar = null) {
        if ($gambar) {
            $target_dir = "../aset/gambar/";
            $target_file = $target_dir . basename($gambar);
            if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                return false;
            }
        }
        $stmt = $pdo->prepare("INSERT INTO promo (judul, deskripsi, diskon, gambar) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$judul, $deskripsi, $diskon, $gambar]);
    }
}

if (!function_exists('perbaruiPromo')) {
    function perbaruiPromo($pdo, $id, $judul, $deskripsi, $diskon, $gambar = null) {
        if ($gambar) {
            // Hapus gambar lama jika ada
            $promo_lama = $pdo->prepare("SELECT gambar FROM promo WHERE id = ?");
            $promo_lama->execute([$id]);
            $data_lama = $promo_lama->fetch();
            if ($data_lama['gambar'] && file_exists("../aset/gambar/" . $data_lama['gambar'])) {
                unlink("../aset/gambar/" . $data_lama['gambar']);
            }
            
            $target_dir = "../aset/gambar/";
            $target_file = $target_dir . basename($gambar);
            if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                return false;
            }
            $stmt = $pdo->prepare("UPDATE promo SET judul=?, deskripsi=?, diskon=?, gambar=? WHERE id=?");
            return $stmt->execute([$judul, $deskripsi, $diskon, $gambar, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE promo SET judul=?, deskripsi=?, diskon=? WHERE id=?");
            return $stmt->execute([$judul, $deskripsi, $diskon, $id]);
        }
    }
}

if (!function_exists('hapusPromo')) {
    function hapusPromo($pdo, $id) {
        // Hapus gambar jika ada
        $promo = $pdo->prepare("SELECT gambar FROM promo WHERE id = ?");
        $promo->execute([$id]);
        $data = $promo->fetch();
        if ($data['gambar'] && file_exists("../aset/gambar/" . $data['gambar'])) {
            unlink("../aset/gambar/" . $data['gambar']);
        }
        $stmt = $pdo->prepare("DELETE FROM promo WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

if (!function_exists('ambilPromoById')) {
    function ambilPromoById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM promo WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>
