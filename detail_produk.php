<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 

$id_produk = $_GET['id'];
$produk = $pdo->prepare("SELECT p.*, k.nama as kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id WHERE p.id = ?");
$produk->execute([$id_produk]);
$produk = $produk->fetch();
$ulasan_list = ambilUlasan($pdo, $id_produk);

// Proses tambah ke keranjang
if (isset($_POST['tambah_keranjang'])) {
    $jumlah = $_POST['jumlah'] ?? 1;
    if (tambahKeKeranjang($pdo, $id_produk, $jumlah)) {
        echo '<div class="alert alert-success text-center mt-3">Produk ditambahkan ke keranjang!</div>';
    } else {
        echo '<div class="alert alert-danger text-center mt-3">Stok habis! Tidak bisa ditambahkan.</div>';
    }
}
?>

<!-- Font modern -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="container my-5" style="font-family: 'Poppins', sans-serif;">
    <div class="row g-4 align-items-start">
        <!-- Gambar Produk -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <img src="aset/gambar/<?php echo $produk['gambar']; ?>" 
                     class="img-fluid rounded" 
                     alt="<?php echo $produk['nama']; ?>">
            </div>
        </div>

        <!-- Detail Produk -->
        <div class="col-md-6">
            <h2 class="fw-bold text-gradient mb-2"><?php echo $produk['nama']; ?></h2>
            <p class="text-muted mb-1">Kategori: <?php echo $produk['kategori']; ?></p>
            <h3 class="text-success fw-bold mb-2">Rp <?php echo number_format($produk['harga']); ?></h3>
            <p class="text-muted mb-2">Stok: <?php echo $produk['stok']; ?></p>
            <p class="lh-base"><?php echo nl2br($produk['deskripsi']); ?></p>

            <?php if ($produk['stok'] > 0): ?>
                <form method="POST" class="mt-3">
                    <div class="input-group mb-3 w-50">
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" max="<?php echo $produk['stok']; ?>">
                        <button type="submit" name="tambah_keranjang" class="btn btn-success">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary mt-3" disabled>Produk Habis</button>
            <?php endif; ?>

            <div class="mt-3 d-flex gap-2">
                <a href="katalog.php" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="keranjang.php" class="btn btn-outline-success">
                    <i class="bi bi-bag"></i> Lihat Keranjang
                </a>
            </div>
        </div>
    </div>

    <!-- Ulasan -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-3 text-gradient">📝 Ulasan Pelanggan</h3>

            <?php if (empty($ulasan_list)): ?>
                <div class="alert alert-light border text-muted">Belum ada ulasan untuk produk ini.</div>
            <?php else: foreach ($ulasan_list as $ulasan): ?>
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-1">
                            <?php echo htmlspecialchars($ulasan['nama_pengguna']); ?>
                            <span class="text-warning ms-2"><?php echo str_repeat('★', $ulasan['rating']); ?></span>
                        </h6>
                        <p class="mb-1"><?php echo nl2br(htmlspecialchars($ulasan['komentar'])); ?></p>
                        <small class="text-muted"><?php echo $ulasan['dibuat_pada']; ?></small>
                    </div>
                </div>
            <?php endforeach; endif; ?>
                        <form method="POST" action="ulasan.php?id=<?php echo $id_produk; ?>">
    <!-- input lainnya di sini -->
    <button type="submit" class="btn btn-success">
        <i class="bi bi-send"></i> Kirim Ulasan
    </button>
</form>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Tambahan -->
<style>
    body, h1, h2, h3, h4, h5, h6, p, a, button {
        font-family: 'Poppins', sans-serif;
    }
    .text-gradient {
        background: linear-gradient(45deg, #ff6f91, #ff9671, #ffc75f);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .card {
        border-radius: 15px;
    }
    .btn {
        border-radius: 10px;
        font-weight: 500;
    }
    .btn-outline-primary:hover, .btn-outline-success:hover {
        color: white;
    }

    /* 🔽 Ukuran gambar produk lebih proporsional */
    .img-fluid {
        max-width: 90%;          /* Lebar maksimal 90% dari kolom */
        height: auto;            /* Menjaga rasio */
        display: block;
        margin: 0 auto;          /* Tengah */
        border-radius: 15px;
        object-fit: cover;
    }

    /* 🔽 Tambahan agar tidak terlalu tinggi di layar besar */
    @media (min-width: 768px) {
        .img-fluid {
            max-height: 420px;    /* Batasi tinggi gambar */
        }
    }
</style>


<?php include 'bagian/footer.php'; ?>
