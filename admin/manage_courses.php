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

$message = $_GET['message'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $course_name = filter_input(INPUT_POST, 'course_name', FILTER_SANITIZE_STRING);
        $course_code = filter_input(INPUT_POST, 'course_code', FILTER_SANITIZE_STRING);
        $college_id = filter_input(INPUT_POST, 'college_id', FILTER_SANITIZE_NUMBER_INT);
        $degree_type = filter_input(INPUT_POST, 'degree_type', FILTER_SANITIZE_STRING);
        $duration_years = filter_input(INPUT_POST, 'duration_years', FILTER_SANITIZE_NUMBER_INT);
        $total_credits_required = filter_input(INPUT_POST, 'total_credits_required', FILTER_SANITIZE_NUMBER_INT);
        if ($courseClass->create($course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required)) {
            $message = 'Course created successfully.';
        } else {
            $message = 'Error creating course.';
        }
    } elseif (isset($_POST['delete'])) {
        $course_id = $_POST['course_id'];
        if ($courseClass->delete($course_id)) {
            $message = 'Course deleted successfully.';
        } else {
            $message = 'Error deleting course.';
        }
    }
}

$courses = $courseClass->getAll();
$colleges = $collegeClass->getAll();

$query = isset($_GET['query']) ? filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING) : '';
if ($query) {
    $courses = array_filter($courses, function($course) use ($query) {
        return stripos($course['course_name'], $query) !== false || stripos($course['course_code'], $query) !== false || stripos($course['college_name'], $query) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses - WMSU Online Grading System</title>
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
        <div class="page-header">
            <h1>Manage Courses</h1>
            <p>Create and manage academic courses in the system</p>
        </div>
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <div class="settings-section">
            <div class="section-header">
                <h3>Create New Course</h3>
                <p>Add a new academic course to the system</p>
            </div>
            <form method="post" action="" class="settings-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="course_name">Course Name:</label>
                    <input type="text" id="course_name" name="course_name" required>
                </div>
                <div class="form-group">
                    <label for="course_code">Course Code:</label>
                    <input type="text" id="course_code" name="course_code" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="college_id">College:</label>
                    <select id="college_id" name="college_id" required>
                        <option value="">Select College</option>
                        <?php foreach ($colleges as $college): ?>
                            <option value="<?php echo htmlspecialchars($college['college_id']); ?>"><?php echo htmlspecialchars($college['college_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="degree_type">Degree Type:</label>
                    <select id="degree_type" name="degree_type" required>
                        <option value="Bachelor">Bachelor</option>
                        <option value="Master">Master</option>
                        <option value="Doctorate">Doctorate</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="duration_years">Duration (Years):</label>
                    <input type="number" id="duration_years" name="duration_years" required>
                </div>
                <div class="form-group">
                    <label for="total_credits_required">Total Credits Required:</label>
                    <input type="number" id="total_credits_required" name="total_credits_required" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="create" class="btn-primary">Create Course</button>
            </div>
            </form>
        </div>

        <div class="settings-section">
            <div class="section-header">
                <h3>Existing Courses</h3>
                <p>View and manage all courses in the system</p>
            </div>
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
                        <th>Course Name</th>
                        <th>Course Code</th>
                        <th>College</th>
                        <th>Degree Type</th>
                        <th>Duration</th>
                        <th>Credits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['course_id']); ?></td>
                            <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                            <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                            <td><?php echo htmlspecialchars($course['college_name']); ?></td>
                            <td><?php echo htmlspecialchars($course['degree_type']); ?></td>
                            <td><?php echo htmlspecialchars($course['duration_years']); ?> years</td>
                            <td><?php echo htmlspecialchars($course['total_credits_required']); ?></td>
                            <td>
                                <button type="button" onclick="window.location.href='edit_course.php?course_id=<?php echo $course['course_id']; ?>'" class="btn-edit">Edit</button>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                                    <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this course?')" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
</html>
