<?php
class ParentController {
    private $parentModel;

    public function __construct() {
        global $pdo;
        $this->parentModel = new ParentModel($pdo);
    }

    public function guide() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $parent = $this->parentModel->findById($parent_id);
        $css_file = 'parent';

        require_once '../app/views/parent/guide.php';
    }
}
?>