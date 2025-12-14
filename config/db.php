<?php
// File: db.php
// Folder: grading-system/config
// Description: PDO database connection.

require_once __DIR__ . '/constants.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $ex) {
    // Minimal error display for development; change for production
    die("Database connection failed: " . e($ex->getMessage()));
}
