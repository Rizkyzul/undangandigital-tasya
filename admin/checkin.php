<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/../db.php';

// Handle Manual Check-in
if (isset($_GET['checkin'])) {
    $slug = $_GET['checkin'];
    $stmt = $pdo->prepare("UPDATE guests SET checkin_status = 1 WHERE slug = ?");
    $stmt->execute([$slug]);
    header("Location: checkin.php?msg=success&slug=" . urlencode($slug));
    exit;
}

// Handle Manual Reset
if (isset($_GET['reset'])) {
    $slug = $_GET['reset'];
    $stmt = $pdo->prepare("UPDATE guests SET checkin_status = 0 WHERE slug = ?");
    $stmt->execute([$slug]);
    header("Location: checkin.php");
    exit;
}

require_once __DIR__ . '/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800" style="font-family: 'Kitab';">Scanner & Buku Tamu</h1>
</div>

<div class="row">
    <!-- Scanner Section -->
    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Scan QR Code Tamu</h6>
            </div>
            <div class="card-body text-center">
                <div id="qr-reader" style="width:100%"></div>
                <div id="qr-reader-results" class="mt-3 text-success font-weight-bold"></div>
            </div>
        </div>
    </div>

    <!-- Guest List Section -->
    <div class="col-md-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Kehadiran</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>Nama Tamu</th>
                                <th>Status Kehadiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM guests ORDER BY checkin_status DESC, id DESC");
                            while ($row = $stmt->fetch()) {
                                $displayParts = [];
                                if (!empty($row['prefix'])) $displayParts[] = trim($row['prefix']);
                                if (!empty($row['name'])) $displayParts[] = trim($row['name']);
                                if (!empty($row['location'])) $displayParts[] = "di " . trim($row['location']);
                                $fullName = implode(" ", $displayParts);

                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($fullName) . "</td>";
                                echo "<td>";
                                if ($row['checkin_status'] == 1) {
                                    echo "<span class='badge badge-success'><i class='fa fa-check'></i> Telah Hadir</span>";
                                } else {
                                    echo "<span class='badge badge-secondary'>Belum Hadir</span>";
                                }
                                echo "</td>";
                                echo "<td>";
                                if ($row['checkin_status'] == 0) {
                                    echo "<a href='?checkin=" . urlencode($row['slug']) . "' class='btn btn-sm btn-primary'>Check-in</a>";
                                } else {
                                    echo "<a href='?reset=" . urlencode($row['slug']) . "' class='btn btn-sm btn-outline-danger'>Batal</a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Handle the scanned code as you like, for example:
        document.getElementById('qr-reader-results').innerText = "Memproses " + decodedText + "...";
        // Redirect to check-in endpoint
        window.location.href = "?checkin=" + encodeURIComponent(decodedText);
    }

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess);

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
    Swal.fire({
        icon: 'success',
        title: 'Check-in Berhasil!',
        text: 'Tamu telah ditandai hadir.',
        timer: 2000,
        showConfirmButton: false
    });
    <?php endif; ?>
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
