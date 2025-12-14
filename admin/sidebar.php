   <?php
// File: sidebar.php
// Folder: admin
// Description: Sidebar for admin pages with navigation and profile menu.
?>
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../classes/User.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';
$userRole = $_SESSION['role'] ?? 'admin';
$userClass = new User();
$user = $userClass->getById($_SESSION['user_id']);
?>
<div class="sidebar">
    <div class="logo">
        <h2>WMSU</h2>
        <p>Online Grading System</p>
    </div>
    <nav>
        <ul>
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/dashboard.png" alt="Dashboard"> Dashboard</a></li>
            <li><a href="manage_users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/customer.png" alt="Manage Users"> Manage Users</a></li>
            <li><a href="manage_enrollment_requests.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_enrollment_requests.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/transcript.png" alt="Enrollment Requests"> Enrollment Requests</a></li>
            <li><a href="manage_colleges.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_colleges.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/course.png" alt="Manage Colleges"> Manage Colleges</a></li>
            <li><a href="manage_courses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_courses.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/course1.png" alt="Manage Courses"> Manage Courses</a></li>
            <li><a href="manage_subjects.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_subjects.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/subjects.png" alt="Manage Subjects"> Manage Subjects</a></li>
        </ul>
    </nav>
    <div class="profile-section">
        <div class="profile-avatar" style="background-image: url('../uploads/profile_3.png');" onclick="toggleProfileDropdown()"></div>
        <p class="profile-name"><?php echo htmlspecialchars($userName); ?></p>
        <p class="profile-role">Admin</p>
        <div class="profile-dropdown" id="profileDropdown">
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>
<script>
    function toggleProfileDropdown() {
        const dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('show');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const profileSection = document.querySelector('.profile-section');
        const dropdown = document.getElementById('profileDropdown');
        if (!profileSection.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
</script>
