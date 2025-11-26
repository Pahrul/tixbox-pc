<?php
// $autoload_path = realpath(__DIR__ . '/../../vendor/autoload.php');
// if (!$autoload_path) {
//     die("Autoload file tidak ditemukan: " . __DIR__ . '/../../vendor/autoload.php');
// }

// require_once $autoload_path;

require_once __DIR__ . '/../../vendor/autoload.php';

use Mpdf\Mpdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Picqer\Barcode\BarcodeGeneratorPNG;

function generate_tiket_pdf($order, $event, $customer)
{
    // Inisialisasi mPDF
    // $mpdf = new Mpdf(['format' => 'A6', 'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 10, 'margin_bottom' => 10]);

    // fallback kode
    $kode = $order['kode_pemesanan'] ?? $order['id_order'] ?? 'UNKNOWN';

    // ==========================
    // QR CODE (Endroid v4.x)
    // ==========================
    $qr = new QrCode($kode);
    $qr->setSize(180);

    // generate data URI → base64 PNG
    $writer = new PngWriter();
    $qrResult = $writer->write($qr);
    $qr_base64 = base64_encode($qrResult->getString());




    // ==========================
    // BARCODE (Picqer v2.x)
    // ==========================
    $generator = new BarcodeGeneratorPNG();
    $barcode_data = $generator->getBarcode($kode, $generator::TYPE_CODE_128);
    $barcode_base64 = base64_encode($barcode_data);


    // ==========================
    // Generate PDF
    // ==========================
    $mpdf = new Mpdf([
        'format' => [100, 150], // ukuran tiket kecil
        'margin_left' => 5,
        'margin_right' => 5,
        'margin_top' => 5,
        'margin_bottom' => 5
    ]);

    // Style tiket modern
    $html = '
    <div style="border:2px solid #0d6efd; border-radius:12px; padding:12px; font-family:sans-serif; text-align:center; background:#f7f9ff;">
        
        <h2 style="color:#0d6efd; margin:0;">TIKETBOX</h2>
        <h3 style="margin:4px 0 8px 0;">' . htmlspecialchars($event['nama_event']) . '</h3>

        <div style="font-size:12px; margin-bottom:8px;">
            <strong>Tanggal:</strong><br>' . date("d F Y", strtotime($event['tanggal'])) . ' - ' . date("H:i", strtotime($event['waktu'])) . '
        </div>

        <div style="font-size:12px; margin-bottom:8px;">
            <strong>Pemesan:</strong><br>' . htmlspecialchars($customer['nama_lengkap']) . '
        </div>

        <div style="font-size:12px; margin-bottom:8px;">
            <strong>Jumlah Tiket:</strong><br>' . intval($order['jumlah_tiket']) . '
        </div>

        <div style="margin:12px 0;">
            <img src="data:image/png;base64,' . $qr_base64 . '" style="width:120px;">
        </div>

        <div style="margin-top:5px;">
            <img src="data:image/png;base64,' . $barcode_base64 . '" style="width:200px; height:40px;">
        </div>

        <p style="font-size:10px; color:#555; margin-top:10px;">
            Kode Pemesanan: <strong>' . htmlspecialchars($kode) . '</strong>
        </p>
    </div>
    ';

    $file_path = __DIR__ . '/../../public/tiket_' . $order['id_order'] . '.pdf';
    $mpdf->WriteHTML($html);
    $mpdf->Output($file_path, \Mpdf\Output\Destination::FILE);

    // kembalikan path lengkap
    return $file_path;

    // return 'tiket_' . $order['id_order'] . '.pdf';
}
