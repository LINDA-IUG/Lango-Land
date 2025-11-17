<?php
class InquiryModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($parent_name, $email, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO inquiries (parent_name, email, message) VALUES (?, ?, ?)");
        return $stmt->execute([$parent_name, $email, $message]);
    }
}
?>