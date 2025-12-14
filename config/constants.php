<?php
// File: constants.php
// Folder: grading-system/config
// Description: Application constants, upload paths, and CSRF helpers.

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'wmsu_grading_system');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_PATH', __DIR__ . '/..');
define('UPLOADS_DIR', realpath(__DIR__ . '/../assets/uploads') ?: __DIR__ . '/../assets/uploads');
define('UPLOADS_WEB', '/grading-system/assets/uploads'); // adjust if your vhost differs

// Ensure uploads folder exists
if (!is_dir(UPLOADS_DIR)) {
    mkdir(UPLOADS_DIR, 0755, true);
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