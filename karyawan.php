<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'pekerja') { header("Location: index.php"); exit; }

$id_user = $_SESSION['id'];
$today = date('Y-m-d');

// --- PERBAIKAN LOGIKA STATUS MASUK/PULANG ---
// Masuk: Ambil waktu paling AWAL hari ini (ASC)
$cek_masuk = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT * FROM absensi WHERE user_id='$id_user' AND status='masuk' AND DATE(waktu)='$today' ORDER BY waktu ASC LIMIT 1"));

// Pulang: Ambil waktu paling AKHIR hari ini (DESC)
$cek_pulang = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT * FROM absensi WHERE user_id='$id_user' AND status='pulang' AND DATE(waktu)='$today' ORDER BY waktu DESC LIMIT 1"));

// History
$history = mysqli_query($koneksi, "SELECT * FROM absensi WHERE user_id='$id_user' ORDER BY waktu DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><title>Karyawan Dashboard</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet"><link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet"><link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>.clock-box { font-size:1.5rem; font-weight:bold; color:#4e73df; padding:10px 20px; border:1px solid #e3e6f0; border-radius:10px; background:#f8f9fc; }</style>
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar"><a class="sidebar-brand d-flex align-items-center justify-content-center" href="#"><div class="sidebar-brand-icon"><i class="fas fa-id-badge"></i></div><div class="sidebar-brand-text mx-3">Pekerja</div></a><hr class="sidebar-divider my-0"><li class="nav-item active"><a class="nav-link" href="#"><i class="fas fa-history"></i><span>Riwayat</span></a></li></ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h4 class="ml-3 text-gray-800">Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b></h4>
                    <ul class="navbar-nav ml-auto"><li class="nav-item mx-3"><div id="realtime-clock" class="clock-box"><i class="fas fa-clock"></i> <span>00:00:00</span></div></li><li class="nav-item"><a class="nav-link text-danger font-weight-bold" href="logout.php">Logout</a></li></ul>
                </nav>
                <div class="container-fluid">
                    <div class="row mb-4">
                        <div class="col-md-6"><div class="card shadow h-100 py-2 border-left-success"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-success text-uppercase mb-1">Status Masuk</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?= $cek_masuk ? date('H:i', strtotime($cek_masuk['waktu'])) : 'Belum' ?></div><small>APD: <?= $cek_masuk ? $cek_masuk['status_apd'] : '-' ?></small></div><div class="col-auto"><i class="fas fa-door-open fa-2x text-gray-300"></i></div></div></div></div></div>
                        <div class="col-md-6"><div class="card shadow h-100 py-2 border-left-warning"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Status Pulang</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?= $cek_pulang ? date('H:i', strtotime($cek_pulang['waktu'])) : 'Belum' ?></div></div><div class="col-auto"><i class="fas fa-door-closed fa-2x text-gray-300"></i></div></div></div></div></div>
                    </div>
                    <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Riwayat Kehadiran Anda</h6></div><div class="card-body"><div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead><tr><th>Waktu</th><th>Status</th><th>APD</th><th>Foto</th></tr></thead>
                            <tbody>
                                <?php while($r = mysqli_fetch_assoc($history)): ?>
                                <tr>
                                    <td><?= date('d-M-Y H:i', strtotime($r['waktu'])) ?></td>
                                    <td><span class="badge badge-<?= $r['status']=='masuk'?'success':'warning' ?>"><?= strtoupper($r['status']) ?></span></td>
                                    <td><?= $r['status_apd'] ?></td>
                                    <td class="text-center"><?php if(!empty($r['foto'])): ?><img src="uploads/<?= $r['foto'] ?>" width="50" onclick="window.open(this.src)"><?php else: ?>-<?php endif; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div></div></div>
                </div>
            </div>
            <footer class="sticky-footer bg-white"><div class="container my-auto"><div class="copyright text-center my-auto"><span>&copy; Sistem Absensi 2025</span></div></div></footer>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script><script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script><script src="vendor/jquery-easing/jquery.easing.min.js"></script><script src="js/sb-admin-2.min.js"></script><script src="vendor/datatables/jquery.dataTables.min.js"></script><script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() { 
            if($('#dataTable').length) $('#dataTable').DataTable({"order":[[0,"desc"]]});
            setInterval(function(){ var n = new Date(); $('#realtime-clock span').text(n.toLocaleTimeString('id-ID', {hour12:false})); }, 1000);
            var lastCount = 0; var userId = '<?= $id_user ?>';
            setInterval(function(){ $.get('cek_data.php?id='+userId, function(res){ var cur = parseInt(res); if(lastCount === 0) lastCount = cur; else if(cur > lastCount) location.reload(); }); }, 1000);
        });
    </script>
</body>
</html>