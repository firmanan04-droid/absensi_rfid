<?php
session_start();
include 'koneksi.php';

// Redirect jika sudah login
if (isset($_SESSION['level'])) {
    if ($_SESSION['level'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: karyawan.php");
    }
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']); 

    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        if ($d['password'] == $password) {
            $_SESSION['id'] = $d['id'];
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['level'] = $d['level'];
            
            if ($d['level'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: karyawan.php");
            }
            exit;
        } else {
            $error = "Password salah. Coba lagi.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login System - Secure Access</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* --- CUSTOM CSS: MODERN CORPORATE LOOK --- */
        
        body {
            font-family: 'Poppins', sans-serif;
            /* Background Gradient Modern (Deep Blue to Purple) */
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); 
            height: 100vh;
            display: flex;
            align-items: center;
        }

        /* Kartu Login Floating */
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        /* Bagian Kiri (Gambar/Visual) */
        .login-bg {
            background: linear-gradient(45deg, #4e73df, #36b9cc);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 40px;
        }
        
        .login-bg h2 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .login-bg p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Input Form yang Lebih Modern */
        .form-control-user {
            border-radius: 50px !important;
            padding: 25px 20px !important;
            font-size: 0.9rem;
            border: 1px solid #eee;
            background-color: #f8f9fc;
            transition: all 0.3s;
        }

        .form-control-user:focus {
            background-color: #fff;
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        }

        /* Tombol Gradient */
        .btn-gradient {
            background: linear-gradient(to right, #4e73df, #224abe);
            border: none;
            color: white;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 12px;
            border-radius: 50px;
            transition: transform 0.2s;
        }

        .btn-gradient:hover {
            transform: scale(1.02);
            background: linear-gradient(to right, #224abe, #4e73df);
            color: white;
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        /* Custom Checkbox */
        .custom-control-label::before {
            border-radius: 5px;
        }

        /* Responsif untuk HP */
        @media (max-width: 992px) {
            .login-bg { display: none; }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card card-login o-hidden my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            
                            <div class="col-lg-6 login-bg text-center">
                                <div>
                                    <i class="fas fa-fingerprint fa-5x mb-4"></i>
                                    <h2>Smart Attendance</h2>
                                    <p>Sistem Absensi RFID Terintegrasi Realtime.</p>
                                    <p class="mt-4 small">FFP PRODUCTION</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Selamat Datang</h1>
                                        <p class="mb-4 small text-muted">Silakan masukkan kredensial Anda</p>
                                    </div>

                                    <?php if($error): ?>
                                        <div class="alert alert-danger shadow-sm border-left-danger" role="alert">
                                            <i class="fas fa-exclamation-triangle mr-2"></i> <?= $error ?>
                                        </div>
                                    <?php endif; ?>

                                    <form class="user" method="POST">
                                        <div class="form-group mb-4">
                                            <input type="text" name="username" class="form-control form-control-user" placeholder="Username / NIK" required autofocus>
                                        </div>
                                        <div class="form-group mb-4">
                                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="customCheck">
                                                <label class="custom-control-label" for="customCheck">Ingat Saya</label>
                                            </div>
                                        </div>

                                        <button type="submit" name="login" class="btn btn-gradient btn-user btn-block mt-4">
                                            MASUK SEKARANG
                                        </button>
                                    </form>
                                    
                                    <hr class="my-4">
                                    
                                    <div class="text-center">
                                        <a class="small text-primary" href="#">Lupa Password? Hubungi IT Support.</a>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>