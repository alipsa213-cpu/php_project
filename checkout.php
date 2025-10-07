<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 

$keranjang_list = ambilKeranjang($pdo);
if (empty($keranjang_list)) { header('Location: keranjang.php'); exit; }

$total = 0; 
foreach ($keranjang_list as $item) $total += $item['harga'] * $item['jumlah'];
$ongkir = 25000;
$total_akhir = $total + $ongkir;

// Proses konfirmasi pesanan
$id_pelacakan = null;
if (isset($_POST['konfirmasi'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $metode = $_POST['metode'];
    
    $id_pelacakan = prosesPesanan($pdo, $nama, $alamat, $telepon, $metode);
    if ($id_pelacakan) {
        echo '<div class="alert alert-success mt-4 text-center shadow-sm">✅ Pesanan berhasil! ID Pelacakan: <b>' . $id_pelacakan . '</b></div>';
        echo '<script>setTimeout(function(){ window.location.href="pelacakan.php?id=' . $id_pelacakan . '"; }, 2500);</script>';
    } else {
        echo '<div class="alert alert-danger text-center shadow-sm">❌ Gagal memproses pesanan. Coba lagi.</div>';
    }
}
?>

<style>
.checkout-container {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    padding: 30px;
}
.checkout-header {
    border-left: 5px solid #ff7fa8;
    padding-left: 15px;
    margin-bottom: 20px;
}
.summary-box {
    background: #fff6f8;
    border-radius: 15px;
    padding: 20px;
}
.summary-box hr {
    border-top: 1px dashed #ffb6c1;
}
.btn-checkout {
    background: linear-gradient(135deg, #ff9eb5, #ffb6c1);
    border: none;
    transition: 0.3s;
}
.btn-checkout:hover {
    transform: scale(1.03);
    background: linear-gradient(135deg, #ffb6c1, #ffa6b0);
}
</style>

<div class="container my-5">
    <div class="checkout-container">
        <h3 class="checkout-header fw-bold text-dark">🛒 Checkout - Toko Bunga Subang</h3>
        <div class="row g-4">
            
            <!-- Kolom Kiri -->
            <div class="col-md-7">
                <h5 class="fw-semibold mb-3">Informasi Pengiriman</h5>
                <form method="POST" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama penerima" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" placeholder="08xxxxxx" required>
                    </div>

                    <h5 class="fw-semibold mt-4 mb-2">Metode Pembayaran</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="metode" id="transfer" value="transfer" required>
                        <label class="form-check-label" for="transfer">Transfer Bank (BCA / Mandiri)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="metode" id="ewallet" value="ewallet">
                        <label class="form-check-label" for="ewallet">E-Wallet (OVO / GoPay / DANA)</label>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="radio" name="metode" id="cod" value="cod">
                        <label class="form-check-label" for="cod">COD (Bayar di Tempat)</label>
                    </div>
                    
                    <button type="submit" name="konfirmasi" class="btn btn-checkout btn-lg text-white w-100 shadow">Konfirmasi Pesanan</button>
                </form>
            </div>

            <!-- Kolom Kanan -->
            <div class="col-md-5">
                <div class="summary-box">
                    <h5 class="fw-semibold mb-3">Ringkasan Pesanan</h5>
                    <?php foreach ($keranjang_list as $item): 
                        $subtotal = $item['harga'] * $item['jumlah']; ?>
                        <div class="d-flex justify-content-between">
                            <span><?php echo $item['nama']; ?> (x<?php echo $item['jumlah']; ?>)</span>
                            <span>Rp <?php echo number_format($subtotal); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span>Rp <?php echo number_format($total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ongkos Kirim</span>
                        <span>Rp <?php echo number_format($ongkir); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between h5 text-success">
                        <span>Total Bayar</span>
                        <span>Rp <?php echo number_format($total_akhir); ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'bagian/footer.php'; ?>
