<?php
class UserController {
    private $parentModel;

    public function __construct() {
        global $pdo;
        $this->parentModel = new ParentModel($pdo);
    }

    public function settings() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $parent = $this->parentModel->findById($parent_id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $full_name = sanitize($_POST['full_name']);
            $email = sanitize($_POST['email']);
            $phone = sanitize($_POST['phone']);
            $city = sanitize($_POST['city']);

            try {
                $this->parentModel->update($parent_id, $full_name, $email, $phone, $city);
                $success = "تم تعديل البيانات بنجاح";
                $parent = $this->parentModel->findById($parent_id);
            } catch(PDOException $e) {
                $error = "حدث خطأ في تحديث البيانات: " . $e->getMessage();
            }
        }

        require_once '../app/views/user/settings.php';
    }
}
?>