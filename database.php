<?php
// File: database.php
// Folder: config
// Description: PDO database connection for the main application.

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'wmsu_grading_system');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $ex) {
    // Minimal error display for development; change for production
    die("Database connection failed: " . htmlspecialchars($ex->getMessage()));
}

// CSRF token helpers
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
function csrf_token() { return $_SESSION['csrf_token']; }
function check_csrf($t) { return hash_equals($_SESSION['csrf_token'] ?? '', $t ?? ''); }

// simple esc
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
