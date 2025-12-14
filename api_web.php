<?php
// Simpan dengan nama: api_web.php
include "koneksi.php";

$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- A. Cek Apakah Ada yang Baru Absen (Untuk Trigger Kamera) ---
if ($action == 'check_scan') {
    // Cari data absensi 1 menit terakhir yang fotonya masih NULL
    // Ambil yang paling baru (ORDER BY id DESC)
    $query = "SELECT absensi.id, users.nama 
              FROM absensi 
              JOIN users ON absensi.user_id = users.id 
              WHERE absensi.foto IS NULL 
              AND absensi.waktu > (NOW() - INTERVAL 1 MINUTE)
              ORDER BY absensi.id DESC LIMIT 1";

    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode(['status' => 'WAITING', 'id' => $data['id'], 'nama' => $data['nama']]);
    } else {
        echo json_encode(['status' => 'EMPTY']);
    }
}

// --- B. Upload Foto dari Webcam ---
elseif ($action == 'upload_foto') {
    $id_absensi = isset($_POST['id']) ? $_POST['id'] : 0;
    
    // Terima data blob binary dari fetch javascript
    $input = file_get_contents("php://input");
    
    if ($id_absensi > 0 && !empty($input)) {
        $nama_file = "foto_" . $id_absensi . "_" . time() . ".jpg";
        $target_dir = "uploads/";
        
        // Buat folder jika belum ada
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        // Simpan file
        if (file_put_contents($target_dir . $nama_file, $input)) {
            // Update Database
            $status_apd = "Menunggu Cek"; // Default, atau bisa integrasi AI nanti
            $sql = "UPDATE absensi SET foto='$nama_file', status_apd='$status_apd' WHERE id='$id_absensi'";
            mysqli_query($koneksi, $sql);
            echo json_encode(['status' => 'OK']);
        } else {
            echo json_encode(['status' => 'FAIL_WRITE']);
        }
    } else {
        echo json_encode(['status' => 'NO_DATA']);
    }
}
?>