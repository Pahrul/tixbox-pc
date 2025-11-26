<?php
session_start();
require_once __DIR__ . '/../module/dbconnect.php'; // pastikan path sesuai

// Pastikan data order ada di session
$id_order = $_SESSION['id_order'] ?? null;
$order_info = $_SESSION['order_info'] ?? null;
$customer_info = $_SESSION['customer_info'] ?? null;

if (!$id_order || !$order_info) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data pesanan tidak ditemukan. Silakan ulangi pemesanan.</div></div>";
    exit;
}

// Ambil data event dari database
$db = db();
$stmt = $db->prepare("SELECT nama_event, tanggal, deskripsi,harga_tiket
                       FROM event WHERE id_event =? ");
$stmt->execute([$order_info['id_event']]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Event tidak ditemukan.</div></div>";
    exit;
}

//Perhitungan Harga
$jumlah_tiket = $order_info['jumlah_tiket'];
$harga_tiket = $event['harga_tiket'];
$subtotal = $harga_tiket * $jumlah_tiket;
$tax = $subtotal * 0.10;
$admin_fee = 10000;
$grand_total = $subtotal + $tax + $admin_fee;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <!-- <link rel="stylesheet" href="../css/style.css" />-->
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 12px;
        }

        h4,
        h5,
        h6 {
            font-weight: 600;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .payment-option {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: 0.3s;
            background: #fff;
        }

        .payment-option:hover {
            border-color: #0d6efd;
            background-color: #e7f1ff;
        }

        .payment-option input {
            margin-right: 10px;
        }

        /* Step progress fixed */
        .step-indicator-wrapper-wrapper {
            position: fixed;
            top: 70px;
            left: 50%;
            transform: translateX(-50%);
            max-width: 720px;
            width: 100%;
            z-index: 999;
            padding: 0 15px;
        }

        .step-indicator-wrapper {
            background: #fff;
            border-radius: 12px;
            border-bottom: 1px solid #e3e3e3;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
        }

        .step-indicator span {
            color: #888;
            margin: 0 12px;
            transition: 0.3s;
        }

        .step-indicator span.active {
            color: #0d6efd;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 5px;
            font-weight: 600;
        }

        /* Ringkasan pembayaran */
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .summary-row strong {
            font-weight: 500;
        }

        .grand-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0d6efd;
            margin-top: 10px;
        }

        /* Card shadow & spacing */
        .card-body {
            padding: 2rem;
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../component/navbar.php'; ?>
    <div class="container mt-5">
        <!-- Step progress fixed -->
        <div class="step-indicator-wrapper-wrapper mb-4">
            <div class="step-indicator-wrapper text-center">
                <div class="step-indicator">
                    <span>Pilih Kategori</span>
                    <span>Informasi Personal</span>
                    <span class="active">Konfirmasi</span>
                    <span>Bayar</span>
                </div>
            </div>
        </div>

        <!-- Konten utama -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="text-primary mb-4">Konfirmasi Pembayaran</h4>

                        <!-- Info Event -->
                        <div class="mb-4">
                            <h5><?= htmlspecialchars($event['nama_event']) ?></h5>
                            <p><strong>Tanggal:</strong> <?= htmlspecialchars(date('d F Y', strtotime($event['tanggal']))) ?></p>
                            <p><strong>Deskripsi:</strong> <?= htmlspecialchars($event['deskripsi']) ?></p>
                        </div>
                        <hr>

                        <!-- Ringkasan Harga -->
                        <div class="mb-4">
                            <div class="summary-row"><span>Harga Tiket</span><span>Rp <?= number_format($harga_tiket, 0, ',', '.') ?></span></div>
                            <div class="summary-row"><span>Jumlah Tiket</span><span><?= $jumlah_tiket ?></span></div>
                            <div class="summary-row"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
                            <div class="summary-row"><span>Tax (10%)</span><span>Rp <?= number_format($tax, 0, ',', '.') ?></span></div>
                            <div class="summary-row"><span>Biaya Admin</span><span>Rp <?= number_format($admin_fee, 0, ',', '.') ?></span></div>
                            <div class="grand-total">Grand Total: Rp <?= number_format($grand_total, 0, ',', '.') ?></div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <h6 class="fw-bold mb-3">Pilih Metode Pembayaran</h6>
                        <form action="../module/crud/prosesPembayaran2.php" method="post">
                            <input type="hidden" name="id_order" value="<?= htmlspecialchars($id_order) ?>">
                            <input type="hidden" name="grand_total" value="<?= $grand_total ?>">

                            <div class="mb-3">
                                <div class="payment-option">
                                    <label><input type="radio" name="metode_pembayaran" value="Virtual Account" required>Virtual Account (BCA, BNI, Mandiri, dll)</label>
                                </div>
                                <div class="payment-option mt-2">
                                    <label><input type="radio" name="metode_pembayaran" value="QRIS" required>QR Code (QRIS, Gopay, Ovo, Dana)</label>
                                </div>
                                <div class="payment-option mt-2">
                                    <label><input type="radio" name="metode_pembayaran" value="Transfer Bank" required>Transfer Bank (Manual)</label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="pilihTiket.php" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Lanjut Ke Pembayaran</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>