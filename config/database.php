<?php
// Konfigurasi Database
define('DB_HOST', '127.0.0.1');  // Gunakan IP, bukan 'localhost'
define('DB_USER', 'root');
define('DB_PASS', 'rootpassword');
define('DB_NAME', 'uni_bookstore');
define('DB_PORT', 3306);         // Tambahkan port

// Membuat koneksi ke database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Mengecek koneksi
if ($conn->connect_error) {
    die("❌ Koneksi gagal: " . $conn->connect_error);
}

// Set charset UTF-8
$conn->set_charset("utf8");

// Debugging (opsional)
// echo "✅ Koneksi berhasil ke MySQL di Docker!";
?>
