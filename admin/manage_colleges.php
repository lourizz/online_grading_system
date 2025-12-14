<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../classes/College.php';

$collegeClass = new College();

$message = $_GET['message'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $college_name = filter_input(INPUT_POST, 'college_name', FILTER_SANITIZE_STRING);
        $shortcut_name = filter_input(INPUT_POST, 'shortcut_name', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        if ($collegeClass->create($college_name, $shortcut_name, $description)) {
            $message = 'College created successfully.';
        } else {
            $message = 'Error creating college.';
        }
    } elseif (isset($_POST['delete'])) {
        $college_id = $_POST['college_id'];
        if ($collegeClass->delete($college_id)) {
            $message = 'College deleted successfully.';
        } else {
            $message = 'Error deleting college.';
        }
    }
}

$colleges = $collegeClass->getAll();

$query = isset($_GET['query']) ? filter_input(INPUT_GET, 'query', FILTER_SANITIZE_STRING) : '';
if ($query) {
    $colleges = array_filter($colleges, function($college) use ($query) {
        return stripos($college['college_name'], $query) !== false ||
               (isset($college['shortcut_name']) && stripos($college['shortcut_name'], $query) !== false) ||
               stripos($college['description'], $query) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Colleges - WMSU Online Grading System</title>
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
        <h1>Manage Colleges</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <h3>Create New College</h3>
        <form method="post" action="">
            <label for="college_name">College Name:</label>
            <input type="text" id="college_name" name="college_name" required>
            <label for="shortcut_name">Shortcut Name:</label>
            <input type="text" id="shortcut_name" name="shortcut_name" required>
            <label for="description">Description:</label>
            <textarea id="description" name="description"></textarea>
            <button type="submit" name="create">Create College</button>
        </form>
        <h3>Existing Colleges</h3>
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
                        <th>College Name</th>
                        <th>Shortcut</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($colleges as $college): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($college['college_id']); ?></td>
                            <td><?php echo htmlspecialchars($college['college_name']); ?></td>
                            <td><?php echo htmlspecialchars($college['shortcut_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($college['description']); ?></td>
                            <td>
                                <button type="button" onclick="window.location.href='edit_college.php?college_id=<?php echo $college['college_id']; ?>'" class="btn-edit">Edit</button>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="college_id" value="<?php echo $college['college_id']; ?>">
                                    <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this college?')" class="btn-delete">Delete</button>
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
