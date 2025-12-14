<?php
require_once __DIR__ . '/../config/database.php';

class Course {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT c.*, col.college_name FROM courses c JOIN colleges col ON c.college_id = col.college_id WHERE c.is_active = TRUE ORDER BY c.course_name");
        return $stmt->fetchAll();
    }

    public function getByCollege($college_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE college_id = ? AND is_active = TRUE ORDER BY course_name");
        $stmt->execute([$college_id]);
        return $stmt->fetchAll();
    }

    public function getById($course_id) {
        $stmt = $this->pdo->prepare("SELECT c.*, col.college_name FROM courses c JOIN colleges col ON c.college_id = col.college_id WHERE c.course_id = ?");
        $stmt->execute([$course_id]);
        return $stmt->fetch();
    }

    public function create($course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required) {
        $stmt = $this->pdo->prepare("INSERT INTO courses (course_name, course_code, college_id, degree_type, duration_years, total_credits_required) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required]);
    }

    public function update($course_id, $course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required) {
        $stmt = $this->pdo->prepare("UPDATE courses SET course_name = ?, course_code = ?, college_id = ?, degree_type = ?, duration_years = ?, total_credits_required = ? WHERE course_id = ?");
        return $stmt->execute([$course_name, $course_code, $college_id, $degree_type, $duration_years, $total_credits_required, $course_id]);
    }

    public function delete($course_id) {
        $stmt = $this->pdo->prepare("UPDATE courses SET is_active = FALSE WHERE course_id = ?");
        return $stmt->execute([$course_id]);
    }
}
?>
