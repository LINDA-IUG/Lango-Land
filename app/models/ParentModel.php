<?php
class ParentModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($full_name, $email, $phone, $city, $password) {
        $stmt = $this->pdo->prepare("INSERT INTO parents (full_name, email, phone, city, password) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$full_name, $email, $phone, $city, $password]);
    }

    public function findByEmailOrPhone($email_phone) {
        $stmt = $this->pdo->prepare("SELECT * FROM parents WHERE email = ? OR phone = ?");
        $stmt->execute([$email_phone, $email_phone]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($parent_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM parents WHERE parent_id = ?");
        $stmt->execute([$parent_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($parent_id, $full_name, $email, $phone, $city) {
        $stmt = $this->pdo->prepare("UPDATE parents SET full_name = ?, email = ?, phone = ?, city = ? WHERE parent_id = ?");
        return $stmt->execute([$full_name, $email, $phone, $city, $parent_id]);
    }
}
?>