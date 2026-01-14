<?php
// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "db_barang_hilang";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
?>