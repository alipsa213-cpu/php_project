<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 
?>

<!-- Fonts & Styling -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    color: #444;
    background-color: #fff;
}
h1, h2, h5 {
    font-family: 'Playfair Display', serif;
}
.btn {
    font-weight: 600;
    transition: 0.3s ease;
}
.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Samakan ukuran gambar produk dengan katalog */
.kartu-produk img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px 10px 0 0;
}

.kartu-produk:hover img {
    transform: scale(1.05);
}
</style>

<!-- Hero Section -->
<div class="hero d-flex align-items-center text-center text-white" 
    style="min-height: 70vh; background: linear-gradient(135deg, rgba(238,156,167,0.9), rgba(255,221,225,0.9)), url('aset/gambar/dabi.jpeg') center/cover no-repeat;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Selamat Datang di <span class="text-warning">Toko Bunga Indah</span></h1>
        <p class="lead fs-4 mb-4">Bunga segar & hadiah elegan untuk setiap momen spesial Anda ✨</p>
        <a href="katalog.php" class="btn btn-light btn-lg shadow rounded-pill px-5">Belanja Sekarang</a>
    </div>
</div>

<!-- Promo Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">🌸 Promo Spesial 🌸</h2>
        <div class="row g-4">
            <?php foreach (ambilPromo($pdo) as $promo): ?>
            <div class="col-md-4">
                <div class="card shadow border-0 h-100 rounded-4 overflow-hidden">
                    <img src="aset/gambar/<?php echo $promo['gambar']; ?>" class="card-img-top" alt="<?php echo $promo['judul']; ?>">
                    <div class="card-body text-center">
                        <h5 class="fw-bold"><?php echo $promo['judul']; ?></h5>
                        <p class="text-muted"><?php echo $promo['deskripsi']; ?></p>
                        <span class="badge bg-danger fs-6">Diskon <?php echo $promo['diskon']; ?>%</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Terbaru -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">✨ Produk Terbaru ✨</h2>
        <div class="row g-4">
            <?php foreach (ambilProdukTerbaru($pdo) as $produk): ?>
            <div class="col-md-3">
                <div class="card kartu-produk border-0 shadow-lg h-100 rounded-4 overflow-hidden">
                    <div class="position-relative">
                        <img src="aset/gambar/<?php echo $produk['gambar']; ?>" class="card-img-top" alt="<?php echo $produk['nama']; ?>">
                        <span class="badge bg-success position-absolute top-0 end-0 m-2">Baru</span>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold"><?php echo $produk['nama']; ?></h5>
                        <p class="text-muted small"><?php echo substr($produk['deskripsi'], 0, 50); ?>...</p>
                        <p class="fw-bold text-success fs-5">Rp <?php echo number_format($produk['harga']); ?></p>
                        <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" class="btn btn-outline-primary rounded-pill px-4">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Terlaris -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">🔥 Produk Terlaris 🔥</h2>
        <div class="row g-4">
            <?php foreach (ambilProdukTerlaris($pdo) as $produk): ?>
            <div class="col-md-3">
                <div class="card kartu-produk border-0 shadow h-100 rounded-4 overflow-hidden">
                    <div class="position-relative">
                        <img src="aset/gambar/<?php echo $produk['gambar']; ?>" class="card-img-top" alt="<?php echo $produk['nama']; ?>">
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">Terlaris</span>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold"><?php echo $produk['nama']; ?></h5>
                        <p class="text-muted small"><?php echo substr($produk['deskripsi'], 0, 50); ?>...</p>
                        <p class="fw-bold text-success fs-5">Rp <?php echo number_format($produk['harga']); ?></p>
                        <small class="text-muted d-block mb-2">Terjual: <?php echo $produk['jumlah_terjual']; ?> pcs</small>
                        <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" class="btn btn-outline-dark rounded-pill px-4">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">💬 Apa Kata Pelanggan Kami</h2>
        <div class="row g-4">
            <?php 
            $testimoni = [
                ["nama"=>"Rina Nose", "teks"=>"Bunganya segar banget dan pengirimannya cepat!", "gambar"=>"Rina Nose.jpeg", "rating"=>5],
                ["nama"=>"Ariel Noah", "teks"=>"Pelayanan ramah dan hasil buketnya indah.", "gambar"=>"ariel.jpeg", "rating"=>4],
                ["nama"=>"Raffi Ahmad", "teks"=>"Harga terjangkau, cocok buat hadiah ulang tahun.", "gambar"=>"rafi.jpeg", "rating"=>5],
            ];
            foreach($testimoni as $t): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                    <img src="aset/gambar/<?php echo $t['gambar']; ?>" class="rounded-circle mb-3" width="80" height="80" alt="">
                    <p class="fst-italic text-muted">"<?php echo $t['teks']; ?>"</p>
                    <div class="text-warning mb-2">
                        <?php for($i=0; $i<$t['rating']; $i++) echo '⭐'; ?>
                    </div>
                    <h6 class="fw-bold text-dark mb-0"><?php echo $t['nama']; ?></h6>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 text-center text-white" style="background: linear-gradient(135deg, #f6a8c4, #fddde6);">
    <div class="container">
        <h2 class="fw-bold mb-3">Dapatkan Info Promo Terbaru!</h2>
        <p class="mb-4 fs-5">Langganan newsletter kami dan jangan lewatkan diskon menarik 🌸</p>
        <form class="row justify-content-center">
            <div class="col-md-5 mb-3">
                <input type="email" class="form-control form-control-lg rounded-pill" placeholder="Masukkan email Anda" required>
            </div>
            <div class="col-md-2 mb-3">
                <button class="btn btn-light btn-lg rounded-pill w-100">Langganan</button>
            </div>
        </form>
    </div>
</section>

<?php include 'bagian/footer.php'; ?>
