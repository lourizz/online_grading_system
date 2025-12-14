<?php
require_once __DIR__ . '/../config/database.php';

class StudentEnrollmentRequest {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($teacher_id, $first_name, $last_name, $middle_name = null, $date_of_birth = null, $gender = null, $address = null, $phone = null, $emergency_contact_name = null, $emergency_contact_phone = null, $college_id = null, $course_id = null, $department = null) {
        $stmt = $this->pdo->prepare("INSERT INTO student_enrollment_requests (teacher_id, first_name, last_name, middle_name, date_of_birth, gender, address, phone, emergency_contact_name, emergency_contact_phone, college_id, course_id, department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$teacher_id, $first_name, $last_name, $middle_name, $date_of_birth, $gender, $address, $phone, $emergency_contact_name, $emergency_contact_phone, $college_id, $course_id, $department]);
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT ser.*, t.first_name as teacher_first_name, t.last_name as teacher_last_name, c.college_name, co.course_name FROM student_enrollment_requests ser JOIN teachers t ON ser.teacher_id = t.teacher_id LEFT JOIN colleges c ON ser.college_id = c.college_id LEFT JOIN courses co ON ser.course_id = co.course_id ORDER BY ser.submitted_at DESC");
        return $stmt->fetchAll();
    }

    public function getById($request_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM student_enrollment_requests WHERE request_id = ?");
        $stmt->execute([$request_id]);
        return $stmt->fetch();
    }

    public function approve($request_id, $reviewed_by) {
        $stmt = $this->pdo->prepare("UPDATE student_enrollment_requests SET status = 'approved', reviewed_at = NOW(), reviewed_by = ? WHERE request_id = ?");
        return $stmt->execute([$reviewed_by, $request_id]);
    }

    public function decline($request_id, $reviewed_by, $remarks = null) {
        $stmt = $this->pdo->prepare("UPDATE student_enrollment_requests SET status = 'declined', reviewed_at = NOW(), reviewed_by = ?, remarks = ? WHERE request_id = ?");
        return $stmt->execute([$reviewed_by, $remarks, $request_id]);
    }

    public function getByTeacherId($teacher_id) {
        $stmt = $this->pdo->prepare("SELECT ser.*, c.college_name, co.course_name FROM student_enrollment_requests ser LEFT JOIN colleges c ON ser.college_id = c.college_id LEFT JOIN courses co ON ser.course_id = co.course_id WHERE ser.teacher_id = ? ORDER BY ser.submitted_at DESC");
        $stmt->execute([$teacher_id]);
        return $stmt->fetchAll();
    }

    public function search($query) {
        $stmt = $this->pdo->prepare("SELECT ser.*, t.first_name as teacher_first_name, t.last_name as teacher_last_name, c.college_name, co.course_name FROM student_enrollment_requests ser JOIN teachers t ON ser.teacher_id = t.teacher_id LEFT JOIN colleges c ON ser.college_id = c.college_id LEFT JOIN courses co ON ser.course_id = co.course_id WHERE ser.first_name LIKE ? OR ser.last_name LIKE ? OR CONCAT(t.first_name, ' ', t.last_name) LIKE ? ORDER BY ser.submitted_at DESC");
        $search = "%$query%";
        $stmt->execute([$search, $search, $search]);
        return $stmt->fetchAll();
    }
}
?>
