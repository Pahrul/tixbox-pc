<?php
require_once __DIR__ . "/../dbconnect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    // Ambil input dan sanitasi
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $no_identitas = trim($_POST['no_identitas']);
    $tgl_lahir = trim($_POST['tgl_lahir']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);

    // Ambil data tiket/event dari session
    $id_event = $_SESSION['tiket_pesanan']['id_event'] ?? null;
    $jumlah_tiket = $_SESSION['tiket_pesanan']['jumlah_tiket'] ?? 1;

    // Validasi input kosong
    if (empty($nama_lengkap) || empty($email) || empty($no_hp) || empty($no_identitas) || empty($tgl_lahir) || empty($jenis_kelamin)) {
        $_SESSION["error_message"] = "Lengkapi semua data!";
        die("Lengkapi semua data!");
        header("Location: ../../public/informasi_personal.php?id_event=" . urlencode($id_event));
        exit;
    }

    try {
        $db = db();
        $db->beginTransaction(); // Mulai transaction
        // Query insert data customers
        $sql = "INSERT INTO customers (nama_lengkap, email, no_hp, no_identitas,tgl_lahir,jenis_kelamin ) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->execute([$nama_lengkap, $email, $no_hp, $no_identitas, $tgl_lahir, $jenis_kelamin]);

        $id_customer = $db->lastInsertId();

        //  Ambil harga tiket/event
        $stmt = $db->prepare("SELECT harga_tiket, nama_event,jumlah_tiket FROM event WHERE id_event = ?");
        $stmt->execute([$id_event]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event) {
            throw new Exception("Event tidak ditemukan.");
        }
        // Cek stok tiket
        if ($jumlah_tiket > $event['jumlah_tiket']) {
            $db->rollBack();
            $_SESSION['error_message'] = "Tiket tidak tersedia, sisa tiket: " . $event['jumlah_tiket'];
            header("Location: ../../public/pilihTiket.php?id_event=" . urlencode($id_event));
            exit;
        }


        //Hitung harga Tiket
        $total_harga = $event['harga_tiket'] * $jumlah_tiket;

        // 3. Insert ke orders
        $sql_order = "INSERT INTO orders (id_customer, id_event,jumlah_tiket, total_harga, status_pembayaran, tgl_pemesanan)
                      VALUES (?, ?, ?, ?,?, NOW())";
        $stmt_order = $db->prepare($sql_order);
        $stmt_order->execute([$id_customer, $id_event, $jumlah_tiket, $total_harga, 'pending']);

        $id_order = $db->lastInsertId();

        $db->commit(); // Commit transaction

        // Simpan info penting di session untuk halaman konfirmasi
        $_SESSION['id_order'] = $id_order;
        $_SESSION['customer_info'] = [
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'no_hp' => $no_hp,
        ];
        $_SESSION['order_info'] = [
            'id_event' => $id_event,
            'nama_event' => $event['nama_event'],
            'jumlah_tiket' => $jumlah_tiket,
            'total_harga' => $total_harga
        ];

        // Set pesan sukses dan redirect ke halaman konfirmasi
        //$_SESSION["success_message"] = "Registrasi berhasil! Silakan login.";
        header("Location: /tixbox/public/konfirmasi.php");
        exit;
    } catch (PDOException $e) {
        $db->rollBack();
        die("Terjadi kesalahan database: " . $e->getMessage());
    }
} else {
    echo "Akses tidak valid.";
}
