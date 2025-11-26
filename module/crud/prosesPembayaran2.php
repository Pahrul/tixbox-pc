<?php
// Debug-friendly
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../dbconnect.php";
require_once __DIR__ . "/../xendit_helper.php";
session_start();

$conn = db();
$db = $conn; // sekarang $db valid

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

// Pastikan semua data dikirim
if (!isset($_POST['id_order']) || !isset($_POST['metode_pembayaran'])) {
    die("Data tidak lengkap.");
}

// Ambil data dari form sebelumnya
$id_order = $_POST['id_order'];
$metode_pembayaran = $_POST['metode_pembayaran'];

// Ambil data order dari DB
$stmt = $conn->prepare("SELECT * FROM orders WHERE id_order = ?");
$stmt->execute([$id_order]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order tidak ditemukan");
}

// Ambil data event untuk harga tiket
$stmt2 = $conn->prepare("SELECT harga_tiket FROM event WHERE id_event = ?");
$stmt2->execute([$order['id_event']]);
$event = $stmt2->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event tidak ditemukan");
}

// Hitung grand total
$jumlah_tiket = $order['jumlah_tiket'];
$harga_tiket = $event['harga_tiket'];
$subtotal = $harga_tiket * $jumlah_tiket;
$tax = $subtotal * 0.10;
$admin_fee = 10000;
$grand_total = $subtotal + $tax + $admin_fee;

// Update grand total di tabel orders
$stmt3 = $conn->prepare("UPDATE orders SET total_harga = :total_harga WHERE id_order = :id_order");
$stmt3->execute([
    ':total_harga' => $grand_total,
    ':id_order' => $id_order
]);

// Ambil nama pemesan dari tabel customers
$stmt2 = $conn->prepare("SELECT nama_lengkap FROM customers WHERE id_customer = ?");
$stmt2->execute([$order['id_customer']]);
$customer = $stmt2->fetch(PDO::FETCH_ASSOC);
$nama_pemesan = $customer['nama_lengkap'] ?? 'Pembeli'; // fallback jika tidak ada nama

// Buat external_id unik
$external_id = 'order-' . $id_order . '-' . time();
// $amount = $order['total_harga'];
$status = 'pending';

// **Set environment variable sementara (untuk development di XAMPP)**
// putenv('APP_ENV=development');
putenv('XENDIT_API_KEY=xnd_development_JR7gj3DvtRdJqbs0L2OS3J3OnubOCbWrnTQfP12FTbG14I36kQ4sxoAyceDa'); // ganti dengan API Key dev

try {
    if ($metode_pembayaran == 'Virtual Account') {
        // === Create Virtual Account ===

        // === Buat Virtual Account (Closed VA supaya expected_amount diterima) ===
        $res = create_virtual_account($external_id, 'BCA', $nama_pemesan, $amount);

        if ($res['status'] >= 200 && $res['status'] < 300) {
            $data = $res['body'];
            $kode_pembayaran = $data['id'];
            $va_number = $data['account_number'];

            $stmt = $conn->prepare("INSERT INTO payments 
                (id_order, metode_pembayaran, external_id, kode_pembayaran, amount, status, va_number)
                VALUES (:id_order, :metode, :external_id, :kode_pembayaran, :amount, :status, :va_number)");

            $stmt->execute([
                ':id_order' => $id_order,
                ':metode' => $metode_pembayaran,
                ':external_id' => $external_id,
                ':kode_pembayaran' => $kode_pembayaran,
                ':amount' => $grand_total,
                ':status' => $status,
                ':va_number' => $va_number
            ]);

            header("Location: /tixbox/public/pembayaran.php?id_order=$id_order");
            exit;
        } else {
            throw new Exception("Xendit VA Error: " . json_encode($res['body']));
        }
    } elseif ($metode_pembayaran == 'QRIS') {
        // === Create QRIS / Payment Request ===

        $external_id = 'order-' . $id_order . '-' . time();
        $callback_url = 'https://wroth-unnomadically-irwin.ngrok-free.dev/tixbox/module/webhook_xendit.php';
        $amount = $order['total_harga']; // 🔥 perbaikan di sini

        $res = create_qris($external_id, $amount, $callback_url);
        // echo "<pre>"; print_r($res); exit;


        // $res = xendit_request('POST', '/qr_codes', $payload);
        // echo "<pre>";
        // print_r($res);
        // echo "</pre>";
        // exit;

        if ($res['status'] >= 200 && $res['status'] < 300) {
            $data = $res['body'];

            // Ambil string QR asli dari Xendit
            $qr_string = $data['qr_string'] ?? null;


            if (!$qr_string) {
                throw new Exception("QRIS tidak mengembalikan qr_string: " . json_encode($data));
            }

            $stmt = $conn->prepare("INSERT INTO payments (id_order, metode_pembayaran, external_id, amount, status, qr_string)
                                    VALUES (:id_order, :metode_pembayaran, :external_id, :amount, :status, :qr_string)");
            $stmt->execute([
                ':id_order' => $id_order,
                ':metode_pembayaran' => $metode_pembayaran,
                ':external_id' => $external_id,
                ':amount' => $grand_total,
                ':status' => $status,
                ':qr_string' => $qr_string
            ]);


            // simpan ke session supaya bisa ditampilkan di halaman pembayaran
            $_SESSION['payment_info'] = [
                'id_order' => $id_order,
                'metode_pembayaran' => $metode_pembayaran,
                'amount' => $grand_total,
                'qr_string' => $qr_string,

            ];

            header("Location: /tixbox/public/pembayaran.php?id_order=$id_order");
            exit;
        } else {
            throw new Exception("Xendit QR Error: " . json_encode($res['body']));
        }
    } else {
        // === Default: Payment Link / Invoice ===
        $tiket_sukses_url = 'https://wroth-unnomadically-irwin.ngrok-free.dev/tixbox/public/tiket_sukses.php?id_order=' . $id_order;

        $res = create_invoice(
            $external_id,
            $grand_total,
            'Pembayaran Tiket #' . $id_order,
            $tiket_sukses_url,
            'https://wroth-unnomadically-irwin.ngrok-free.dev/failed.php'
        );

        if ($res['status'] >= 200 && $res['status'] < 300) {
            $data = $res['body'];
            $stmt = $db->prepare("INSERT INTO payments 
                (id_order, metode_pembayaran, external_id, kode_pembayaran, amount, status, payment_url)
                VALUES (:id_order, :metode, :external_id, :kode_pembayaran, :amount, :status, :payment_url)");

            $stmt->execute([
                ':id_order' => $id_order,
                ':metode' => $metode_pembayaran,
                ':external_id' => $external_id,
                ':kode_pembayaran' => $data['id'],
                ':amount' => $grand_total,
                ':status' => $status,
                ':payment_url' => $data['invoice_url']
            ]);

            $_SESSION['payment_info'] = [
                'id_order' => $id_order,
                'metode_pembayaran' => $metode_pembayaran,
                'payment_url' => $data['invoice_url'],
                'amount' => $grand_total
            ];

            header("Location:  " . $data['invoice_url']);
            exit;
        } else {
            throw new Exception("Xendit Invoice Error: " . json_encode($res['body']));
        }
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan pada proses pembayaran:<br>" . $e->getMessage();
}
