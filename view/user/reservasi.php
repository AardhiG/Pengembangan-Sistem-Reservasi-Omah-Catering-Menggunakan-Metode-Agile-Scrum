<?php
// =================================================================
// BAGIAN LOGIKA & KONEKSI DATABASE
// =================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Ambil data reservasi + menu (Prioritas 'Baru' di atas, dilanjutkan pesanan terbaru yang sudah dicek)
$sql = "SELECT r.*, m.nama_menu, m.harga, m.gambar 
        FROM reservasi r
        JOIN menu m ON r.id_menu = m.id_menu
        ORDER BY 
            CASE WHEN r.status = 'Baru' THEN 1 ELSE 2 END ASC,
            r.tanggal DESC, 
            r.nama_reservasi ASC, 
            r.no_hp ASC, 
            r.id_reservasi DESC";
$result = $con->query($sql);
$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Ambil data menu untuk dropdown
$menu_result = $con->query("SELECT id_menu, nama_menu FROM menu");
$data1 = [];
if ($menu_result) {
    while ($menu_row = $menu_result->fetch_assoc()) {
        $data1[] = $menu_row;
    }
}

// =================================================================
// BAGIAN TAMPILAN (VIEW)
// =================================================================
require('view/template/header.php');
require('view/template/navbar.php');
require('view/template/sidebar.php');
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Data Pesanan Katering</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pesanan</h3>
                    <div class="card-tools">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                            <i class="fas fa-plus"></i> Tambah Pesanan
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <?php 
                    if (!empty($_SESSION['message'])) {
                        echo $_SESSION['message'];
                        $_SESSION['message'] = '';
                    }
                    ?>
                    <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kode Struk</th> <th>Nama Pemesan</th>
                                <th>Tanggal</th>
                                <th>No HP</th>
                                <th>Jumlah</th>
                                <th>Menu</th>
                                <th>Alamat Pengiriman</th>
                                <th>Bukti Transfer</th>
                                <th>Tanggal Pengiriman</th>
                                <th>Catatan</th>
                                <th>Harga Satuan</th>
                                <th>Ongkir</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
<?php
$groupKey = '';
$totalHarga = 0;
$i = 1;
foreach ($data as $d):
    $currentKey = $d['nama_reservasi'] . '|' . $d['tanggal'] . '|' . $d['no_hp'];

    // Menampilkan baris "Total" di awal grup baru
    if ($groupKey !== '' && $currentKey !== $groupKey):
        list($nama_group, $tanggal_group, $nohp_group) = explode('|', $groupKey);
?>
    <tr class="table-light fw-bold">
        <td colspan="12" class="text-end">Total Seluruh Pesanan (<?= htmlspecialchars($nama_group) ?>):</td> 
        <td class="text-success">Rp <?= number_format($totalHarga, 0, ',', '.'); ?></td>
        <td></td>
        <td class="text-center">
            <a href="view/user/dwldinvc.php?nama=<?= urlencode($nama_group) ?>&tanggal=<?= $tanggal_group ?>&nohp=<?= $nohp_group ?>" target="_blank" class="btn btn-sm btn-primary">
                <i class="fas fa-file-invoice"></i> Cetak Struk
            </a>
        </td>
    </tr>
<?php
        $totalHarga = 0;
    endif;

    $groupKey = $currentKey; 
    $subtotal = $d['harga'] * $d['jumlah_makanan'];
    $totalHarga += $subtotal;
