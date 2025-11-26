<?php
require_once __DIR__ . '/../dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_event     = htmlspecialchars(trim($_POST['nama_event']));
    $tempat         = htmlspecialchars(trim($_POST['tempat']));
    $tanggal        = $_POST['tanggal'];
    $waktu          = $_POST['waktu'];
    $kategori       = htmlspecialchars(trim($_POST['kategori']));
    $deskripsi      = htmlspecialchars(trim($_POST['deskripsi']));
    $kategori_tiket = $_POST['kategori_tiket'];
    $nama_tiket     = htmlspecialchars(trim($_POST['nama_tiket']));
    $jumlah_tiket   = $_POST['jumlah_tiket'] ?: 0;
    $harga_tiket    = $_POST['harga_tiket'] ?: 0;
    $narahubung     = htmlspecialchars(trim($_POST['narahubung']));
    $email          = htmlspecialchars(trim($_POST['email']));
    $nohp           = htmlspecialchars(trim($_POST['nohp']));

    // --- Upload Gambar ---
    $target_dir = __DIR__ . "/uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ["jpg", "jpeg", "png", "gif"];

    if (!in_array($file_type, $allowed_types)) {
        die("<script>alert('Format gambar tidak valid. Gunakan JPG, JPEG, PNG, atau GIF.'); history.back();</script>");
    }

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        try {
            $pdo = db(); // koneksi PDO dari dbconnect.php

            $stmt = $pdo->prepare("
                INSERT INTO event 
                (nama_event,tempat, tanggal, waktu, kategori, deskripsi, kategori_tiket, nama_tiket, jumlah_tiket, harga_tiket, gambar, narahubung, email, nohp)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)
            ");

            $stmt->execute([
                $nama_event,
                $tempat,
                $tanggal,
                $waktu,
                $kategori,
                $deskripsi,
                $kategori_tiket,
                $nama_tiket,
                $jumlah_tiket,
                $harga_tiket,
                "module/crud/uploads/" . time() . "_" . $file_name,
                $narahubung,
                $email,
                $nohp
            ]);

            echo "<script>alert('Event berhasil ditambahkan!'); window.location.href='../../index.php';
                    
                </script>";
        } catch (PDOException $e) {
            echo "<script>alert('Gagal menambahkan event: " . addslashes($e->getMessage()) . "'); history.back();</script>";
        }
    } else {
        echo "<script>alert('Upload gambar gagal.'); history.back();</script>";
    }
}
