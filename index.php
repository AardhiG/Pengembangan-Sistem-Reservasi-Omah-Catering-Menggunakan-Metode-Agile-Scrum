<?php 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Omah Catering - Solusi Katering Wonosobo</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #2e7d32; /* Hijau tua yang elegan */
      --secondary-color: #ffd54f; /* Kuning untuk aksen */
      --text-dark: #333;
      --text-light: #f8f9fa;
    }

    .btn-login {
      background: linear-gradient(90deg, #ffc107, #28a745);
      color: #000;
      border: none;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 8px;
      transition: 0.3s;
  }

  .btn-login:hover {
      opacity: 0.8;
  }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--text-dark);
    }

    h1, h2, h3, h4, h5, h6 {
      font-weight: 600;
    }
    
    .section-padding {
      padding: 80px 0;
    }

    /* Navbar */
    .navbar {
      transition: background-color 0.4s ease-in-out, padding 0.4s ease-in-out;
    }
    .navbar-scrolled {
      background-color: white !important;
      padding-top: 5px !important;
      padding-bottom: 5px !important;
      box-shadow: 0 4px 6px rgba(0,0,0,.05);
    }
    .navbar .nav-link {
        color: #fff;
    }
    .navbar-scrolled .nav-link {
        color: var(--text-dark) !important;
    }
    .navbar-scrolled .navbar-brand {
        color: var(--text-dark) !important;
    }
    .navbar-scrolled .navbar-toggler-icon {
        filter: invert(1);
    }
    .navbar .btn-brand {
      background-color: var(--secondary-color);
      color: var(--text-dark);
      border: none;
      font-weight: 500;
      padding: 0.5rem 1.2rem;
    }
    .navbar-scrolled .btn-brand {
        background-color: var(--primary-color);
        color: var(--text-light);
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)), url("view/wonoboga/images/galeri2.jpg") center/cover no-repeat;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
    }

    .btn-warning {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
        color: var(--text-dark);
        font-weight: 500;
        padding: 12px 30px;
    }

    /* Why Choose Us Section */
    .feature-icon {
      font-size: 3rem;
      color: var(--primary-color);
    }

    /* Paket Catering Section */
    .paket-card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid #eee;
    }
    .paket-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,.1);
    }
    .paket-card img {
      width: 100%;
      height: 100%;
      min-height: 250px;
      object-fit: cover;
    }

    /* Galeri */
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    }
    .gallery-item img {
        transition: transform 0.4s ease;
    }
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    .gallery-item .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        opacity: 0;
        transition: opacity 0.4s ease;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 2rem;
    }
     .gallery-item:hover .overlay {
        opacity: 1;
    }

    /* Footer */
    .footer {
      background-color: #222;
      color: white;
    }
    .footer a {
      color: var(--secondary-color);
      text-decoration: none;
    }
    .footer a:hover {
      color: white;
    }
    .footer .social-icons a {
        font-size: 1.5rem;
        margin: 0 10px;
        color: white;
    }

  </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">

  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" href="#">Omah Catering</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="#hero">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#why-us">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
          <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="#footer">Kontak</a></li>
        </ul>
        

      </div>
      <!-- ====== AREA BUTTON LOGIN / HAI USER (DILUAR COLLAPSE) ====== -->
<div class="d-flex align-items-center">

    <?php if(!isset($_SESSION['username'])): ?>
        <!-- Kalau BELUM login -->
        <a href="view/auth/loginp.php" class="btn btn-brand rounded-pill d-none d-lg-block ms-2">Login</a>
    <?php else: ?>
        <!-- Kalau SUDAH login -->
        <span class="text-white me-3 fw-bold">
            Hallo, <?= $_SESSION['username']; ?> 👋
        </span>
        <a href="view/auth/logoutp.php" class="btn btn-danger btn-sm me-2">
            Logout
        </a>
    <?php endif; ?>

    <!-- Tombol Hubungi Kami -->
    <button type="button" 
            class="btn btn-brand rounded-pill d-none d-lg-block ms-2" 
            data-bs-toggle="modal" data-bs-target="#contactModal">
        Hubungi Kami
    </button>

</div>

    </div>
