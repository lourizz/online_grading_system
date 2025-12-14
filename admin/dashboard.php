<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/User.php';
require_once '../classes/Student.php';
require_once '../classes/Teacher.php';
require_once '../classes/Subject.php';
require_once '../classes/Grade.php';

$userClass = new User();
$studentClass = new Student();
$teacherClass = new Teacher();
$subjectClass = new Subject();
$gradeClass = new Grade();

$users = $userClass->getAll();
$students = $studentClass->getAll();
$teachers = $teacherClass->getAll();
$subjects = $subjectClass->getAll();
$grades = $gradeClass->getAll(); // Assuming getAll method added to Grade class
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Admin Dashboard</h1>
        <div class="stat-cards">
            <div class="stat-card">
                <p class="stat-number"><?php echo count($users); ?></p>
                <p class="stat-label">Total Users</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo count($students); ?></p>
                <p class="stat-label">Total Students</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo count($teachers); ?></p>
                <p class="stat-label">Total Teachers</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo count($subjects); ?></p>
                <p class="stat-label">Total Subjects</p>
            </div>
            <div class="stat-card">
                <p class="stat-number"><?php echo count($grades); ?></p>
                <p class="stat-label">Total Grades</p>
            </div>
        </div>
    </div>
</body>
</html>
