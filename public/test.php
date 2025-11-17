<?php
// C:\xampp\htdocs\kids-learning-platform\public\test.php
echo "✅ PHP يعمل!<br>";

// تحقق من الملفات
$files = [
    '../router.php',
    '../config/config.php', 
    '../app/controllers/HomeController.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file موجود<br>";
    } else {
        echo "❌ $file غير موجود<br>";
    }
}

// تحقق من إعدادات PHP
echo "PHP Version: " . phpversion() . "<br>";
echo "Error Reporting: " . ini_get('display_errors') . "<br>";
?>