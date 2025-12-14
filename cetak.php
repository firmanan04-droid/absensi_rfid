<?php
include 'koneksi.php';
$query = "SELECT absensi.*, users.nama FROM absensi JOIN users ON absensi.user_id = users.id ORDER BY absensi.waktu DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: Arial; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN ABSENSI KARYAWAN</h2>
        <p>Dicetak: <?= date('d-m-Y H:i:s') ?></p>
    </div>
    <table>
        <thead><tr><th>No</th><th>Waktu</th><th>Nama</th><th>Status</th><th>APD</th></tr></thead>
        <tbody>
            <?php $no=1; while($r = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y H:i', strtotime($r['waktu'])) ?></td>
                <td><?= htmlspecialchars($r['nama']) ?></td>
                <td><?= strtoupper($r['status']) ?></td>
                <td><?= $r['status_apd'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <script>window.onload=function(){window.focus();window.print();}</script>
</body>
</html>