<?php 
session_start(); 
if (!isset($_SESSION['admin_id'])) { 
    header('Location: index.php'); 
    exit; 
}
include '../bagian/fungsi.php'; 
// Proses update status pesanan
if (isset($_POST['perbarui_status'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $status_baru = $_POST['status'];
    if (perbaruiStatusPesanan($pdo, $id_pesanan, $status_baru)) {
        $sukses = "Status pesanan berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui status.";
    }
}

$pesanan_list = ambilSemuaPesanan($pdo);
?>
<?php include 'header_admin.php'; ?>
<div class="container-fluid mt-4">
    <h1>Kelola Pesanan</h1>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
    <?php if (isset($sukses)): ?><div class="alert alert-success"><?php echo $sukses; ?></div><?php endif; ?>
    <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    
    <!-- Daftar Pesanan -->
    <div class="card">
        <div class="card-header"><h5>Daftar Pesanan (<?php echo count($pesanan_list); ?> Pesanan)</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Pelacakan</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesanan_list as $pesanan): ?>
                        <tr>
                            <td><?php echo $pesanan['id_pelacakan']; ?></td>
                            <td><?php echo $pesanan['nama_pengguna']; ?></td>
                            <td><?php echo substr($pesanan['alamat'], 0, 20); ?>...</td>
                            <td><?php echo $pesanan['telepon']; ?></td>
                            <td>Rp <?php echo number_format($pesanan['total']); ?></td>
                            <td><?php echo ucfirst($pesanan['metode_pembayaran']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $pesanan['status'] == 'pending' ? 'warning' : 
                                         ($pesanan['status'] == 'diproses' ? 'info' : 
                                         ($pesanan['status'] == 'dikirim' ? 'primary' : 'success')); 
                                ?>">
                                    <?php echo ucfirst($pesanan['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $pesanan['dibuat_pada']; ?></td>
                            <td>
                                <!-- Form Update Status -->
                                <form method="POST" style="display: inline;" class="d-inline">
                                    <input type="hidden" name="id_pesanan" value="<?php echo $pesanan['id']; ?>">
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <option value="pending" <?php echo $pesanan['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="diproses" <?php echo $pesanan['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                        <option value="dikirim" <?php echo $pesanan['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                        <option value="sampai" <?php echo $pesanan['status'] == 'sampai' ? 'selected' : ''; ?>>Sampai</option>
                                    </select>
                                    <button type="submit" name="perbarui_status" class="btn btn-sm btn-outline-primary">Update</button>
                                </form>
                                <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $pesanan['id']; ?>">Detail</a>
                            </td>
                        </tr>
                        
                        <!-- Modal Detail Pesanan -->
                        <div class="modal fade" id="detailModal<?php echo $pesanan['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Pesanan <?php echo $pesanan['id_pelacakan']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Nama:</strong> <?php echo $pesanan['nama_pengguna']; ?></p>
                                        <p><strong>Alamat:</strong> <?php echo $pesanan['alamat']; ?></p>
                                        <p><strong>Telepon:</strong> <?php echo $pesanan['telepon']; ?></p>
                                        <p><strong>Total:</strong> Rp <?php echo number_format($pesanan['total']); ?></p>
                                        <p><strong>Metode:</strong> <?php echo ucfirst($pesanan['metode_pembayaran']); ?></p>
                                        <p><strong>Status:</strong> <?php echo ucfirst($pesanan['status']); ?></p>
                                        
                                        <!-- Detail Item -->
                                        <h6>Produk yang Dipesan:</h6>
                                        <?php 
                                        $detail = $pdo->prepare("SELECT od.*, p.nama FROM detail_pesanan od JOIN produk p ON od.id_produk = p.id WHERE od.id_pesanan = ?");
                                        $detail->execute([$pesanan['id']]);
                                        foreach ($detail->fetchAll() as $item): ?>
                                        <p>- <?php echo $item['nama']; ?> (x<?php echo $item['jumlah']; ?>) - Rp <?php echo number_format($item['harga'] * $item['jumlah']); ?></p>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../bagian/footer.php'; ?>
