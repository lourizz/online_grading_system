<?php
require_once __DIR__ . '/../config/database.php';

class College {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM colleges WHERE is_active = TRUE ORDER BY college_name");
        return $stmt->fetchAll();
    }

    public function getById($college_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM colleges WHERE college_id = ?");
        $stmt->execute([$college_id]);
        return $stmt->fetch();
    }

    public function create($college_name, $shortcut_name, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO colleges (college_name, shortcut_name, description) VALUES (?, ?, ?)");
        return $stmt->execute([$college_name, $shortcut_name, $description]);
    }

    public function update($college_id, $college_name, $shortcut_name, $description) {
        $stmt = $this->pdo->prepare("UPDATE colleges SET college_name = ?, shortcut_name = ?, description = ? WHERE college_id = ?");
        return $stmt->execute([$college_name, $shortcut_name, $description, $college_id]);
    }

    public function delete($college_id) {
        $stmt = $this->pdo->prepare("UPDATE colleges SET is_active = FALSE WHERE college_id = ?");
        return $stmt->execute([$college_id]);
    }
}
?>
