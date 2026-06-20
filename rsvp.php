<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_konfirmasi_kehadiran'] ?? '';
    $info = $_POST['info_konfirmasi_kehadiran'] ?? '';
    $pesan = $_POST['pesan_konfirmasi_kehadiran'] ?? '';

    if (empty($nama) || empty($info)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama dan Info Kehadiran wajib diisi.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO rsvp (nama, info, pesan) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $info, $pesan]);
        echo json_encode(['status' => 'success', 'message' => 'Terima kasih sudah mengisi konfirmasi kehadiran.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
