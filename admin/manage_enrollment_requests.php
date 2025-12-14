<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/StudentEnrollmentRequest.php';
require_once '../classes/User.php';
require_once '../classes/Student.php';

$enrollmentRequestClass = new StudentEnrollmentRequest();
$userClass = new User();
$studentClass = new Student();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['approve'])) {
        $request_id = $_POST['request_id'];
        $request = $enrollmentRequestClass->getById($request_id);
        if ($request && $request['status'] == 'pending') {
            // Generate student ID and password
            $student_number = date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $password = 'password123'; // Default password

            // Create user account
            if ($userClass->create($student_number, $password, 'student')) {
                $user_id = $userClass->pdo->lastInsertId();

                // Create student record
                if ($studentClass->create($user_id, $request['first_name'], $request['last_name'], $request['middle_name'], $student_number, $request['date_of_birth'], $request['gender'], $request['address'], $request['phone'], $request['emergency_contact_name'], $request['emergency_contact_phone'], $request['college_id'], $request['course_id'], $request['teacher_id'])) {
                    // Approve the request
                    if ($enrollmentRequestClass->approve($request_id, $_SESSION['user_id'])) {
                        $message = 'Enrollment request approved. Student account created with ID: ' . $student_number . ' and default password: password123';
                    } else {
                        $message = 'Error approving request.';
                    }
                } else {
                    $message = 'Error creating student record.';
                }
            } else {
                $message = 'Error creating user account.';
            }
        } else {
            $message = 'Request not found or already processed.';
        }
    } elseif (isset($_POST['decline'])) {
        $request_id = $_POST['request_id'];
        $remarks = filter_input(INPUT_POST, 'remarks', FILTER_SANITIZE_STRING);
        if ($enrollmentRequestClass->decline($request_id, $_SESSION['user_id'], $remarks)) {
            $message = 'Enrollment request declined.';
        } else {
            $message = 'Error declining request.';
        }
    }
}

$query = isset($_GET['query']) ? filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING) : '';
$requests = $query ? $enrollmentRequestClass->search($query) : $enrollmentRequestClass->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Enrollment Requests - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <h1>Manage Enrollment Requests</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="get" action="">
            <label for="query">Search:</label>
            <input type="text" id="query" name="query" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search by student name or teacher">
            <button type="submit">Search</button>
        </form>
        <div class="feature-table">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Teacher</th>
                        <th>College</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($request['teacher_first_name'] . ' ' . $request['teacher_last_name']); ?></td>
                            <td><?php echo htmlspecialchars($request['college_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($request['course_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($request['status']); ?></td>
                            <td><?php echo htmlspecialchars($request['submitted_at']); ?></td>
                            <td>
                                <?php if ($request['status'] == 'pending'): ?>
                                    <form method="post" action="" style="display:inline;">
                                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                        <button type="submit" name="approve" onclick="return confirm('Approve this enrollment request?')">Approve</button>
                                        <button type="submit" name="decline" onclick="return confirm('Decline this enrollment request?')">Decline</button>
                                        <input type="text" name="remarks" placeholder="Remarks (optional)">
                                    </form>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($request['status']); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
