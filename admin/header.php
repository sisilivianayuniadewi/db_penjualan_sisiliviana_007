<?php 
if(session_status() == PHP_SESSION_NONE) session_start();

// Cek login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Ambil level dan username
// 1 = Admin, 2 = Kasir
$level = $_SESSION['user_status'] ?? $_SESSION['level'] ?? 2; 
$username = $_SESSION['user_nama'] ?? $_SESSION['username'] ?? 'Guest';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" href="../asset/css/bootstrap.css">
    <script src="../asset/js/jquery.js"></script>
    <script src="../asset/js/bootstrap.js"></script>
    <style>
        body { background:#f4f6f9; }
        .navbar-custom {
            background: linear-gradient(90deg,#0f9b0f,#38ef7d);
            border:none; border-radius:0;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-nav>li>a,
        .navbar-custom .navbar-text { color:#fff !important; }
        .navbar-custom .navbar-nav>li>a:hover { background: rgba(255,255,255,0.15); }
        .navbar-custom .dropdown-menu { border-radius:6px; }
        .brand-title { font-weight:bold; letter-spacing:1px; }
        .brand-subtitle { font-size:11px; opacity:0.8; display:block; margin-top:-5px; }
    </style>
</head>
<body>

<nav class="navbar navbar-custom">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
                <span class="icon-bar" style="background:#fff"></span>
                <span class="icon-bar" style="background:#fff"></span>
                <span class="icon-bar" style="background:#fff"></span>
            </button>
            <a class="navbar-brand" href="index.php">
                <span class="brand-title"><i class="glyphicon glyphicon-shopping-cart"></i> SISILIVIANA</span>
                <span class="brand-subtitle">Sistem Informasi Penjualan</span>
            </a>
        </div>

        <div class="collapse navbar-collapse" id="navbar">
            <ul class="nav navbar-nav">
                <li><a href="index.php">Dashboard</a></li>

                <!-- Menu Barang & Penjualan bisa diakses Kasir dan Admin -->
                <li><a href="barang.php">Barang</a></li>
                <li><a href="penjualan.php">Penjualan</a></li>

                <!-- Menu hanya untuk Admin -->
                <?php if($level==1){ ?>
                    <li><a href="user.php">User</a></li>
                    <li><a href="laporan.php">Laporan</a></li>
                <?php } ?>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li class="navbar-text">
                    <i class="glyphicon glyphicon-user"></i> Halo, <b><?= htmlspecialchars($username); ?></b>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-cog"></i> Pengaturan <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="ganti_password.php"><i class="glyphicon glyphicon-lock"></i> Ganti Password</a></li>
                        <li class="divider"></li>
                        <li><a href="logout.php"><i class="glyphicon glyphicon-log-out"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>



