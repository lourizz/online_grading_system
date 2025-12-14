<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Student.php';
require_once '../classes/Grade.php';
require_once '../classes/User.php';
require_once '../classes/Subject.php';

$studentClass = new Student();
$gradeClass = new Grade();
$userClass = new User();
$subjectClass = new Subject();

$student = $studentClass->getByUserId($_SESSION['user_id']);
$user = $userClass->getById($_SESSION['user_id']);

// Get enrolled subjects (draft status) and completed subjects (final status)
$currentEnrolledSubjects = $gradeClass->getEnrolledSubjects($student['student_id']);
$completedSubjects = $gradeClass->getCompletedSubjects($student['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrolled Subjects - WMSU Online Grading System</title>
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
                <li><a href="view_grades.php"><img src="../uploads/grade.png" alt="View Grades" class="sidebar-icon"> View Grades</a></li>
                <li><a href="transcript.php"><img src="../uploads/transcript.png" alt="Transcript" class="sidebar-icon"> Transcript</a></li>
                <li><a href="enrolled_subjects.php" class="active"><img src="../uploads/subjects.png" alt="Enrolled Subjects" class="sidebar-icon"> Enrolled Subjects</a></li>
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
        <h1>Enrolled Subjects</h1>

        <h2>Currently Enrolled Subjects</h2>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Semester</th>
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($currentEnrolledSubjects)): ?>
                        <tr>
                            <td colspan="5">No currently enrolled subjects.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($currentEnrolledSubjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($subject['semester']); ?></td>
                                <td><?php echo htmlspecialchars($subject['year']); ?></td>
                                <td><?php echo htmlspecialchars($subject['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2>Completed Subjects</h2>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Grade</th>
                        <th>Semester</th>
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($completedSubjects)): ?>
                        <tr>
                            <td colspan="6">No completed subjects found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($completedSubjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($subject['grade_value']); ?></td>
                                <td><?php echo htmlspecialchars($subject['semester']); ?></td>
                                <td><?php echo htmlspecialchars($subject['year']); ?></td>
                                <td><?php echo htmlspecialchars($subject['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
