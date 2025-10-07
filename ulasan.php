<?php
// ulasan.php
// letakkan di root project (atau sesuaikan include path)
include 'bagian/header.php';
include 'bagian/fungsi.php';

// jika koneksi belum tersedia coba include file koneksi
if (!isset($pdo) && !isset($koneksi)) {
    if (file_exists('bagian/koneksi.php')) {
        include 'bagian/koneksi.php';
    } elseif (file_exists('koneksi.php')) {
        include 'koneksi.php';
    }
}

// ambil id produk dari URL
$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

// proses form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim'])) {
    $nama = trim($_POST['nama'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    if ($id_pesanan <= 0) {
        $error = "Produk tidak dikenali.";
    } elseif ($nama === '' || $rating < 1 || $rating > 5 || $komentar === '') {
        $error = "Silakan isi semua kolom dengan benar.";
    } else {
        // pilih metode sesuai koneksi yang tersedia
        if (isset($pdo) && $pdo instanceof PDO) {
            $stmt = $pdo->prepare("INSERT INTO ulasan (id_pesanan, nama_pengguna, rating, komentar, dibuat_pada) VALUES (:id, :nama, :rating, :komentar, NOW())");
            $stmt->execute([
                ':id' => $id_pesanan,
                ':nama' => $nama,
                ':rating' => $rating,
                ':komentar' => $komentar
            ]);
        } elseif (isset($koneksi)) {
            $n = mysqli_real_escape_string($koneksi, $nama);
            $c = mysqli_real_escape_string($koneksi, $komentar);
            $r = (int)$rating;
            $sql = "INSERT INTO ulasan (id_pesanan, nama_pengguna, rating, komentar, dibuat_pada) VALUES ('$id_pesanan', '$n', '$r', '$c', NOW())";
            mysqli_query($koneksi, $sql);
        } else {
            $error = "Tidak ada koneksi database. Periksa file koneksi.";
        }

        if ($error === '') {
            // redirect supaya refresh tidak mengirim ulang form
            header("Location: ulasan.php?id=" . $id_pesanan);
            exit;
        }
    }
}

// ambil daftar ulasan untuk produk
$ulasan = [];
if ($id_pesanan > 0) {
    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare("SELECT * FROM ulasan WHERE id_pesanan = :id ORDER BY dibuat_pada DESC");
        $stmt->execute([':id' => $id_pesanan]);
        $ulasan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif (isset($koneksi)) {
        $res = mysqli_query($koneksi, "SELECT * FROM ulasan WHERE id_pesanan = '$id_pesanan' ORDER BY dibuat_pada DESC");
        while ($row = mysqli_fetch_assoc($res)) {
            $ulasan[] = $row;
        }
    }
}
?>

<div class="container my-5">
    <h3 class="mb-4">💬 Ulasan Pelanggan</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Form tambah ulasan -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="POST" action="ulasan.php?id=<?php echo $id_pesanan; ?>">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Anda</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="1">⭐</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Komentar</label>
                        <textarea name="komentar" class="form-control" rows="2" required></textarea>
                    </div>
                </div>
                <button type="submit" name="kirim" class="btn btn-success">Kirim Ulasan</button>
            </form>
        </div>
    </div>

    <!-- Daftar ulasan -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Ulasan Terbaru</h5>

            <?php if (empty($ulasan)): ?>
                <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
            <?php else: ?>
                <?php foreach ($ulasan as $u): ?>
                    <div class="border-bottom pb-3 mb-3">
                        <strong><?php echo htmlspecialchars($u['nama_pengguna']); ?></strong>
                        <span class="text-warning">(<?php echo str_repeat('⭐', (int)$u['rating']); ?>)</span><br>
                        <small class="text-muted"><?php echo htmlspecialchars($u['dibuat_pada']); ?></small>
                        <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($u['komentar'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'bagian/footer.php'; ?>
