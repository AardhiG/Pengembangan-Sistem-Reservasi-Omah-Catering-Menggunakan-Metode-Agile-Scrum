<?php
// ============================================================
// BAGIAN LOGIKA & KONEKSI DATABASE
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi ke database
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Ambil data pelanggan
$sql = "SELECT id_pelanggan, nama_pelanggan, email, no_hp, alamat FROM pelanggan ORDER BY id_pelanggan DESC";
$result = $con->query($sql);

// Simpan hasil ke array
$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
} else {
    die("Query gagal: " . $con->error);
}

// ============================================================
// BAGIAN TAMPILAN
// ============================================================
require('view/template/header.php');
require('view/template/navbar.php');
require('view/template/sidebar.php');
?>

<div class="content-wrapper">
  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0"><i class="fas fa-users"></i> Data Pelanggan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Data Pelanggan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Konten Utama -->
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user mr-1"></i>
            Daftar Pelanggan
          </h3>
          <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 200px;">
              <input type="text" id="searchInput" class="form-control float-right" placeholder="Cari pelanggan...">
              <div class="input-group-append">
                <button type="button" class="btn btn-default"><i class="fas fa-search"></i></button>
              </div>
            </div>
          </div>
        </div>

        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped">
            <thead class="text-center">
              <tr>
                <th style="width: 60px;">ID</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
              </tr>
            </thead>
            <tbody id="pelangganTable">
              <?php if (count($data) > 0): ?>
                <?php foreach ($data as $d): ?>
                  <tr>
                    <td class="text-center"><?= htmlspecialchars($d['id_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($d['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($d['email']) ?></td>
                    <td><?= htmlspecialchars($d['no_hp']) ?></td>
                    <td><?= htmlspecialchars($d['alamat']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center text-muted">Belum ada data pelanggan.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
require('view/template/footer.php');
?>

<!-- Script Pencarian -->
<script>
  document.getElementById("searchInput").addEventListener("keyup", function() {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll("#pelangganTable tr");
      rows.forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(filter) ? "" : "none";
      });
  });
</script>
