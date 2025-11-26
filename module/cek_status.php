<?php
require_once __DIR__ . '/../module/dbconnect.php';
$conn = db();

$id_order = $_GET['id_order'] ?? null;
if (!$id_order) {
    echo json_encode(['status' => 'ERROR']);
    exit;
}

$stmt = $conn->prepare("SELECT status_pembayaran FROM orders WHERE id_order = ?");
$stmt->execute([$id_order]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

$status = $order['status_pembayaran'] ?? 'PENDING';

echo json_encode(['status' => $status]);
