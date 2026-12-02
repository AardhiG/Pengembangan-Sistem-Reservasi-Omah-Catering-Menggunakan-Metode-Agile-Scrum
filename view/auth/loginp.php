<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $con->prepare("SELECT * FROM pelanggan WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // --- JIKA USER DITEMUKAN ---
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($user['role'] === 'pelanggan') {

                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();


                header("Location: ../../index.php");
exit;


            } else {
                $_SESSION['message'] = '<div class="alert alert-danger">Akun ini untuk Admin.</div>';
            }

        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">Password salah.</div>';
        }

    } else {
        $_SESSION['message'] = '<div class="alert alert-danger">Username tidak ditemukan.</div>';
    }

    $stmt->close();

    // Redirect jika gagal login
    header("Location: loginp.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Pelanggan - Omah Catering</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page"> 
<div class="login-box">
  <div class="login-logo">
    <b>Login Pelanggan</b> 
  </div>
  <div class="card">
    <div class="card-body login-card-body">
  <p class="login-box-msg">Login untuk melanjutkan pemesanan</p>

  <?php 
  // === Pesan timeout karena tidak ada aktivitas ===
  if (isset($_GET['message']) && $_GET['message'] == 'timeout') {
      echo "<div class='alert alert-warning text-center'>
              Sesi Anda berakhir karena tidak ada aktivitas selama 15 menit.
            </div>";
  }

  // === Pesan error lain ===
  if(isset($_SESSION['message'])){
    if($_SESSION['message']!=''){
      echo $_SESSION['message'];
      $_SESSION['message']='';
    }
  }
  ?>

      <form action="loginp.php" method="post">
        
        <?php
        // Ini tidak diperlukan lagi jika tujuan login hanya ke paket.php
        // if (isset($_GET['redirect'])) {
        //     echo '<input type="hidden" name="redirect_to" value="' . htmlspecialchars($_GET['redirect']) . '">';
        // }
        ?>

        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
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
        
        <div class="row">
          <div class="col-12">
            <button type="submit" name="submit" class="btn btn-success btn-block">Sign In</button>
          </div>
        </div>
      </form>

      <div class="social-auth-links text-center mb-3">
        <p>- ATAU -</p>
        <a href="registerp.php" class="btn btn-block btn-info">
          <i class="fas fa-user-plus mr-2"></i> Register Akun Baru
        </a>
      </div>

      <p class="mb-1 text-center">
        <a href="../../admin.php?lupa_password">Lupa Password</a>
      </p>
    </div>
  </div>
</div>
<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>