<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
class AuthController {
    private $parentModel;
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->parentModel = new ParentModel($pdo);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email_phone = sanitize($_POST['email_phone']);
            $password = $_POST['password'];
            $remember = isset($_POST['remember']);

            $parent = $this->parentModel->findByEmailOrPhone($email_phone);

            if ($parent && password_verify($password, $parent['password'])) {
                $_SESSION['parent_id'] = $parent['parent_id'];
                $_SESSION['full_name'] = $parent['full_name'];
                
                if ($remember) {
                    setcookie('parent_id', $parent['parent_id'], time() + (30 * 24 * 60 * 60), '/');
                }
                
                header("Location: index.php?controller=parent&action=guide");
                exit;
            } else {
                $error = "البريد الإلكتروني/رقم الهاتف أو كلمة المرور غير صحيحة";
            }
        }

        require_once '../app/views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $full_name = sanitize($_POST['full_name']);
            $email = sanitize($_POST['email']);
            $phone = sanitize($_POST['phone']);
            $city = sanitize($_POST['city']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            try {
                $this->parentModel->create($full_name, $email, $phone, $city, $password);

                $parent_id = $this->pdo->lastInsertId();

                $_SESSION['parent_id'] = $parent_id;
                $_SESSION['full_name'] = $full_name;
                
                header("Location: index.php?controller=welcome&action=index&parent_id=$parent_id");
                exit;
            } catch(PDOException $e) {
                $error = "البريد الإلكتروني مسجل مسبقاً";
            }
        }

        require_once '../app/views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        setcookie('parent_id', '', time() - 3600, '/');
        header("Location: index.php?controller=home&action=index");
        exit;
    }
}
?>