<?php
require_once __DIR__ . '/../config/database.php';

class Grade {
    private $pdo;

    /**
     * Grade constructor
     * @param null
     * @return void
     */
    public function __construct() {
        // Get the PDO instance from the global scope
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getByStudentId($student_id) {
        $stmt = $this->pdo->prepare("SELECT g.*, s.subject_name, s.subject_code, s.semester, s.academic_year as year, e.status FROM grades g JOIN enrollments e ON g.enrollment_id = e.enrollment_id JOIN subjects s ON e.subject_id = s.subject_id WHERE e.student_id = ? ORDER BY g.created_at DESC");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function getBySubjectId($subject_id) {
        $stmt = $this->pdo->prepare("SELECT g.*, st.first_name, st.last_name, st.student_number, s.semester, s.academic_year as year, e.status FROM grades g JOIN enrollments e ON g.enrollment_id = e.enrollment_id JOIN students st ON e.student_id = st.student_id JOIN subjects s ON e.subject_id = s.subject_id WHERE e.subject_id = ?");
        $stmt->execute([$subject_id]);
        return $stmt->fetchAll();
    }

    public function getEnrollmentId($student_id, $subject_id) {
        $stmt = $this->pdo->prepare("SELECT enrollment_id FROM enrollments WHERE student_id = ? AND subject_id = ?");
        $stmt->execute([$student_id, $subject_id]);
        $result = $stmt->fetch();
        return $result ? $result['enrollment_id'] : null;
    }

    public function create($student_id, $subject_id, $grade_value, $grade_type, $weight = 1.00, $description = '', $created_by) {
        $enrollment_id = $this->getEnrollmentId($student_id, $subject_id);
        if (!$enrollment_id) {
            return false; // Enrollment not found
        }
        $stmt = $this->pdo->prepare("INSERT INTO grades (enrollment_id, grade_type, grade_value, weight, description, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$enrollment_id, $grade_type, $grade_value, $weight, $description, $created_by]);
    }

    public function update($grade_id, $grade_value, $grade_type, $weight = 1.00, $description = '') {
        $stmt = $this->pdo->prepare("UPDATE grades SET grade_value = ?, grade_type = ?, weight = ?, description = ? WHERE grade_id = ?");
        return $stmt->execute([$grade_value, $grade_type, $weight, $description, $grade_id]);
    }

    public function delete($grade_id) {
        $stmt = $this->pdo->prepare("DELETE FROM grades WHERE grade_id = ?");
        return $stmt->execute([$grade_id]);
    }

    public function calculateGPA($student_id) {
        $grades = $this->getByStudentId($student_id);
        $total_points = 0;
        $total_credits = 0;
        foreach ($grades as $grade) {
            if ($grade['status'] == 'final') {
                $points = $this->gradeToPoints($grade['grade_value']);
                $total_points += $points;
                $total_credits += 1; // Assuming 1 credit per subject
            }
        }
        return $total_credits > 0 ? $total_points / $total_credits : 0;
    }

    private function gradeToPoints($grade) {
        if ($grade >= 90) return 4.0;
        if ($grade >= 80) return 3.0;
        if ($grade >= 70) return 2.0;
        if ($grade >= 60) return 1.0;
        return 0.0;
    }

    public function search($student_id, $filters) {
        $query = "SELECT g.*, s.subject_name, s.subject_code, s.semester, s.academic_year as year, e.status FROM grades g JOIN enrollments e ON g.enrollment_id = e.enrollment_id JOIN subjects s ON e.subject_id = s.subject_id WHERE e.student_id = ?";
        $params = [$student_id];

        if (!empty($filters['semester'])) {
            $query .= " AND s.semester = ?";
            $params[] = $filters['semester'];
        }
        if (!empty($filters['year'])) {
            $query .= " AND s.academic_year = ?";
            $params[] = $filters['year'];
        }
        if (!empty($filters['subject'])) {
            $query .= " AND s.subject_name LIKE ?";
            $params[] = "%{$filters['subject']}%";
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT g.*, s.subject_name, st.first_name, st.last_name FROM grades g JOIN enrollments e ON g.enrollment_id = e.enrollment_id JOIN subjects s ON e.subject_id = s.subject_id JOIN students st ON e.student_id = st.student_id");
        return $stmt->fetchAll();
    }

    public function getEnrolledSubjects($student_id) {
        $stmt = $this->pdo->prepare("SELECT DISTINCT s.subject_name, s.subject_code, s.semester, s.academic_year as year, e.status FROM enrollments e JOIN subjects s ON e.subject_id = s.subject_id WHERE e.student_id = ? AND e.status = 'enrolled' ORDER BY s.academic_year DESC, s.semester DESC");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public function getCompletedSubjects($student_id) {
        $stmt = $this->pdo->prepare("SELECT DISTINCT s.subject_name, s.subject_code, ROUND(AVG(g.grade_value), 2) as grade_value, s.semester, s.academic_year as year, e.status FROM enrollments e JOIN subjects s ON e.subject_id = s.subject_id LEFT JOIN grades g ON e.enrollment_id = g.enrollment_id WHERE e.student_id = ? AND e.status = 'completed' GROUP BY e.enrollment_id ORDER BY s.academic_year DESC, s.semester DESC");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }
}
?>
