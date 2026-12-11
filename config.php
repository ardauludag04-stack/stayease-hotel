
<?php

// Database settings live in db.php (kept out of Git).
// Copy db.example.php to db.php and fill in your own values.
$dbFile = __DIR__ . "/db.php";
if (!file_exists($dbFile)) {
    die("Missing db.php. Copy db.example.php to db.php and enter your database settings.");
}
require $dbFile;

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
