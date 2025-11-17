<?php
class ErrorController {
    public function passwordError() {
        require_once '../app/views/error/password-error.php';
    }

    public function notFound() {
        http_response_code(404);
        echo "الصفحة غير موجودة";
    }
}
?>