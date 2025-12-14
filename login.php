<?php
session_start();
require_once 'classes/User.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];

    $userClass = new User();
    $user = $userClass->authenticate($username, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on user role
        switch ($user['role']) {
            case 'student':
                header('Location: student/dashboard.php');
                break;
            case 'teacher':
                header('Location: teacher/dashboard.php');
                break;
            case 'admin':
                header('Location: admin/dashboard.php');
                break;
            default:
                header('Location: index.php');
                break;
        }
        exit;
    } else {
        $message = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WMSU Online Grading System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('uploads/wmsu1.jpg') center/cover no-repeat;
            filter: blur(8px);
            z-index: -1;
        }

        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 0;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2rem 1.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            max-width: 360px;
            width: 100%;
            position: relative;
            z-index: 2;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.6s ease-out;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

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

        .logo-section {
            text-align: center;
            margin-bottom: 2.5rem;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-image: url('uploads/profile_3.png');
            background-size: cover;
            background-position: center;
            margin: 0 0 0.35rem 0;
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.3);
        }

        .logo-section h1 {
            color: #7b0000;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 0 2px 0;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .logo-section h2 {
            color: #6c757d;
            font-size: 0.875rem;
            font-weight: 400;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.25rem;
            width: 100%;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            max-width: 350px;
        }

        .form-group label {
            color: #4a5568;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .form-group input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: white;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #800000;
            box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1);
        }

        .login-btn {
            background: linear-gradient(135deg, #800000, #600000);
            color: white;
            border: none;
            padding: 0.875rem 1rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            max-width: 350px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(128, 0, 0, 0.3);
            box-sizing: border-box;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.4);
        }

        .back-home-btn {
            display: block;
            text-align: center;
            color: #9ca3af;
            text-decoration: none;
            font-weight: 400;
            font-size: 0.875rem;
            margin-top: 1.25rem;
            transition: color 0.3s ease;
        }

        .back-home-btn:hover {
            color: #800000;
        }

        .error-message {
            background: linear-gradient(135deg, #fed7d7, #feb2b2);
            color: #c53030;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            border: 1px solid #fbb6ce;
            font-weight: 500;
            text-align: center;
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease-in-out;
            width: 100%;
            max-width: 350px;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @media (max-width: 480px) {
            .login-container {
                margin: 1rem;
                padding: 2rem 1.5rem;
            }

            .login-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
        <div class="login-container">
            <div class="logo-section">
                <div class="logo-placeholder"></div>
                <h1>LOGIN</h1>
                <h2>Online Grading System</h2>
            </div>

        <?php if ($message): ?>
            <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form class="login-form" method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="login-btn">Sign In</button>
            <a href="index.php" class="back-home-btn">← Back to Home</a>
        </form>
    </div>
</body>
</html>
