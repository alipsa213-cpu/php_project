<?php 
include 'bagian/header.php'; 
include 'bagian/fungsi.php'; 

$keranjang_list = ambilKeranjang($pdo);

// Proses update/hapus
if (isset($_POST['perbarui'])) {
    foreach ($_POST['jumlah'] as $id_keranjang => $jumlah) {
        if ($jumlah > 0) perbaruiItemKeranjang($pdo, $id_keranjang, $jumlah);
        else hapusDariKeranjang($pdo, $id_keranjang);
    }
    header('Location: keranjang.php'); // Refresh
    exit;
}

if (isset($_POST['hapus'])) {
    hapusDariKeranjang($pdo, $_POST['hapus']);
    header('Location: keranjang.php');
    exit;
}

$total = 0; 
?>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<div class="container my-5" style="font-family: 'Poppins', sans-serif;">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gradient">🛒 Keranjang Belanja</h2>
        <p class="text-muted">Kelola produk sebelum melanjutkan ke checkout</p>
    </div>

    <?php if (empty($keranjang_list)): ?>
        <div class="alert alert-warning text-center shadow-sm rounded-3 py-4">
            <i class="bi bi-cart-x fs-1 text-danger"></i>
            <h5 class="mt-3">Keranjang kamu masih kosong</h5>
            <p><a href="katalog.php" class="btn btn-outline-primary mt-2 rounded-pill">Lihat Produk</a></p>
        </div>
    <?php else: ?>
    <form method="POST">
        <div class="table-responsive shadow-sm rounded-4">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang_list as $item): 
                        $subtotal = $item['harga'] * $item['jumlah']; 
                        $total += $subtotal;
                    ?>
                    <tr class="text-center">
                        <td>
                            <img src="aset/gambar/<?php echo $item['gambar']; ?>" 
                                 alt="<?php echo htmlspecialchars($item['nama']); ?>" 
                                 class="rounded shadow-sm" 
                                 style="width: 70px; height: 70px; object-fit: cover;">
                        </td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($item['nama']); ?></td>
                        <td class="text-success">Rp <?php echo number_format($item['harga']); ?></td>
                        <td>
                            <input type="number" 
                                   name="jumlah[<?php echo $item['id']; ?>]" 
                                   value="<?php echo $item['jumlah']; ?>" 
                                   class="form-control mx-auto text-center" 
                                   style="width: 80px;" 
                                   min="1">
                        </td>
                        <td class="fw-bold">Rp <?php echo number_format($subtotal); ?></td>
                        <td>
                            <button type="submit" name="hapus" value="<?php echo $item['id']; ?>" 
                                    class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="return confirm('Hapus produk ini dari keranjang?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4 align-items-center">
            <div class="col-md-6">
                <button type="submit" name="perbarui" class="btn btn-warning text-white rounded-pill px-4 shadow-sm">
                    <i class="bi bi-arrow-repeat"></i> Perbarui Keranjang
                </button>
            </div>
            <div class="col-md-6 text-end">
                <h4 class="fw-bold mb-3">Total: <span class="text-success">Rp <?php echo number_format($total); ?></span></h4>
                <a href="checkout.php" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="bi bi-credit-card"></i> Lanjut ke Checkout
                </a>
            </div>
        </div>
    </form>
    <?php endif; ?>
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

    table thead th {
        background: #fff5f0;
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: #fff9f7;
    }

    .btn-outline-danger:hover {
        background-color: #ff6f91;
        border-color: #ff6f91;
        color: white;
    }

    .btn-warning {
        background-color: #ff9671;
        border: none;
    }
    .btn-warning:hover {
        background-color: #ff835b;
    }
</style>

<?php include 'bagian/footer.php'; ?>
