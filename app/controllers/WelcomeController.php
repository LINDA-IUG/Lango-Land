<?php
class WelcomeController {
    public function index() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        require_once '../app/views/user/welcome.php';
    }
}
?>