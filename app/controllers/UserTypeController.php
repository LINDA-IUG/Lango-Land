<?php
class UserTypeController {
    private $childModel;
    private $parentModel;

    public function __construct() {
        global $pdo;
        $this->childModel = new ChildModel($pdo);
        $this->parentModel = new ParentModel($pdo);
    }

    public function index() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $children = $this->childModel->findByParentId($parent_id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user_type = $_POST['user_type'];
            
            if ($user_type == 'parent') {
                $password = $_POST['password'];
                $parent = $this->parentModel->findById($parent_id);

                if ($parent && password_verify($password, $parent['password'])) {
                    header("Location: index.php?controller=parent&action=guide&parent_id=$parent_id");
                    exit;
                } else {
                    header("Location: index.php?controller=error&action=passwordError");
                    exit;
                }
            } else {
                if (count($children) == 1) {
                    $child = $children[0];
                    header("Location: index.php?controller=child&action=dashboard&child_id=" . $child['child_id']);
                    exit;
                } else if (count($children) > 1) {
                    header("Location: index.php?controller=child&action=choose&parent_id=$parent_id");
                    exit;
                } else {
                    $error = "لا يوجد أطفال مسجلين بعد";
                }
            }
        }
        
        $css_file = 'user';
        $js_file = 'user-type';

        require_once '../app/views/user/type.php';
    }
}
?>