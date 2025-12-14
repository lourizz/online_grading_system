<?php
// File: modules/enroll/index.php
// Description: Manage Enrollments module
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../public/login.php');
    exit;
}
require_once '../../classes/User.php';
require_once '../../classes/Student.php';
require_once '../../classes/Grade.php';

$userClass = new User();
$studentClass = new Student();
$gradeClass = new Grade();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['enroll_student'])) {
        $student_id = $_POST['student_id'];
        $subject_id = $_POST['subject_id'];
        $semester = $_POST['semester'];
        $year = $_POST['year'];

        if ($gradeClass->enrollStudent($student_id, $subject_id, $semester, $year)) {
            $message = 'Student enrolled successfully.';
        } else {
            $message = 'Error enrolling student.';
        }
    } elseif (isset($_POST['create_student'])) {
        $student_number = filter_input(INPUT_POST, 'student_number', FILTER_SANITIZE_STRING);
        $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
        $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
        $initial_password = $_POST['initial_password'];

        // Create user account with student ID as username
        if ($userClass->create($student_number, $initial_password, 'student')) {
            $user_id = $userClass->pdo->lastInsertId();
            if ($studentClass->create($user_id, $first_name, $last_name, $student_number)) {
                $message = 'Student created and enrolled successfully. Username: ' . $student_number;
            } else {
                $message = 'Error creating student record.';
            }
        } else {
            $message = 'Error creating user account.';
        }
    }
}

$students = $studentClass->getAll();
$subjects = []; // You would need to get subjects from database
?>
<div class="panel active">
  <h2>Manage Enrollments</h2>

  <?php if ($message): ?>
    <div class="message <?php echo strpos($message, 'Error') === 0 ? 'error' : 'success'; ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <!-- Create New Student -->
  <div class="feature-table">
    <h3>Create New Student</h3>
    <form method="post" action="">
      <label for="student_number">Student ID (Username):</label>
      <input type="text" id="student_number" name="student_number" placeholder="e.g., 2021001" required>
      <small>This will be used as the student's login username</small>

      <label for="first_name">First Name:</label>
      <input type="text" id="first_name" name="first_name" required>

      <label for="last_name">Last Name:</label>
      <input type="text" id="last_name" name="last_name" required>

      <label for="initial_password">Initial Password:</label>
      <input type="password" id="initial_password" name="initial_password" required>
      <small>Student must change this password on first login</small>

      <button type="submit" name="create_student">Create Student</button>
    </form>
  </div>

  <!-- Enroll Existing Student -->
  <div class="feature-table">
    <h3>Enroll Student in Subject</h3>
    <form method="post" action="">
      <label for="student_id">Student:</label>
      <select id="student_id" name="student_id" required>
        <option value="">Select Student</option>
        <?php foreach ($students as $student): ?>
          <option value="<?php echo $student['student_id']; ?>">
            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_number'] . ')'); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="subject_id">Subject:</label>
      <select id="subject_id" name="subject_id" required>
        <option value="">Select Subject</option>
        <!-- Add subject options here -->
      </select>

      <label for="semester">Semester:</label>
      <select id="semester" name="semester" required>
        <option value="1st Semester">1st Semester</option>
        <option value="2nd Semester">2nd Semester</option>
      </select>

      <label for="year">Year:</label>
      <input type="number" id="year" name="year" min="2000" max="2100" value="<?php echo date('Y'); ?>" required>

      <button type="submit" name="enroll_student">Enroll Student</button>
    </form>
  </div>

  <!-- Current Enrollments -->
  <div class="feature-table">
    <h3>Current Enrollments</h3>
    <table>
      <thead>
        <tr>
          <th>Student</th>
          <th>Student ID</th>
          <th>Subject</th>
          <th>Semester</th>
          <th>Year</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <!-- Add enrollment data here -->
        <tr>
          <td colspan="6">No enrollments found.</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
