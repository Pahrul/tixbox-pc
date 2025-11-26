<?php
require_once __DIR__ . "/../dbconnect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_order = $_POST['id_order'] ?? null;
    $metode_pembayaran = $_POST['metode_pembayaran'] ?? null;
    $grand_total = $_POST['grand_total'] ?? null;

    //Validasi sederhana
    if (!$id_order || !$metode_pembayaran || !$grand_total) {
        $_SESSION['error_message'] = "Data pembayaran tidak lengkap.";
        header("Location: /tixbox/public/konfirmasi.php");
        exit;
    }

    try {
        $db = db();
        $db->beginTransaction();

        //Generete Kode Pembayaran
        $kode_pembayaran = strtoupper(substr($metode_pembayaran, 0, 3)) . time();

        //Insert ke Tabel Payment
        $stmt = $db->prepare("INSERT INTO payment (id_order,metode_pembayaran,kode_pembayaran,jumlah_bayar,tgl_bayar)
                                VALUE (?, ?, ?, ?,NOW())");
        $stmt->execute([$id_order, $metode_pembayaran, $kode_pembayaran, $grand_total]);

        //Update status Order ke pending
        $update = $db->prepare("UPDATE orders SET status_pembayaran='pending' WHERE id_order= ? ");
        $update->execute([$id_order]);

        $db->commit();

        //simpan ke session untuk ke halaman berikutnya
        $_SESSION['payment_info'] = [
            'id_order' => $id_order,
            'metode_pembayaran' => $metode_pembayaran,
            'kode_pembayaran' => $kode_pembayaran,
            'grand_total' => $grand_total
        ];

        //Redirect k ehalaman instruksi pembayaran
        header("Location: /tixbox/public/pembayaran.php");
        exit;
    } catch (PDOException $e) {
        $db->rollBack();
        die("Terjadi kesalahan pada proses pembayaran" . $e->getMessage());
    }
} else {
    echo "Akses tidak valid.";
}
