<?php
require_once __DIR__ . "/../dbconnect.php";
session_start();

// Cek login
if (!isset($_SESSION["user_id"])) {
    $_SESSION["error_message"] = "Anda harus login untuk memesan tiket.";
    $id_event = $_POST['id_event'] ?? '';
    header("Location: ../../public/pilihTiket.php?id=" . urlencode($id_event));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi dan ambil input
    $id_event = filter_input(INPUT_POST, 'id_event', FILTER_VALIDATE_INT);
    $jumlah_beli = (int)trim($_POST['jumlah_tiket']);

    if (!$id_event) {
        $_SESSION['error_message'] = "ID event tidak valid.";
        header("Location: ../../public/pilihTiket.php");
        exit;
    }

    if ($jumlah_beli <= 0) {
        $_SESSION['error_message'] = "Jumlah tiket tidak valid.";
        header("Location: ../../public/pilihTiket.php?id=" . urlencode($id_event));
        exit;
    }

    $db = db();

    // Ambil data event dari database
    $stmt = $db->prepare("SELECT nama_event, harga_tiket, jumlah_tiket, kategori_tiket 
                          FROM event WHERE id_event = ? LIMIT 1");
    $stmt->execute([$id_event]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        $_SESSION['error_message'] = "Event tidak ditemukan.";
        header("Location: ../../public/pilihTiket.php");
        exit;
    }

    // Cek ketersediaan tiket
    if ($jumlah_beli > $event['jumlah_tiket']) {
        $_SESSION['error_message'] = "Jumlah tiket melebihi stok yang tersedia.";
        header("Location: ../../public/pilihTiket.php?id_event=" . urlencode($id_event));
        exit;
    }

    // Hitung total harga
    $total_harga = $event['harga_tiket'] * $jumlah_beli;

    // Simpan ke session untuk halaman Informasi Personal
    $_SESSION['tiket_pesanan'] = [
        'id_event'       => $id_event,
        'nama_event'     => $event['nama_event'],
        'kategori_tiket' => $event['kategori_tiket'],
        'harga_tiket'    => $event['harga_tiket'],
        'jumlah_tiket'   => $jumlah_beli,
        'total_harga'    => $total_harga
    ];

    // Redirect ke halaman Informasi Personal
    header("Location: ../../public/informasi_personal.php?id_event=" . urlencode($id_event));
    exit;
}

// Jika bukan POST
$_SESSION['error_message'] = "Akses tidak valid.";
header("Location: ../../public/pilihTiket.php");
exit;
