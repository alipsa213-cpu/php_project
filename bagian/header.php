<?php
include_once __DIR__ . '/fungsi.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Bunga - Flower Shop Elegan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
       body { 
    font-family: 'Poppins', sans-serif; 
    background: #fdfdfd; 
    color: #333; 
}

/* Navbar */
.navbar {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.8) !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    border-radius: 12px;
    margin: 10px auto;
    max-width: 95%;
}

.merek-navbar { 
    font-weight: 700; 
    font-size: 1.4rem;
    color: #e63946 !important; 
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.merek-navbar i {
    color: #ff6b6b;
}

/* Navbar links */
.nav-link {
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 8px;
    padding: 6px 12px !important;
}

.nav-link:hover {
    background: linear-gradient(135deg, #ff9a9e, #fecfef);
    color: #fff !important;
    transform: translateY(-2px);
}

/* Hero section */
.hero { 
    background: linear-gradient(135deg, #ffdde1 0%, #ee9ca7 100%); 
    padding: 120px 0; 
    text-align: center;
    color: #fff;
}

.hero h1 {
    font-size: 3rem;
    font-weight: 700;
}

.hero p {
    font-size: 1.2rem;
    margin-top: 15px;
}

/* Card produk */
.kartu-produk { 
    transition: all 0.35s ease; 
    border: none; 
    border-radius: 16px; 
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.kartu-produk:hover { 
    transform: translateY(-8px) scale(1.03); 
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.kartu-produk img {
    border-bottom: 4px solid #ff6b6b;
}

.btn-custom {
    background: linear-gradient(135deg, #ff9a9e, #fecfef);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px 18px;
    transition: all 0.3s ease;
}

.btn-custom:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

    </style>
</head>           
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand merek-navbar" href="index.php"><i class="fas fa-spa"></i> Toko Bunga</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="katalog.php">Katalog</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="keranjang.php">
                        <i class="fas fa-shopping-cart"></i> Keranjang (<?php echo count(ambilKeranjang($pdo)); ?>)
                    </a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="pelacakan.php">
        <i class="fas fa-box"></i> Lacak Pesanan
    </a>
</li>

            </ul>


            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>
