<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Subject.php';
require_once '../classes/Teacher.php';

$subjectClass = new Subject();
$teacherClass = new Teacher();

$message = '';

$subject_id = $_GET['subject_id'] ?? null;
if (!$subject_id) {
    header('Location: manage_subjects.php');
    exit;
}

$subject = $subjectClass->getById($subject_id);
if (!$subject) {
    header('Location: manage_subjects.php');
    exit;
}

$teachers = $teacherClass->getAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_name = filter_input(INPUT_POST, 'subject_name', FILTER_SANITIZE_STRING);
    $subject_code = filter_input(INPUT_POST, 'subject_code', FILTER_SANITIZE_STRING);
    $teacher_id = $_POST['teacher_id'];
    if ($subjectClass->update($subject_id, $subject_name, $subject_code, $teacher_id)) {
        header('Location: manage_subjects.php?message=Subject updated successfully.');
        exit;
    } else {
        $message = 'Error updating subject.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Subject - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Edit Subject</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <label for="subject_name">Subject Name:</label>
            <input type="text" id="subject_name" name="subject_name" value="<?php echo htmlspecialchars($subject['subject_name']); ?>" required>
            <label for="subject_code">Subject Code:</label>
            <input type="text" id="subject_code" name="subject_code" value="<?php echo htmlspecialchars($subject['subject_code']); ?>" required>
            <label for="teacher_id">Teacher:</label>
            <select id="teacher_id" name="teacher_id" required>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?php echo $teacher['teacher_id']; ?>" <?php echo $teacher['teacher_id'] == $subject['teacher_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] . ' (' . ($teacher['college_name'] ?? 'No College') . ')'); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Update Subject</button>
                <a href="manage_subjects.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
