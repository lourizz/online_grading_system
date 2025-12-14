   <?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Teacher.php';
require_once '../classes/Subject.php';
require_once '../classes/Grade.php';
require_once '../classes/Student.php';

$teacherClass = new Teacher();
$subjectClass = new Subject();
$gradeClass = new Grade();
$studentClass = new Student();

$teacher = $teacherClass->getByUserId($_SESSION['user_id']);
$subjects = $subjectClass->getByTeacherId($teacher['teacher_id']);

$query = isset($_GET['query']) ? filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING) : '';
$students = $query ? $studentClass->search($query) : $studentClass->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Students - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>View Students</h1>
        <form method="get" action="">
            <label for="query">Search:</label>
            <input type="text" id="query" name="query" value="<?php echo htmlspecialchars($query); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Student Number</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['student_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td>
                                <a href="view_grades.php?student_number=<?php echo urlencode($student['student_number']); ?>">View Grades</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
