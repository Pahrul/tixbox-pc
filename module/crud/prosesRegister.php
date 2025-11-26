<?php
require_once __DIR__ . "/../dbconnect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $password = trim($_POST['password']);

    // Validasi input kosong
    if (empty($nama) || empty($email) || empty($no_hp) || empty($password)) {
        die("Lengkapi semua data!");
    }

    try {
        // Cek apakah email sudah digunakan
        $stmt = db()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            die("Email sudah terdaftar, silakan login.");
        }

        // Hash password sebelum disimpan
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Query insert
        $sql = "INSERT INTO users (nama, email, no_hp, password) VALUES (?, ?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->execute([$nama, $email, $no_hp, $hashedPassword]);

        // Set pesan sukses dan redirect ke halaman login
        $_SESSION["success_message"] = "Registrasi berhasil! Silakan login.";
        header("Location: ../login.php");
        exit;
    } catch (PDOException $e) {
        die("Terjadi kesalahan database: " . $e->getMessage());
    }
} else {
    echo "Akses tidak valid.";
}
