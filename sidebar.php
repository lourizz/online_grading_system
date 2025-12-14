<?php
// File: sidebar.php
// Folder: teacher
// Description: Sidebar for teacher pages with navigation and profile menu.
?>
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../classes/User.php';
$userName = $_SESSION['user_name'] ?? 'Teacher User';
$userRole = $_SESSION['role'] ?? 'teacher';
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
            <li><a href="input_grades.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'input_grades.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/grade.png" alt="Input Grades"> Input Grades</a></li>
            <li><a href="view_students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_students.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/view.png" alt="View Students"> View Students</a></li>
            <li><a href="enroll_student.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'enroll_student.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/course1.png" alt="Enroll Student"> Enroll Student</a></li>
            <li><a href="reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>"><img class="sidebar-icon" src="../uploads/report.png" alt="Reports"> Reports</a></li>
        </ul>
    </nav>
    <div class="profile-section">
        <div class="profile-avatar" style="background-image: url('../uploads/profile_3.png');" onclick="toggleProfileDropdown()"></div>
        <p class="profile-name"><?php echo htmlspecialchars($userName); ?></p>
        <p class="profile-role">Teacher</p>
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
