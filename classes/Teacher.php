<?php
require_once __DIR__ . '/../config/database.php';

class Teacher {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getByUserId($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM teachers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT t.*, u.username, c.college_name, co.course_name FROM teachers t JOIN users u ON t.user_id = u.user_id LEFT JOIN colleges c ON t.college_id = c.college_id LEFT JOIN courses co ON t.course_id = co.course_id");
        return $stmt->fetchAll();
    }

    public function create($user_id, $first_name, $last_name, $department) {
        $stmt = $this->pdo->prepare("INSERT INTO teachers (user_id, first_name, last_name, department) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $first_name, $last_name, $department]);
    }

    public function update($teacher_id, $first_name, $last_name, $department) {
        $stmt = $this->pdo->prepare("UPDATE teachers SET first_name = ?, last_name = ?, department = ? WHERE teacher_id = ?");
        return $stmt->execute([$first_name, $last_name, $department, $teacher_id]);
    }

    public function delete($teacher_id) {
        $stmt = $this->pdo->prepare("DELETE FROM teachers WHERE teacher_id = ?");
        return $stmt->execute([$teacher_id]);
    }

    public function search($query) {
        $stmt = $this->pdo->prepare("SELECT t.*, u.username FROM teachers t JOIN users u ON t.user_id = u.user_id WHERE t.first_name LIKE ? OR t.last_name LIKE ? OR t.department LIKE ?");
        $search = "%$query%";
        $stmt->execute([$search, $search, $search]);
        return $stmt->fetchAll();
    }
}
?>
