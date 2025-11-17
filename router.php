<?php
require_once __DIR__ . '/config/config.php';

// تحميل النماذج الأساسية
require_once BASE_PATH . '/app/models/ParentModel.php';
require_once BASE_PATH . '/app/models/ChildModel.php';
require_once BASE_PATH . '/app/models/InquiryModel.php';
require_once BASE_PATH . '/app/models/LearningModel.php';

// الحصول على Controller و Action من الرابط
$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// بناء اسم الكنترولر والملف
$controllerName = str_replace(' ', '', ucwords(str_replace('-', ' ', $controller))) . 'Controller';
$controllerFile = __DIR__ . "/app/controllers/{$controllerName}.php";

// التحقق من وجود الملف
if (!file_exists($controllerFile)) {
    http_response_code(404);
    die("Controller file not found: $controllerFile");
}

// تحميل الكنترولر
require_once $controllerFile;

// التحقق من وجود الكلاس
if (!class_exists($controllerName)) {
    http_response_code(500);
    die("Controller class not found: $controllerName");
}

// إنشاء اتصال بقاعدة البيانات
$db = new PDO('mysql:host=localhost;dbname=kids_learning_platform_db;charset=utf8', 'root', '');

// إنشاء نسخة من الكنترولر
$controllerInstance = new $controllerName($db);

// تنفيذ الأكشن المناسب
if (method_exists($controllerInstance, $action)) {

    $reflection = new ReflectionMethod($controllerInstance, $action);
    $params = $reflection->getParameters();
    $args = [];

    foreach ($params as $param) {
        $name = $param->getName();

        // تحقق من GET أولاً
        if (isset($_GET[$name])) {
            $args[] = $_GET[$name];

        // تحقق من snake_case مثل child_id
        } elseif (isset($_GET[ strtolower(preg_replace('/([A-Z])/', '_$1', $name)) ])) {
            $snake = strtolower(preg_replace('/([A-Z])/', '_$1', $name));
            $args[] = $_GET[$snake];

        // تحقق من POST
        } elseif (isset($_POST[$name])) {
            $args[] = $_POST[$name];

        } elseif ($param->isDefaultValueAvailable()) {
            $args[] = $param->getDefaultValue();

        } else {
            http_response_code(400);
            die("Missing required parameter: $name");
        }
    }

    // استدعاء الدالة مع المعاملات
    $reflection->invokeArgs($controllerInstance, $args);

} else {
    http_response_code(404);
    die("Action not found: $action");
}
