<?php
require_once __DIR__ . '/../module/dbconnect.php';

if (!isset($_POST['id_event'])) {
    die("Event tidak ditemukan.");
}

$id_event = $_POST['id_event'];

try {
    $pdo = db();

    $stmt = $pdo->prepare("DELETE FROM event WHERE id_event= :id_event");
    $stmt->bindParam(':id_event', $id_event, PDO::PARAM_INT);
    $stmt->execute();

    //Redirect ke halaman Dashbord Events
    header("Location: dashboardEvent.php?status=deleted");
    exit;
} catch (PDOException $e) {
    die("Gagal menghapus Event: " . $e->getMessage());
}
