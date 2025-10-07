<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 

$id_pelacakan = $_GET['id'] ?? '';

// Jika belum ada ID → tampilkan form input
if (empty($id_pelacakan)) {
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Lacak Pesanan Anda</h2>
        <p class="text-muted">Masukkan ID pesanan untuk melihat status dan detail pengiriman Anda.</p>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <form method="get" action="pelacakan.php">
                        <div class="mb-3">
                            <label for="id" class="form-label fw-semibold">ID Pesanan</label>
                            <input type="text" class="form-control form-control-lg" id="id" name="id" placeholder="Contoh: TRX12345" required>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100 py-2 fs-5 fw-semibold">
                            Lacak Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-gradient {
    background: linear-gradient(135deg, #ff7aa8, #ffb6c1);
    border: none;
    color: #fff;
    border-radius: 12px;
    transition: 0.3s ease;
}
.btn-gradient:hover {
    background: linear-gradient(135deg, #ffb6c1, #ff7aa8);
    transform: scale(1.03);
}
</style>

<?php
include 'bagian/footer.php';
exit;
}

// Auto-refresh setiap 5 detik
echo '<meta http-equiv="refresh" content="5">';

// Ambil data pesanan
$pesanan = ambilStatusPesanan($pdo, $id_pelacakan);
if (!$pesanan) {
    echo '<div class="container my-5 text-center">
            <div class="alert alert-danger shadow-sm d-inline-block px-4 py-3 rounded-3">
                ❌ ID Pelacakan tidak ditemukan.
            </div>
          </div>';
    include 'bagian/footer.php'; 
    exit;
}
?>

<style>
.status-tracker {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 50px 0 40px;
}
.status-tracker::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 12%;
    right: 12%;
    height: 6px;
    background: #ffe3ea;
    z-index: 1;
    border-radius: 5px;
}
.status-step {
    text-align: center;
    position: relative;
    z-index: 2;
    width: 25%;
}
.status-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    margin: auto;
    background: #f8d7da;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    transition: 0.4s;
}
.status-active .status-circle {
    background: #ff7aa8;
    color: #fff;
    box-shadow: 0 0 15px rgba(255, 160, 176, 0.5);
}
.status-step small {
    display: block;
    margin-top: 8px;
    font-weight: 500;
    color: #666;
}
.card-detail {
    border: none;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
</style>

<div class="container my-5">
    <div class="card card-detail p-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fw-bold text-dark mb-0">Status Pesanan</h3>
                    <small class="text-muted">Terakhir diperbarui: <?php echo date('d M Y, H:i', strtotime($pesanan['dibuat_pada'])); ?></small>
                </div>
                <span class="badge bg-light text-dark fs-6 px-3 py-2 rounded-pill shadow-sm">
                    ID: <?php echo strtoupper($pesanan['id_pelacakan']); ?>
                </span>
            </div>

            <?php 
            $steps = ['pending', 'diproses', 'dikirim', 'sampai'];
            $status_text = [
                'pending' => 'Menunggu Pembayaran',
                'diproses' => 'Sedang Diproses',
                'dikirim' => 'Sedang Dikirim',
                'sampai' => 'Telah Sampai'
            ];
            ?>

            <div class="status-tracker">
                <?php foreach ($steps as $step): 
                    $active = array_search($pesanan['status'], $steps) >= array_search($step, $steps);
                ?>
                <div class="status-step <?php echo $active ? 'status-active' : ''; ?>">
                    <div class="status-circle">
                        <?php echo $active ? '✔' : '•'; ?>
                    </div>
                    <small><?php echo $status_text[$step]; ?></small>
                </div>
                <?php endforeach; ?>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Detail Pesanan</h5>
            <div class="row">
                <div class="col-md-6">
                    <ul class="list-unstyled mb-0">
                        <li><b>Nama:</b> <?php echo $pesanan['nama_pengguna']; ?></li>
                        <li><b>Alamat:</b> <?php echo $pesanan['alamat']; ?></li>
                        <li><b>Telepon:</b> <?php echo $pesanan['telepon']; ?></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-unstyled mb-0">
                        <li><b>Metode Pembayaran:</b> <?php echo strtoupper($pesanan['metode_pembayaran']); ?></li>
                        <li><b>Total:</b> Rp <?php echo number_format($pesanan['total']); ?></li>
                    </ul>
                </div>
            </div>

            <div class="mt-4">
                <h6 class="fw-semibold mb-3">Produk Dipesan:</h6>
                <?php 
                $detail = $pdo->prepare("SELECT od.*, p.nama, p.gambar 
                                         FROM detail_pesanan od 
                                         JOIN produk p ON od.id_produk = p.id 
                                         WHERE od.id_pesanan = ?");
                $detail->execute([$pesanan['id']]);
                foreach ($detail->fetchAll() as $item): ?>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <img src="aset/gambar/<?php echo $item['gambar']; ?>" width="70" class="rounded me-3 border" alt="">
                        <div>
                            <div class="fw-semibold"><?php echo $item['nama']; ?> (x<?php echo $item['jumlah']; ?>)</div>
                            <small class="text-muted">Rp <?php echo number_format($item['harga'] * $item['jumlah']); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pesanan['status'] == 'sampai'): ?>
                <div class="alert alert-success mt-4 shadow-sm">
                    🎉 Pesanan Anda telah sampai!  
                    <a href="ulasan.php?id=<?php echo $pesanan['id']; ?>" class="fw-bold text-success text-decoration-none">Beri Ulasan Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'bagian/footer.php'; ?>
