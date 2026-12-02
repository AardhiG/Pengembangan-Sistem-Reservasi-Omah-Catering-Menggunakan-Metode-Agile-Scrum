<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RESERVASI RESTORAN | Login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page" >
<div class="login-box">
  <div class="login-logo" >
    <b>LOGIN </b> 
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>

<?php
// === Pesan timeout 15 menit ===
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


      <form action="admin.php?login" method="post">
        <div class="input-group mb-3">
          <input type="username" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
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
          <!-- /.col -->
          <div class="col-12">
            <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
      </form>
      <br>
          <div class="col-12">
            <a href="admin.php?register"><button  class="btn btn-info btn-block">Register</button></a>
          </div>
          <!-- /.col --><br>
              <div align="center"><a href="admin.php?lupa_password">
                Lupa Password
              </a></div>
        </div>
      <!-- /.social-auth-links -->

      <p class="mb-0">
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
