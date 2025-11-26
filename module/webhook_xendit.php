<?php
require_once __DIR__ . "/dbconnect.php";
$conn = db();

// Ambil raw payload
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/log_webhook.txt', date('Y-m-d H:i:s') . " - RAW INPUT: " . $input . PHP_EOL, FILE_APPEND);

$data = json_decode($input, true);

// === HANDLE FORMAT QRIS ===
if (isset($data['event']) && $data['event'] === 'qr.payment') {
    $external_id = $data['data']['reference_id'] ?? null;
    $status = strtoupper($data['data']['status'] ?? '');

    file_put_contents(__DIR__ . '/log_webhook.txt', "QRIS DETECTED: external_id $external_id status $status" . PHP_EOL, FILE_APPEND);
}
// === HANDLE FORMAT VIRTUAL ACCOUNT ===
elseif (isset($data['external_id'])) {
    $external_id = $data['external_id'];
    $status = 'SUCCEEDED'; // VA webhook selalu berarti sukses

    file_put_contents(__DIR__ . '/log_webhook.txt', "VIRTUAL ACCOUNT DETECTED: external_id $external_id" . PHP_EOL, FILE_APPEND);
} else {
    file_put_contents(__DIR__ . '/log_webhook.txt', "ERROR: Unknown format" . PHP_EOL, FILE_APPEND);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'OK']);
    exit;
}

// Mapping status
switch ($status) {
    case 'SUCCEEDED':
    case 'COMPLETED':
        $status_db = 'PAID';
        break;
    case 'FAILED':
    case 'VOIDED':
        $status_db = 'FAILED';
        break;
    default:
        $status_db = 'PENDING';
        break;
}

// Update payments
$stmt = $conn->prepare("UPDATE payments SET status = :status WHERE external_id = :external_id LIMIT 1");
$stmt->execute([
    ':status' => $status_db,
    ':external_id' => $external_id
]);


// === Jika status PAID, kurangi jumlah tiket di event ===
if ($status_db === 'PAID') {
    // Ambil id_order dari payment
    $stmt2 = $conn->prepare("SELECT id_order FROM payments WHERE external_id = :external_id LIMIT 1");
    $stmt2->execute([':external_id' => $external_id]);
    $payment = $stmt2->fetch(PDO::FETCH_ASSOC);

    if ($payment) {
        $id_order = $payment['id_order'];
        // Ambil jumlah_tiket dan id_event dari orders
        $stmt3 = $conn->prepare("SELECT id_event, jumlah_tiket,status_pembayaran FROM orders WHERE id_order = :id_order LIMIT 1");
        $stmt3->execute([':id_order' => $id_order]);
        $order = $stmt3->fetch(PDO::FETCH_ASSOC);

        if ($order && $order['status_pembayaran'] != 'berhasil') {
            // Kurangi jumlah tiket di event secara ATOMIK
            $stmt4 = $conn->prepare("
                UPDATE event
                SET jumlah_tiket = jumlah_tiket - :qty
                WHERE id_event = :id_event AND jumlah_tiket >= :qty
            ");
            $stmt4->execute([
                ':qty' => $order['jumlah_tiket'],
                ':id_event' => $order['id_event']
            ]);


            file_put_contents(__DIR__ . '/log_webhook.txt', "TIKET UPDATED: Event ID " . $order['id_event'] . " - dikurangi " . $order['jumlah_tiket'] . PHP_EOL, FILE_APPEND);
            // Update status orders
            $stmt5 = $conn->prepare("UPDATE orders SET status_pembayaran = 'berhasil' WHERE id_order = :id_order");
            $stmt5->execute([':id_order' => $id_order]);

            file_put_contents(__DIR__ . '/log_webhook.txt', "ORDERS UPDATED: Order ID $id_order -> berhasil" . PHP_EOL, FILE_APPEND);
        }
    }
}



http_response_code(200);
echo json_encode(['status' => 'OK']);
