<?php
// المسار الصحيح بالنسبة لمكان الملف progress_test.php داخل app
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/controllers/ProgressController.php';

// إنشاء PDO لو تحتاجه
$db = new PDO('mysql:host=localhost;dbname=kids_learning_platform_db;charset=utf8', 'root', '');

// إنشاء نسخة من الكونترولر
$progressController = new ProgressController($db);

// اختبار إرسال بيانات
$childId = 1;
$response = $progressController->update([
    'child_id' => $childId,
    'story_watched' => 1,
    'coloring_downloaded' => 1,
    'audio_practiced' => 1,
    'game_played' => 1
]);

echo json_encode($response);
