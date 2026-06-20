<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/../db.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: comments.php");
    exit;
}

require_once __DIR__ . '/header.php';

$stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800" style="font-family: 'Kitab';">Kelola Komentar & Ucapan</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Ucapan Tamu</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="15%">Waktu</th>
                        <th width="20%">Nama Tamu</th>
                        <th width="55%">Ucapan</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($comments) > 0): ?>
                        <?php foreach ($comments as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['created_at']) ?></td>
                                <td><?= htmlspecialchars($c['guest_name'] ?? '') ?></td>
                                <td><?= nl2br(htmlspecialchars($c['message'] ?? '')) ?></td>
                                <td>
                                    <a href="comments.php?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus ucapan ini?');"><i class="fa fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada ucapan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
