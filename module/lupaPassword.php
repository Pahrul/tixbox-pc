<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password</title>
  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>

  <style>
    body {
      background-color: #f8f9fa;
    }

    .login-container {
      background-color: #ffffff;
      padding: 2.5rem;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
    }

    .btn-tixbox-login {
      background-color: #343a40;
      color: #fff;
      width: 100%;
      transition: background-color 0.3s ease;
    }

    .btn-tixbox-login:hover {
      background-color: #d0f75eff;
    }

    .footer-text {
      margin-top: 1rem;
      text-align: center;
      font-size: 14px;
    }

    .footer-text a {
      color: #6c757d;
    }

    .footer-text a:hover {
      color: #343a40;
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

      <!-- Kiri: Logo + Brand -->
      <div class="d-flex align-items-center">
        <img src="../images/tixbox.jpeg" alt="Logo Tiket Box"
          style="width: 170px; height: 60px; object-fit: cover; border-radius: 8px; background-color: white; padding: 3px;"
          class="me-2">
        <a class="navbar-brand fw-bold" href="#">Tiket Box</a>
      </div>

      <!-- Tombol toggle (mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTixbox"
        aria-controls="navbarPOS" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Kanan: Tombol Login / Logout -->
      <div class="d-flex">
        <!-- Contoh: jika user belum login -->
        <a href="../module/login.php" class="btn btn-outline-light me-2">Login</a>
        <!-- Jika user sudah login, ganti dengan tombol Logout -->
        <!-- <a href="logout.php" class="btn btn-danger">Logout</a> -->
      </div>

    </div>
  </nav>
  <!-- Akhir Navbar -->

  <!-- Form Lupa Password -->
  <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="login-container">
      <h4 class="text-center mb-3">Lupa Password</h4>
      <p class="text-center text-muted mb-4" style="font-size: 14px;">
        Masukkan email Anda, kami akan mengirimkan link untuk mengatur ulang password.
      </p>

      <form action="crud/prosesLupaPassword.php" method="post">
        <div class="mb-3">
          <label for="email" class="form-label">Alamat Email</label>
          <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            placeholder="Masukkan email Anda"
            required />
        </div>

        <button type="submit" class="btn btn-tixbox-login">Kirim Link Reset</button>
      </form>

      <div class="footer-text">
        <a href="../module/login.php" class="text-decoration-none">Kembali ke Login</a>
      </div>
    </div>
  </div>



  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>