<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <div class="row" style="padding-top:10px">
    <div class="col-12 text-center">
      <h4 style="color:lightgrey; padding-top:5px;"><?=$_SESSION['nama']?></h4>
    </div>
  </div>
  <div class="text-center">
    <a href="admin.php" class="brand-link">
      <img src="dist/img/logo.png" alt="AdminLTE Logo" class="img-circle" width="50%" style="opacity:.8;">
    </a>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="admin.php" class="nav-link <?php if($title=='DASHBOARD'){echo 'active';}?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if($_SESSION['role']=='admin'){ ?>

        <!-- Menu -->
        <li class="nav-item">
          <a href="admin.php?menu" class="nav-link <?php if($title=='MENU'){echo 'active';}?>">
            <i class="nav-icon fas fa-utensils"></i>
            <p>Menu</p>
          </a>
        </li>

        <!-- Reservasi -->
        <li class="nav-item">
          <a href="admin.php?reservasi" class="nav-link <?= (isset($_GET['reservasi'])) ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-calendar-check"></i>
            <p>Reservasi</p>
          </a>
        </li>

        <!-- Pelanggan -->
        <li class="nav-item">
          <a href="admin.php?pelanggan" class="nav-link <?= (isset($_GET['pelanggan'])) ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-user-friends"></i>
            <p>Pelanggan</p>
          </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
          <a href="admin.php?logout" class="nav-link">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

        <?php } ?>
      </ul>
    </nav>
  </div>
</aside>
