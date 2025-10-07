<?php 
session_start(); 
if (!isset($_SESSION['admin_id'])) { 
    header('Location: index.php'); 
    exit; 
}
include '../bagian/fungsi.php'; 

// Proses tambah promo
if (isset($_POST['tambah_promo'])) {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $diskon = (float)$_POST['diskon'];
    $gambar = $_FILES['gambar']['name'] ? $_FILES['gambar']['name'] : null;
    
    if (empty($judul) || $diskon < 0) {
        $error = "Isi field wajib dengan benar! (Judul dan diskon harus valid)";
    } else {
        if (tambahPromoBaru($pdo, $judul, $deskripsi, $diskon, $gambar)) {
            $sukses = "Promo berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan promo. Cek upload gambar.";
        }
    }
}

// Proses edit promo
if (isset($_POST['edit_promo'])) {
    $id = (int)$_POST['id'];
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $diskon = (float)$_POST['diskon'];
    $gambar = $_FILES['gambar']['name'] ? $_FILES['gambar']['name'] : null;
    
    if (perbaruiPromo($pdo, $id, $judul, $deskripsi, $diskon, $gambar)) {
        $sukses = "Promo berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate promo. Cek upload gambar.";
    }
}

// Proses hapus promo
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if (hapusPromo($pdo, $id)) {
        $sukses = "Promo berhasil dihapus!";
    } else {
        $error = "Gagal menghapus promo.";
    }
}

$promo_list = ambilSemuaPromo($pdo);
?>
<?php include 'header_admin.php'; ?>
<div class="container-fluid mt-4">
    <h1>Kelola Promo</h1>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
    <?php if (isset($sukses)): ?><div class="alert alert-success"><?php echo $sukses; ?></div><?php endif; ?>
    <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    
    <!-- Tombol Tambah Promo -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Promo Baru</button>
    
    <!-- Daftar Promo -->
    <div class="card">
        <div class="card-header"><h5>Daftar Promo (<?php echo count($promo_list); ?> Promo)</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Diskon (%)</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promo_list as $promo): ?>
                        <tr>
                            <td><?php echo $promo['id']; ?></td>
                            <td><?php echo htmlspecialchars($promo['judul']); ?></td>
                            <td><?php echo htmlspecialchars(substr($promo['deskripsi'], 0, 50)) . (strlen($promo['deskripsi']) > 50 ? '...' : ''); ?></td>
                            <td><?php echo $promo['diskon']; ?>%</td>
                            <td>
                                <?php if ($promo['gambar']): ?>
                                    <img src="../aset/gambar/<?php echo htmlspecialchars($promo['gambar']); ?>" width="50" class="img-thumbnail" alt="Gambar Promo">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $promo['id']; ?>">Edit</a>
                                <a href="?hapus=<?php echo $promo['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus promo ini? Gambar juga akan dihapus.');">Hapus</a>
                            </td>
                        </tr>
                        
                        <!-- Modal Edit Promo -->
                        <div class="modal fade" id="editModal<?php echo $promo['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Promo: <?php echo htmlspecialchars($promo['judul']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?php echo $promo['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Judul</label>
                                                <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($promo['judul']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="3"><?php echo htmlspecialchars($promo['deskripsi']); ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Diskon (%)</label>
                                                <input type="number" step="0.01" name="diskon" class="form-control" value="<?php echo $promo['diskon']; ?>" required min="0" max="100">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Gambar Baru (Opsional - akan ganti gambar lama)</label>
                                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                                <small>Gambar lama: <?php echo $promo['gambar'] ?: 'Tidak ada'; ?></small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="edit_promo" class="btn btn-warning">Update Promo</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($promo_list)): ?>
                        <tr><td colspan="6" class="text-center">Belum ada promo. Tambahkan yang pertama!</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal Tambah Promo -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Promo Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul *</label>
                            <input type="text" name="judul" class="form-control" required placeholder="Contoh: Diskon 20% Bunga Mawar">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi promo..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Diskon (%) *</label>
                            <input type="number" step="0.01" name="diskon" class="form-control" required min="0" max="100" placeholder="10.00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar (Opsional)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <small>Ukuran disarankan: 300x200 px</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_promo" class="btn btn-primary">Tambah Promo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../bagian/footer.php'; ?>
