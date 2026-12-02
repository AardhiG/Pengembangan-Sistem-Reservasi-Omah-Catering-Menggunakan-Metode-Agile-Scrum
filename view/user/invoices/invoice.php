<?php
session_start();
$con = new mysqli("localhost", "root", "", "db_reservasi_restoran");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$id_reservasi = $_GET['id']; // Ambil ID reservasi dari parameter URL

$query = "SELECT reservasi.*, menu.nama_menu AS menu, menu.harga AS harga
          FROM reservasi
          JOIN menu ON reservasi.id_menu = menu.id_menu
          WHERE reservasi.id_reservasi = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $id_reservasi);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Reservasi tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="invoicestyle.css">
    <title>RESERVASI INVOICE</title>
    <style>
        @media print {
            .invoice-box, .payment-info, .payment-terms {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <img src="../../wonoboga/images/logo.png" style="width: 100%; max-width: 200px" />
                            </td>
                            <td>
                                <br>Invoice #: <?= $row['id_reservasi'] ?><br />
                                Created: <?= date("F j, Y") ?><br />
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                Nama Invoice<br />
                                Tanggal Invoice<br />
                                Nomor Telepon
                            </td>
                            <td>
                                <?= $row['nama_reservasi'] ?><br />
                                <?= $row['tanggal'] ?><br />
                                <?= $row['no_hp'] ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="heading">
                <td>Detail Reservasi</td>
                <td></td>
            </tr>
            <tr class="item">
                <td>Ruangan</td>
                <td><?= $row['ruangan'] ?></td>
            </tr>
            <tr class="item">
                <td>Waktu</td>
                <td><?= $row['jam'] ?></td>
            </tr>
            <tr class="item">
                <td>Jumlah Tamu</td>
                <td><?= $row['jumlah_tamu'] ?> Orang</td>
            </tr>
            <tr class="item">
                <td>Menu Paket</td>
                <td><?= $row['menu'] ?></td>
            </tr>
            <tr class="item last">
                <td>Harga per Tamu</td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            </tr>
            <tr class="total">
                <td></td>
                <td>Total : Rp <?= number_format($row['harga'] * $row['jumlah_tamu'], 0, ',', '.') ?></td>
            </tr>
        </table>
        <div class="payment-info">
            <h3>Pembayaran Transfer melalui</h3>
            <table>
                <tr>
                    <td><img src="../../wonoboga/images/BCA.png" alt="Bank 1 Logo"></td>
                    <td>A.n Agus Sasongko Irawan<br>Nomor rekening 2390901414</td>
                </tr>
                <tr>
                    <td><img src="../../wonoboga/images/BankJateng.png" alt="Bank 2 Logo"></td>
                    <td>A.n Agus Sasongko Irawan<br>Nomor rekening 2-023-21202-4</td>
                </tr>
                <tr>
                    <td><img src="../../wonoboga/images/Mandiri.png" alt="Bank 3 Logo"></td>
                    <td>A.n Yudi Setiawan<br>Nomor rekening 185-000-142-1186</td>
                </tr>
            </table>
        </div>
        <div class="payment-terms">
            <h3>Ketentuan Pembayaran</h3>
            <p>Tanda jadi Rp.500.000<br>DP 50%<br>Pelunasan maksimal H+2</p>
        </div>
    </div>
</body>
</html>
