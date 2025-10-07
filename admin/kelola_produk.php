<?php 
session_start(); 
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
include '../bagian/fungsi.php'; 

// Proses tambah produk
if (isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $gambar = $_FILES['gambar']['name'];
    if (tambahProdukBaru($pdo, $nama, $deskripsi, $harga, $stok, $gambar, $id_kategori)) {
        $sukses = "Produk berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan produk. Periksa upload gambar.";
    }
}

// Proses edit produk
if (isset($_POST['edit_produk'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $gambar = isset($_FILES['gambar']['name']) && !empty($_FILES['gambar']['name']) ? $_FILES['gambar']['name'] : null;
    if (perbaruiProduk($pdo, $id, $nama, $deskripsi, $harga, $stok, $gambar, $id_kategori)) {
        $sukses = "Produk berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui produk.";
    }
}

// Proses hapus
if (isset($_GET['hapus'])) {
    if (hapusProduk($pdo, $_GET['hapus'])) {
        $sukses = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk.";
    }
    header('Location: kelola_produk.php');
}

// Ambil data untuk edit (jika ada ID edit)
$edit_produk = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([$id_edit]);
    $edit_produk = $stmt->fetch();
}

$produk_list = ambilSemuaProduk($pdo);
$kategori_list = ambilKategori($pdo);
?>
<?php include 'header_admin.php'; ?>
<div class="container-fluid mt-4">
    <h1>Kelola Produk</h1>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
    <?php if (isset($sukses)): ?><div class="alert alert-success"><?php echo $sukses; ?></div><?php endif; ?>
    <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    
    <!-- Form Tambah/Edit Produk -->
    <div class="card mb-4">
        <div class="card-header">
            <h5><?php echo $edit_produk ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" autocomplete="off">
                <?php if ($edit_produk): ?>
                <input type="hidden" name="id" value="<?php echo $edit_produk['id']; ?>">
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $edit_produk['nama'] ?? ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" required><?php echo $edit_produk['deskripsi'] ?? ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?php echo $edit_produk['harga'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?php echo $edit_produk['stok'] ?? ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control" required>
                                <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>" <?php echo ($edit_produk && $edit_produk['id_kategori'] == $kat['id']) ? 'selected' : ''; ?>><?php echo $kat['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Gambar Produk <?php echo $edit_produk ? '(Kosongkan jika tidak ganti)' : ''; ?></label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" <?php echo !$edit_produk ? 'required' : ''; ?>>
                            <?php if ($edit_produk): ?>
                            <small>Gambar saat ini: <img src="../aset/gambar/<?php echo $edit_produk['gambar']; ?>" width="50" alt=""></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <button type="submit" name="<?php echo $edit_produk ? 'edit_produk' : 'tambah_produk'; ?>" class="btn btn-<?php echo $edit_produk ? 'warning' : 'success'; ?>">
                    <?php echo $edit_produk ? 'Perbarui Produk' : 'Tambah Produk'; ?>
                </button>
                <?php if ($edit_produk): ?>
                <a href="kelola_produk.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <!-- Daftar Produk -->
    <div class="card">
        <div class="card-header"><h5>Daftar Produk (<?php echo count($produk_list); ?> Produk)</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produk_list as $produk): ?>
                        <tr>
                            <td><img src="../aset/gambar/<?php echo $produk['gambar']; ?>" width="50" alt="<?php echo $produk['nama']; ?>" class="img-thumbnail"></td>
                            <td><?php echo $produk['nama']; ?></td>
                            <td><?php echo substr($produk['deskripsi'], 0, 30); ?>...</td>
                            <td>Rp <?php echo number_format($produk['harga']); ?></td>
                            <td>
                                <span class="badge <?php echo $produk['stok'] < 5 ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $produk['stok']; ?>
                                </span>
                            </td>
                            <td><?php echo $produk['kategori']; ?></td>
                            <td>
                                <a href="?edit=<?php echo $produk['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?hapus=<?php echo $produk['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../bagian/footer.php'; ?>