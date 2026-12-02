<?php
// Panggil model dari login pelanggan
include('model/loginpModel.php'); 

class loginp extends loginpModel {
    // Fungsi utama untuk menampilkan halaman login
    public function index() {
        // Tampilkan front-end dari view login pelanggan
        require('view/auth/loginp.php'); 
    }
}

// ==============================================
// Logika Eksekusi
// ==============================================
$class = new loginp();

// Cek jika tombol submit (name="submit") ditekan
if (isset($_POST['submit'])) {
    
    // Panggil fungsi login_pelanggan() dari model
    // Fungsi ini akan memvalidasi dan mengarahkan (redirect) pengguna
    $class->login_pelanggan();

} else {
    // Jika tidak ada form yang disubmit, tampilkan halaman login
    $class->index();
}
?>