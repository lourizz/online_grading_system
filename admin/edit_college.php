<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/College.php';

$collegeClass = new College();

$message = '';

$college_id = $_GET['college_id'] ?? null;
if (!$college_id) {
    header('Location: manage_colleges.php');
    exit;
}

$college = $collegeClass->getById($college_id);
if (!$college) {
    header('Location: manage_colleges.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $college_name = filter_input(INPUT_POST, 'college_name', FILTER_SANITIZE_STRING);
    $shortcut_name = filter_input(INPUT_POST, 'shortcut_name', FILTER_SANITIZE_STRING);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    if ($collegeClass->update($college_id, $college_name, $shortcut_name, $description)) {
        header('Location: manage_colleges.php?message=College updated successfully.');
        exit;
    } else {
        $message = 'Error updating college.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit College - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Edit College</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <label for="college_name">College Name:</label>
            <input type="text" id="college_name" name="college_name" value="<?php echo htmlspecialchars($college['college_name']); ?>" required>
            <label for="shortcut_name">Shortcut Name:</label>
            <input type="text" id="shortcut_name" name="shortcut_name" value="<?php echo htmlspecialchars($college['shortcut_name'] ?? ''); ?>" required>
            <label for="description">Description:</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($college['description']); ?></textarea>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Update College</button>
                <a href="manage_colleges.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
