<?php
session_start();

// Include FPDF library
require('C:\xampp\htdocs\wonoboga_invoice\library\fpdf.php');

// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$password = "";
$database = "db_reservasi_restoran";

$con = new mysqli($host, $user, $password, $database);

// Cek koneksi database
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Periksa ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Ambil data reservasi dari database
    $query = $con->prepare("SELECT * FROM reservasi WHERE id_reservasi = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $reservasi = $result->fetch_assoc();
    
    if ($reservasi) {
        // Ambil data menu untuk mendapatkan harga per tamu
        $menuQuery = $con->prepare("SELECT harga, nama_menu FROM menu WHERE id_menu = ?");
        $menuQuery->bind_param("i", $reservasi['id_menu']);
        $menuQuery->execute();
        $menuResult = $menuQuery->get_result();
        $menu = $menuResult->fetch_assoc();
        
        $hargaPerTamu = $menu['harga'];
        $jumlahTamu = $reservasi['jumlah_tamu'];
        $hargaTotal = $hargaPerTamu * $jumlahTamu;

        // Create PDF invoice
        $pdf = new FPDF('P', 'mm', 'A5');
        $pdf->AddPage();
        
         // Logo
        $pdf->Image('..\..\wonoboga\images\logo.png', 50, 10, 55); // Ganti 'logo.png' dengan path logo Anda
        $pdf->Ln(20);

        // Header
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 5, 'INVOICE', 0, 0, 'C');
        
        // Garis horizontal
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(10, 40, 140, 40);
        
        $pdf->Ln(10);

        
        // No Invoice
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 10, 'No Invoice 000' . $id, 0, 1, 'R');
        $pdf->Ln(5);

        // Body
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(50, 8, 'Nama Reservasi', 0, 0);
        $pdf->Cell(50, 8, $reservasi['nama_reservasi'], 0, 1);

        $pdf->Cell(50, 8, 'Nomor Telepon', 0, 0);
        $pdf->Cell(50, 8, $reservasi['no_hp'], 0, 1);

        $pdf->Ln(5);

        $pdf->Cell(50, 8, 'Tanggal Reservasi', 0, 0);
        $pdf->Cell(50, 8, $reservasi['tanggal'], 0, 1);

        $pdf->Cell(50, 8, 'Jam', 0, 0);
        $pdf->Cell(50, 8, $reservasi['jam'], 0, 1);

        $pdf->Cell(50, 8, 'Ruangan', 0, 0);
        $pdf->Cell(50, 8, $reservasi['ruangan'], 0, 1);

        $pdf->Cell(50, 8, 'Menu', 0, 0);
        $pdf->Cell(50, 8, $menu['nama_menu'], 0, 1);

        $pdf->Cell(50, 8, 'Harga per Tamu', 0, 0);
        $pdf->Cell(50, 8, 'Rp ' . number_format($hargaPerTamu, 0, ',', '.'), 0, 1);

        // Total
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(90, 10, 'Total: ', 0, 0, 'R');
        $pdf->Cell(0, 10, 'Rp ' . number_format($hargaTotal, 0, ',', '.'), 0, 1, 'R');

        //Ketentuan pembayaran
        $pdf->Ln(15);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(50, 8, 'Ketentuan Pembayaran', 0, 0.5);

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(50, 8, 'Tanda jadi Rp.500.000', 0, 0.5);
        $pdf->Cell(50, 8, 'DP 50%', 0, 0.5);
        $pdf->Cell(50, 8, 'Pelunasan maksimal H+2', 0, 0.5);


    
    
        // Border
        $pdf->SetLineWidth(1);
        $pdf->Rect(5, 5, 138, 200, 'D');

        // Output PDF
        $pdf->Output('D', 'invoice_' . $id . '.pdf');
        exit;
    } else {
        echo "Data reservasi tidak ditemukan.";
    }
} else {
    echo "ID reservasi tidak ditemukan.";
}

$con->close();
?>
