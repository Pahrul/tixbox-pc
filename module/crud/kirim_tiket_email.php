<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../dbconnect.php';
require_once __DIR__ . '/generate_tiket.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
// Cek input & session
if (!isset($_POST['id_order'])) {
    die("Akses tidak valid.");
}

$id_order = $_POST['id_order'];
$pdo = db();

$stmt = $pdo->prepare(" SELECT o.*, c.nama_lengkap, c.email, e.nama_event, e.tanggal, e.waktu
    FROM orders o
    JOIN customers c ON o.id_customer = c.id_customer
    JOIN event e ON o.id_event = e.id_event
    WHERE o.id_order = :id_order");
$stmt->execute([':id_order' => $id_order]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order tidak ditemukan.");
}

// Gunakan email dari customer
$email_target = $order['email'] ?? null;
if (!$email_target) {
    die("Email tujuan tidak ditemukan.");
}
//generete PDF
$pdf_file = generate_tiket_pdf(
    $order,
    [
        'nama_event' => $order['nama_event'],
        'tanggal' => $order['tanggal'],
        'waktu' => $order['waktu']
    ],
    [
        'nama_lengkap' => $order['nama_lengkap']
    ]
);
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // ganti
    $mail->SMTPAuth = true;
    $mail->Username = 'tixbox41@gmail.com';
    $mail->Password = 'ttpz gzsd rpfa efxl';
    $mail->SMTPSecure =  PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    $mail->setFrom('tixbox41@gmail.com', 'TixBox');
    $mail->addAddress($order['email'], $order['nama_lengkap']);
    $mail->Subject = 'Tiket Event: ' . $order['nama_event'];
    $mail->Body = "Halo " . $order['nama_lengkap'] . ",\n\nBerikut tiket event Anda.\n\nSalam, TixBox";
    $mail->addAttachment($pdf_file);

    $mail->send();
    echo "Tiket berhasil dikirim ke email Anda!";
} catch (Exception $e) {
    echo "Gagal mengirim email: " . $mail->ErrorInfo;
}
