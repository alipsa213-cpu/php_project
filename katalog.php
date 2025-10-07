<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 

$kategori_id = isset($_GET['kategori']) ? $_GET['kategori'] : null;
$produk_list = ambilProduk($pdo, $kategori_id); 
?>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="container my-5" style="font-family: 'Poppins', sans-serif;">
    <!-- Judul -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gradient mb-2">🌸 Katalog Produk</h2>
        <p class="text-muted">Temukan berbagai produk terbaik kami di sini</p>
    </div>

    <!-- Filter Kategori -->
    <div class="text-center mb-4">
        <div class="d-inline-flex flex-wrap justify-content-center gap-2">
            <a class="btn filter-btn <?php echo !$kategori_id ? 'active' : ''; ?>" href="katalog.php">Semua</a>
            <?php 
            $kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();
            foreach ($kategori as $kat): ?>
                <a class="btn filter-btn <?php echo $kategori_id == $kat['id'] ? 'active' : ''; ?>" href="katalog.php?kategori=<?php echo $kat['id']; ?>">
                    <?php echo htmlspecialchars($kat['nama']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="row g-4">
        <?php if (empty($produk_list)): ?>
            <div class="col-12 text-center text-muted">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">Produk belum tersedia.</p>
            </div>
        <?php else: foreach ($produk_list as $produk): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card kartu-produk border-0 shadow-sm h-100 hover-scale">
                <div class="position-relative">
                    <img src="aset/gambar/<?php echo $produk['gambar']; ?>" 
                         class="card-img-top produk-gambar" 
                         alt="<?php echo htmlspecialchars($produk['nama']); ?>">

                    <?php if ($produk['stok'] <= 0): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 px-2 py-1">Habis</span>
                    <?php endif; ?>
                </div>

                <div class="card-body d-flex flex-column">
                    <h6 class="fw-semibold text-dark mb-1"><?php echo htmlspecialchars($produk['nama']); ?></h6>
                    <p class="text-muted small mb-2"><?php echo substr($produk['deskripsi'], 0, 55); ?>...</p>
                    <p class="fw-bold text-success mb-1">Rp <?php echo number_format($produk['harga']); ?></p>
                    <p class="text-muted small mb-2">Stok: <?php echo $produk['stok']; ?></p>
                    <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" 
                       class="btn btn-sm btn-outline-primary mt-auto rounded-pill">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<!-- Styling -->
<style>
    body, h1, h2, h3, h4, h5, h6, p, a, button {
        font-family: 'Poppins', sans-serif;
    }

    .text-gradient {
        background: linear-gradient(45deg, #ff6f91, #ff9671, #ffc75f);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Tombol kategori */
    .filter-btn {
        border: 1px solid #ff9671;
        color: #ff9671;
        border-radius: 20px;
        padding: 6px 18px;
        transition: all 0.25s ease;
        font-weight: 500;
    }
    .filter-btn:hover, .filter-btn.active {
        background: #ff9671;
        color: #fff;
        box-shadow: 0 3px 10px rgba(255,150,113,0.3);
    }

    /* Gambar Produk */
    .produk-gambar {
        height: 220px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
    }

    /* Efek Hover */
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Kartu Produk */
    .kartu-produk {
        border-radius: 15px;
        overflow: hidden;
        background: #fff;
    }
</style>

<?php include 'bagian/footer.php'; ?>
