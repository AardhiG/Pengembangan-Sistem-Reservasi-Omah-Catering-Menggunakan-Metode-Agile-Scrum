<?php
// Tampilkan semua error agar mudah debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// === 1. KONEKSI DATABASE ===
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// === 2. CEK LOGIN PELANGGAN ===
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'pelanggan') {
    // Jika belum login, arahkan ke halaman login pelanggan
    header("Location: ../../view/user/wonoboga/pesanan_saya.php");
    exit;
}

// === 3. AMBIL DATA PELANGGAN YANG LOGIN ===
$username = $_SESSION['username'];
$nama_pelanggan = '';
$no_hp_pelanggan = '';

$stmt_pelanggan = $con->prepare("SELECT nama_pelanggan, no_hp FROM pelanggan WHERE username = ?");
$stmt_pelanggan->bind_param("s", $username);
$stmt_pelanggan->execute();
$result_pelanggan = $stmt_pelanggan->get_result();

if ($result_pelanggan && $result_pelanggan->num_rows > 0) {
    $user_data = $result_pelanggan->fetch_assoc();
    $nama_pelanggan = $user_data['nama_pelanggan'];
    $no_hp_pelanggan = $user_data['no_hp'];
}
$stmt_pelanggan->close();

// === 4. AMBIL DATA PESANAN BERDASARKAN NO HP ===
$daftar_pesanan = [];
if (!empty($no_hp_pelanggan)) {
    $sql = "SELECT 
                nama_reservasi, 
                tanggal, 
                no_hp, 
                status, 
                COUNT(id_reservasi) AS jumlah_item, 
                SUM(menu.harga * reservasi.jumlah_makanan) AS total_harga
            FROM reservasi
            JOIN menu ON reservasi.id_menu = menu.id_menu
            WHERE reservasi.no_hp = ?
            GROUP BY nama_reservasi, tanggal, no_hp, status
            ORDER BY tanggal DESC";
    
    $stmt_orders = $con->prepare($sql);
    $stmt_orders->bind_param("s", $no_hp_pelanggan);
    $stmt_orders->execute();
    $result_orders = $stmt_orders->get_result();

    while ($row = $result_orders->fetch_assoc()) {
        $daftar_pesanan[] = $row;
    }
    $stmt_orders->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Omah Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding-top: 90px; }
        h2 { font-weight: 700; color: #2e7d32; }
        .order-card {
            background-color: #fff;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            border: 1px solid #eee;
        }
        .order-header { border-bottom: 1px solid #eee; padding-bottom: 1rem; margin-bottom: 1rem; }
        .status-badge { font-size: 0.9rem; padding: 0.5em 0.8em; }
        .navbar-brand { color: #2e7d32 !important; }
    </style>
</head>
<body>

    <!-- === NAVBAR === -->
    <nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="../../index.html">Omah Catering</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="../../index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="paket.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.html">Galeri</a></li>
                </ul>
                <a href="pesanan_saya.php" class="btn btn-outline-success rounded-pill me-2">Pesanan Saya</a>
                <a href="../../view/auth/logoutp.php" class="btn btn-danger rounded-pill">Logout</a>
            </div>
        </div>
    </nav>

    <!-- === DAFTAR PESANAN === -->
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Daftar Pesanan Saya</h2>
                    <span class="text-muted">Halo, <?= htmlspecialchars($nama_pelanggan) ?>!</span>
                </div>

                <?php if (empty($daftar_pesanan)): ?>
                    <div class="alert alert-info text-center">
                        Anda belum memiliki riwayat pesanan.
                    </div>
                <?php else: ?>
                    <?php foreach ($daftar_pesanan as $pesanan): ?>
                        <div class="order-card">
                            <div class="order-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="fw-bold mb-0">Pesanan pada <?= date('d F Y', strtotime($pesanan['tanggal'])) ?></h5>
                                    <small class="text-muted">ID Checkout: #<?= htmlspecialchars($pesanan['nama_reservasi']) ?>-<?= htmlspecialchars($pesanan['no_hp']) ?></small>
                                </div>
                                <?php
                                // Konversi status
                               $status = htmlspecialchars($pesanan['status']);
switch (strtolower($status)) {
    case 'baru':
    case 'pending':
    case 'diproses':
    case 'sedang diproses':
        $badge_class = 'bg-warning text-dark';
        $status_label = 'Sedang Diproses';
        break;
    case 'selesai':
    case 'finished':
        $badge_class = 'bg-success';
        $status_label = 'Selesai';
        break;
    case 'batal':
    case 'dibatalkan':
    case 'cancelled':
        $badge_class = 'bg-danger';
        $status_label = 'Dibatalkan';
        break;
    default:
        $badge_class = 'bg-secondary';
        $status_label = ucfirst($status);
        break;
}
?>
<span class="badge rounded-pill <?= $badge_class ?> status-badge"><?= $status_label ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <span>Jumlah Item:</span>
                                <span class="fw-bold"><?= $pesanan['jumlah_item'] ?> menu</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total Pembayaran:</span>
                                <span class="fw-bold fs-5 text-success">Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
