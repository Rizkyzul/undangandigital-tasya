<?php
// db.php
// Connect to SQLite Database
$dbFile = __DIR__ . '/database.sqlite';
$dsn = 'sqlite:' . $dbFile;

try {
    $pdo = new PDO($dsn);
    // Enable exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize tables if they don't exist
$initSQL = "
    CREATE TABLE IF NOT EXISTS guests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        phone TEXT,
        slug TEXT UNIQUE NOT NULL,
        rsvp_status TEXT DEFAULT 'Pending',
        pax INTEGER DEFAULT 0,
        is_checked_in INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS comments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        guest_name TEXT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS settings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        bride_name TEXT,
        groom_name TEXT,
        event_date TEXT,
        event_location TEXT
    );
";

try {
    $pdo->exec($initSQL);
} catch (PDOException $e) {
    die("Failed to initialize database tables: " . $e->getMessage());
}

// Helper function to generate a slug
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    // append unique id to avoid collisions
    return $slug . '-' . substr(md5(uniqid()), 0, 5);
}
?>
