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

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_grade'])) {
        $student_id = $_POST['student_id'];
        $subject_id = $_POST['subject_id'];
        $grade_value = $_POST['grade_value'];
        $grade_type = $_POST['grade_type'] ?? 'quiz';
        $weight = $_POST['weight'] ?? 1.00;
        $description = $_POST['description'] ?? '';
        if ($gradeClass->create($student_id, $subject_id, $grade_value, $grade_type, $weight, $description, $_SESSION['user_id'])) {
            $message = 'Grade added successfully.';
        } else {
            $message = 'Error adding grade. Ensure the student is enrolled in the subject.';
        }
    } elseif (isset($_POST['update_grade'])) {
        $grade_id = $_POST['grade_id'];
        $grade_value = $_POST['grade_value'];
        $grade_type = $_POST['grade_type'] ?? 'quiz';
        $weight = $_POST['weight'] ?? 1.00;
        $description = $_POST['description'] ?? '';
        if ($gradeClass->update($grade_id, $grade_value, $grade_type, $weight, $description)) {
            $message = 'Grade updated successfully.';
        } else {
            $message = 'Error updating grade.';
        }
    } elseif (isset($_POST['delete_grade'])) {
        $grade_id = $_POST['grade_id'];
        if ($gradeClass->delete($grade_id)) {
            $message = 'Grade deleted successfully.';
        } else {
            $message = 'Error deleting grade.';
        }
    }
}

$selected_subject = isset($_GET['subject_id']) ? $_GET['subject_id'] : (count($subjects) > 0 ? $subjects[0]['subject_id'] : null);
$grades = $selected_subject ? $gradeClass->getBySubjectId($selected_subject) : [];
$students = $studentClass->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Grades - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Input Grades</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="get" action="">
            <label for="subject_id">Select Subject:</label>
            <select id="subject_id" name="subject_id" onchange="this.form.submit()">
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?php echo $subject['subject_id']; ?>" <?php echo $selected_subject == $subject['subject_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($subject['subject_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <h3>Add New Grade</h3>
        <form method="post" action="">
            <input type="hidden" name="subject_id" value="<?php echo $selected_subject; ?>">
            <label for="student_id">Student:</label>
            <select id="student_id" name="student_id" required>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo $student['student_id']; ?>"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_number'] . ')'); ?></option>
                <?php endforeach; ?>
            </select>
            <label for="grade_value">Grade:</label>
            <input type="number" id="grade_value" name="grade_value" step="0.01" min="0" max="100" required>
            <label for="grade_type">Grade Type:</label>
            <select id="grade_type" name="grade_type" required>
                <option value="quiz">Quiz</option>
                <option value="assignment">Assignment</option>
                <option value="midterm">Midterm</option>
                <option value="final">Final</option>
                <option value="project">Project</option>
                <option value="participation">Participation</option>
            </select>
            <label for="weight">Weight:</label>
            <input type="number" id="weight" name="weight" step="0.01" min="0" max="1" value="1.00" required>
            <label for="description">Description:</label>
            <input type="text" id="description" name="description" placeholder="Optional description">
            <button type="submit" name="add_grade">Add Grade</button>
        </form>
        <h3>Existing Grades</h3>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Grade</th>
                        <th>Type</th>
                        <th>Weight</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grades as $grade): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($grade['grade_value']); ?></td>
                            <td><?php echo htmlspecialchars($grade['grade_type']); ?></td>
                            <td><?php echo htmlspecialchars($grade['weight']); ?></td>
                            <td><?php echo htmlspecialchars($grade['description'] ?? ''); ?></td>
                            <td>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="grade_id" value="<?php echo $grade['grade_id']; ?>">
                                    <input type="number" name="grade_value" step="0.01" min="0" max="100" value="<?php echo $grade['grade_value']; ?>" required>
                                    <select name="grade_type" required>
                                        <option value="quiz" <?php echo $grade['grade_type'] == 'quiz' ? 'selected' : ''; ?>>Quiz</option>
                                        <option value="assignment" <?php echo $grade['grade_type'] == 'assignment' ? 'selected' : ''; ?>>Assignment</option>
                                        <option value="midterm" <?php echo $grade['grade_type'] == 'midterm' ? 'selected' : ''; ?>>Midterm</option>
                                        <option value="final" <?php echo $grade['grade_type'] == 'final' ? 'selected' : ''; ?>>Final</option>
                                        <option value="project" <?php echo $grade['grade_type'] == 'project' ? 'selected' : ''; ?>>Project</option>
                                        <option value="participation" <?php echo $grade['grade_type'] == 'participation' ? 'selected' : ''; ?>>Participation</option>
                                    </select>
                                    <input type="number" name="weight" step="0.01" min="0" max="1" value="<?php echo $grade['weight']; ?>" required>
                                    <input type="text" name="description" value="<?php echo htmlspecialchars($grade['description'] ?? ''); ?>" placeholder="Description">
                                    <button type="submit" name="update_grade">Update</button>
                                </form>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="grade_id" value="<?php echo $grade['grade_id']; ?>">
                                    <button type="submit" name="delete_grade">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
