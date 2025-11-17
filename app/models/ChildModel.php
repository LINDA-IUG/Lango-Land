<?php
class ChildModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($child_id, $parent_id, $child_name, $child_age, $photo, $language, $password) {
        $stmt = $this->pdo->prepare("INSERT INTO children (child_id, parent_id, child_name, child_age, photo, language, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$child_id, $parent_id, $child_name, $child_age, $photo, $language, $password]);
    }

    public function findByParentId($parent_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM children WHERE parent_id = ?");
        $stmt->execute([$parent_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($child_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM children WHERE child_id = ?");
        $stmt->execute([$child_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countByParentId($parent_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM children WHERE parent_id = ?");
        $stmt->execute([$parent_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public function generateChildId($parent_id) {
        $count = $this->countByParentId($parent_id);
        $suffix = ($count + 1) * 11;
        return $parent_id . str_pad($suffix, 4, '0', STR_PAD_LEFT);
    }
}
?>
