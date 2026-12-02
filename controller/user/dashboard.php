<?php
require_once('model/usersModel.php'); // panggil model dari user

class Users extends userModel {
    // fungsi utama untuk menampilkan dashboard
    public function index($data): void
    {
        global $data1;
        $title = "DASHBOARD";
        $action = 4;

        // tampilkan tampilan dari folder view/user
        require('view/user/dashboard.php');
    }
}

// =====================================================
//  Inisialisasi dan tampilkan dashboard
// =====================================================
$class = new Users();

// ambil data dashboard dari model (jika diperlukan)
$data = $class->get_dashboard_data();

// set zona waktu (opsional)
date_default_timezone_set('Asia/Jakarta');

// tampilkan halaman dashboard
$class->index($data);
?>
