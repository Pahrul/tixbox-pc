<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Tixbox</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!--<link rel="stylesheet" href="css/style.css" />-->
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding-top: 0;
        }

        .hero {
            background: linear-gradient(to right, #0d6efd, #6610f2);
            color: #fff;
            padding: 80px 20px;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 40px;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .hero p {
            font-size: 1.2rem;
            margin-top: 15px;
        }

        .feature-card {
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            background: #fff;
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card i {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }
    </style>
</head>

<body>
    <?php require_once '../../tixbox/component/navbar.php' ?>


    <!-- Hero Section -->
    <div class="container">
        <div class="hero">
            <h1>Tentang TixBox</h1>
            <p>Aplikasi web sederhana untuk pemesanan tiket secara online, cepat dan aman.</p>
        </div>

        <!-- Features / About Section -->
        <h2 class="section-title">Fitur & Layanan</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center">
                    <i class="bi bi-calendar-event"></i>
                    <h5 class="mt-3">Buat Event Online</h5>
                    <p>Buat event secara online lengkap dengan detail nama event, tempat, dan harga tiket.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center">
                    <i class="bi bi-ticket-perforated-fill"></i>
                    <h5 class="mt-3">Lihat Tiket Pesanan</h5>
                    <p>Menampilkan tiket yang sudah dipesan secara online, sehingga mudah diakses kapan saja.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center">
                    <i class="bi bi-credit-card-fill"></i>
                    <h5 class="mt-3">Pembayaran Aman</h5>
                    <p>Pembayaran menggunakan API Xendit, aman dan cepat. Sistem terus dikembangkan untuk kenyamanan pengguna.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="feature-card text-center">
                    <i class="bi bi-music-note-beamed"></i>
                    <h5 class="mt-3">Event Saat Ini</h5>
                    <p>Saat ini TixBox menampilkan event konser. Kedepannya akan menambah seminar, workshop, dan festival.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="feature-card text-center">
                    <i class="bi bi-gear-fill"></i>
                    <h5 class="mt-3">Pengembangan Terus-Menerus</h5>
                    <p>TixBox akan terus dikembangkan untuk fitur-fitur baru dan pengalaman pengguna yang lebih baik.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>