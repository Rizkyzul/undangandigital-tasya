<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $stmt = $pdo->query("SELECT guest_name AS nama, message AS ucapan, created_at FROM comments ORDER BY created_at DESC");
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $comments]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} elseif ($method === 'POST') {
    $nama = $_POST['nama_komentar_undangan'] ?? '';
    $ucapan = $_POST['ucapan'] ?? '';

    if (empty($nama) || empty($ucapan)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama dan Ucapan wajib diisi.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO comments (guest_name, message) VALUES (?, ?)");
        $stmt->execute([$nama, $ucapan]);
        echo json_encode(['status' => 'success', 'message' => 'Ucapan berhasil ditambahkan.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid method']);
}
