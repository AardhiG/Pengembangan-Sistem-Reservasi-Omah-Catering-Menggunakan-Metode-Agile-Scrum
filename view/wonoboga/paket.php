<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Waktu timeout = 15 menit
$timeout = 900;

// Jika sudah login
if (isset($_SESSION['username'])) {

    // Cek last activity
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > $timeout) {
            session_unset();
            session_destroy();
            header("Location: loginp.php?message=timeout");
            exit();
        }
    }

    // Update waktu aktivitas
    $_SESSION['last_activity'] = time();

//} else {
    // Jika belum login tapi akses halaman
   // header("Location: loginp.php");
   // exit();
}
// CEK LOGIN KHUSUS HALAMAN INI (opsional, kalau paket wajib login)



$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// === LOGIKA TAMBAH KE KERANJANG ===
if (isset($_POST['add_to_cart'])) {

    // CEK LOGIN
    if (!isset($_SESSION['username']) || $_SESSION['role'] != 'pelanggan') {
        header("Location: ../../view/auth/loginp.php?from=paket");

        exit;
    }

    $id_menu = $_POST['id_menu'];
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];
    $jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id_menu])) {
        $_SESSION['cart'][$id_menu]['jumlah'] += $jumlah;
    } else {
        $_SESSION['cart'][$id_menu] = [
            'id_menu' => $id_menu,
            'nama_menu' => $nama_menu,
            'harga' => $harga,
            'gambar' => $gambar,
            'jumlah' => $jumlah
        ];
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    header("Location: paket.php");
    exit;
}

// === LOGIKA HAPUS DARI KERANJANG ===
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }
    header("Location: paket.php");
    exit;
}

// ==========================================================
// PENGAMBILAN DATA MENU BERDASARKAN KATEGORI
// ==========================================================

// 1. Ambil Menu Nasi Box (asumsi nama mengandung kata 'Box')
$result_nasi_box = $con->query("SELECT * FROM menu WHERE nama_menu LIKE '%Box%'");

// 2. Ambil Menu Andalan (asumsi nama mengandung kata 'Cendana', 'Mahoni', 'Kenari', 'Flamboyan')
$result_andalan = $con->query("SELECT * FROM menu WHERE nama_menu LIKE '%Cendana%' OR nama_menu LIKE '%Mahoni%' OR nama_menu LIKE '%Kenari%' OR nama_menu LIKE '%Flamboyan%'");

