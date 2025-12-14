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
$user = $userClass->getById($_SESSION['user_id']);

$filters = [];
if (isset($_GET['semester'])) $filters['semester'] = $_GET['semester'];
if (isset($_GET['year'])) $filters['year'] = $_GET['year'];
if (isset($_GET['subject'])) $filters['subject'] = $_GET['subject'];

$grades = $gradeClass->search($student['student_id'], $filters);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Grades - WMSU Online Grading System</title>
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
                <li><a href="dashboard.php"><img src="../uploads/dashboard.png" alt="Dashboard" class="sidebar-icon"> Dashboard</a></li>
                <li><a href="view_grades.php" class="active"><img src="../uploads/grade.png" alt="View Grades" class="sidebar-icon"> View Grades</a></li>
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
        <h1>View Grades</h1>
        <form method="get" action="">
            <label for="semester">Semester:</label>
            <select id="semester" name="semester">
                <option value="">All</option>
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
            </select>
            <label for="year">Year:</label>
            <input type="number" id="year" name="year" min="2000" max="2100">
            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject">
            <button type="submit">Filter</button>
        </form>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Semester</th>
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grades as $grade): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($grade['grade_value']); ?></td>
                            <td><?php echo htmlspecialchars($grade['semester']); ?></td>
                            <td><?php echo htmlspecialchars($grade['year']); ?></td>
                            <td><?php echo htmlspecialchars($grade['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
