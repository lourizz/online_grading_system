<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/User.php';
require_once '../classes/Student.php';
require_once '../classes/Teacher.php';
require_once '../classes/College.php';
require_once '../classes/Course.php';

$userClass = new User();
$studentClass = new Student();
$teacherClass = new Teacher();
$collegeClass = new College();
$courseClass = new Course();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $password = $_POST['password'];
        $role = $_POST['role'];
        if ($userClass->create($username, $password, $role)) {
            $user_id = $userClass->pdo->lastInsertId();
            if ($role == 'teacher') {
                $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
                $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
                $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);
                $teacherClass->create($user_id, $first_name, $last_name, $department);
            }
            $message = 'User created successfully.';
        } else {
            $message = 'Error creating user.';
        }
    } elseif (isset($_POST['update'])) {
        $user_id = $_POST['user_id'];
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $role = $_POST['role'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        if ($userClass->update($user_id, $username, $role, $is_active)) {
            $message = 'User updated successfully.';
        } else {
            $message = 'Error updating user.';
        }
    } elseif (isset($_POST['delete'])) {
        $user_id = $_POST['user_id'];
        if ($userClass->delete($user_id)) {
            $message = 'User deleted successfully.';
        } else {
            $message = 'Error deleting user.';
        }
    } elseif (isset($_POST['reset_password'])) {
        $user_id = $_POST['user_id'];
        if ($userClass->resetPassword($user_id)) {
            $message = 'Password reset successfully to default (password123).';
        } else {
            $message = 'Error resetting password.';
        }
    } elseif (isset($_POST['toggle_active'])) {
        $user_id = $_POST['user_id'];
        $user = $userClass->getById($user_id);
        $new_status = $user['is_active'] ? 0 : 1;
        if ($userClass->update($user_id, ['is_active' => $new_status])) {
            $message = 'User status updated successfully.';
        } else {
            $message = 'Error updating user status.';
        }
    }
}

$users = $userClass->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Manage Users</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <h3>Create New User</h3>
        <form method="post" action="">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="teacher">Teacher</option>
                <option value="admin">Admin</option>
            </select>
            <div id="teacher_fields" style="display:none;">
                <label for="username_t">Username:</label>
                <input type="text" id="username_t" name="username" required>
                <label for="first_name_t">First Name:</label>
                <input type="text" id="first_name_t" name="first_name" required>
                <label for="last_name_t">Last Name:</label>
                <input type="text" id="last_name_t" name="last_name" required>
                <label for="department">Department:</label>
                <input type="text" id="department" name="department">
            </div>
            <div id="admin_fields" style="display:none;">
                <label for="username_a">Username:</label>
                <input type="text" id="username_a" name="username" required>
            </div>
            <label for="password">Initial Password:</label>
            <input type="password" id="password" name="password" required>
            <small>Student will be required to change this password on first login</small>
            <button type="submit" name="create">Create User</button>
        </form>
        <h3>Existing Users</h3>
        <form method="get" action="" style="margin-bottom: 1rem;">
            <label for="search">Search:</label>
            <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Search by username">
            <label for="role_filter">Role:</label>
            <select id="role_filter" name="role_filter">
                <option value="">All Roles</option>
                <option value="student" <?php echo (($_GET['role_filter'] ?? '') === 'student') ? 'selected' : ''; ?>>Student</option>
                <option value="teacher" <?php echo (($_GET['role_filter'] ?? '') === 'teacher') ? 'selected' : ''; ?>>Teacher</option>
                <option value="admin" <?php echo (($_GET['role_filter'] ?? '') === 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
            <label for="active_filter">Status:</label>
            <select id="active_filter" name="active_filter">
                <option value="">All Status</option>
                <option value="1" <?php echo (($_GET['active_filter'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo (($_GET['active_filter'] ?? '') === '0') ? 'selected' : ''; ?>>Inactive</option>
            </select>
            <button type="submit">Filter</button>
            <a href="manage_users.php" style="margin-left: 1rem;">Clear Filters</a>
        </form>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $search_term = $_GET['search'] ?? '';
                    $role_filter = $_GET['role_filter'] ?? '';
                    $active_filter = $_GET['active_filter'] ?? '';
                    $filtered_users = $userClass->search($search_term, $role_filter, $active_filter);
                    foreach ($filtered_users as $user):
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td><?php echo $user['is_active'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <button type="submit" name="reset_password" onclick="return confirm('Reset password to default (password123)?')">Reset Password</button>
                                    <button type="submit" name="toggle_active"><?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?></button>
                                    <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        document.getElementById('role').addEventListener('change', function() {
            var role = this.value;
            document.getElementById('teacher_fields').style.display = role === 'teacher' ? 'block' : 'none';
            document.getElementById('admin_fields').style.display = role === 'admin' ? 'block' : 'none';
        });
    </script>
</body>
</html>
