<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/Student.php';
require_once '../classes/User.php';
require_once '../classes/College.php';
require_once '../classes/Course.php';

$studentClass = new Student();
$userClass = new User();
$collegeClass = new College();
$courseClass = new Course();

$student = $studentClass->getByUserId($_SESSION['user_id']);
$user = $userClass->getById($_SESSION['user_id']);
$current_user_role = $_SESSION['role'];

// Handle profile update
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);

        if (!empty($first_name) && !empty($last_name) && !empty($email)) {
            // Update student info
            $studentUpdate = $studentClass->update($student['student_id'], $first_name, $last_name, $student['student_number']);
            // Update user email
            $userUpdate = $userClass->update($_SESSION['user_id'], ['email' => $email]);

            if ($studentUpdate && $userUpdate) {
                $message = 'Profile updated successfully!';
                $messageType = 'success';
                $student = $studentClass->getByUserId($_SESSION['user_id']);
                $user = $userClass->getById($_SESSION['user_id']);
            } else {
                $message = 'Failed to update profile.';
                $messageType = 'error';
            }
        }
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword === $confirmPassword) {
            if ($userClass->verifyPassword($_SESSION['user_id'], $currentPassword)) {
                if ($userClass->updatePassword($_SESSION['user_id'], $newPassword)) {
                    $message = 'Password changed successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to change password.';
                    $messageType = 'error';
                }
            } else {
                $message = 'Current password is incorrect.';
                $messageType = 'error';
            }
        } else {
            $message = 'New passwords do not match.';
            $messageType = 'error';
        }
    }

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $targetDir = "../uploads/";
        $fileExtension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        $targetFile = $targetDir . "profile_" . $_SESSION['user_id'] . "." . $fileExtension;

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedTypes)) {
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
                $userClass->update($_SESSION['user_id'], ['profile_picture' => basename($targetFile)]);
                $message = 'Profile picture updated successfully!';
                $messageType = 'success';
                $user = $userClass->getById($_SESSION['user_id']);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - WMSU Online Grading System</title>
    <link rel="stylesheet" href="../styles.css">
    <script>
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileSection = document.querySelector('.profile-section');
            const dropdown = document.getElementById('profileDropdown');
            if (!profileSection.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        // Profile picture upload functionality
        document.addEventListener('DOMContentLoaded', function() {
            const profilePictureContainer = document.querySelector('.profile-picture-container');
            const profilePictureInput = document.getElementById('profile-picture-input');

            if (profilePictureContainer && profilePictureInput) {
                profilePictureContainer.addEventListener('click', function() {
                    profilePictureInput.click();
                });

                profilePictureInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = profilePictureContainer.querySelector('.profile-picture-preview');
                            img.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h2>WMSU</h2>
            <p>Online Grading System</p>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php"><span>🏠</span> Dashboard</a></li>
                <li><a href="view_grades.php"><span>📊</span> View Grades</a></li>
                <li><a href="transcript.php"><span>📄</span> Transcript</a></li>
                <li><a href="enrolled_subjects.php"><span>📚</span> Enrolled Subjects</a></li>
            </ul>
        </nav>
        <div class="profile-section">
            <div class="profile-avatar" style="background-image: url('../uploads/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default-avatar.png'); ?>');" onclick="toggleProfileDropdown()"></div>
            <p class="profile-name"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
            <p class="profile-role">Student</p>
            <div class="profile-dropdown" id="profileDropdown">
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="bg-overlay"></div>
        <div class="settings-container">
            <h1>Settings</h1>

            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Profile Information -->
            <div class="settings-section">
                <div class="section-header">
                    <h2>Profile Information</h2>
                    <p>Update your personal information and profile picture</p>
                </div>

                <form method="post" enctype="multipart/form-data" class="settings-form">
                    <div class="form-row">
                        <div class="form-group profile-picture-group">
                            <label>Profile Picture</label>
                            <div class="profile-picture-container">
                                <img src="../uploads/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default-avatar.png'); ?>" alt="Profile" class="profile-picture-preview">
                                <div class="profile-picture-overlay">
                                    <span>Click to change</span>
                                </div>
                            </div>
                            <input type="file" name="profile_picture" accept="image/*" id="profile-picture-input" style="display: none;">
                            <small>Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                        </div>

                        <div class="form-fields">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name</label>
                                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="username">Username (Student ID)</label>
                                <input type="text" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled readonly>
                                <small>This field is set by the administrator and cannot be modified</small>
                            </div>

                            <?php
                            $college = $student['college_id'] ? $collegeClass->getById($student['college_id']) : null;
                            $course = $student['course_id'] ? $courseClass->getById($student['course_id']) : null;
                            ?>
                            <div class="form-group">
                                <label for="college">College</label>
                                <input type="text" id="college" value="<?php echo htmlspecialchars($college['college_name'] ?? 'Not Assigned'); ?>" disabled readonly>
                                <small>This field is set by the administrator and cannot be modified</small>
                            </div>

                            <div class="form-group">
                                <label for="course">Course</label>
                                <input type="text" id="course" value="<?php echo htmlspecialchars($course['course_name'] ?? 'Not Assigned'); ?>" disabled readonly>
                                <small>This field is set by the administrator and cannot be modified</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update_profile" class="btn-primary">Update Profile</button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="settings-section">
                <div class="section-header">
                    <h2>Change Password</h2>
                    <p>Update your account password for security</p>
                </div>

                <form method="post" class="settings-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" required minlength="6">
                            <small>Minimum 6 characters required</small>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="change_password" class="btn-primary">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
