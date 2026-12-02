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

} else {
    // Jika belum login tapi akses halaman
    header("Location: loginp.php");
    exit();
}
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// ==========================================================
// AMBIL DATA PELANGGAN YANG LOGIN
// ==========================================================
$nama_pelanggan = '';
$no_hp_pelanggan = '';

// Pastikan pelanggan sudah login
if (isset($_SESSION['username']) && $_SESSION['role'] == 'pelanggan') {
    $username = $_SESSION['username'];
    
    $stmt_pelanggan = $con->prepare("SELECT nama_pelanggan, no_hp FROM pelanggan WHERE username = ?");
    $stmt_pelanggan->bind_param("s", $username);
    $stmt_pelanggan->execute();
    $result_pelanggan = $stmt_pelanggan->get_result();
    
    if ($result_pelanggan->num_rows > 0) {
        $user_data = $result_pelanggan->fetch_assoc();
        $nama_pelanggan = $user_data['nama_pelanggan'];
        $no_hp_pelanggan = $user_data['no_hp'];
    }
    $stmt_pelanggan->close();
}
// ==========================================================

// Ambil tanggal hari ini (Waktu Indonesia Barat)
date_default_timezone_set('Asia/Jakarta');
$tanggal_hari_ini = date('Y-m-d');
$tanggal_minimum_pengiriman = date('Y-m-d', strtotime('+2 days'));

class CateringModel {
    public function tambah_pesanan_catering($data_pesanan, $file_bukti)
    {
        global $con;
        $con->begin_transaction();

        // ======== UPLOAD FILE BUKTI TRANSFER ========
        $nama_file_bukti = null;

        if (isset($file_bukti) && $file_bukti['error'] == 0) {
            $target_dir = __DIR__ . "/bukti_transfer/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $nama_file_baru = uniqid('bukti_') . '_' . basename($file_bukti['name']);
            $path_simpan = $target_dir . $nama_file_baru;

            if (move_uploaded_file($file_bukti['tmp_name'], $path_simpan)) {
                $nama_file_bukti = "bukti_transfer/" . $nama_file_baru;
            } else {
                // Jika file gagal diupload, roll back dan kembalikan error
                $con->rollback();
                return "Gagal menyimpan file bukti transfer.";
            }
        }
        // Jika tidak ada file, $nama_file_bukti tetap null (boleh disimpan sebagai NULL di DB)

        // ================== QUERY INSERT ==================
        // Sesuaikan kolom DB dengan data yang akan dimasukkan.
        $query = "INSERT INTO reservasi 
    (nama_reservasi, tanggal, id_menu, no_hp, jumlah_makanan, status, alamat_pengiriman, datetime_pengiriman, catatan, ongkir, total_bayar, bukti_transfer)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt = $con->prepare($query);
        if ($stmt === false) {
            $con->rollback();
            return "Error (Prepare): " . $con->error;
        }

        // Loop setiap pesanan (item di cart)
        foreach ($data_pesanan as $pesanan) {
            // Pastikan tipe data sesuai: id_menu => integer, jumlah_pesanan => integer, ongkir => integer, total_bayar => double/decimal
            $nama_reservasi      = $pesanan['nama_reservasi'];
            $tanggal             = $pesanan['tanggal_acara'];
            $id_menu             = (int)$pesanan['id_menu'];
            $no_hp               = $pesanan['no_hp'];
            $jumlah_makanan      = (int)$pesanan['jumlah_pesanan'];
            $status              = $pesanan['status'];
            $alamat_pengiriman   = $pesanan['alamat'];
            $datetime_pengiriman = $pesanan['datetime_pengiriman'];
            $catatan             = $pesanan['catatan'] ?? '';
            $ongkir              = (int)$pesanan['ongkir'];
            $total_bayar         = (float)$pesanan['total_bayar'];
            $bukti_transfer_path = $nama_file_bukti; // sama untuk semua item (opsional)

            // Tipe param: s = string, i = integer, d = double
            // Urutan harus sama dengan VALUES di query
            $types = "ssisisssssds"; // 12 karakter sesuai 12 kolom
            if (!$stmt->bind_param(
                $types,
                $nama_reservasi,
                $tanggal,
                $id_menu,
                $no_hp,
                $jumlah_makanan,
                $status,
                $alamat_pengiriman,
                $datetime_pengiriman,
                $catatan,
                $ongkir,
                $total_bayar,
                $bukti_transfer_path
            )) {
                $con->rollback();
                return "Error (Bind): " . $stmt->error;
            }

            if (!$stmt->execute()) {
                $con->rollback();
                return "Error (Execute): " . $stmt->error;
            }
        }

        $con->commit();
        $stmt->close();
        return true;
    }
}



