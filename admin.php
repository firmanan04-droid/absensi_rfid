<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') { header("Location: index.php"); exit; }

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$pesan = "";

// Reset Cache File saat buka halaman tambah
if ($page == 'tambah' && !isset($_POST['simpan_user'])) {
    file_put_contents("cache_rfid.txt", "-");
}

// LOGIC SIMPAN USER
if (isset($_POST['simpan_user'])) {
    $nama = $_POST['nama']; 
    $uid = $_POST['uid_rfid']; 
    $user = $_POST['username']; 
    $pass = $_POST['password']; 
    $lvl = $_POST['level'];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user' OR uid_rfid='$uid'");
    if (mysqli_num_rows($cek) > 0) { 
        $pesan = "<script>alert('Gagal! Username atau RFID sudah terdaftar.');</script>"; 
    } else {
        $simpan = mysqli_query($koneksi, "INSERT INTO users (nama, uid_rfid, username, password, level) VALUES ('$nama', '$uid', '$user', '$pass', '$lvl')");
        if($simpan) {
            file_put_contents("cache_rfid.txt", "-"); // Bersihkan cache
            $pesan = "<script>alert('Sukses! User baru ditambahkan.'); window.location='admin.php?page=dashboard';</script>";
        } else {
            $pesan = "<script>alert('Gagal Simpan Database!');</script>";
        }
    }
}

// DATA DASHBOARD
$today = date('Y-m-d');
$masuk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM absensi WHERE status='masuk' AND DATE(waktu)='$today'"));
$pulang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM absensi WHERE status='pulang' AND DATE(waktu)='$today'"));
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE level='pekerja'"));

if ($page == 'dashboard') {
    $laporan = mysqli_query($koneksi, "SELECT absensi.*, users.nama FROM absensi JOIN users ON absensi.user_id = users.id ORDER BY absensi.waktu DESC LIMIT 50");
}

