<?php
require_once __DIR__ . '/../module/dbconnect.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Mpdf\Mpdf;

// Cek apakah id_event ada
if (!isset($_GET['id_event'])) {
    die("ID Event tidak ditemukan.");
}

$id_event = intval($_GET['id_event']);

try {
    $pdo = db();

    // Ambil data event
    $stmt = $pdo->prepare("SELECT * FROM Event WHERE id_event = :id");
    $stmt->execute([':id' => $id_event]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        die("Data event tidak ditemukan.");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// --- Convert Gambar ---
$gambarPath = "../" . $event['gambar'];
$gambarBase64 = '';

if (file_exists($gambarPath)) {
    $gambarData = file_get_contents($gambarPath);
    $gambarBase64 = 'data:image/png;base64,' . base64_encode($gambarData);
}

// --- HTML UNTUK PDF ---
$html = '
<h2 style="text-align:center;">Laporan Event</h2>
<hr>

<table width="100%" cellpadding="8" style="border-collapse: collapse;">
    <tr>
        <td width="35%"><strong>ID Event</strong></td>
        <td width="2%">:</td>
        <td>' . $event['id_event'] . '</td>
    </tr>
    <tr>
        <td><strong>Nama Event</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['nama_event']) . '</td>
    </tr>
    <tr>
        <td><strong>Tempat</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['tempat']) . '</td>
    </tr>
    <tr>
        <td><strong>Tanggal</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['tanggal']) . '</td>
    </tr>
    <tr>
        <td><strong>Waktu</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['waktu']) . '</td>
    </tr>
    <tr>
        <td><strong>Kategori</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['kategori']) . '</td>
    </tr>
    <tr>
        <td><strong>Deskripsi</strong></td>
        <td>:</td>
        <td>' . nl2br(htmlspecialchars($event['deskripsi'])) . '</td>
    </tr>
    <tr>
        <td><strong>Jumlah Tiket</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['jumlah_tiket']) . '</td>
    </tr>
    <tr>
        <td><strong>Harga Tiket</strong></td>
        <td>:</td>
        <td>Rp ' . number_format($event['harga_tiket'], 0, ',', '.') . '</td>
    </tr>
    <tr>
        <td><strong>Nama Narahubung</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['narahubung']) . '</td>
    </tr>
    <tr>
        <td><strong>Email</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['email']) . '</td>
    </tr>
    <tr>
        <td><strong>No HP</strong></td>
        <td>:</td>
        <td>' . htmlspecialchars($event['nohp']) . '</td>
    </tr>
</table>

<br><br>
<h3 style="text-align:center;">Gambar Event</h3>
<div style="text-align:center;">
    <img src="' . $gambarBase64 . '" style="width:300px; border: 1px solid #ccc;" />
</div>
';

// --- Generate PDF ---
$mpdf = new Mpdf();
$mpdf->WriteHTML($html);

// Nama file PDF ketika di-download
$fileName = "Event_" . $event['id_event'] . ".pdf";

// Output ke browser
$mpdf->Output($fileName, "I");
exit;
