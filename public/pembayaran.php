<?php
session_start();

// Pastikan ada data payment di session
if (!isset($_SESSION['payment_info'])) {
    header("Location: /tixbox/public/konfirmasi.php");
    exit;
}

$payment = $_SESSION['payment_info'];

// Ambil data event dari database
require_once __DIR__ . "/../module/dbconnect.php";


$db = db();

// Pastikan ada data payment di session
if (!isset($_SESSION['payment_info'])) {
    header("Location: /tixbox/public/konfirmasi.php");
    exit;
}

$payment = $_SESSION['payment_info'];

// Ambil data order
if (!isset($_GET['id_order'])) {
    die("Order tidak ditemukan.");
}
$id_order = $_GET['id_order'];

$stmt = $db->prepare("SELECT * FROM orders WHERE id_order = ?");
$stmt->execute([$id_order]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order tidak ditemukan");
}

// Ambil data pembayaran terbaru
$stmt2 = $db->prepare("SELECT * FROM payments WHERE id_order = ? ORDER BY id_pembayaran DESC LIMIT 1");
$stmt2->execute([$id_order]);
$payment = $stmt2->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    die("Pembayaran belum dibuat.");
}

function format_rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Tentukan QR image
$qr_image_url = '';
if ($payment['metode_pembayaran'] === 'QRIS') {
    $qr_string = $payment['qr_string'] ?? 'some-random-qr-string';

    // Untuk sandbox, QR akan dummy. Production akan QR asli
    $qr_image_url = "https://chart.googleapis.com/chart?chs=250x250&cht=qr&chl=" . urlencode($qr_string) . "&choe=UTF-8";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style_pembayaran.css" />
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
        }

        .card {
            margin: 100px auto;
            max-width: 500px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background: #fff;
        }

        .title {
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 20px;
        }

        .info {
            margin-bottom: 10px;
        }

        .qr-img {
            max-width: 200px;
            display: block;
            margin-top: 10px;
        }

        .btn-pay {
            display: inline-block;
            padding: 10px 20px;
            background: #0d6efd;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }

        .timer {
            font-weight: 600;
            color: #d9534f;
            margin-bottom: 15px;
            text-align: center;
        }

        .header {
            background: #000;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .header img {
            height: 50px;
            margin-right: 10px;
            vertical-align: middle;
        }

        /* Step progress bar */
        .step-indicator-wrapper {
            position: sticky;
            top: 70px;
            z-index: 100;
            /* pastikan step bar di atas gambar */
            background: #fff;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .step-indicator span {
            color: #777;
            margin: 0 15px;
            font-weight: 500;
        }

        .step-indicator span.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 4px;
            font-weight: 600;
        }

        .event-card {
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .event-card img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .timer-card,
        .payment-card {
            border-radius: 10px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .timer-card {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #d9534f;
        }

        .payment-info div {
            margin-bottom: 12px;
        }

        .qr-img {
            max-width: 200px;
            display: block;
            margin-top: 10px;
        }

        .btn-confirm {
            padding: 8px 20px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-dark  fixed-top justify-content-center">
        <div class="header ">
            <img src="/tixbox/images/tixbox.jpeg" class="rounded float-start" alt="Tiket Box Logo">
            <span style="font-size: 28px; font-weight:bold;">Tiket Box</span>
        </div>
    </nav>
    <!-- Step progress -->
    <div class="row justify-content-center mb-4 " style="margin-top: 100px;">
        <div class="col-md-8">
            <div class="step-indicator-wrapper text-center mt-4  ">
                <div class="step-indicator ">
                    <span>Pilih Kategori</span>
                    <span>Informasi Personal</span>
                    <span>Konfirmasi</span>
                    <span class="active">Bayar</span>
                </div>
            </div>


            <div class="card">
                <div class="title">Detail Pembayaran</div>

                <div class="timer">Sisa Waktu Pembayaran: <span id="countdown">15:00</span></div>

                <div class="info">Kode Pemesanan: <strong><?= htmlspecialchars($order['kode_pemesanan'] ?? $id_order) ?></strong></div>
                <div class="info">Total Pembayaran: <strong><?= format_rupiah($payment['amount']) ?></strong></div>
                <div class="info">Metode Pembayaran: <strong><?= htmlspecialchars($payment['metode_pembayaran']) ?></strong></div>

                <?php if ($payment['metode_pembayaran'] == 'Virtual Account'): ?>
                    <div class="info">Bank: <strong>BCA</strong></div>
                    <div class="info">Nomor VA: <strong><?= htmlspecialchars($payment['va_number']) ?></strong></div>
                    <div class="info">Harap transfer tepat sesuai jumlah di atas.</div>

                <?php elseif ($payment['metode_pembayaran'] == 'QRIS'): ?>
                    <div class="info text-center">
                        <h6>Scan QRIS untuk Membayar</h6>
                        <?php if ($qr_image_url): ?>
                            <img src="<?= $qr_image_url ?>" alt="QRIS" class="qr-img">
                            <p class="text-muted mt-2">Gunakan aplikasi e-wallet (OVO, GoPay, DANA, ShopeePay, dsb) untuk scan kode QR di atas.</p>
                        <?php else: ?>
                            <div class="alert alert-warning">QR Code belum tersedia. Silakan ulangi proses pembayaran.</div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <script>
                // Timer 15 menit
                let timeLeft = 15 * 60; // detik
                const countdownEl = document.getElementById('countdown');

                function updateTimer() {
                    let minutes = Math.floor(timeLeft / 60);
                    let seconds = timeLeft % 60;
                    countdownEl.textContent = `${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
                    if (timeLeft > 0) {
                        timeLeft--;
                        setTimeout(updateTimer, 1000);
                    } else {
                        alert("Waktu pembayaran habis!");
                        window.location.href = "/tixbox/public/konfirmasi.php";
                    }
                }

                updateTimer();

                // Cek status pembayaran setiap 5 detik
                function cekStatus() {
                    fetch('/tixbox/module/cek_status.php?id_order=<?= $id_order ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'berhasil' || data.status === 'PAID') {
                                // Redirect ke halaman tiket
                                window.location.href = "/tixbox/public/tiket_sukses.php?id_order=<?= $id_order ?>";
                            }
                        })
                        .catch(err => console.error('Error cek status:', err));
                }

                // Jalankan polling
                setInterval(cekStatus, 20000);
            </script>

</body>

</html>