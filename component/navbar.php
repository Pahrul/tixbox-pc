<?php
// Pastikan fungsi base_url() sudah di-include
require_once $_SERVER['DOCUMENT_ROOT'] . '/tixbox/module/function.php';

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container-fluid px-4">

    <!-- Kiri: Logo + Brandd -->
    <div class="d-flex align-items-center">
      <img src="<?php echo base_url('images/tixbox.jpeg'); ?>" alt="Logo Tiket Box"
        style="width: 150px; height: 55px; object-fit: cover; border-radius: 8px; background-color: white; padding: 3px;"
        class="me-3">
      <a class="navbar-brand fw-bold fs-4 text-uppercase tracking-wide" href="<?php echo base_url('index.php'); ?>">Tiket Box</a>
    </div>

    <!-- Tombol toggle (mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTixbox"
      aria-controls="navbarTixbox" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Tengah: Menu -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarTixbox">
      <ul class="navbar-nav gap-3">
        <li class="nav-item"><a class="nav-link fw-semibold nav-hover" href="<?php echo base_url('index.php'); ?>">MENU</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold nav-hover" href="<?php echo base_url('addEvent.php'); ?>">ADD EVENT</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold nav-hover" href="<?php echo base_url('public/dashboardEvent.php'); ?>">DASHBOARD</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold nav-hover" href="<?php echo base_url('public/about.php'); ?>">ABOUT</a></li>

      </ul>
    </div>

    <!-- Kanan: Tombol Login -->
    <div class="d-flex">
      <a href="<?php echo base_url('module/login.php'); ?>" class="btn btn-login">Login</a>
      <!-- Jika user sudah login:
      <a href="<?php echo base_url('logout.php'); ?>" class="btn btn-logout ms-2">Logout</a> -->
    </div>
  </div>
</nav>

<!-- CSS Kustom -->
<style>
  .navbar {
    font-family: 'Poppins', sans-serif;
    letter-spacing: 0.3px;
  }

  .navbar-brand {
    color: #f8f9fa !important;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .navbar-brand:hover {
    color: gold !important;
    transform: scale(1.05);
  }

  .nav-hover {
    position: relative;
    color: #f8f9fa !important;
    transition: all 0.3s ease;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .nav-hover::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 3px;
    left: 50%;
    background-color: gold;
    transition: all 0.3s ease;
    transform: translateX(-50%);
  }

  .nav-hover:hover {
    color: gold !important;
  }

  .nav-hover:hover::after {
    width: 50%;
  }

  .btn-login {
    color: white;
    border: 2px solid gold;
    font-weight: 600;
    border-radius: 30px;
    padding: 6px 20px;
    transition: all 0.3s ease;
  }

  .btn-login:hover {
    background-color: gold;
    color: #212529;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.6);
    transform: translateY(-2px);
  }

  .btn-logout {
    background-color: crimson;
    color: white;
    border-radius: 30px;
    font-weight: 600;
    padding: 6px 20px;
    transition: all 0.3s ease;
  }

  .btn-logout:hover {
    background-color: #ff3b3b;
    transform: translateY(-2px);
  }

  @media (max-width: 992px) {
    .navbar-brand {
      font-size: 1.2rem;
    }

    .nav-hover {
      font-size: 0.95rem;
      text-align: center;
    }

    .btn-login {
      margin-top: 10px;
      width: 100%;
    }
  }
</style>