// GRAFIK
$chart_labels = []; $chart_data = [];
if ($page == 'grafik') {
    for ($i = 6; $i >= 0; $i--) {
        $tgl = date('Y-m-d', strtotime("-$i days"));
        $chart_labels[] = date('d M', strtotime($tgl));
        $q = mysqli_query($koneksi, "SELECT * FROM absensi WHERE status='masuk' AND DATE(waktu)='$tgl'");
        $chart_data[] = mysqli_num_rows($q);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin.php">
                <div class="sidebar-brand-icon"><i class="fas fa-user-shield"></i></div><div class="sidebar-brand-text mx-3">Admin</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item <?= $page=='dashboard'?'active':'' ?>"><a class="nav-link" href="admin.php?page=dashboard"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li class="nav-item <?= $page=='tambah'?'active':'' ?>"><a class="nav-link" href="admin.php?page=tambah"><i class="fas fa-fw fa-user-plus"></i><span>Tambah User</span></a></li>
            <li class="nav-item <?= $page=='grafik'?'active':'' ?>"><a class="nav-link" href="admin.php?page=grafik"><i class="fas fa-fw fa-chart-area"></i><span>Grafik</span></a></li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h4 class="ml-3 text-gray-800 font-weight-bold"><?= ucfirst($page) ?></h4>
                    <ul class="navbar-nav ml-auto"><li class="nav-item"><a class="nav-link text-danger font-weight-bold" href="logout.php">Logout</a></li></ul>
                </nav>
                <div class="container-fluid">
                    <?= $pesan ?>

                    <?php if ($page == 'dashboard'): ?>
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Ringkasan</h1>
                            <iframe id="printFrame" src="" style="width:0;height:0;border:0;position:absolute;"></iframe>
                            <button onclick="printLaporan()" class="btn btn-sm btn-info shadow-sm"><i class="fas fa-print"></i> Cetak</button>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-4"><div class="card border-left-success shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-success text-uppercase mb-1">Masuk</div><div class="h5 font-weight-bold text-gray-800"><?= $masuk ?></div></div><div class="col-auto"><i class="fas fa-check fa-2x text-gray-300"></i></div></div></div></div></div>
                            <div class="col-md-4 mb-4"><div class="card border-left-warning shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pulang</div><div class="h5 font-weight-bold text-gray-800"><?= $pulang ?></div></div><div class="col-auto"><i class="fas fa-home fa-2x text-gray-300"></i></div></div></div></div></div>
                            <div class="col-md-4 mb-4"><div class="card border-left-primary shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total</div><div class="h5 font-weight-bold text-gray-800"><?= $total ?></div></div><div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div></div></div></div></div>
                        </div>
                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Log Terakhir</h6></div><div class="card-body"><div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead><tr><th>Waktu</th><th>Nama</th><th>Status</th><th>Foto</th><th>APD</th></tr></thead>
                                <tbody>
                                    <?php while($r = mysqli_fetch_assoc($laporan)): ?>
                                    <tr>
                                        <td><?= $r['waktu'] ?></td>
                                        <td><?= $r['nama'] ?></td>
                                        <td><span class="badge badge-<?= $r['status']=='masuk'?'success':'warning' ?>"><?= strtoupper($r['status']) ?></span></td>
                                        <td class="text-center"><?php if(!empty($r['foto'])): ?><img src="uploads/<?= $r['foto'] ?>" width="50" onclick="window.open(this.src)"><?php else: ?>-<?php endif; ?></td>
                                        <td><?= $r['status_apd'] ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div></div></div>

                    <?php elseif ($page == 'tambah'): ?>
                        <div class="row justify-content-center"><div class="col-lg-8"><div class="card shadow mb-4">
                            <div class="card-header py-3 bg-primary text-white"><h6 class="m-0 font-weight-bold">Registrasi Karyawan</h6></div>
                            <div class="card-body">
                                <div class="alert alert-info"><i class="fas fa-wifi"></i> Tempel kartu RFID, atau ketik manual.</div>
                                <form method="POST">
                                    <div class="form-group"><label>UID RFID</label><input type="text" id="inputRFID" name="uid_rfid" class="form-control" placeholder="Menunggu Scan..." required autocomplete="off"></div>
                                    <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                                    <div class="form-row"><div class="col"><label>Username</label><input type="text" name="username" class="form-control" required></div><div class="col"><label>Password</label><input type="text" name="password" class="form-control" required></div></div>
                                    <div class="form-group mt-3"><label>Level</label><select name="level" class="form-control"><option value="pekerja">Pekerja</option><option value="admin">Admin</option></select></div>
                                    <button type="submit" name="simpan_user" class="btn btn-success btn-block mt-4">SIMPAN DATA</button>
                                </form>
                            </div>
                        </div></div></div>

                    <?php elseif ($page == 'grafik'): ?>
                        <div class="row">
                            <div class="col-xl-8"><div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Tren 7 Hari</h6></div><div class="card-body"><div class="chart-area" style="height:300px;"><canvas id="myAreaChart"></canvas></div></div></div></div>
                            <div class="col-xl-4"><div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Hari Ini</h6></div><div class="card-body"><div class="chart-pie pt-4 pb-2"><canvas id="myPieChart"></canvas></div><div class="mt-4 text-center small"><span class="mr-2"><i class="fas fa-circle text-success"></i> Hadir</span><span class="mr-2"><i class="fas fa-circle text-secondary"></i> Belum</span></div></div></div></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <footer class="sticky-footer bg-white"><div class="container my-auto"><div class="copyright text-center my-auto"><span>&copy; Sistem Absensi 2025</span></div></div></footer>
        </div>
    </div>
    
    <script src="vendor/jquery/jquery.min.js"></script><script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script><script src="vendor/jquery-easing/jquery.easing.min.js"></script><script src="js/sb-admin-2.min.js"></script><script src="vendor/datatables/jquery.dataTables.min.js"></script><script src="vendor/datatables/dataTables.bootstrap4.min.js"></script><script src="vendor/chart.js/Chart.min.js"></script>
    
    <script>
        $(document).ready(function() { 
            if($('#dataTable').length) $('#dataTable').DataTable({"order":[[0,"desc"]]});
            
            // Auto Scan Logic (Baca File Text)
            <?php if ($page == 'tambah'): ?>
                var lastScanned = "";
                setInterval(function(){
                    $.get('cek_rfid_temp.php', function(data){
                        var rfid = data.trim();
                        if(rfid != "-" && rfid != "" && rfid != lastScanned){
                            $('#inputRFID').val(rfid);
                            lastScanned = rfid;
                            $('#inputRFID').css('background-color', '#fff3cd');
                            setTimeout(function(){$('#inputRFID').css('background-color','');}, 500);
                        }
                    });
                }, 1000);
                // Prevent Enter
                $('#inputRFID').on('keypress', function(e){ if(e.which==13) { e.preventDefault(); $('input[name="nama"]').focus(); } });
            <?php endif; ?>

            // Auto Refresh
            <?php if ($page == 'dashboard'): ?>
                var lastCount = 0;
                setInterval(function(){
                    if ($('body').hasClass('modal-open')) return;
                    $.get('cek_data.php', function(res){
                        var current = parseInt(res);
                        if(lastCount === 0) lastCount = current;
                        else if(current > lastCount) location.reload();
                    });
                }, 1000);
            <?php endif; ?>
        });

        function printLaporan() { document.getElementById('printFrame').src = "cetak.php?t="+new Date().getTime(); }

        var areaCanvas = document.getElementById("myAreaChart");
        if (areaCanvas) { new Chart(areaCanvas, { type:'line', data:{labels:<?=json_encode($chart_labels)?>, datasets:[{label:"Hadir", lineTension:0.3, backgroundColor:"rgba(78, 115, 223, 0.05)", borderColor:"rgba(78, 115, 223, 1)", pointRadius:3, pointBackgroundColor:"rgba(78, 115, 223, 1)", pointBorderColor:"rgba(78, 115, 223, 1)", data:<?=json_encode($chart_data)?>}]}, options:{maintainAspectRatio:false, layout:{padding:{left:10,right:25,top:25,bottom:0}}, scales:{xAxes:[{gridLines:{display:false,drawBorder:false}}], yAxes:[{ticks:{maxTicksLimit:5,padding:10,beginAtZero:true}}]}, legend:{display:false}} }); }
        
        var pieCanvas = document.getElementById("myPieChart");
        if (pieCanvas) { new Chart(pieCanvas, { type:'doughnut', data:{labels:["Hadir","Belum"], datasets:[{data:[<?=$masuk?>,<?=$total-$masuk?>], backgroundColor:['#1cc88a','#858796'], hoverBackgroundColor:['#17a673','#60616f'], hoverBorderColor:"rgba(234, 236, 244, 1)"}]}, options:{maintainAspectRatio:false, legend:{display:false}, cutoutPercentage:80} }); }
    </script>
</body>
</html>