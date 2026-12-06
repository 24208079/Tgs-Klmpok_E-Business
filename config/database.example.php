<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}

/**
 * Template Konfigurasi Koneksi Database (PDO MySQL)
 *
 * Cara pakai:
 * 1. Salin file ini menjadi config/database.php.
 * 2. Sesuaikan nilai host, nama database, username, dan password sesuai lingkungan Anda
 *    (XAMPP lokal atau kredensial database hosting).
 * 3. JANGAN pernah mengunggah config/database.php yang berisi kredensial asli ke repositori publik.
 */
$host = 'localhost';
$dbname = 'koperasi_smks';
$username = 'ISI_USERNAME_DB'; // Contoh XAMPP lokal: 'root'
$password = '';                // Isi password database Anda (kosongkan jika default XAMPP lokal)

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi di config/database.php.');
}
