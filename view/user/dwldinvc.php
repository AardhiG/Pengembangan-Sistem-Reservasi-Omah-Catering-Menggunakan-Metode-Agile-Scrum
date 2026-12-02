<?php
// Koneksi ke Database
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// Mengambil parameter dari URL
$nama = isset($_GET['nama']) ? $_GET['nama'] : '';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$nohp = isset($_GET['nohp']) ? $_GET['nohp'] : '';

// Validasi jika data kosong
if (empty($nama) || empty($tanggal) || empty($nohp)) {
    die("Data pesanan tidak valid atau parameter tidak lengkap.");
}

// Query mengambil SEMUA pesanan milik orang tersebut di tanggal yang sama
$stmt = $con->prepare("
    SELECT r.*, m.nama_menu, m.harga 
    FROM reservasi r 
    JOIN menu m ON r.id_menu = m.id_menu 
    WHERE r.nama_reservasi = ? AND r.tanggal = ? AND r.no_hp = ?
");
$stmt->bind_param("sss", $nama, $tanggal, $nohp);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total_belanja = 0;
$ongkir = 0;
$alamat = '';

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $total_belanja += ($row['harga'] * $row['jumlah_makanan']);
    // Ambil ongkir dari data (karena ongkir digabung, ambil dari salah satu baris saja)
    $ongkir = $row['ongkir']; 
    $alamat = $row['alamat_pengiriman'];
}

// Hitung Grand Total
$grand_total = $total_belanja + $ongkir;

// Jika tidak ada data yang ditemukan
if (empty($items)) {
    die("Data transaksi tidak ditemukan di database.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($nama) ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 20px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table th { background-color: #f8f9fa; }
        .text-right { text-align: right; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 15px; }
        .header h2 { margin: 0; color: #007bff; }
        .info-pesanan { margin-bottom: 20px; }
        .info-pesanan p { margin: 5px 0; }
        
        /* Menyembunyikan tombol cetak saat kertas diprint */
        @media print { 
            .btn-print { display: none; } 
            .invoice-box { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h2>OMAH CATERING</h2>
            <p>Invoice / Struk Pemesanan</p>
        </div>
        
        <div class="info-pesanan">
            <?php 
                // Membuat kode unik: INV-TahunBulanTanggal-3HurufNama
                // Contoh output: INV-20261107-ARD
                $kode_unik = "INV-" . date("Ymd", strtotime($tanggal)) . "-" . strtoupper(substr(str_replace(' ', '', $nama), 0, 3));
            ?>
            <p><strong>No. Invoice:</strong> <?= htmlspecialchars($kode_unik) ?></p>
            <p><strong>Nama Pemesan:</strong> <?= htmlspecialchars($nama) ?></p>
            <p><strong>No. WhatsApp:</strong> <?= htmlspecialchars($nohp) ?></p>
            <p><strong>Tanggal Acara:</strong> <?= htmlspecialchars($tanggal) ?></p>
            <p><strong>Alamat Kirim:</strong> <?= nl2br(htmlspecialchars($alamat)) ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Menu</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($items as $item): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($item['nama_menu']) ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($item['jumlah_makanan']) ?></td>
                    <td>Rp <?= number_format($item['harga'] * $item['jumlah_makanan'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">Total Belanja:</th>
                    <th>Rp <?= number_format($total_belanja, 0, ',', '.') ?></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-right">Ongkos Kirim:</th>
                    <th>Rp <?= number_format($ongkir, 0, ',', '.') ?></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-right" style="font-size: 1.2em;">GRAND TOTAL:</th>
                    <th style="font-size: 1.2em; color: #d9534f;">Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 40px; text-align: center;">
            <button class="btn-print" onclick="window.print()" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; cursor: pointer; border-radius: 5px; font-size: 16px;">
                Cetak Struk
            </button>
        </div>
    </div>
</body>
</html>