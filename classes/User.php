<?php
require_once __DIR__ . '/../config/database.php';

class User {
    public $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function authenticate($username, $password) {
        $stmt = $this->pdo->prepare("SELECT user_id, password_hash, role, is_active FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash']) && $user['is_active']) {
            return $user;
        }
        return false;
    }

    public function getById($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll();
    }

    public function create($username, $password, $role) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $password_hash, $role]);
    }

    public function update($user_id, $data) {
        if (is_array($data)) {
            $setParts = [];
            $values = [];
            foreach ($data as $column => $value) {
                $setParts[] = "$column = ?";
                $values[] = $value;
            }
            $values[] = $user_id;
            $setClause = implode(', ', $setParts);
            $stmt = $this->pdo->prepare("UPDATE users SET $setClause WHERE user_id = ?");
            return $stmt->execute($values);
        } else {
            // Legacy support for old signature
            $args = func_get_args();
            if (count($args) === 4) {
                $username = $args[1];
                $role = $args[2];
                $is_active = $args[3];
                $stmt = $this->pdo->prepare("UPDATE users SET username = ?, role = ?, is_active = ? WHERE user_id = ?");
                return $stmt->execute([$username, $role, $is_active, $user_id]);
            }
        }
        return false;
    }

    public function updateProfilePicture($user_id, $profile_picture) {
        $stmt = $this->pdo->prepare("UPDATE users SET profile_picture = ? WHERE user_id = ?");
        return $stmt->execute([$profile_picture, $user_id]);
    }

    public function delete($user_id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE user_id = ?");
        return $stmt->execute([$user_id]);
    }

    public function changePassword($user_id, $new_password) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
        return $stmt->execute([$password_hash, $user_id]);
    }

    public function verifyPassword($user_id, $password) {
        $stmt = $this->pdo->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        return $user && password_verify($password, $user['password_hash']);
    }

    public function updatePassword($user_id, $new_password) {
        return $this->changePassword($user_id, $new_password);
    }

    public function resetPassword($user_id) {
        // Reset password to default 'password123'
        $default_password = 'password123';
        return $this->changePassword($user_id, $default_password);
    }

    public function search($search_term = '', $role_filter = '', $active_filter = '') {
        $query = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if (!empty($search_term)) {
            $query .= " AND username LIKE ?";
            $params[] = '%' . $search_term . '%';
        }

        if (!empty($role_filter)) {
            $query .= " AND role = ?";
            $params[] = $role_filter;
        }

        if ($active_filter !== '') {
            $query .= " AND is_active = ?";
            $params[] = (int)$active_filter;
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function canChangePassword($user_id, $current_user_role) {
        // Only students can change their own passwords
        // Admins and teachers cannot change passwords through student interface
        $user = $this->getById($user_id);
        if (!$user) return false;

        // Students can only change their own password
        if ($current_user_role === 'student') {
            return $user['role'] === 'student';
        }

        // Admins can change anyone's password (for admin interface)
        if ($current_user_role === 'admin') {
            return true;
        }

        // Teachers cannot change passwords
        return false;
    }

    public function canChangeUsername($user_id, $current_user_role) {
        // Only admins can change usernames
        // Students and teachers cannot change usernames
        if ($current_user_role === 'admin') {
            return true;
        }
        return false;
    }

    public function setStudentUsername($student_id, $username) {
        // Set username for a student (only during enrollment/admin setup)
        $stmt = $this->pdo->prepare("UPDATE users SET username = ? WHERE user_id = (SELECT user_id FROM students WHERE student_id = ?)");
        return $stmt->execute([$username, $student_id]);
    }

    public function getRole($user_id) {
        $stmt = $this->pdo->prepare("SELECT role FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch();
        return $result ? $result['role'] : null;
    }
}
?>
