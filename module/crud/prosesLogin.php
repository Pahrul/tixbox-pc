<?php
// Mulai session
session_start();

// Panggil koneksi database
require_once __DIR__ . "/../dbconnect.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo "Akses tidak valid.";
    exit;
}

$email    = trim($_POST["email"]);
$password = trim($_POST["password"]);

// Tangkap halaman tujuan setelah login (default ke index.php)
$redirect = $_POST['redirect'] ?? '../../index.php';

// Validasi input
if (empty($email) || empty($password)) {
    $_SESSION["error_message"] = "Email dan password harus diisi.";
    header("Location: ../login.php");
    exit;
}

try {
    // Cek apakah user dengan email tsb ada
    $stmt = db()->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);



    if (!$user) {
        $_SESSION["error_message"] = "Email tidak ditemukan!";
        header("Location: ../login.php");
        exit;
    }
    // Login sukses -> simpan data user di session
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_nama"] = $user["nama"];
    $_SESSION["user_email"] = $user["email"];

    // Jika ada tiket yang dipilih sebelum logins
    if (isset($_SESSION['preselected_ticket'])) {
        header("Location: ../crud/prosesPilihTiket.php");
        exit;
    }

    // Redirect ke halaman asal / dashboard
    header("Location: $redirect");
    exit;
} catch (PDOException $e) {
    die("Terjadi kesalahan database: " . $e->getMessage());
}