?>
    <tr>
        <td class="text-primary font-weight-bold"><?= htmlspecialchars($d['kode_struk'] ?? 'Belum Ada'); ?></td>
        <td><?= htmlspecialchars($d['nama_reservasi']); ?></td>
        <td><?= htmlspecialchars($d['tanggal']); ?></td>
        <td><?= htmlspecialchars($d['no_hp']); ?></td>
        <td><?= htmlspecialchars($d['jumlah_makanan']); ?></td>
        <td><?= htmlspecialchars($d['nama_menu']); ?></td>
        <td><?= nl2br(htmlspecialchars($d['alamat_pengiriman'])); ?></td>
        <td>
            <?php if (!empty($d['bukti_transfer'])): 
                $img_path = "http://localhost/wonoboga_invoice_BAR/view/wonoboga/" . $d['bukti_transfer'];
            ?>
                <a href="<?= htmlspecialchars($img_path); ?>" target="_blank">
                    <img src="<?= htmlspecialchars($img_path); ?>" width="100px" alt="Bukti TF">
                </a>
            <?php else: ?>
                <span class="text-muted small">Belum Upload</span>
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($d['datetime_pengiriman'] ?? ''); ?></td>
        <td><?= nl2br(htmlspecialchars($d['catatan'])); ?></td>
        <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
        <td>Rp <?= number_format($d['ongkir'], 0, ',', '.'); ?></td>
        <td>Rp <?= number_format($d['total_bayar'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($d['status']); ?></td>

        <td class="text-center">
            <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal<?= $i; ?>"><i class="fas fa-edit"></i></button>
            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal<?= $i; ?>"><i class="fas fa-trash"></i></button>
        </td>
    </tr>

    <div class="modal fade" id="editModal<?= $i; ?>">
        <div class="modal-dialog">
            <form method="POST" action="admin.php?edit_reservasi" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pesanan</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_reservasi" value="<?= $d['id_reservasi']; ?>">
                        <div class="form-group mb-3"><label>Nama Pemesan</label><input type="text" name="nama_reservasi" class="form-control" value="<?= htmlspecialchars($d['nama_reservasi']); ?>" required></div>
                        <div class="form-group mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($d['tanggal']); ?>" required></div>
                        <div class="form-group mb-3"><label>Menu</label>
                            <select name="id_menu" class="form-control" required>
                                <?php foreach ($data1 as $m): ?>
                                    <option value="<?= $m['id_menu']; ?>" <?= ($m['id_menu'] == $d['id_menu']) ? 'selected' : ''; ?>><?= htmlspecialchars($m['nama_menu']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($d['no_hp']); ?>" required></div>
                        <div class="form-group mb-3"><label>Jumlah Makanan</label><input type="number" name="jumlah_makanan" class="form-control" value="<?= htmlspecialchars($d['jumlah_makanan']); ?>" required></div>
                        <div class="form-group mb-3"><label>Ongkir</label><input type="number" name="ongkir" class="form-control" value="<?= htmlspecialchars($d['ongkir']); ?>" required></div>
                        <div class="form-group mb-3"><label>Total Bayar</label><input type="number" name="total_bayar" class="form-control" value="<?= htmlspecialchars($d['total_bayar']); ?>" required></div>
                        <div class="form-group mb-3"><label>Alamat Pengiriman</label><textarea name="alamat_pengiriman" class="form-control" rows="3" required><?= htmlspecialchars($d['alamat_pengiriman']); ?></textarea></div>
                        <div class="form-group mb-3">
                            <label>Bukti Transfer</label><br>
                            <?php if (!empty($d['bukti_transfer'])): ?>
                                <img src="assets/img/transfer/<?= htmlspecialchars($d['bukti_transfer']); ?>" style="max-width: 100%; border-radius: 8px; margin-bottom: 10px;">
                            <?php else: ?><small class="text-muted">Belum ada bukti transfer.</small><?php endif; ?>
                            <input type="file" name="bukti_transfer" class="form-control">
                        </div>
                        <div class="form-group mb-3"><label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Sedang Di Proses" <?= ($d['status']=='Sedang Di Proses')?'selected':''; ?>>Sedang Di Proses</option>
                                <option value="Sedang Diantar" <?= ($d['status']=='Sedang Diantar')?'selected':''; ?>>Sedang Diantar</option>
                                <option value="Pesanan Selesai" <?= ($d['status']=='Pesanan Selesai')?'selected':''; ?>>Pesanan Selesai</option>
                                <option value="Cancelled" <?= ($d['status']=='Cancelled')?'selected':''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteModal<?= $i; ?>">
        <div class="modal-dialog">
            <form method="post" action="admin.php?delete_reservasi">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Konfirmasi Hapus</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                    <div class="modal-body">Yakin ingin menghapus pesanan a/n <strong><?= htmlspecialchars($d['nama_reservasi']); ?></strong>?</div>
                    <div class="modal-footer">
                        <input type="hidden" name="del" value="<?= $d['id_reservasi']; ?>">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<?php
$i++;
endforeach;

// Menutup grup data terakhir
if (!empty($groupKey)):
    list($nama_group, $tanggal_group, $nohp_group) = explode('|', $groupKey);
?>
    <tr class="table-light fw-bold">
        <td colspan="12" class="text-end">Total Seluruh Pesanan (<?= htmlspecialchars($nama_group) ?>):</td>
        <td class="text-success">Rp <?= number_format($totalHarga, 0, ',', '.'); ?></td>
        <td></td>
        <td class="text-center">
            <a href="view/user/dwldinvc.php?nama=<?= urlencode($nama_group) ?>&tanggal=<?= $tanggal_group ?>&nohp=<?= $nohp_group ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fas fa-file-invoice"></i> Cetak Struk</a>
        </td>
    </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form method="POST" action="admin.php?add_reservasi" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Pesanan</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                <div class="modal-body">
                    <div class="form-group mb-3"><label>Nama Pemesan</label><input type="text" name="nama_reservasi" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Menu</label>
                        <select name="id_menu" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Menu --</option>
                            <?php foreach ($data1 as $m): ?>
                                <option value="<?= $m['id_menu']; ?>"><?= htmlspecialchars($m['nama_menu']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mb-3"><label>Jumlah Makanan</label><input type="number" name="jumlah_makanan" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Ongkir</label><input type="number" name="ongkir" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Total Bayar</label><input type="number" name="total_bayar" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Alamat Pengiriman</label><textarea name="alamat_pengiriman" class="form-control" rows="3" required></textarea></div>
                    <div class="form-group mb-3"><label>Tanggal Pengiriman</label><input type="date" name="tanggal_pengiriman" class="form-control" required></div>
                    <div class="form-group mb-3"><label>Catatan</label><textarea name="catatan" class="form-control" rows="3"></textarea></div>
                    <div class="form-group mb-3"><label>Bukti Transfer (Opsional)</label><input type="file" name="bukti_transfer" class="form-control"></div>
                    <div class="form-group mb-3"><label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Finished">Finished</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
            </div>
        </form>
    </div>
</div>

<?php require('view/template/footer.php'); ?>