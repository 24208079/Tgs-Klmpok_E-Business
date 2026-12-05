<?php
/**
 * Salin file ini menjadi config/database.php dan sesuaikan kredensial lokal Anda.
 * Jangan mengunggah config/database.php yang berisi kredensial produksi ke repositori publik.
 */
$host = "localhost";
$dbname = "koperasi_smks";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
