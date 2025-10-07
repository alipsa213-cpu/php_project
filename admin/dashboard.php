<?php 
session_start(); 
if (!isset($_SESSION['admin_id'])) { 
    header('Location: index.php'); 
    exit; 
}
include '../bagian/fungsi.php'; 

// Ambil data statistik
$jumlah_pesanan = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$pesanan_pending = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'pending'")->fetchColumn();
$jumlah_produk = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$stok_rendah = $pdo->query("SELECT COUNT(*) FROM produk WHERE stok < 5")->fetchColumn();
?>

<?php include 'header_admin.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Toko Bunga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(160deg, #fce4ec 0%, #e1bee7 100%);
        }
        h1 {
            font-weight: 700;
            color: #6a1b9a;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }
        .card-icon {
            font-size: 48px;
            opacity: 0.85;
        }
        .bg-gradient-pink { background: linear-gradient(45deg, #f48fb1, #f8bbd0); }
        .bg-gradient-purple { background: linear-gradient(45deg, #9575cd, #b39ddb); }
        .bg-gradient-blue { background: linear-gradient(45deg, #64b5f6, #90caf9); }
        .bg-gradient-yellow { background: linear-gradient(45deg, #ffd54f, #ffe082); color: #333; }
        .welcome-box {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .btn-custom {
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
        }
        footer {
            text-align: center;
            margin-top: 50px;
            color: #5e35b1;
            font-size: 14px;
            background: rgba(255,255,255,0.2);
            padding: 15px 0;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        @media (max-width: 768px) {
            .card-icon { font-size: 36px; }
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Welcome Box -->
    <div class="welcome-box text-center text-dark">
        <h1 class="mb-2">🌸 Dashboard Admin Toko Bunga 🌸</h1>
        <p>Selamat datang, <strong><?php echo $_SESSION['admin_nama'] ?? 'Admin'; ?></strong>! 🌷</p>
        <div class="mt-3">
            <a href="../index.php" class="btn btn-outline-success btn-custom me-2">
                <i class="bi bi-shop-window"></i> Kembali ke Toko
            </a>
            <a href="keluar.php" class="btn btn-outline-danger btn-custom">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-gradient-purple p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-cart-check-fill card-icon me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Total Pesanan</h5>
                        <h3><?php echo $jumlah_pesanan; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-gradient-pink p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-hourglass-split card-icon me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Pesanan Pending</h5>
                        <h3><?php echo $pesanan_pending; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-gradient-blue p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-flower1 card-icon me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Jumlah Produk</h5>
                        <h3><?php echo $jumlah_produk; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-dark bg-gradient-yellow p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill card-icon me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-0">Stok Rendah</h5>
                        <h3><?php echo $stok_rendah; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Navigasi -->
    <div class="row g-3 mt-4">
        <div class="col-md-4">
            <a href="kelola_produk.php" class="btn btn-success btn-lg w-100 btn-custom">
                <i class="bi bi-basket"></i> Kelola Produk
            </a>
        </div>
        <div class="col-md-4">
            <a href="kelola_pesanan.php" class="btn btn-info btn-lg w-100 btn-custom text-white">
                <i class="bi bi-clipboard-check"></i> Kelola Pesanan
            </a>
        </div>
        <div class="col-md-4">
            <a href="kelola_promo.php" class="btn btn-warning btn-lg w-100 btn-custom text-dark">
                <i class="bi bi-tags-fill"></i> Kelola Promo
            </a>
        </div>
    </div>

</div>

<footer>
    &copy; <?php echo date('Y'); ?> Toko Bunga Cantik | Dashboard Admin 🌸
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
