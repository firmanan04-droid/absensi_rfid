<?php
// Simpan dengan nama: api_esp.php
include "koneksi.php";

// Pastikan metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Tangkap data UID dari ESP32
    $uid = isset($_POST['uid']) ? mysqli_real_escape_string($koneksi, $_POST['uid']) : '';

    if (!empty($uid)) {
        // 1. Cek apakah kartu terdaftar di tabel users
        $query_user = "SELECT * FROM users WHERE uid_rfid = '$uid'";
        $result_user = mysqli_query($koneksi, $query_user);

        if (mysqli_num_rows($result_user) > 0) {
            $user = mysqli_fetch_assoc($result_user);
            $user_id = $user['id'];

            // 2. Cek Anti-Double (Mencegah absen 2x dalam 1 menit)
            $cek_double = "SELECT * FROM absensi WHERE user_id='$user_id' AND waktu > (NOW() - INTERVAL 1 MINUTE)";
            $res_double = mysqli_query($koneksi, $cek_double);

            if (mysqli_num_rows($res_double) == 0) {
                // 3. Masukkan ke Absensi (Foto masih NULL menunggu kamera web)
                // Status default 'Masuk', nanti bisa diubah logika shift-nya
                $sql_insert = "INSERT INTO absensi (user_id, status, waktu, foto, status_apd) 
                               VALUES ('$user_id', 'Masuk', NOW(), NULL, NULL)";
                
                if (mysqli_query($koneksi, $sql_insert)) {
                    echo "OK"; // Balasan untuk ESP32 (Lampu Hijau)
                } else {
                    echo "FAIL"; // Error Database
                }
            } else {
                // Sudah absen barusan, dianggap OK saja biar ga error di alat
                echo "OK"; 
            }
        } else {
            echo "FAIL"; // Kartu tidak dikenal (Lampu Merah)
        }
    } else {
        echo "FAIL"; // Data kosong
    }
}
?>