// 3. Ambil Menu Gubug (semua menu selain Nasi Box dan Andalan)
$result_gubug = $con->query("SELECT * FROM menu WHERE 
    nama_menu NOT LIKE '%Box%' AND 
    nama_menu NOT LIKE '%Cendana%' AND 
    nama_menu NOT LIKE '%Mahoni%' AND 
    nama_menu NOT LIKE '%Kenari%' AND 
    nama_menu NOT LIKE '%Flamboyan%'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paket Menu - Omah Catering Wonosobo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      color: #333;
      background: url('images/backres.jpeg') no-repeat center center fixed;
      background-size: cover;
      padding-top: 90px;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.85);
      z-index: -1;
    }
    .navbar {
      background-color: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(6px);
      transition: all 0.4s ease-in-out;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    .navbar .nav-link {
      color: #333 !important;
      font-weight: 500;
    }
    .navbar .nav-link:hover {
      color: #2e7d32 !important;
    }
    .navbar .navbar-brand {
      color: #2e7d32 !important;
      font-weight: 700;
    }
    .navbar .btn-brand {
      background-color: #2e7d32;
      color: #fff;
      border: none;
      font-weight: 500;
      padding: 0.5rem 1.2rem;
      transition: all 0.3s ease;
    }
    .navbar .btn-brand:hover {
      background-color: #1b5e20;
    }
    .navbar-scrolled {
      background-color: rgba(255, 255, 255, 0.95) !important;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .sidebar {
      background-color: #fff;
      padding: 1.5rem;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      position: sticky;
      top: 110px;
    }
    .menu-card {
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      border: 1px solid #eee;
      height: 100%;
    }
    .menu-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 15px 15px 0 0;
    }
    .harga { color: #2e7d32; font-weight: 700; }
    .cart-item img {
      width: 50px; height: 50px; border-radius: 8px; margin-right: 10px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="../../index.php">Omah Catering</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="../../index.php#hero">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="../../index.php#why-us">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="../../index.php#paket">Paket</a></li>
        <li class="nav-item"><a class="nav-link" href="../../index.php#galeri">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="../../index.php#footer">Kontak</a></li>

        <!-- 🔹 Tambahkan tombol PESANAN SAYA di sini -->
        <li class="nav-item">
          <a class="nav-link fw-semibold text-success" href="../../view/wonoboga/pesanan_saya.php">
            <i class="bi bi-bag-check-fill me-1"></i>Pesanan Saya
          </a>
        </li>
      </ul>

      <?php if (isset($_SESSION['username']) && $_SESSION['role'] == 'pelanggan'): ?>
        <a href="../../view/auth/logoutp.php" class="btn btn-danger rounded-pill ms-lg-3">Logout</a>
      <?php else: ?>
       <a href="../../view/auth/loginp.php" class="btn btn-success rounded-pill ms-lg-3">Login Pelanggan</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="../../index.html#hero">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="paket.php">Menu</a></li>
    
          <li class="nav-item"><a class="nav-link" href="galeri.html">Galeri</a></li>
        </ul>

          <?php if (isset($_SESSION['username']) && $_SESSION['role'] == 'pelanggan'): ?>
            <a href="pesanan_saya.php" class="btn btn-outline-success rounded-pill me-2">Pesanan Saya</a>
            <a href="logout_pelanggan.php" class="btn btn-danger rounded-pill">Logout</a>
        <?php else: ?>
            <a href="../../view/auth/loginp.php" class="btn btn-success rounded-pill">Login Pelanggan</a>
        <?php endif; ?>
      </div>
  <div class="container my-5">
    <div class="row g-4">
      
      <aside class="col-lg-3">
        <div class="sidebar" id="sidebar-cart">
          <h5><i class="bi bi-cart me-2"></i>Keranjang</h5>
          <?php if (!empty($_SESSION['cart'])): ?>
            <ul class="list-group list-group-flush mb-3">
              <?php 
                $total_harga_keranjang = 0;
                foreach ($_SESSION['cart'] as $item): 
                $total_item = $item['harga'] * $item['jumlah'];
                $total_harga_keranjang += $total_item;
                // Hitung total PCS
                $total_pcs = 0;
                foreach ($_SESSION['cart'] as $item) {
                $total_pcs += $item['jumlah'];
                  }

              ?>
                <li class="list-group-item d-flex align-items-center justify-content-between px-0 cart-item">
                  <div class="d-flex align-items-center">
                    <img src="../../uploads/<?php echo $item['gambar']; ?>" alt="">
                    <div>
                      <strong><?php echo $item['nama_menu']; ?></strong><br>
                      <small class="text-muted"><?php echo $item['jumlah']; ?> x Rp <?= number_format($item['harga']) ?></small>
                    </div>
                  </div>
                  <a href="#" class="text-danger remove-item" data-id="<?php echo $item['id_menu']; ?>">
                    <i class="bi bi-x-circle"></i>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total:</span>
                <span>Rp <?= number_format($total_harga_keranjang, 0, ',', '.') ?></span>
            </div>
            <?php
// Hitung ongkir otomatis
if ($total_harga_keranjang > 300000) {
    $ongkir = 0;
    $ongkir_text = "Gratis";
} else {
    $ongkir = 15000;
    $ongkir_text = "Rp " . number_format($ongkir, 0, ',', '.');
}

// Hitung total bayar akhir
$total_bayar = $total_harga_keranjang + $ongkir;
?>
<hr>
<div class="d-flex justify-content-between">
  <span>Ongkir:</span>
  <span><?= $ongkir_text; ?></span>
</div>
<div class="d-flex justify-content-between fw-bold text-success">
  <span>Total Bayar:</span>
  <span>Rp <?= number_format($total_bayar, 0, ',', '.'); ?></span>
</div>

            <?php if ($total_pcs < 50): ?>
    <button class="btn btn-secondary w-100 rounded-pill mt-3" id="btn-minimal-order">
        <i class="bi bi-exclamation-circle me-1"></i> Minimal 50 Porsi
    </button>
<?php else: ?>
    <a href="reservation.php" class="btn btn-success w-100 rounded-pill mt-3">
        <i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke Pemesanan
    </a>
<?php endif; ?>

          <?php else: ?>
            <p class="text-muted mt-3">Keranjang Anda masih kosong.</p>
          <?php endif; ?>
        </div>
      </aside>

      <main class="col-lg-9">
    
    <div class="mb-5">
        <h3 class="fw-bold">Nasi Box</h3>
        <hr>
        <div class="row g-4">
            <?php
            if ($result_nasi_box->num_rows > 0) {
                while ($row = $result_nasi_box->fetch_assoc()) {
                    $id_menu = htmlspecialchars($row['id_menu']); $nama_menu = htmlspecialchars($row['nama_menu']); $gambar = htmlspecialchars($row['gambar']); $harga = htmlspecialchars($row['harga']); $deskripsi = htmlspecialchars($row['deskripsi']);
                    echo '<div class="col-md-6 col-lg-4"><div class="card menu-card"><img src="../../uploads/'.$gambar.'" alt="'.$nama_menu.'"><div class="card-body d-flex flex-column"><h5 class="card-title">'.$nama_menu.'</h5><p class="card-text text-muted small flex-grow-1">'.nl2br($deskripsi).'</p><p class="harga fs-5 mb-3">Rp '.number_format($harga, 0, ',', '.').'</p><form method="POST" class="cart-form mt-auto"><input type="hidden" name="id_menu" value="'.$id_menu.'"><input type="hidden" name="nama_menu" value="'.$nama_menu.'"><input type="hidden" name="harga" value="'.$harga.'"><input type="hidden" name="gambar" value="'.$gambar.'"><button type="button" class="btn btn-success tambah-btn w-100"><i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang</button></form></div></div></div>';
                }
            } else { echo '<div class="col-12"><p class="text-muted">Tidak ada menu Nasi Box.</p></div>'; }
            ?>
        </div>
    </div>

    <div class="mb-5">
        <h3 class="fw-bold">Menu Andalan</h3>
        <hr>
        <div class="row g-4">
            <?php
            if ($result_andalan->num_rows > 0) {
                while ($row = $result_andalan->fetch_assoc()) {
                    $id_menu = htmlspecialchars($row['id_menu']); $nama_menu = htmlspecialchars($row['nama_menu']); $gambar = htmlspecialchars($row['gambar']); $harga = htmlspecialchars($row['harga']); $deskripsi = htmlspecialchars($row['deskripsi']);
                    echo '<div class="col-md-6 col-lg-4"><div class="card menu-card"><img src="../../uploads/'.$gambar.'" alt="'.$nama_menu.'"><div class="card-body d-flex flex-column"><h5 class="card-title">'.$nama_menu.'</h5><p class="card-text text-muted small flex-grow-1">'.nl2br($deskripsi).'</p><p class="harga fs-5 mb-3">Rp '.number_format($harga, 0, ',', '.').'</p><form method="POST" class="cart-form mt-auto"><input type="hidden" name="id_menu" value="'.$id_menu.'"><input type="hidden" name="nama_menu" value="'.$nama_menu.'"><input type="hidden" name="harga" value="'.$harga.'"><input type="hidden" name="gambar" value="'.$gambar.'"><button type="button" class="btn btn-success tambah-btn w-100"><i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang</button></form></div></div></div>';
                }
            } else { echo '<div class="col-12"><p class="text-muted">Tidak ada Menu Andalan.</p></div>'; }
            ?>
        </div>
    </div>

    <div class="mb-5">
        <h3 class="fw-bold">Menu Gubug</h3>
        <hr>
        <div class="row g-4">
            <?php
            if ($result_gubug->num_rows > 0) {
                while ($row = $result_gubug->fetch_assoc()) {
                    $id_menu = htmlspecialchars($row['id_menu']); $nama_menu = htmlspecialchars($row['nama_menu']); $gambar = htmlspecialchars($row['gambar']); $harga = htmlspecialchars($row['harga']); $deskripsi = htmlspecialchars($row['deskripsi']);
                    echo '<div class="col-md-6 col-lg-4"><div class="card menu-card"><img src="../../uploads/'.$gambar.'" alt="'.$nama_menu.'"><div class="card-body d-flex flex-column"><h5 class="card-title">'.$nama_menu.'</h5><p class="card-text text-muted small flex-grow-1">'.nl2br($deskripsi).'</p><p class="harga fs-5 mb-3">Rp '.number_format($harga, 0, ',', '.').'</p><form method="POST" class="cart-form mt-auto"><input type="hidden" name="id_menu" value="'.$id_menu.'"><input type="hidden" name="nama_menu" value="'.$nama_menu.'"><input type="hidden" name="harga" value="'.$harga.'"><input type="hidden" name="gambar" value="'.$gambar.'"><button type="button" class="btn btn-success tambah-btn w-100"><i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang</button></form></div></div></div>';
                }
            } else { echo '<div class="col-12"><p class="text-muted">Tidak ada Menu Gubug.</p></div>'; }
            ?>
        </div>
    </div>
</main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Kirim status login dari PHP ke JavaScript
  const isLoggedIn = <?= isset($_SESSION['username']) ? 'true' : 'false'; ?>;
</script>

  <script>
  // Navbar scroll effect
  window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) navbar.classList.add('navbar-scrolled');
    else navbar.classList.remove('navbar-scrolled');
  });

  // SweetAlert tambah ke keranjang
  document.querySelectorAll('.tambah-btn').forEach(button => {
  button.addEventListener('click', async function() {

    // CEK LOGIN DI FRONTEND
    if (!isLoggedIn) {
      Swal.fire({
        icon: 'warning',
        title: 'Login Diperlukan',
        text: 'Silakan login terlebih dahulu untuk memesan.',
        confirmButtonText: 'Login'
      }).then(() => {
        window.location.href = "../../view/auth/loginp.php?from=paket";

      });
      return;
    }

      const form = this.closest('form');
      const formData = new FormData(form);

      const { value: jumlah } = await Swal.fire({
        title: 'Masukkan jumlah pesanan',
        input: 'number',
        inputValue: 1,
        inputAttributes: { min: 1 },
        confirmButtonText: 'Tambah',
        showCancelButton: true
      });

      if (jumlah && jumlah > 0) {
        formData.append('jumlah', jumlah);
        formData.append('add_to_cart', '1');

        const response = await fetch('paket.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: formData
        });

        const result = await response.json();
        if (result.success) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Menu ditambahkan ke keranjang.',
            timer: 1200,
            showConfirmButton: false
          });
          setTimeout(() => window.location.reload(), 1300);
        }
      }
    });
  });

  // SweetAlert hapus item
  document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', async e => {
      e.preventDefault();
      const id = btn.dataset.id;
      const confirm = await Swal.fire({
        title: 'Hapus dari keranjang?',
        text: "Anda yakin ingin menghapus item ini?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      });
      if (confirm.isConfirmed) {
        await fetch(`paket.php?remove=${id}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        window.location.reload();
      }
    });
  });
  </script>
    </script>

  <!-- SCRIPT MINIMAL ORDER 50 PCS -->
  <script>
  document.addEventListener("DOMContentLoaded", function () {
      const btn = document.getElementById("btn-minimal-order");

      if (btn) {
          btn.addEventListener("click", function () {
              Swal.fire({
                  icon: "warning",
                  title: "Minimal 50 Porsi",
                  text: "Total pesanan Anda kurang dari 50 pcs.",
              });
          });
      }
  });
  </script>

</body>
</html>

</body>
</html>