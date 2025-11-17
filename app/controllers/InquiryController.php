<?php
class InquiryController {
    private $inquiryModel;

    public function __construct() {
        global $pdo;
        $this->inquiryModel = new InquiryModel($pdo);
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $parent_name = sanitize($_POST['parent_name']);
            $email = sanitize($_POST['email']);
            $message = sanitize($_POST['message']);

            try {
                $this->inquiryModel->create($parent_name, $email, $message);
                echo "<script>alert('تم إرسال رسالتك وسيتم التواصل معك قريبًا'); window.location.href = 'index.php?controller=home&action=index';</script>";
            } catch(PDOException $e) {
                echo "<script>alert('حدث خطأ في إرسال الرسالة'); window.history.back();</script>";
            }
        }
    }
}
?>