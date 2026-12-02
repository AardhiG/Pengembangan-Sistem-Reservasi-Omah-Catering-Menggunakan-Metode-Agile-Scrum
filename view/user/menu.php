<?php
// =================================================================
// BAGIAN LOGIKA & KONEKSI DATABASE
// =================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// KONEKSI DATABASE
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi ke database gagal: " . $con->connect_error);
}

// 1. Query untuk mengambil semua data dari tabel menu
$sql = "SELECT id_menu, nama_menu, gambar, harga, deskripsi FROM menu";
$result = $con->query($sql);

// 2. Masukkan hasil query ke dalam variabel $data
$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
} else {
    // Menambahkan penanganan jika query gagal
    die("Error dalam menjalankan query: " . $con->error);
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
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0"><?=$title ?? 'Manajemen Menu'?></h1>
        </div><div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active"><?=$title ?? 'Menu'?></li>
          </ol>
        </div></div></div></div>
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-book-open mr-1"></i>
            Daftar Menu
          </h3>
          <div class="card-tools">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addMenuModal">
              <i class="fas fa-plus"></i> Tambah Menu
            </button>
          </div>
        </div>
        <div class="card-body">
          <?php if(isset($_SESSION['message']) && $_SESSION['message']!=''){echo $_SESSION['message'];$_SESSION['message']='';} ?>
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Nama Menu</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
                foreach($data as $d){?>
                  <tr>
                    <td><?= htmlspecialchars($d['nama_menu'])?></td>
                    
                    <td><?= nl2br(htmlspecialchars($d['deskripsi']))?></td>
                    <td><img src="uploads/<?= htmlspecialchars($d['gambar'])?>" width="100px" alt="<?= htmlspecialchars($d['nama_menu'])?>"></td>
                    
                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal<?=$i;?>"><i class="fas fa-edit"></i></button>
                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal<?=$i;?>"><i class="fas fa-trash"></i></button>
                    </td>
                  </tr>
                  
                  <div class="modal fade" id="deleteModal<?=$i;?>">
                    <div class="modal-dialog">
                      <form method="post" action="admin.php?delete_menu">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Hapus Data Menu</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                          </div>
                          <div class="modal-body">
                            Apakah Anda yakin ingin menghapus menu "<strong><?= htmlspecialchars($d['nama_menu']) ?></strong>"?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <input type="hidden" value="<?= $d['id_menu']; ?>" name="del">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>

                  <div class="modal fade" id="editModal<?=$i;?>">
                    <div class="modal-dialog">
                      <form method="post" action="admin.php?edit_menu" enctype="multipart/form-data">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Edit Data Menu</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                          </div>
                          <div class="modal-body">
                            <div class="form-group mb-3">
                              <label>Nama Menu</label>
                              <input type="text" name="nama_menu" class="form-control" value="<?= htmlspecialchars($d['nama_menu'])?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($d['deskripsi'])?></textarea>
                            </div>
                            <div class="form-group mb-3">
                               <label>Gambar</label><br>
                               <img src="uploads/<?= htmlspecialchars($d['gambar'])?>" width="100px" class="mb-2">
                               <input type="file" name="gambar" class="form-control">
                               <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                            </div>
                            <div class="form-group mb-3">
                              <label>Harga</label>
                              <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars($d['harga'])?>" required>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <input type="hidden" value="<?= $d['id_menu']; ?>" name="id_menu">
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
              <?php $i++; } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="addMenuModal">
  <div class="modal-dialog">
    <form method="post" action="admin.php?add_menu" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Menu</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group mb-3">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Isi deskripsi singkat menu..."></textarea>
          </div>
          <div class="form-group mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Contoh: 25000" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php
  require('view/template/footer.php');
?>