<?php
// دالة لتحميل الـ views مع المتغيرات
function view($path, $data = []) {
    extract($data);
    require BASE_PATH . "/app/views/{$path}.php";
}

// دالة للتحويل
function redirect($url) {
    header("Location: $url");
    exit;
}

// دالة لعرض الأخطاء
function showError($message) {
    echo "<div class='error-message'>$message</div>";
}

// دالة لعرض النجاح
function showSuccess($message) {
    echo "<div class='success-message'>$message</div>";
}
?>