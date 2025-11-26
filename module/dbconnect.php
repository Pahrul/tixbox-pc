<?php
const DB_HOST = "localhost"; //DB server IP Address
const DB_NAME = "tixbox";       //Database / Schema name
const DB_USER = "ppkpipos";  //Database user
const DB_PASS = "ppkpipos";   //Database Password

/**
 * Membuat koneksi ke databasee menggunakan PDO.
 * 
 *
 * @return PDO
 */
function db(): PDO
{
    static $pdo;

    if (!$pdo) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_PERSISTENT => false
            ]);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    return $pdo;
}
