<?php
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "absensi_rfid_db"; // Sesuai nama DB Anda

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Sinkronisasi zona waktu MySQL
mysqli_query($koneksi, "SET time_zone = '+07:00'");
?>