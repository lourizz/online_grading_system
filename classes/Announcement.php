<?php
require_once __DIR__ . '/../config/database.php';

class Announcement {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT a.*, u.username FROM announcements a JOIN users u ON a.created_by = u.user_id ORDER BY a.created_at DESC");
        return $stmt->fetchAll();
    }

    public function create($title, $content, $created_by) {
        $stmt = $this->pdo->prepare("INSERT INTO announcements (title, content, created_by) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $content, $created_by]);
    }

    public function update($announcement_id, $title, $content) {
        $stmt = $this->pdo->prepare("UPDATE announcements SET title = ?, content = ? WHERE announcement_id = ?");
        return $stmt->execute([$title, $content, $announcement_id]);
    }

    public function delete($announcement_id) {
        $stmt = $this->pdo->prepare("DELETE FROM announcements WHERE announcement_id = ?");
        return $stmt->execute([$announcement_id]);
    }

    public function getById($announcement_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM announcements WHERE announcement_id = ?");
        $stmt->execute([$announcement_id]);
        return $stmt->fetch();
    }
}
?>
