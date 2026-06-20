<?php
require_once __DIR__ . '/header.php';

// Get counts
$stmt = $pdo->query("SELECT COUNT(*) FROM guests");
$totalGuests = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM guests WHERE rsvp_status = 'Attending'");
$attendingGuests = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM guests WHERE is_checked_in = 1");
$checkedIn = $stmt->fetchColumn();

?>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800" style="font-family: 'Kitab';">Tracking Pesanan</h1>
</div>

<div class="row">
    <!-- Card 1 -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2" style="border-left: 0.25rem solid #009688!important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="font-weight-bold text-danger text-uppercase mb-1" style="font-size: .9em;line-height: 1.2;margin-bottom: 10px!important;color: #009688!important;">Total Tamu<br>Diundang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="btn btn-danger btn-sm" style="background-color: #009688;border-color: #009688; font-size:18px; font-weight:bold;"><?= $totalGuests ?> Tamu</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-pen fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="font-weight-bold text-warning text-uppercase mb-1" style="font-size: .9em;line-height: 1.2;margin-bottom: 10px!important;">Kirim & Buat<br>Nama Tamu</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <a class="btn btn-warning btn-sm" href="guests.php"><i class="fa fa-arrow-right"></i> Lihat Halaman</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-paper-plane fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="font-weight-bold text-info text-uppercase mb-1" style="font-size: .9em;line-height: 1.2;margin-bottom: 10px!important;">KELOLA<br>RSVP (<?= $attendingGuests ?> Hadir)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <a class="btn btn-info btn-sm" href="rsvp.php"><i class="fa fa-arrow-right"></i> Lihat Halaman</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 4 -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="font-weight-bold text-success text-uppercase mb-1" style="font-size: .9em;line-height: 1.2;margin-bottom: 10px!important;">KELOLA<br>UCAPAN & KOMENTAR</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <a class="btn btn-success btn-sm" href="comments.php"><i class="fa fa-arrow-right"></i> Lihat Halaman</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-comment fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-left-danger shadow h-100 py-2" style="border-left: 0.25rem solid #795548!important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="font-weight-bold text-danger text-uppercase mb-1" style="font-size: .9em;line-height: 1.2;margin-bottom: 10px!important;color: #795548!important;">SCAN/INPUT<br>BUKU TAMU (<?= $checkedIn ?> Check-in)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <a class="btn btn-danger btn-sm" href="checkin.php" style="background-color: #795548!important;border-color: #795548!important;"><i class="fa fa-arrow-right"></i> Lihat Halaman</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-qrcode fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="jumbotron shadow" style="background: #fff; padding: 2rem 1rem;">
            <img src="https://app.smstory.id/assets/uploads/system/welcome.png" style="max-height: 200px;max-width: 100%;" class="mx-auto d-block mb-3">
            <h3 class="display-5 text-center" style="font-family: 'Kitab';">Selamat Datang</h3>
            <div class="text-center p-3" style="background: #f5f5f5;max-width: 250px;width: 100%;margin-left: auto;margin-right: auto; border-radius:8px;">
                <small>Cek Hasil Undangan Kamu :</small>
                <div class="mt-2"><a class="btn btn-success btn-sm" href="../index.php" target="_blank"><i class="fa fa-globe"></i> Lihat Undangan Website</a></div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
