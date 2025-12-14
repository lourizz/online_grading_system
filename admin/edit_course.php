<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Course.php';
require_once '../classes/College.php';

$courseClass = new Course();
$collegeClass = new College();

$message = '';

$course_id = $_GET['course_id'] ?? null;
if (!$course_id) {
    header('Location: manage_courses.php');
    exit;
}

$course = $courseClass->getById($course_id);
if (!$course) {
    header('Location: manage_courses.php');
    exit;
}

$colleges = $collegeClass->getAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = filter_input(INPUT_POST, 'course_name', FILTER_SANITIZE_STRING);
    $course_code = filter_input(INPUT_POST, 'course_code', FILTER_SANITIZE_STRING);
    $college_id = filter_input(INPUT_POST, 'college_id', FILTER_SANITIZE_NUMBER_INT);
    $degree_type = filter_input(INPUT_POST, 'degree_type', FILTER_SANITIZE_STRING);
    $duration_years = filter_input(INPUT_POST, 'duration_years', FILTER_SANITIZE_NUMBER_INT);
    $total_credits_required = filter_input(INPUT_POST, 'total_credits_required', FILTER_SANITIZE_NUMBER_INT);
    if ($courseClass->update($course_id, $course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required)) {
        header('Location: manage_courses.php?message=Course updated successfully.');
        exit;
    } else {
        $message = 'Error updating course.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Edit Course</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="" class="settings-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="course_name">Course Name:</label>
                    <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="course_code">Course Code:</label>
                    <input type="text" id="course_code" name="course_code" value="<?php echo htmlspecialchars($course['course_code']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="college_id">College:</label>
                    <select id="college_id" name="college_id" required>
                        <option value="">Select College</option>
                        <?php foreach ($colleges as $college): ?>
                            <option value="<?php echo htmlspecialchars($college['college_id']); ?>" <?php echo $college['college_id'] == $course['college_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($college['college_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="degree_type">Degree Type:</label>
                    <select id="degree_type" name="degree_type" required>
                        <option value="Bachelor" <?php echo $course['degree_type'] == 'Bachelor' ? 'selected' : ''; ?>>Bachelor</option>
                        <option value="Master" <?php echo $course['degree_type'] == 'Master' ? 'selected' : ''; ?>>Master</option>
                        <option value="Doctorate" <?php echo $course['degree_type'] == 'Doctorate' ? 'selected' : ''; ?>>Doctorate</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="duration_years">Duration (Years):</label>
                    <input type="number" id="duration_years" name="duration_years" value="<?php echo htmlspecialchars($course['duration_years']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="total_credits_required">Total Credits Required:</label>
                    <input type="number" id="total_credits_required" name="total_credits_required" value="<?php echo htmlspecialchars($course['total_credits_required']); ?>" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Update Course</button>
                <a href="manage_courses.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
