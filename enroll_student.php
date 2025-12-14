<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Teacher.php';
require_once '../classes/StudentEnrollmentRequest.php';
require_once '../classes/College.php';
require_once '../classes/Course.php';

$teacherClass = new Teacher();
$enrollmentRequestClass = new StudentEnrollmentRequest();
$collegeClass = new College();
$courseClass = new Course();

$teacher = $teacherClass->getByUserId($_SESSION['user_id']);
$colleges = $collegeClass->getAll();
$courses = $courseClass->getAll();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $middle_name = filter_input(INPUT_POST, 'middle_name', FILTER_SANITIZE_STRING);
    $date_of_birth = filter_input(INPUT_POST, 'date_of_birth', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $emergency_contact_name = filter_input(INPUT_POST, 'emergency_contact_name', FILTER_SANITIZE_STRING);
    $emergency_contact_phone = filter_input(INPUT_POST, 'emergency_contact_phone', FILTER_SANITIZE_STRING);
    $college_id = filter_input(INPUT_POST, 'college_id', FILTER_SANITIZE_NUMBER_INT);
    $course_id = filter_input(INPUT_POST, 'course_id', FILTER_SANITIZE_NUMBER_INT);
    $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);

    if ($enrollmentRequestClass->create($teacher['teacher_id'], $first_name, $last_name, $middle_name, $date_of_birth, $gender, $address, $phone, $emergency_contact_name, $emergency_contact_phone, $college_id, $course_id, $department)) {
        $message = 'Enrollment request submitted successfully. It will be reviewed by an administrator.';
    } else {
        $message = 'Error submitting enrollment request.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enroll Student - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Enroll Student</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="" class="settings-form">
            <div class="settings-section">
                <div class="section-header">
                    <h2>Personal Information</h2>
                    <p>Enter the student's basic details.</p>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="middle_name">Middle Name:</label>
                        <input type="text" id="middle_name" name="middle_name">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth:</label>
                        <input type="date" id="date_of_birth" name="date_of_birth">
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="settings-section">
                <div class="section-header">
                    <h2>Contact Information</h2>
                    <p>Provide address and contact details.</p>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="text" id="phone" name="phone">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="emergency_contact_name">Emergency Contact Name:</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name">
                    </div>
                    <div class="form-group">
                        <label for="emergency_contact_phone">Emergency Contact Phone:</label>
                        <input type="text" id="emergency_contact_phone" name="emergency_contact_phone">
                    </div>
                </div>
            </div>

            <div class="settings-section">
                <div class="section-header">
                    <h2>Academic Information</h2>
                    <p>Select the student's college, course, and department.</p>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="college_id">College:</label>
                        <select id="college_id" name="college_id">
                            <option value="">Select College</option>
                            <?php foreach ($colleges as $college): ?>
                                <option value="<?php echo $college['college_id']; ?>"><?php echo htmlspecialchars($college['college_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="course_id">Course:</label>
                        <select id="course_id" name="course_id">
                            <option value="">Select Course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['course_id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" name="department">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Enrollment Request</button>
            </div>
        </form>
    </div>
</body>
</html>
