<?php
/**
 * Database connection helper - Configured for MySQL (phpMyAdmin)
 */

// Database configuration (auto-switch between local XAMPP and InfinityFree)
$httpHost = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = PHP_SAPI === 'cli'
    || $httpHost === ''
    || preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/i', $httpHost) === 1;

if ($isLocal) {
    $host = 'localhost';
    $db   = 'porchlight_db';
    $user = 'root';
    $pass = '';
} else {
    $host = 'sql307.infinityfree.com';
    $db   = 'if0_43534626_porchlight';
    $user = 'if0_43534626';
    $pass = 'fDDT6DnR8vnmJw';
}
$charset = 'utf8mb4';

// Secure Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // This is where the "Database error occurred" comes from
    die("Database connection failed: " . $e->getMessage());
}
?>
