<?php
include 'koneksi.php';

// Ambil parameter status dari URL
$apd_param = isset($_GET['status']) ? $_GET['status'] : '-';
$status_apd = '-';
if (stripos($apd_param, 'Lengkap') !== false && stripos($apd_param, 'Tidak') === false) $status_apd = 'Lengkap';
elseif (stripos($apd_param, 'Tidak') !== false) $status_apd = 'Tidak Lengkap';

// Ambil Data Gambar Binary
$image_data = file_get_contents('php://input');

if (!empty($image_data)) {
    // Cari data absensi 1 menit terakhir yang fotonya masih KOSONG (NULL)
    $query = "SELECT id FROM absensi WHERE foto IS NULL AND waktu > (NOW() - INTERVAL 1 MINUTE) ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $id_absen = $row['id'];
        
        // Simpan File
        $nama_file = "foto_" . $id_absen . "_" . round(microtime(true) * 1000) . ".jpg";
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        if (file_put_contents($target_dir . $nama_file, $image_data)) {
            // Update Database dengan nama file foto & status APD
            $update = mysqli_query($koneksi, "UPDATE absensi SET foto='$nama_file', status_apd='$status_apd' WHERE id='$id_absen'");
            
            if ($update) echo "SUKSES: Foto Disimpan";
            else echo "GAGAL: DB Error";
        } else {
            echo "GAGAL: Gagal Tulis File";
        }
    } else {
        echo "GAGAL: Tidak ada data absen baru yang cocok";
    }
} else {
    echo "GAGAL: Gambar Kosong";
}
?>