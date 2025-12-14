<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Subject.php';
require_once '../classes/Teacher.php';
require_once '../classes/College.php';
require_once '../classes/Course.php';

$subjectClass = new Subject();
$teacherClass = new Teacher();
$collegeClass = new College();
$courseClass = new Course();

$message = $_GET['message'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $subject_name = filter_input(INPUT_POST, 'subject_name', FILTER_SANITIZE_STRING);
        $subject_code = filter_input(INPUT_POST, 'subject_code', FILTER_SANITIZE_STRING);
        $teacher_id = $_POST['teacher_id'];
        $college_id = filter_input(INPUT_POST, 'college_id', FILTER_SANITIZE_NUMBER_INT);
        $course_id = filter_input(INPUT_POST, 'course_id', FILTER_SANITIZE_NUMBER_INT);
        $semester = filter_input(INPUT_POST, 'semester', FILTER_SANITIZE_STRING);
        $academic_year = filter_input(INPUT_POST, 'academic_year', FILTER_SANITIZE_NUMBER_INT);
        if ($subjectClass->create($subject_name, $subject_code, $teacher_id, $college_id, $course_id, $semester, $academic_year)) {
            $message = 'Subject created successfully.';
        } else {
            $message = 'Error creating subject.';
        }
    } elseif (isset($_POST['delete'])) {
        $subject_id = $_POST['subject_id'];
        if ($subjectClass->delete($subject_id)) {
            $message = 'Subject deleted successfully.';
        } else {
            $message = 'Error deleting subject.';
        }
    }
}

$subjects = $subjectClass->getAll();
$teachers = $teacherClass->getAll();

$query = isset($_GET['query']) ? filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING) : '';
if ($query) {
    $subjects = array_filter($subjects, function($subject) use ($query) {
        return stripos($subject['subject_name'], $query) !== false ||
               stripos($subject['subject_code'], $query) !== false ||
               stripos($subject['first_name'] . ' ' . $subject['last_name'], $query) !== false ||
               stripos($subject['college_name'] ?? '', $query) !== false ||
               stripos($subject['course_name'] ?? '', $query) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subjects - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .btn-edit {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Manage Subjects</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <h3>Create New Subject</h3>
        <form method="post" action="">
            <label for="subject_name">Subject Name:</label>
            <input type="text" id="subject_name" name="subject_name" required>
            <label for="subject_code">Subject Code:</label>
            <input type="text" id="subject_code" name="subject_code" required>
            <label for="teacher_id">Teacher:</label>
            <select id="teacher_id" name="teacher_id" required>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?php echo $teacher['teacher_id']; ?>"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] . ' (' . ($teacher['college_name'] ?? 'No College') . ')'); ?></option>
                <?php endforeach; ?>
            </select>
            <label for="college_id">College:</label>
            <select id="college_id" name="college_id">
                <option value="">Select College</option>
                <?php
                $colleges = $collegeClass->getAll();
                foreach ($colleges as $college) {
                    echo '<option value="' . htmlspecialchars($college['college_id']) . '">' . htmlspecialchars($college['college_name']) . '</option>';
                }
                ?>
            </select>
            <label for="course_id">Course:</label>
            <select id="course_id" name="course_id">
                <option value="">Select Course</option>
                <?php
                $courses = $courseClass->getAll();
                foreach ($courses as $course) {
                    echo '<option value="' . htmlspecialchars($course['course_id']) . '">' . htmlspecialchars($course['course_name']) . ' (' . htmlspecialchars($course['college_name']) . ')</option>';
                }
                ?>
            </select>
            <label for="semester">Semester:</label>
            <select id="semester" name="semester">
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
                <option value="Summer">Summer</option>
            </select>
            <label for="academic_year">Academic Year:</label>
            <input type="number" id="academic_year" name="academic_year" value="<?php echo date('Y'); ?>" min="2000" max="2100">
            <button type="submit" name="create">Create Subject</button>
        </form>
        <h3>Existing Subjects</h3>
        <form method="get" action="">
            <label for="query">Search:</label>
            <input type="text" id="query" name="query" value="<?php echo htmlspecialchars($query); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject Name</th>
                        <th>Subject Code</th>
                        <th>Teacher</th>
                        <th>College</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Academic Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['subject_id']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                            <td><?php echo htmlspecialchars($subject['first_name'] . ' ' . $subject['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['college_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($subject['course_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($subject['semester'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($subject['academic_year'] ?? 'N/A'); ?></td>
                            <td>
                                <button type="button" onclick="window.location.href='edit_subject.php?subject_id=<?php echo $subject['subject_id']; ?>'" class="btn-edit">Edit</button>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="subject_id" value="<?php echo $subject['subject_id']; ?>">
                                    <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this subject?')" class="btn-delete">Delete</button>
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
