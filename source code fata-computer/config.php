<?php
/*
==========================================
FILE: config.php
DESKRIPSI: Konfigurasi koneksi database untuk InfinityFree
DIBUAT: Desember 2024
WEBSITE: Fata Computer
==========================================
*/

// ==========================================
// KONFIGURASI DATABASE INFINITYFREE
// ==========================================

// Hostname MySQL (dari InfinityFree)
define('DB_HOST', 'sql302.infinityfree.com');

// Username MySQL (dari InfinityFree - MySQL USERNAME)
define('DB_USER', 'if0_40716620');

// Password MySQL (GANTI INI dengan password database Anda!)
// Password yang Anda buat saat create database di InfinityFree
define('DB_PASS', 'GANTI_DENGAN_PASSWORD_ANDA');

// Nama Database (dari InfinityFree - MySQL DATABASE NAME)
define('DB_NAME', 'if0_40716620_fatacomputer_kesug');

// Port MySQL (default: 3306)
define('DB_PORT', '3306');

// ==========================================
// MEMBUAT KONEKSI DATABASE
// ==========================================

// Membuat koneksi mysqli
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// ==========================================
// CEK KONEKSI
// ==========================================

// Jika koneksi gagal, tampilkan error
if ($conn->connect_error) {
    // Untuk production, jangan tampilkan detail error
    // die("Koneksi database gagal. Silakan hubungi administrator.");
    
    // Untuk development/debugging, tampilkan detail error
    die("❌ Koneksi gagal: " . $conn->connect_error);
}

// ==========================================
// SET CHARACTER SET
// ==========================================

// Set charset ke utf8mb4 untuk support emoji dan karakter unicode
if (!$conn->set_charset("utf8mb4")) {
    die("❌ Error setting charset: " . $conn->error);
}

// ==========================================
// SET TIMEZONE (Opsional)
// ==========================================

// Set timezone ke Asia/Jakarta (WIB)
date_default_timezone_set('Asia/Jakarta');

// Set timezone MySQL
$conn->query("SET time_zone = '+07:00'");

// ==========================================
// KONFIGURASI TAMBAHAN (Opsional)
// ==========================================

// Disable autocommit untuk transaction control
// $conn->autocommit(FALSE);

// Set SQL mode
// $conn->query("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");

// ==========================================
// DEBUGGING (Hapus setelah production!)
// ==========================================

// Uncomment untuk debugging koneksi
// echo "✅ Koneksi database berhasil!<br>";
// echo "Host: " . DB_HOST . "<br>";
// echo "Database: " . DB_NAME . "<br>";
// echo "User: " . DB_USER . "<br>";

// ==========================================
// CATATAN PENTING
// ==========================================

/*
CARA MENDAPATKAN PASSWORD DATABASE:
1. Login ke InfinityFree Dashboard
2. Klik "MySQL Databases"
3. Lihat password yang Anda buat saat create database
4. Atau klik "Change Password" untuk reset password

JIKA LUPA PASSWORD:
1. Login ke InfinityFree
2. Klik "MySQL Databases"
3. Klik ikon mata (👁️) untuk show password
4. Atau klik "Change Password" untuk ganti password baru

TROUBLESHOOTING:
- Error "Access denied": Password salah atau user salah
- Error "Unknown database": Nama database salah
- Error "Can't connect": Hostname salah atau MySQL server down
- Error timeout: Server InfinityFree sedang maintenance

UNTUK LOCALHOST (XAMPP):
Jika ingin test di localhost, ganti dengan:
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fata_computer');
*/

?>