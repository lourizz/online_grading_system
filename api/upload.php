<?php
<?php
// File: upload.php
// Folder: grading-system/api
// Description: Handles background and logo uploads (admin-only).
require_once __DIR__ . '/../config/constants.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Only admins
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo "Forbidden";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !check_csrf($_POST['csrf'] ?? '')) {
    http_response_code(400);
    echo "Invalid request";
    exit;
}

$allowedTypes = ['image/jpeg','image/png'];
$maxSize = 3 * 1024 * 1024; // 3MB

// helper
function saveUpload($file, $name) {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];
    if (!in_array($ext, $allowed)) return false;
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > 3*1024*1024) return false;
    $target = UPLOADS_DIR . '/' . $name;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        chmod($target, 0644);
        return true;
    }
    return false;
}

$errors = [];
if (!empty($_FILES['bg']) && $_FILES['bg']['tmp_name']) {
    $t = mime_content_type($_FILES['bg']['tmp_name']);
    if (!in_array($t, $allowedTypes)) $errors[] = "Background must be JPG/PNG";
    else if (!saveUpload($_FILES['bg'], 'bg.jpg') && !saveUpload($_FILES['bg'], 'bg.png')) $errors[] = "Failed saving background";
}

if (!empty($_FILES['logo']) && $_FILES['logo']['tmp_name']) {
    $t = mime_content_type($_FILES['logo']['tmp_name']);
    if (!in_array($t, $allowedTypes)) $errors[] = "Logo must be JPG/PNG";
    else if (!saveUpload($_FILES['logo'], 'logo.png') && !saveUpload($_FILES['logo'], 'logo.jpg')) $errors[] = "Failed saving logo";
}

if (!empty($errors)) {
    $_SESSION['upload_errors'] = $errors;
} else {
    $_SESSION['upload_success'] = "Files updated";
}
header('Location: /grading-system/index.php?section=dashboard');
exit;