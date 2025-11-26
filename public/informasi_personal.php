<?php
session_start();
// Hubungkan ke database
require_once __DIR__ . '/../module/dbconnect.php'; // pastikan path sesuai
//require_once __DIR__ . '/../module/function.php'; // untuk base_url() dsb

$pdo = db(); // buat koneksi ke PDO

// Ambil data dari session hasil pemesanan tiket
$tiket_pesanan = $_SESSION['tiket_pesanan'] ?? null;
$id_tiket = $tiket_pesanan['id_tiket'] ?? null;
$id_event = $tiket_pesanan['id_event'] ?? ($_GET['id_event'] ?? null);
$jumlah_tiket = $tiket_pesanan['jumlah_tiket'] ?? (isset($_GET['jumlah']) ? intval($_GET['jumlah']) : 1);

// Ambil data event
$event = null;
if ($id_event) {
    $stmt = $pdo->prepare("SELECT * FROM event WHERE id_event = ?");
    $stmt->execute([$id_event]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ambil data user login
$user_data = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Jika user sudah login, prefill form
$nama_lengkap = $user_data['nama'] ?? '';
$email        = $user_data['email'] ?? '';
$no_hp        = $user_data['no_hp'] ?? '';
$no_identitas = $user_data['no_identitas'] ?? '';
$tgl_lahir    = $user_data['tgl_lahir'] ?? '';
$jenis_kelamin = $user_data['jenis_kelamin'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Personal</title>
    <title>Pilih Tiket</title>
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
            background-color: #fff;
        }

        .step-indicator {
            font-weight: 600;
            margin-top: 20px;
        }

        .step-indicator span.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 4px;
        }

        .event-banner img {
            width: 100%;
            border-radius: 6px;
            object-fit: cover;
        }

        .ticket-box {
            border: 1px solid #e3e3e3;
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
        }

        .btn-pesan {
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        .btn-pesan:hover {
            background-color: #0b5ed7;
        }

        /* Step Progress Sticky */
        .step-indicator-wrapper {
            position: sticky;
            top: 70px;
            /* jarak dari navbar (atur sesuai tinggi navbar kamu) */
            z-index: 999;
            background: #fff;
            padding: 10px 0;
            border-bottom: 1px solid #e3e3e3;
        }

        /* .step-indicator {
            font-weight: 600; */


        .step-indicator span {
            color: #555;
            margin: 0 10px;
            transition: color 0.3s, border-color 0.3s;
        }

        .step-indicator span.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 4px;
        }

        .card {
            border-radius: 12px;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>

    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../component/navbar.php'; ?>
    <div class="container mt-4">
        <!-- Step progress -->
        <div class="step-indicator-wrapper mb-4 ">
            <div class="text-center step-indicator">
                <span>Pilih Kategori</span>
                <span class="active">Informasi Personal</span>
                <span>Konfirmasi</span>
                <span>Bayar</span>
            </div>
        </div>
        <!-- Akhir Step progress -->


        <div class="container mt-4">
            <!-- Ringkasan Pemesanan-->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Ringkasan Pemesanan</h5>
                    <p><strong>Event:</strong> <?= htmlspecialchars($event['nama_event']) ?></p>
                    <p><strong>Tanggal:</strong> <?= date('d F Y', strtotime($event['tanggal'])) ?></p>
                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($event['lokasi'] ?? '-') ?></p>
                    <hr>
                    <p><strong>Kategori Tiket:</strong> <?= htmlspecialchars($event['kategori_tiket']) ?></p>
                    <p><strong>Jumlah Tiket:</strong> <?= $jumlah_tiket ?></p>
                    <p><strong>Harga per Tiket:</strong> Rp <?= number_format($event['harga_tiket'], 0, ',', '.') ?></p>
                    <h5 class="text-primary mt-3">
                        Grand Total: Rp <?= number_format($event['harga_tiket'] * $jumlah_tiket, 0, ',', '.') ?>
                    </h5>
                </div>
            </div>

            <!-- Form Informasi Personal -->
            <form id="formPersonal" action="../module/crud/prosesInformasiPersonal.php" method="post" class="mt-4">
                <input type="hidden" name="id_tiket" value="<?php htmlspecialchars($id_tiket) ?>">

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($nama_lengkap) ?>" required>

                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">No Handphone</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($no_hp) ?>" required pattern="\d{10,15}" title="Masukkan nomor HP 10-15 digit">
                </div>

                <div class="mb-3">
                    <label for="no_identitas" class="form-label">No Identitas (KTP/Passport)</label>
                    <input type="text" class="form-control" id="no_identitas" name="no_identitas" required maxlength="20">
                </div>

                <div class="mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki_laki" value="Laki-laki" required>
                            <label class="form-check-label" for="laki_laki">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan">
                            <label class="form-check-label" for="perempuan">Perempuan</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="agree" name="agree">
                    <label class="form-check-label" for="agree">Dengan klik lanjut, saya menyetujui syarat dan ketentuan</label>
                </div>

                <div class="d-flex justify-content-between mb-5">
                    <a href="pilihTiket.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" id="btnLanjut" class="btn btn-primary" disabled>Lanjut</button>
                </div>
            </form>
        </div>

    </div>

    <script>
        const checkbox = document.getElementById('agree');
        const btnLanjut = document.getElementById('btnLanjut');

        // Toggle tombol lanjut
        checkbox.addEventListener('change', function() {
            btnLanjut.disabled = !this.checked;
        });

        // Cek sebelum submit
        document.getElementById('formPersonal').addEventListener('submit', function(e) {
            if (!checkbox.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui syarat dan ketentuan sebelum melanjutkan.');
            }
        });
    </script>

</body>

</html>