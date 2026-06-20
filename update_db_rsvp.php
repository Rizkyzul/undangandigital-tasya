<?php
require_once __DIR__ . '/db.php';

try {
    // Add checkin_status to guests table
    $pdo->exec("ALTER TABLE guests ADD COLUMN checkin_status INTEGER DEFAULT 0");
    echo "Added checkin_status to guests table.\n";
} catch (PDOException $e) {
    echo "checkin_status might already exist: " . $e->getMessage() . "\n";
}

try {
    // Create RSVP table
    $pdo->exec("CREATE TABLE IF NOT EXISTS rsvp (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        info TEXT NOT NULL,
        pesan TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Created RSVP table.\n";
} catch (PDOException $e) {
    echo "RSVP table creation error: " . $e->getMessage() . "\n";
}
