<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/../db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tracking Pesanan | SMstory</title>
    <!-- Bootstrap core JavaScript-->
    <script src="https://app.smstory.id/assets/sbadmin/vendor/jquery/jquery.min.js"></script>
    <script src="https://app.smstory.id/assets/sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Custom fonts for this template-->
    <link href="https://app.smstory.id/assets/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://app.smstory.id/assets/sbadmin/css/font-new.css" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="https://app.smstory.id/assets/sbadmin/css/sb-admin-2.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style type="text/css">
        .bg-gradient-primary{
            background-color: #263238;
            background-image: linear-gradient(180deg,#263238 10%,#263238 100%);
            background-size: cover;
        }
        @font-face { font-family: 'Kitab'; src: url("https://app.smstory.id/assets/fonts/Kitab-Regular.ttf"); }
        .font-kitab { font-family: 'Kitab'; }
        .sidebar-dark .nav-item.active .nav-link { color: #fff; background: #5050509e; }
    </style>
</head>
<body id="page-top" class="notranslate">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-home fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Home</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider mb-3">
            <div class="sidebar-heading"> Kirim Undangan </div>
            <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'guests.php' ? 'active' : '' ?>">
                <a class="nav-link" href="guests.php">
                    <i class="fas fa-fw fa-pen fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Kelola & Buat Nama Tamu</span></a>
            </li>
            <hr class="sidebar-divider mb-3">
            <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'rsvp.php' ? 'active' : '' ?>">
                <a class="nav-link" href="rsvp.php">
                    <i class="fas fa-fw fa-users fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>RSVP</span></a>
            </li>
            <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'comments.php' ? 'active' : '' ?>">
                <a class="nav-link" href="comments.php">
                    <i class="fas fa-fw fa-comment fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Kelola Komentar</span></a>
            </li>
            <hr class="sidebar-divider mb-3">
            <div class="sidebar-heading"> Buku Tamu </div>
            <li class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'checkin.php' ? 'active' : '' ?>">
                <a class="nav-link" href="checkin.php">
                    <i class="fas fa-fw fa-qrcode fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Scan/Input Buku Tamu</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider mb-3">
            <div class="sidebar-heading"> Cek Hasil </div>
            <li class="nav-item">
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="fas fa-fw fa-globe fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Undangan Website</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-fw fa-sign-out-alt fa-2x d-block mx-auto mb-2" style="font-size: 25px;"></i>
                    <span>Logout</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div style="font-weight: 600;font-size: 16px;" class="badge badge-secondary">TRACKING PAGE <br>ADMIN</div>
                </nav>
                <!-- End of Topbar -->
                <!-- Begin Page Content -->
                <div class="container-fluid">
