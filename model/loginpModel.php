<?php
class loginpModel {

    /**
     * Memproses login pelanggan.
     * Mengambil data dari $_POST, memvalidasi, dan mengarahkan pengguna.
     */
    public function login_pelanggan() {
        
        // 1. Ambil koneksi database global (dari admin.php)
        global $con;

        // 2. Ambil data dari form
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // 3. Siapkan query untuk mencari pelanggan
        $stmt = $con->prepare("SELECT * FROM pelanggan WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // 4. Cek apakah username ditemukan
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // 5. Verifikasi password yang di-hash
            if (password_verify($password, $user['password'])) {
                
                // 6. Cek role pengguna
                if ($user['role'] == 'pelanggan') {
                    // Jika pelanggan, login berhasil
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Arahkan ke halaman paket menu
                    header("Location: view/wonoboga/paket.php");
                    exit();
                } else {
                    // Jika rolenya admin, tolak login
                    $_SESSION['message'] = '<div class="alert alert-danger">Akun ini adalah akun Admin. Silakan login di halaman admin.</div>';
                }

            } else {
                // Jika password salah
                $_SESSION['message'] = '<div class="alert alert-danger">Password salah.</div>';
            }
        } else {
            // Jika username tidak ditemukan
            $_SESSION['message'] = '<div class="alert alert-danger">Username tidak ditemukan.</div>';
        }
        $stmt->close();
        
        // 7. Jika login gagal, kembalikan ke halaman login pelanggan
        header("Location: admin.php?loginp"); 
        exit();
    }
}
?>