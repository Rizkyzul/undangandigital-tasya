<?php
require_once __DIR__ . '/db.php';

try {
    $pdo->exec("ALTER TABLE guests ADD COLUMN prefix TEXT DEFAULT ''");
    $pdo->exec("ALTER TABLE guests ADD COLUMN location TEXT DEFAULT ''");
    echo "DB Updated";
} catch (Exception $e) {
    // If columns already exist, it throws an error which we can ignore
    echo "Ignored: " . $e->getMessage();
}
