<?php
// File: login.php
// Folder: grading-system/auth
// Description: Professional login page with WMSU branding

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: /grading-system/index.php');
    exit;
}

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/auth-functions.php';

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = authenticateUser($username, $password);

        if ($user) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            header('Location: /grading-system/index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - WMSU Online Grading System</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/grading-system/assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(120, 0, 0, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(128, 0, 0, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(139, 69, 19, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .login-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .welcome-section {
            flex: 1;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.9) 0%, rgba(139, 69, 19, 0.8) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            color: white;
            position: relative;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.08)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            pointer-events: none;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            z-index: 2;
        }

        .wmsu-logo {
            width: 120px;
            height: 120px;
            border-radius: 20px;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .wmsu-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .university-name {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: -0.5px;
        }

        .university-subtitle {
            font-size: 1.1rem;
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .welcome-content {
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .welcome-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        }

        .welcome-description {
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        .features-list {
            list-style: none;
            text-align: left;
            margin-bottom: 2rem;
        }

        .features-list li {
            margin-bottom: 0.75rem;
            padding-left: 1.5rem;
            position: relative;
            font-size: 1rem;
        }

        .features-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #FFD700;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            position: relative;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            position: relative;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #800000, #DAA520, #800000);
        }

        .login-header {
            background: linear-gradient(135deg, #800000 0%, #6f0000 100%);
            color: white;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .login-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
        }

        .login-body {
            padding: 2.5rem 2rem;
        }

        .login-instructions {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            color: #495057;
        }

        .instructions-title {
            font-weight: 600;
            color: #800000;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .instructions-title::before {
            content: 'ℹ️';
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.75rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1F2937;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #FAFBFC;
        }

        .form-group input:focus {
            outline: none;
            border-color: #800000;
            box-shadow: 0 0 0 4px rgba(128, 0, 0, 0.1);
            background: white;
            transform: translateY(-1px);
        }

        .form-group input::placeholder {
            color: #9CA3AF;
            font-style: italic;
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.75rem;
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-error {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #991B1B;
            border: 1px solid #FCA5A5;
        }

        .alert-error::before {
            content: '⚠️';
            font-size: 1.2rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
            color: #065F46;
            border: 1px solid #6EE7B7;
        }

        .alert-success::before {
            content: '✅';
            font-size: 1.2rem;
        }

        .btn-login {
            width: 100%;
            padding: 1.25rem;
            background: linear-gradient(135deg, #800000 0%, #6f0000 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(128, 0, 0, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #E5E7EB;
            color: #6B7280;
            font-size: 0.85rem;
        }

        .login-footer p {
            margin: 0.5rem 0;
        }

        .login-footer .copyright {
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .login-wrapper {
                flex-direction: column;
            }

            .welcome-section {
                min-height: 50vh;
                padding: 2rem 1rem;
            }

            .welcome-title {
                font-size: 2.2rem;
            }

            .university-name {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .welcome-section {
                padding: 1.5rem 1rem;
            }

            .wmsu-logo {
                width: 100px;
                height: 100px;
            }

            .welcome-title {
                font-size: 1.8rem;
            }

            .university-name {
                font-size: 1.6rem;
            }

            .login-section {
                padding: 1rem;
            }

            .login-container {
                max-width: 100%;
                border-radius: 16px;
            }

            .login-header,
            .login-body {
                padding: 1.5rem;
            }

            .login-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-section {
                min-height: 40vh;
            }

            .welcome-title {
                font-size: 1.5rem;
            }

            .university-name {
                font-size: 1.4rem;
            }

            .features-list {
                font-size: 0.9rem;
            }

            .login-body {
                padding: 1.25rem;
            }

            .form-group input {
                padding: 0.875rem 1rem;
                font-size: 0.95rem;
            }

            .btn-login {
                padding: 1rem;
                font-size: 1rem;
            }
        }

        /* Loading animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeInUp 0.6s ease-out;
        }

        .welcome-content {
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="logo-container">
                <img src="/grading-system/assets/uploads/wmsu.png" alt="WMSU Logo" class="wmsu-logo">
                <h1 class="university-name">Western Mindanao State University</h1>
                <p class="university-subtitle">Zamboanga City, Philippines</p>
            </div>

            <div class="welcome-content">
                <h2 class="welcome-title">Welcome to the Online Grading System</h2>
                <p class="welcome-description">
                    Access your academic records, view grades, and manage your educational journey with our secure and user-friendly platform.
                </p>

                <ul class="features-list">
                    <li>View your grades and academic performance</li>
                    <li>Access enrollment information and subjects</li>
                    <li>Generate transcripts and academic reports</li>
                    <li>Secure and confidential data management</li>
                </ul>
            </div>
        </div>

        <!-- Login Section -->
        <div class="login-section">
            <div class="login-container">
                <div class="login-header">
                    <h1 class="login-title">Sign In</h1>
                    <p class="login-subtitle">Access your account</p>
                </div>

                <div class="login-body">
                    <div class="login-instructions">
                        <div class="instructions-title">Login Instructions</div>
                        <p><strong>Students:</strong> Use your Student ID (e.g., 2021001) as username</p>
                        <p><strong>Teachers & Admins:</strong> Use your assigned username</p>
                        <p><strong>New Students:</strong> Your initial password will be provided by your administrator</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo e($error); ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo e($success); ?></div>
                    <?php endif; ?>

                    <form method="post" action="">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required autofocus
                                   placeholder="Enter your username"
                                   value="<?php echo e($_POST['username'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required
                                   placeholder="Enter your password">
                        </div>

                        <button type="submit" class="btn-login">Sign In to Your Account</button>
                    </form>

                    <div class="login-footer">
                        <p class="copyright">&copy; <?php echo date('Y'); ?> Western Mindanao State University</p>
                        <p>Online Grading System v2.0</p>
                        <p style="font-size: 0.8rem; opacity: 0.7;">For technical support, contact the IT Department</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
