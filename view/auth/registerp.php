<?php
// Jika session belum dimulai di file lain, baris ini penting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi ke database (asumsi $con sudah ada dari admin.php, jika tidak, tambahkan koneksi)
if (!isset($con)) {
    $con = new mysqli("localhost", "root", "", "reservasi_restoran");
    if ($con->connect_error) {
        die("Koneksi gagal: " . $con->connect_error);
    }
}

// ======================================================
// LOGIKA UNTUK MEMPROSES PENDAFTARAN (BARU)
// ======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    $nama_pelanggan = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'pelanggan'; // Role default untuk registrasi

    // VALIDASI NOMOR HP (hanya angka)
if (!ctype_digit($no_hp)) {
    $_SESSION['message'] = '<div class="alert alert-danger">Nomor HP hanya boleh berisi angka!</div>';
    header("Location: registerp.php");
    exit();
}

// VALIDASI EMAIL
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['message'] = '<div class="alert alert-danger">Format email tidak valid!</div>';
    header("Location: registerp.php");
    exit();
}


    // Enkripsi password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek dulu apakah username sudah ada
    $stmt_cek = $con->prepare("SELECT id_pelanggan FROM pelanggan WHERE username = ?");
    $stmt_cek->bind_param("s", $username);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        $_SESSION['message'] = '<div class="alert alert-danger">Username sudah terdaftar. Silakan gunakan username lain.</div>';
    } else {
        // Jika username aman, masukkan data baru
        $stmt_insert = $con->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp, email, alamat, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssssss", $nama_pelanggan, $no_hp, $email, $alamat, $username, $hashed_password, $role);
        
        if ($stmt_insert->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">Registrasi berhasil! Silakan login.</div>';
            header("Location: loginp.php"); 
            exit();
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">Registrasi gagal: ' . $stmt_insert->error . '</div>';
        }
        $stmt_insert->close();
    }
    $stmt_cek->close();
    
    header("Location: registerp.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RESERVASI RESTORAN | Register</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">
<div class="login-box">
  <div class="login-logo">
    <b>REGISTER</b> 
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Daftar akun baru</p>
      <?php 
        if(isset($_SESSION['message'])){
          if($_SESSION['message']!=''){
            echo $_SESSION['message'];
            $_SESSION['message']='';
          }
        }
      ?>

      <form action="registerp.php" method="post">
        
        <div class="input-group mb-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="tel" name="no_hp" class="form-control" placeholder="Nomor HP (Contoh: 0812...)" pattern="[0-9]{10,15}" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>

        <!-- Tambahan: Email -->
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>

        <!-- Tambahan: Alamat -->
        <div class="input-group mb-3">
          <input type="text" name="alamat" class="form-control" placeholder="Alamat Lengkap" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-map-marker-alt"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-at"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
            
        <input type="submit" name="submit" class="btn btn-info btn-block text-light" style="font-size:20px;border-radius:10px" value="Register">
      </form>

      <p class="mt-3 mb-0 text-center">
        <a href="loginp.php" class="text-center">Saya sudah punya akun</a>
      </p>
    </div>
  </div>
</div>

<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>
