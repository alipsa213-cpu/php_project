<?php 
session_start(); 
include '../konfigurasi/database.php'; 

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if (isset($_POST['masuk'])) {
    $nama_pengguna = trim($_POST['nama_pengguna']);
    $kata_sandi = trim($_POST['kata_sandi']);
    
    // Cek sederhana tanpa hash (hanya untuk testing)
    if ($nama_pengguna === 'admin' && $kata_sandi === 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_nama'] = 'Admin Toko Bunga';
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Nama pengguna atau kata sandi salah! (Coba: admin / admin123)";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Toko Bunga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fce1f3, #e6ccff);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            backdrop-filter: blur(6px);
        }
        .card-header {
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            background: linear-gradient(90deg, #b388eb, #f78fb3);
        }
        .btn-primary {
            background: linear-gradient(90deg, #b388eb, #f78fb3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #a678e2, #f56ba0);
        }
        .btn-outline-secondary {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-center text-white">
                        <h4 class="mb-0">Login Admin Toko Bunga</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Nama Pengguna</label>
                                <input type="text" name="nama_pengguna" class="form-control" placeholder="Masukkan nama pengguna" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kata Sandi</label>
                                <input type="password" name="kata_sandi" class="form-control" placeholder="Masukkan kata sandi" required>
                            </div>
                            <button type="submit" name="masuk" class="btn btn-primary w-100 mb-3">Masuk</button>
                        </form>

                        <!-- Tombol Kembali ke Toko -->
                        <a href="../index.php" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left-circle"></i> Kembali ke Halaman Toko
                        </a>

                        <div class="text-center mt-3 small text-muted">
                            (Gunakan: admin / admin123 untuk testing)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
