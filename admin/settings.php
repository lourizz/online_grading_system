<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/User.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_system'])) {
        $system_name = filter_input(INPUT_POST, 'system_name', FILTER_SANITIZE_STRING);
        $userClass = new User();
        $pdo = $userClass->pdo;
        $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'system_name'");
        if ($stmt->execute([$system_name])) {
            $message = 'System settings updated successfully.';
        } else {
            $message = 'Error updating system settings.';
        }
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword === $confirmPassword) {
            if ($userClass->verifyPassword($_SESSION['user_id'], $currentPassword)) {
                if ($userClass->updatePassword($_SESSION['user_id'], $newPassword)) {
                    $message = 'Password changed successfully.';
                } else {
                    $message = 'Failed to change password.';
                }
            } else {
                $message = 'Current password is incorrect.';
            }
        } else {
            $message = 'New passwords do not match.';
        }
    }
}

$userClass = new User();
$pdo = $userClass->pdo;
$stmt = $pdo->query("SELECT setting_value FROM system_settings WHERE setting_key = 'system_name'");
$settings = $stmt->fetch();
$system_name = $settings ? $settings['setting_value'] : 'WMSU Online Grading System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Settings</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <h3>System Settings</h3>
        <form method="post" action="">
            <label for="system_name">System Name:</label>
            <input type="text" id="system_name" name="system_name" value="<?php echo htmlspecialchars($system_name); ?>" required>
            <button type="submit" name="update_system">Update Settings</button>
        </form>

        <h3>Change Password</h3>
        <form method="post" action="">
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required><br><br>

            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required minlength="6"><br><br>

            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6"><br><br>

            <button type="submit" name="change_password">Change Password</button>
        </form>
    </div>
</body>
</html>
