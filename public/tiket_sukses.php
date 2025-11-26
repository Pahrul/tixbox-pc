<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/../module/dbconnect.php';
require_once __DIR__ . '/../vendor/autoload.php'; // mPDF
use Mpdf\Mpdf;

$pdo = db();

// Ambil id_order dari URL
$id_order = $_GET['id_order'] ?? null;
if (!$id_order) {
    die("Order tidak ditemukan.");
}

// Ambil order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id_order = ?");
$stmt->execute([$id_order]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order || $order['status_pembayaran'] != 'berhasil') {
    die("Order tidak ditemukan atau pembayaran belum selesai.");
}

// Cek kepemilikan customer
if (isset($_SESSION['id_customer'])) {
    $id_customer = $_SESSION['id_customer'];
    if ($order['id_customer'] != $id_customer) {
        die("Anda tidak memiliki akses ke tiket ini.");
    }
} else {
    // Jika user belum login, simpan sementara id_customer dari order
    $id_customer = $order['id_customer'];
}

// Ambil event
$stmt2 = $pdo->prepare("SELECT * FROM event WHERE id_event = ?");
$stmt2->execute([$order['id_event']]);
$event = $stmt2->fetch(PDO::FETCH_ASSOC);
if (!$event) {
    die("Event tidak ditemukan.");
}

// Ambil customer
$stmt3 = $pdo->prepare("SELECT * FROM customers WHERE id_customer = ?");
$stmt3->execute([$id_customer]);
$customer = $stmt3->fetch(PDO::FETCH_ASSOC);

$path = __DIR__ . '/../module/crud/generate_tiket.php';
// var_dump($path);
// var_dump(file_exists($path));

// Generate tiket PDF
require_once __DIR__ . '/../module/crud/generate_tiket.php';
$pdf_file = generate_tiket_pdf($order, $event, $customer);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            padding-top: 80px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-brand img {
            height: 50px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-download {
            background: #0d6efd;
            color: #fff;
        }

        .btn-download:hover {
            background: #0b5ed7;
            color: #fff;
        }

        .btn-email {
            background: #198754;
            color: #fff;
        }

        .btn-email:hover {
            background: #157347;
            color: #fff;
        }

        .ticket-info span {
            font-weight: 600;
        }

        .event-img {
            border-radius: 12px;
            max-height: 300px;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-dark  fixed-top justify-content-center">
        <div class="header ">
            <img src="/tixbox/images/tixbox.jpeg" class="rounded float-start" alt="Tiket Box Logo" width="150">
            <span style="font-size: 28px; font-weight:bold;">Tiket Box</span>
        </div>
    </nav>

    <div class="container mt-5 my-5">
        <h3 class="text-primary mb-4">Pembayaran Berhasil!</h3>

        <div class="card p-4 mb-4">
            <img src="../<?= htmlspecialchars($event['gambar']) ?>" alt="Event Image" class="img-fluid mb-3">
            <h4><?= htmlspecialchars($event['nama_event']) ?></h4>
            <p><strong>Tanggal:</strong> <?= date('d F Y', strtotime($event['tanggal'])) ?></p>
            <p><strong>Nama Pemesan:</strong> <?= htmlspecialchars($customer['nama_lengkap']) ?></p>
            <p><strong>Jumlah Tiket:</strong> <?= htmlspecialchars($order['jumlah_tiket']) ?></p>
        </div>

        <!-- <a href="<?= htmlspecialchars($pdf_file) ?>" class="btn btn-success mb-2" download>Download Tiket</a> -->
        <?php
        // misal $pdf_file = generate_tiket_pdf(...)
        $pdf_filename = basename($pdf_file); // ambil nama file saja
        $pdf_url = '/tixbox/public/' . $pdf_filename; // sesuaikan path URL dengan folder public
        ?>
        <a href="<?= htmlspecialchars($pdf_url) ?>" class="btn btn-success mb-2" download>Download Tiket</a>

        <form action="../module/crud/kirim_tiket_email.php" method="post">
            <input type="hidden" name="id_order" value="<?= htmlspecialchars($id_order) ?>">
            <button type="submit" class="btn btn-primary">Kirim Tiket ke Email</button>
        </form>
    </div>
</body>

</html>