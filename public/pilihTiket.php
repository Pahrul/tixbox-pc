<?php
require_once __DIR__ . '/../module/dbconnect.php';
$pdo = db();

if (!isset($_SESSION)) {
    session_start();
}


// cek login
$isLoggedIn = isset($_SESSION["user_id"]);




// Ambil data event dari database
$id_event = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id_event) {
    $stmt = $pdo->prepare("SELECT * FROM event WHERE id_event = ?");
    $stmt->execute([$id_event]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $event = null;
}

// Simpan data tiket sementara jika user belum login
if (!$isLoggedIn && $event) {
    $_SESSION['preselected_ticket'] = [
        'id_event' => $event['id_event'],
        'kategori_tiket' => $event['kategori_tiket'],
        'harga_tiket' => $event['harga_tiket'],
        'jumlah_tiket' => 1
    ];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tiket</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    <!-- <link rel="stylesheet" href="css/style.css" /> -->
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />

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
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../component/navbar.php'; ?>
    <div class="container mt-4">
        <!-- Step progress -->
        <div class="step-indicator-wrapper mb-4 ">
            <div class="text-center step-indicator">
                <span class="active">Pilih Kategori</span>
                <span>Informasi Personal</span>
                <span>Konfirmasi</span>
                <span>Bayar</span>
            </div>
        </div>

        <?php if ($event): ?>
            <!-- Banner Event -->
            <div class="event-banner mb-4 text-center">
                <?php
                // Buat path gambar yang benar agar bisa diakses dari browser
                $gambarPath = $event['gambar'] ?? '';
                if (!empty($gambarPath)) {
                    // Tambahkan "../" karena folder module ada di luar folder public
                    $gambarPath = "../" . ltrim($gambarPath, '/');
                } else {
                    $gambarPath = "../images/no-image.jpg"; // fallback kalau kosong
                }
                ?>

                <div class="event-banner mb-4 text-center">
                    <img src="<?php echo htmlspecialchars($gambarPath); ?>"
                        alt="Banner Event"
                        class="img-fluid rounded shadow-sm"
                        style="max-height:250px; object-fit:cover;">
                </div>

            </div>

            <h4 class="fw-bold"><?php echo htmlspecialchars($event['nama_event']); ?></h4>
            <p class="text-muted"><?php echo htmlspecialchars($event['tema'] ?? ''); ?></p>

            <!-- Kiri: Ringkasan -->
            <div class="row mt-4">
                <div class="col-md-7">
                    <div class="p-3 border rounded bg-light shadow-sm">
                        <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($event['nama_event']); ?></h5>
                        <h class="fw-bold mb-3"><?php echo htmlspecialchars($event['tempat']); ?></h6>
                            <ul class="list-unstyled small">
                                <li>✱ Standing</li>
                                <li>✱ Tiket Exclude Tax Dan Admin Fee</li>
                            </ul>
                            <h5 class="fw-bold text-primary mb-3">
                                Rp. <?php echo number_format($event['harga_tiket'], 0, ',', '.'); ?>
                            </h5>


                            <div class="mb-3 w-50">
                                <label for="jumlah" class="form-label">Jumlah Tiket</label>
                                <input type="number" id="jumlah" name="jumlah" class="form-control w-50" min="1" value="1" required>
                            </div>

                    </div>
                </div>

                <!-- Kanan: Ringkasan -->
                <div class="col-md-5">
                    <div class="ticket-box shadow-sm">
                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($event['nama_event']); ?></h6>
                        <small><?php echo date('d F Y', strtotime($event['tanggal'])); ?></small>
                        <hr>
                        <p>Jumlah (1 Tiket)</p>
                        <p class="fw-bold text-end">RP. <?php echo number_format($event['harga_tiket'], 0, ',', '.'); ?></p>

                        <!--Validasi login-->
                        <?php if ($isLoggedIn): ?>
                            <form action="../module/crud/prosesPilihTiket.php" method="POST">
                                <input type="hidden" name="id_event" value="<?php echo $event['id_event']; ?>">
                                <input type="hidden" name="kategori_tiket" value="<?php echo htmlspecialchars($event['kategori_tiket']); ?>">
                                <input type="hidden" name="harga_tiket" value="<?php echo htmlspecialchars($event['harga_tiket']); ?>">

                                <input type="hidden" name="jumlah_tiket" id="jumlah_hidden" value="1">
                                <button type="submit" class="btn btn-pesan w-100 mt-2">Pilih Tiket</button>
                            </form>
                        <?php else: ?>

                            <!-- Jika belum login, tampilkan modal login -->
                            <button type="button" class="btn btn-pesan w-100 mt-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                                Pilih Tiket
                            </button>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning mt-4 text-center">Event tidak ditemukan.</div>
        <?php endif; ?>
    </div>

    <!-- Modal Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="loginModalLabel">Login Dulu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Anda harus login terlebih dahulu untuk memilih tiket.
                    <form action="../module/crud/prosesLogin.php" method="POST" class="mt-3">
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>">

                        <div class="mb-2">
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div>
                        <div class="mb-2">
                            <input type="password" class="form-control" name="password" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="mt-2 text-center">
                        Belum punya akun? <a href="../module/register.php">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Sync jumlah input kiri dengan form kanan
        const jumlahInput = document.getElementById('jumlah');
        const jumlahHidden = document.getElementById('jumlah_hidden');

        const jumlahDisplay = document.querySelector('.ticket-box p');
        const harga = <?php echo (int)$event['harga_tiket']; ?>;

        jumlahInput.addEventListener('input', () => {
            const jumlah = parseInt(jumlahInput.value) || 1;
            jumlahHidden.value = jumlah;
            jumlahDisplay.textContent = `Jumlah (${jumlah} Tiket)`;
            const total = harga * jumlah;
            document.querySelector('.ticket-box .fw-bold.text-end').textContent =
                `Rp. ${total.toLocaleString('id-ID')}`;
        });
        // Inisialisasi saat halaman load
        jumlahInput.dispatchEvent(new Event('input'));
    </script>



</body>

</html>