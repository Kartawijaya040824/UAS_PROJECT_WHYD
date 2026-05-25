<?php
// config/koneksi.php
// Koneksi ke database MySQL menggunakan mysqli dan prepared statement

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'database_uas'; // Ganti sesuai nama database Anda

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
// Koneksi berhasil digunakan di file lain dengan include 'config/koneksi.php';
?>
