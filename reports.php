<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Teacher.php';
require_once '../classes/Subject.php';
require_once '../classes/Grade.php';

$teacherClass = new Teacher();
$subjectClass = new Subject();
$gradeClass = new Grade();

$teacher = $teacherClass->getByUserId($_SESSION['user_id']);
$subjects = $subjectClass->getByTeacherId($teacher['teacher_id']);

$selected_subject = isset($_GET['subject_id']) ? $_GET['subject_id'] : (count($subjects) > 0 ? $subjects[0]['subject_id'] : null);
$grades = $selected_subject ? $gradeClass->getBySubjectId($selected_subject) : [];

$report = '';
if (isset($_POST['generate_report'])) {
    $report .= "Grade Report for " . $subjects[array_search($selected_subject, array_column($subjects, 'subject_id'))]['subject_name'] . "\n\n";
    $report .= "Student\tGrade\tSemester\tYear\tStatus\n";
    foreach ($grades as $grade) {
        $report .= $grade['first_name'] . ' ' . $grade['last_name'] . "\t" . $grade['grade_value'] . "\t" . $grade['semester'] . "\t" . $grade['year'] . "\t" . $grade['status'] . "\n";
    }
    $average = array_sum(array_column($grades, 'grade_value')) / count($grades);
    $report .= "\nAverage Grade: " . number_format($average, 2) . "\n";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Reports</h1>
        <h3>Generate Reports</h3>
        <form method="get" action="">
            <label for="subject_id">Select Subject:</label>
            <select id="subject_id" name="subject_id" onchange="this.form.submit()">
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?php echo $subject['subject_id']; ?>" <?php echo $selected_subject == $subject['subject_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($subject['subject_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <form method="post" action="">
            <input type="hidden" name="subject_id" value="<?php echo $selected_subject; ?>">
            <button type="submit" name="generate_report">Generate Report</button>
        </form>
        <?php if ($report): ?>
            <pre><?php echo htmlspecialchars($report); ?></pre>
        <?php endif; ?>
    </div>
</body>
</html>
