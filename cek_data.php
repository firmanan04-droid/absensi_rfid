<?php
include 'koneksi.php';

// Default: Hitung total semua data
$query = "SELECT count(*) as total FROM absensi";

// Jika Karyawan request (Cek data diri sendiri)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = "SELECT count(*) as total FROM absensi WHERE user_id='$id'";
}

$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);
echo $data['total'];
?>