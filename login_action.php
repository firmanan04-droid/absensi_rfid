<?php 
session_start(); 
include "koneksi.php"; // Ganti api_base.php dengan koneksi.php

// PROSES SIMPAN DATA PHP NATIVE
if (isset($_POST['simpan_user'])) {
    $nama = $_POST['nama'];
    $uid = $_POST['uid_rfid'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $level = $_POST['level'];

    // Cek duplikat
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user' OR uid_rfid='$uid'");
    if(mysqli_num_rows($cek) > 0){
        $pesan = "<div class='alert alert-danger'>Username atau RFID sudah terdaftar!</div>";
    } else {
        $sql = "INSERT INTO users (nama, uid_rfid, username, password, level) VALUES ('$nama', '$uid', '$user', '$pass', '$level')";
        if(mysqli_query($koneksi, $sql)){
            $pesan = "<div class='alert alert-success'>User Berhasil Ditambahkan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal Database: ".mysqli_error($koneksi)."</div>";
        }
    }
}
?>
<form method="POST">
        <input type="hidden" name="simpan_user" value="1">
        
        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 mb-2">
            <i class="fa-solid fa-save me-2"></i> SIMPAN DATA
        </button>
        <a href="admin.php" class="btn btn-light w-100 py-2 text-muted">Kembali</a>
    </form>
    
    <?php if(isset($pesan)) echo $pesan; ?>