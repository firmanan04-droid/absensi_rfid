<?php
// Matikan error reporting di output
error_reporting(0); 
include 'koneksi.php';

if (isset($_GET['uid'])) {
    $uid = mysqli_real_escape_string($koneksi, $_GET['uid']);
    $apd_param = isset($_GET['apd']) ? mysqli_real_escape_string($koneksi, $_GET['apd']) : '-';
    
    // Normalisasi Status APD
    $status_apd = '-';
    if (strpos($apd_param, 'Lengkap') !== false) $status_apd = 'Lengkap';
    if (strpos($apd_param, 'Tidak') !== false) $status_apd = 'Tidak Lengkap';

    $waktu = date('Y-m-d H:i:s');
    $today = date('Y-m-d');

    // 1. Cek User
    $query_user = "SELECT * FROM users WHERE uid_rfid='$uid'";
    $cek_user = mysqli_query($koneksi, $query_user);

    if (mysqli_num_rows($cek_user) > 0) {
        $data_user = mysqli_fetch_assoc($cek_user);
        $user_id = $data_user['id'];
        
        // --- LOGIKA BARU: MASUK HANYA 1X SEHARI ---
        
        // Cek apakah user ini SUDAH PERNAH absen 'masuk' hari ini?
        $cek_sudah_masuk = mysqli_query($koneksi, 
            "SELECT id FROM absensi WHERE user_id='$user_id' AND status='masuk' AND DATE(waktu)='$today'"
        );

        if (mysqli_num_rows($cek_sudah_masuk) == 0) {
            // Jika BELUM ada data masuk hari ini => Status MASUK
            $status = 'masuk';
        } else {
            // Jika SUDAH ada data masuk hari ini => Status PULANG (Seterusnya sampai besok)
            $status = 'pulang';
        }

        // Simpan Data
        $insert = mysqli_query($koneksi, "INSERT INTO absensi (user_id, status, waktu, status_apd) VALUES ('$user_id', '$status', '$waktu', '$status_apd')");
        
        if ($insert) {
            echo "BERHASIL: Halo " . $data_user['nama'] . " ($status)";
        } else {
            echo "GAGAL: DB Error";
        }

    } else {
        // User Tidak Dikenal -> Simpan Cache
        file_put_contents("cache_rfid.txt", $uid);
        echo "UNREGISTERED: Disimpan ke Cache";
    }
} else {
    echo "GAGAL: UID Kosong";
}
?>