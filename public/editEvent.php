<?php
require_once __DIR__ . '/../module/dbconnect.php';
$pdo = db();


$success = false; // flag untuk menampilkan pop up

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //tangkap data event
    $id_event       = $_POST['id_event'] ?? '';
    $nama_event     = $_POST['nama_event'] ?? '';
    $tempat         = $_POST['tempat'] ?? '';
    $tanggal        = $_POST['tanggal'] ?? '';
    $waktu          = $_POST['waktu'] ?? '';
    $kategori       = $_POST['kategori'] ?? '';
    $deskripsi      = $_POST['deskripsi'] ?? '';
    $kategori_tiket = $_POST['kategori_tiket'] ?? '';
    $nama_tiket = $_POST['nama_tiket'] ?? '';
    $jumlah_tiket = $_POST['jumlah_tiket'] ?? '';
    $harga_tiket = $_POST['harga_tiket'] ?? '';

    $narahubung = $_POST['narahubung'] ?? '';
    $email = $_POST['email'] ?? '';
    $nohp = $_POST['nohp'] ?? '';

    // Ambil data event lama
    $stmtOld = $pdo->prepare("SELECT gambar FROM event WHERE id_event = :id_event");
    $stmtOld->execute([':id_event' => $id_event]);
    $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
    $gambar = $old['gambar'];

    // Cek jika upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        // Path folder upload sebenarnya
        $uploadDir = __DIR__ . '/../module/crud/uploads/';

        // Pastikan folder ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['gambar']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath)) {
            // Simpan path relatif untuk disimpan di database
            $gambar = 'module/crud/uploads/' . $fileName;
        } else {
            echo "<p class='text-danger'>Gagal mengupload file.</p>";
        }
    }

    try {
        $pdo = db();
        $stmt = $pdo->prepare(
            "UPDATE event SET
            nama_event= :nama_event,
            tempat= :tempat,
            tanggal= :tanggal,
            waktu= :waktu,
            kategori= :kategori,
            deskripsi= :deskripsi,
            kategori_tiket= :kategori_tiket,
            nama_tiket= :nama_tiket,
            jumlah_tiket= :jumlah_tiket,
            harga_tiket= :harga_tiket,
            gambar= :gambar,
            narahubung= :narahubung,
            email= :email,
            nohp= :nohp
            WHERE id_event= :id_event"
        );
        $stmt->execute([
            ':id_event' => $id_event,
            ':nama_event' => $nama_event,
            ':tempat' => $tempat,
            ':tanggal' => $tanggal,
            ':waktu' => $waktu,
            ':kategori' => $kategori,
            ':deskripsi' => $deskripsi,
            ':kategori_tiket' => $kategori_tiket,
            ':nama_tiket' => $nama_tiket,
            ':jumlah_tiket' => $jumlah_tiket,
            ':harga_tiket' => $harga_tiket,
            ':gambar' => $gambar,
            ':narahubung' => $narahubung,
            ':email' => $email,
            ':nohp' => $nohp
        ]);

        if ($stmt->execute()) {
            header("Location: dashboardEvent.php?status=updated");
            exit;
        }

        $success =  true; //tampilan modal sukses
    } catch (PDOException $e) {
        die("Gagal Update Event: " . $e->getMessage());
    }
}

//Ambil data event untuk di tampilkan di Form edit
$id_event = $_GET['id_event'] ?? '';

$stmt = $pdo->prepare("SELECT * from event Where id_event = :id_event");
$stmt->execute([':id_event' => $id_event]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Data Event tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <!-- <link rel="stylesheet" href="css/style.css" /> -->
    <link rel="icon" href="../images/favicon-2.png" type="image/png" />
</head>

<body>
    <?php require_once __DIR__ . '/../component/navbar.php'; ?>

    <div class="container mt-5">
        <h2>Edit Event</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id_event" value="<?= htmlspecialchars($event['id_event']) ?> " />

            <div class="mb-3">
                <label for="">Nama Event</label>
                <input type="text" name="nama_event" value="<?= htmlspecialchars($event['nama_event']) ?>" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="">Tempat</label>
                <input type="text" name="tempat" value="<?= htmlspecialchars($event['tempat']) ?>" class="form-control" required />
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($event['tanggal']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Waktu</label>
                <input type="time" name="waktu" class="form-control" value="<?= htmlspecialchars($event['waktu']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Kategori Event</label>
                <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($event['kategori']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required><?= htmlspecialchars($event['deskripsi']) ?></textarea>
            </div>

            <div class="mb-3">
                <label>Kategori Tiket</label>
                <input type="text" name="kategori_tiket" class="form-control" value="<?= htmlspecialchars($event['kategori_tiket']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Jenis Tiket</label>
                <input type="text" name="nama_tiket" class="form-control" value="<?= htmlspecialchars($event['nama_tiket']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Jumlah Tiket</label>
                <input type="text" name="jumlah_tiket" class="form-control" value="<?= htmlspecialchars($event['jumlah_tiket']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Harga Tiket</label>
                <input type="text" name="harga_tiket" class="form-control" value="<?= htmlspecialchars($event['harga_tiket']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Nama Narahubung</label>
                <input type="text" name="narahubung" class="form-control" value="<?= htmlspecialchars($event['narahubung']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($event['email']) ?>" required>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="nohp" class="form-control" value="<?= htmlspecialchars($event['nohp']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Gambar</label><br>
                <img src="../module/crud/uploads/<?= htmlspecialchars($event['gambar']) ?>" width="120" alt="Event Image" class="mb-2"><br>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="dashboardEvent.php" class="btn btn-secondary">Batal</a>

        </form>

    </div>

</body>

</html>