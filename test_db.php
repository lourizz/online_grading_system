<?php
require 'config/database.php';
try {
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM colleges');
    $result = $stmt->fetch();
    echo 'Colleges count: ' . $result['count'] . PHP_EOL;

    $stmt = $pdo->query('SELECT COUNT(*) as count FROM courses');
    $result = $stmt->fetch();
    echo 'Courses count: ' . $result['count'] . PHP_EOL;

    $stmt = $pdo->query('SELECT * FROM colleges');
    $colleges = $stmt->fetchAll();
    echo 'Colleges: ' . implode(', ', array_column($colleges, 'college_name')) . PHP_EOL;

    $stmt = $pdo->query('SELECT * FROM courses');
    $courses = $stmt->fetchAll();
    echo 'Courses: ' . implode(', ', array_column($courses, 'course_name')) . PHP_EOL;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
