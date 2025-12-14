<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Student.php';
require_once '../classes/Grade.php';
require_once '../classes/User.php';

$studentClass = new Student();
$gradeClass = new Grade();
$userClass = new User();

$student = $studentClass->getByUserId($_SESSION['user_id']);
$grades = $gradeClass->getByStudentId($student['student_id']);
$gpa = $gradeClass->calculateGPA($student['student_id']);
$user = $userClass->getById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
    <script src="assets/js/main.js"></script>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h2>WMSU</h2>
            <p>Online Grading System</p>
        </div>
        <nav>
            <ul>
                <li><a href="#" class="active"><img src="../uploads/dashboard.png" alt="Dashboard" class="sidebar-icon"> Dashboard</a></li>
                <li><a href="view_grades.php"><img src="../uploads/grade.png" alt="View Grades" class="sidebar-icon"> View Grades</a></li>
                <li><a href="transcript.php"><img src="../uploads/transcript.png" alt="Transcript" class="sidebar-icon"> Transcript</a></li>
                <li><a href="enrolled_subjects.php"><img src="../uploads/subjects.png" alt="Enrolled Subjects" class="sidebar-icon"> Enrolled Subjects</a></li>
            </ul>
        </nav>
        <div class="profile-section">
            <div class="profile-avatar" style="background-image: url('../uploads/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default-avatar.png'); ?>');"></div>
            <p class="profile-name"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
            <p class="profile-role">Student</p>
            <div class="profile-dropdown" id="profileDropdown">
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Student Dashboard</h1>
        <div class="stat-cards">
            <div class="stat-card">
                <p class="stat-number"><?php echo htmlspecialchars($student['student_number']); ?></p>
                <p class="stat-label">Student Number</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo count($grades); ?></p>
                <p class="stat-label">Total Grades</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo number_format($gpa, 2); ?></p>
                <p class="stat-label">GPA</p>
            </div>
        </div>
    </div>
</body>
</html>