$cateringModel = new CateringModel();

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $data_pesanan = [];
    foreach ($_SESSION['cart'] as $item) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $total_harga_keranjang = isset($total_harga_keranjang) ? $total_harga_keranjang + $subtotal : $subtotal;
}

// Hitung ongkir otomatis
if ($total_harga_keranjang > 300000) {
    $ongkir = 0;
} else {
    $ongkir = 15000;
}

$total_bayar = $total_harga_keranjang + $ongkir;

// Masukkan ke array data_pesanan
foreach ($_SESSION['cart'] as $item) {
    $data_pesanan[] = [
        'nama_reservasi' => $_POST['nama'] ?? '',
        'tanggal_acara' => $_POST['tanggal'] ?? '',
        'id_menu' => $item['id_menu'],
        'no_hp' => $_POST['nomor'] ?? '',
        'jumlah_pesanan' => $item['jumlah'],
        'alamat' => $_POST['alamat'] ?? '',
        'status' => 'Baru',
        'ongkir' => $ongkir,
        'total_bayar' => $total_bayar,
        'datetime_pengiriman' => $_POST['datetime_pengiriman'] ?? '',
        'catatan' => $_POST['catatan'] ?? '',
    ];
}



    // Ambil file bukti transfer
    $file_bukti = $_FILES['bukti_transfer'] ?? null;

    // Kirim data pesanan DAN file bukti transfer ke model
    $hasil = $cateringModel->tambah_pesanan_catering($data_pesanan, $file_bukti);

    if ($hasil === true) {
    $_SESSION['message'] = "Pesanan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.";
    unset($_SESSION['cart']); // kosongkan keranjang

    // Arahkan langsung ke halaman Pesanan Saya
    header("Location: pesanan_saya.php");
    exit;
} else {
    $_SESSION['message'] = "Terjadi kesalahan saat mengirim pesanan.";
    header("Location: reservation.php");
    exit;
}

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pemesanan - Omah Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding-top: 120px;
        }

        h2 {
            font-weight: 700;
            color: #2e7d32;
        }

        .form-container {
            max-width: 700px;
            margin: 50px auto;
            background-color: #fff;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .menu-item {
            background-color: #f1f8e9;
            border-radius: 10px;
            padding: 10px 15px;
            margin-bottom: 10px;
        }

        .navbar {
            transition: background-color 0.4s ease-in-out, padding 0.4s ease-in-out;
        }
        .navbar-scrolled {
            background-color: white !important;
            padding-top: 5px !important;
            padding-bottom: 5px !important;
            box-shadow: 0 4px 6px rgba(0,0,0,.05);
        }
        .navbar .nav-link {
            color: #fff;
        }
        .navbar-scrolled .nav-link {
            color: #333 !important;
        }
        .navbar-scrolled .navbar-brand {
            color: #333 !important;
        }
        .navbar-scrolled .navbar-toggler-icon {
            filter: invert(1);
        }
        .navbar .btn-brand {
            background-color: #ffd54f;
            color: #333;
            border: none;
            font-weight: 500;
            padding: 0.5rem 1.2rem;
        }
        .navbar-scrolled .btn-brand {
            background-color: #2e7d32;
            color: #fff;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="../../index.html">Omah Catering</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="../../index.html#hero">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.html#why-us">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.html#paket">Paket</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.html#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.html#footer">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
    <div class="form-container">
        <div class="text-center mb-4">
            <h2>Formulir Pemesanan Katering</h2>
            <p class="text-muted">Silakan isi detail pesanan Anda di bawah ini.</p>
        </div>

        <form method="POST" action="reservation.php" class="needs-validation" novalidate enctype="multipart/form-data">

            <div class="mb-4 p-3" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 10px;">
                <h5 class="text-center fw-bold" style="color: #ca8a04;">Informasi Pembayaran</h5>
                <p class="text-center text-muted small mb-2">Silakan lakukan pembayaran ke rekening di bawah ini dan unggah bukti transfer.</p>
                <p class="text-center mb-0">
                    <strong>Bank BCA:</strong> 1234-567-890<br>
                    <strong>Atas Nama:</strong> Omah Catering Wonoboga
                </p>
            </div>

            <?php
            // Notifikasi diletakkan di dalam form
            if (isset($_SESSION['message'])) {
                $msg = $_SESSION['message'];
                $type = (strpos($msg, 'berhasil') !== false) ? 'success' : 'danger';
                echo "<div class='alert alert-$type'>$msg</div>";
                unset($_SESSION['message']);
            }
            ?>

            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="mb-4">
                    <h5 class="mb-2"><i class="bi bi-cart4 me-2"></i>Pesanan Anda</h5>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="menu-item d-flex justify-content-between align-items-center">
                            <span><?= htmlspecialchars($item['nama_menu']) ?> (x<?= $item['jumlah'] ?>)</span>
                            <span class="text-success fw-semibold">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Keranjang Anda kosong. Silakan pilih menu terlebih dahulu di halaman paket.</div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pemesan</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       required 
                       pattern="[A-Za-z\s]+" 
                       title="Nama Pemesan hanya boleh berisi huruf dan spasi."
                       value="<?= htmlspecialchars($nama_pelanggan); ?>">
                <div class="invalid-feedback">Nama Pemesan wajib diisi dan hanya boleh berisi huruf.</div>
            </div>
            
            <div class="mb-3">
                <label for="nomor" class="form-label">No. Handphone</label>
                <input type="tel" class="form-control" id="nomor" name="nomor" 
                       required 
                       pattern="[0-9]{10,15}" 
                       title="Nomor HP harus berupa angka, minimal 10 digit."
                       value="<?= htmlspecialchars($no_hp_pelanggan); ?>">
                <div class="invalid-feedback">Nomor HP wajib diisi, harus angka, dan minimal 10 digit.</div>
            </div>
            
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" 
                       required
                       value="<?= $tanggal_hari_ini; ?>">
                <div class="invalid-feedback">Tanggal wajib diisi.</div>
            </div>
    
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Pengiriman Lengkap</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Contoh: Jl. Merdeka No. 10, RT 01/RW 05, Kel. Wonosobo Timur" required></textarea>
                <div class="invalid-feedback">Alamat pengiriman wajib diisi.</div>
            </div>

            <div class="mb-3">
    <label for="datetime_pengiriman" class="form-label">Tanggal & Jam Pengiriman</label>
    <input type="datetime-local" class="form-control" id="datetime_pengiriman" name="datetime_pengiriman"
           required
           min="<?= date('Y-m-d\TH:i', strtotime('+2 days')); ?>">
    <small class="text-muted">Minimal 2 hari dari waktu pemesanan.</small>
    <div class="invalid-feedback">Tanggal dan jam pengiriman wajib diisi.</div>
</div>



            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Contoh: Tolong antar jam 10 pagi, tanpa sambal."></textarea>
            </div>

    
            <div class="mb-3">
                <label for="bukti_transfer" class="form-label">Upload Bukti Transfer (Opsional)</label>
                <input class="form-control" type="file" id="bukti_transfer" name="bukti_transfer" accept="image/png, image/jpeg, image/jpg">
                <small class="text-muted">Anda bisa mengunggahnya sekarang atau nanti melalui konfirmasi WA.</small>
            </div>
            
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-success btn-lg rounded-pill">
                    Kirim Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

    <script>
        // Script untuk Navbar (biarkan)
        const nav = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('navbar-scrolled', window.scrollY > 50);
        });

        // Script Baru untuk Validasi Bootstrap
        (function () {
          'use strict'
          var forms = document.querySelectorAll('form')
          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                  event.preventDefault()
                  event.stopPropagation()
                }
                form.classList.add('was-validated')
              }, false)
            })
        })()
    </script>
</body>
</html>
