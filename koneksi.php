<?php
// ============================================================
// Point 2: Koneksi PHP - MySQL menggunakan PDO
// ============================================================

$host     = "localhost";
$database = "executor_computer";
$username = "root";
$password = ""; // Bawaan XAMPP / SQLyog lokal kosong

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    // Tampilkan pesan hanya jika koneksi.php dibuka langsung di browser
    if (basename($_SERVER["SCRIPT_FILENAME"] ?? "") === "koneksi.php") {
        echo "Berhasil terkoneksi ke database Executor Computer!";
    }
} catch (PDOException $e) {
    // Catat detail teknis di log server, jangan tampilkan ke pengunjung
    error_log("Koneksi database gagal: " . $e->getMessage());
    exit("Maaf, sistem tidak dapat terhubung ke database Executor Computer.");
}