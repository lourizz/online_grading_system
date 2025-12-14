<?php
require_once __DIR__ . '/../config/database.php';

class Student {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getByUserId($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT s.*, u.username, c.college_name, co.course_name, t.first_name as teacher_first_name, t.last_name as teacher_last_name FROM students s JOIN users u ON s.user_id = u.user_id LEFT JOIN colleges c ON s.college_id = c.college_id LEFT JOIN courses co ON s.course_id = co.course_id LEFT JOIN teachers t ON s.teacher_id = t.teacher_id");
        return $stmt->fetchAll();
    }

    public function create($user_id, $first_name, $last_name, $middle_name, $student_number, $date_of_birth, $gender, $address, $phone, $emergency_contact_name, $emergency_contact_phone, $college_id, $course_id, $teacher_id, $enrollment_date = null, $graduation_date = null, $academic_status = 'Active') {
        $stmt = $this->pdo->prepare("INSERT INTO students (user_id, first_name, last_name, middle_name, student_number, date_of_birth, gender, address, phone, emergency_contact_name, emergency_contact_phone, college_id, course_id, teacher_id, enrollment_date, graduation_date, academic_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$user_id, $first_name, $last_name, $middle_name, $student_number, $date_of_birth, $gender, $address, $phone, $emergency_contact_name, $emergency_contact_phone, $college_id, $course_id, $teacher_id, $enrollment_date, $graduation_date, $academic_status]);
    }

    public function update($student_id, $first_name, $last_name, $student_number, $college_id = null, $course_id = null, $middle_name = null, $date_of_birth = null, $gender = null, $address = null, $phone = null, $emergency_contact_name = null, $emergency_contact_phone = null, $graduation_date = null, $academic_status = null) {
        $stmt = $this->pdo->prepare("UPDATE students SET first_name = ?, last_name = ?, student_number = ?, college_id = ?, course_id = ?, middle_name = ?, date_of_birth = ?, gender = ?, address = ?, phone = ?, emergency_contact_name = ?, emergency_contact_phone = ?, graduation_date = ?, academic_status = ? WHERE student_id = ?");
        return $stmt->execute([$first_name, $last_name, $student_number, $college_id, $course_id, $middle_name, $date_of_birth, $gender, $address, $phone, $emergency_contact_name, $emergency_contact_phone, $graduation_date, $academic_status, $student_id]);
    }

    public function delete($student_id) {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE student_id = ?");
        return $stmt->execute([$student_id]);
    }

    public function search($query) {
        $stmt = $this->pdo->prepare("SELECT s.*, u.username, c.college_name, co.course_name FROM students s JOIN users u ON s.user_id = u.user_id LEFT JOIN colleges c ON s.college_id = c.college_id LEFT JOIN courses co ON s.course_id = co.course_id WHERE s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_number LIKE ?");
        $search = "%$query%";
        $stmt->execute([$search, $search, $search]);
        return $stmt->fetchAll();
    }

    public function getById($student_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        return $stmt->fetch();
    }

    public function getByStudentNumber($student_number) {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE student_number = ?");
        $stmt->execute([$student_number]);
        return $stmt->fetch();
    }
}
?>
