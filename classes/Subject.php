<?php
require_once __DIR__ . '/../config/database.php';

class Subject {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT s.*, t.first_name, t.last_name, c.college_name, co.course_name FROM subjects s JOIN teachers t ON s.teacher_id = t.teacher_id LEFT JOIN colleges c ON s.college_id = c.college_id LEFT JOIN courses co ON s.course_id = co.course_id");
        return $stmt->fetchAll();
    }

    public function getById($subject_id) {
        $stmt = $this->pdo->prepare("SELECT s.*, t.first_name, t.last_name, c.college_name, co.course_name FROM subjects s JOIN teachers t ON s.teacher_id = t.teacher_id LEFT JOIN colleges c ON s.college_id = c.college_id LEFT JOIN courses co ON s.course_id = co.course_id WHERE s.subject_id = ?");
        $stmt->execute([$subject_id]);
        return $stmt->fetch();
    }

    public function getByTeacherId($teacher_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM subjects WHERE teacher_id = ?");
        $stmt->execute([$teacher_id]);
        return $stmt->fetchAll();
    }

    public function create($subject_name, $subject_code, $teacher_id, $college_id = null, $course_id = null, $semester = '1st Semester', $academic_year = null) {
        if (!$academic_year) {
            $academic_year = date('Y');
        }
        $stmt = $this->pdo->prepare("INSERT INTO subjects (subject_name, subject_code, teacher_id, college_id, course_id, semester, academic_year) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$subject_name, $subject_code, $teacher_id, $college_id, $course_id, $semester, $academic_year]);
    }

    public function update($subject_id, $subject_name, $subject_code, $teacher_id) {
        $stmt = $this->pdo->prepare("UPDATE subjects SET subject_name = ?, subject_code = ?, teacher_id = ? WHERE subject_id = ?");
        return $stmt->execute([$subject_name, $subject_code, $teacher_id, $subject_id]);
    }

    public function delete($subject_id) {
        $stmt = $this->pdo->prepare("DELETE FROM subjects WHERE subject_id = ?");
        return $stmt->execute([$subject_id]);
    }

    public function search($query) {
        $stmt = $this->pdo->prepare("SELECT s.*, t.first_name, t.last_name, c.college_name, co.course_name FROM subjects s JOIN teachers t ON s.teacher_id = t.teacher_id LEFT JOIN colleges c ON s.college_id = c.college_id LEFT JOIN courses co ON s.course_id = co.course_id WHERE s.subject_name LIKE ? OR s.subject_code LIKE ?");
        $search = "%$query%";
        $stmt->execute([$search, $search]);
        return $stmt->fetchAll();
    }
}
?>