</nav>

  <section id="hero" class="hero text-center">
    <div class="container">
      <h1 class="display-4">Cita Rasa Terbaik untuk Momen Spesial Anda</h1>
      <p class="lead my-4">Omah Catering Wonosobo menyediakan hidangan lezat dan pelayanan profesional untuk segala jenis acara.</p>
      <a href="view/wonoboga/paket.php" class="btn btn-outline-success">Lihat Detail Menu</a>
    </div>
  </section>

  <section id="why-us" class="section-padding">
    <div class="container text-center">
      <h2 class="mb-4">Kenapa Memilih Omah Catering?</h2>
      <p class="lead mb-5 mx-auto" style="max-width: 700px;">Kami berkomitmen memberikan yang terbaik, karena kepuasan Anda adalah prioritas utama kami.</p>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-icon mb-3"><i class="bi bi-egg-fried"></i></div>
          <h5 class="fw-bold">Menu Beragam & Lezat</h5>
          <p>Dari masakan tradisional Wonosobo hingga hidangan modern, semua dimasak dengan bahan baku segar pilihan.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon mb-3"><i class="bi bi-people-fill"></i></div>
          <h5 class="fw-bold">Pelayanan Profesional</h5>
          <p>Tim kami yang ramah dan berpengalaman siap membantu memastikan acara Anda berjalan lancar dan sukses.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon mb-3"><i class="bi bi-wallet2"></i></div>
          <h5 class="fw-bold">Harga Terjangkau</h5>
          <p>Kami menawarkan berbagai pilihan paket katering berkualitas yang dapat disesuaikan dengan anggaran Anda.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="paket" class="section-padding bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2>Paket Katering Populer</h2>
        <p class="lead">Pilihan paket yang paling sering dipesan oleh pelanggan kami.</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-lg-10">
            <div class="card paket-card shadow-sm">
                <div class="row g-0">
                    <div class="col-md-5">
                        <img src="view/wonoboga/images/menu1.WEBP" class="img-fluid" alt="Paket Nasi Kotak">
                    </div>
                    <div class="col-md-7 d-flex align-items-center">
                        <div class="card-body p-4">
                            <h5 class="card-title fs-4">Paket Nasi Box Hemat</h5>
                            <p class="card-text">Pilihan praktis untuk syukuran, rapat, atau arisan. Terdiri dari nasi, lauk utama, sayur, sambal, dan buah.</p>
                            <p class="fw-bold fs-5 text-success">Mulai dari Rp28.000 / kotak</p>
                            <a href="view/wonoboga/paket.php" class="btn btn-outline-success">Lihat Detail Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-10">
            <div class="card paket-card shadow-sm">
                <div class="row g-0">
                     <div class="col-md-7 d-flex align-items-center order-md-1">
                        <div class="card-body p-4 text-md-end">
                            <h5 class="card-title fs-4">Paket Andalan</h5>
                            <p class="card-text">Menu lengkap dan bervariasi yang cocok untuk acara keluarga atau kantor. Disajikan hangat dan menarik.</p>
                            <p class="fw-bold fs-5 text-success">Mulai dari Rp37.000 / porsi</p>
                            <a href="view/wonoboga/paket.php" class="btn btn-outline-success">Lihat Detail Menu</a>
                        </div>
                    </div>
                    <div class="col-md-5 order-md-2">
                        <img src="view/wonoboga/images/menu5.WEBP" class="img-fluid" alt="Paket Prasmanan">
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="text-center mt-5">
         <a href="view/wonoboga/paket.php" class="btn btn-warning rounded-pill btn-lg">Lihat Semua Paket</a>
      </div>
    </div>
  </section>
  
  <section id="galeri" class="section-padding">
    <div class="container text-center">
      <h2 class="mb-5">Galeri Momen Spesial</h2>
      <div class="row g-4">
        <div class="col-md-3 col-6"><div class="gallery-item shadow"><img src="view/wonoboga/images/galeri-homepage.JPG" class="img-fluid" alt="Galeri 1"><div class="overlay"><i class="bi bi-search"></i></div></div></div>
        <div class="col-md-3 col-6"><div class="gallery-item shadow"><img src="view/wonoboga/images/galeri-homepage2fix.JPG" class="img-fluid" alt="Galeri 2"><div class="overlay"><i class="bi bi-search"></i></div></div></div>
        <div class="col-md-3 col-6"><div class="gallery-item shadow"><img src="view/wonoboga/images/galeri-homepage3.JPG" class="img-fluid" alt="Galeri 3"><div class="overlay"><i class="bi bi-search"></i></div></div></div>
        <div class="col-md-3 col-6"><div class="gallery-item shadow"><img src="view/wonoboga/images/galeri-homepage4.JPG" class="img-fluid" alt="Galeri 4"><div class="overlay"><i class="bi bi-search"></i></div></div></div>
      </div>
       <div class="text-center mt-5">
         <a href="view/wonoboga/galeri.html" class="btn btn-success rounded-pill px-4">Lihat Galeri Lengkap</a>
       </div>
    </div>
  </section>

  <section id="testimonials" class="section-padding bg-light">
      <div class="container text-center">
          <h2 class="mb-5">Apa Kata Mereka?</h2>
          <div class="col-md-8 mx-auto">
              <i class="bi bi-quote fs-1 text-muted"></i>
              <p class="lead fst-italic">"Makanannya enak-enak, pelayanannya juga ramah banget. Acara syukuran keluarga jadi makin meriah berkat Omah Catering. Recommended!"</p>
              <h5 class="mt-3 fw-bold">- Ibu Siti Aisyah, Wonosobo</h5>
          </div>
      </div>
    </section>

  <footer id="footer" class="footer pt-5 pb-4">
    <div class="container text-center text-md-start">
      <div class="row gy-4">
        <div class="col-md-4 col-lg-4 col-xl-4 mx-auto">
          <h5 class="text-uppercase fw-bold">Omah Catering</h5>
          <hr class="mb-4 mt-0 d-inline-block" style="width: 60px; background-color: var(--secondary-color); height: 2px"/>
          <p>Solusi praktis dan lezat untuk segala kebutuhan konsumsi acara Anda di Wonosobo dan sekitarnya. Hubungi kami untuk penawaran terbaik.</p>
        </div>
        <div class="col-md-4 col-lg-2 col-xl-2 mx-auto">
          <h5 class="text-uppercase fw-bold">Navigasi</h5>
           <hr class="mb-4 mt-0 d-inline-block" style="width: 60px; background-color: var(--secondary-color); height: 2px"/>
          <p><a href="#hero">Beranda</a></p>
          <p><a href="#paket">Paket</a></p>
          <p><a href="#galeri">Galeri</a></p>
        </div>
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto">
          <h5 class="text-uppercase fw-bold">Kontak</h5>
           <hr class="mb-4 mt-0 d-inline-block" style="width: 60px; background-color: var(--secondary-color); height: 2px"/>
          <p><i class="bi bi-geo-alt-fill me-3"></i>Jl. LetJend Supratman, Wonosobo</p>
          <p><i class="bi bi-envelope-fill me-3"></i>kontak@omahcatering.com</p>
          <p><i class="bi bi-telephone-fill me-3"></i>+62 812 3456 7890</p>
        </div>
      </div>
       <div class="text-center p-3 mt-4">
        <div class="social-icons">
            <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-white"><i class="bi bi-whatsapp"></i></a>
        </div>
        <p class="mt-3">&copy; 2025 Omah Catering. All Rights Reserved.</p>
      </div>
    </div>
  </footer>
   <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contactModalLabel">Hubungi Kami</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Anda bisa menghubungi kami melalui kontak di bawah ini untuk konsultasi dan pemesanan:</p>
          <ul class="list-unstyled">
            <li class="mb-3">
              <i class="bi bi-whatsapp" style="color: #25D366;"></i>
              <strong>WhatsApp:</strong> <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a>
            </li>
            <li class="mb-3">
              <i class="bi bi-instagram" style="color: #E4405F;"></i>
              <strong>Instagram:</strong> <a href="https://www.instagram.com/omahcatering" target="_blank">@omahcatering</a>
            </li>
            <li class="mb-2">
              <i class="bi bi-envelope" style="color: #6c757d;"></i>
              <strong>Email:</strong> <a href="mailto:kontak@omahcatering.com">kontak@omahcatering.com</a>
            </li>
          </ul>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Navbar background change on scroll
    const nav = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        nav.classList.add('navbar-scrolled');
      } else {
        nav.classList.remove('navbar-scrolled');
      }
    });
  </script>
</body>
</html>