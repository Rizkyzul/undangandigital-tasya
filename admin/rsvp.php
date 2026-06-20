<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800" style="font-family: 'Kitab';">Daftar RSVP</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tamu yang Mengonfirmasi Kehadiran</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu Konfirmasi</th>
                        <th>Nama Tamu</th>
                        <th>Status Kehadiran</th>
                        <th>Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM rsvp ORDER BY created_at DESC");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                        echo "<td><strong>" . htmlspecialchars($row['nama']) . "</strong></td>";
                        echo "<td>";
                        if ($row['info'] == 'Hadir') {
                            echo "<span class='badge badge-success'>Hadir</span>";
                        } else {
                            echo "<span class='badge badge-danger'>" . htmlspecialchars($row['info']) . "</span>";
                        }
                        echo "</td>";
                        echo "<td>" . nl2br(htmlspecialchars($row['pesan'])) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
