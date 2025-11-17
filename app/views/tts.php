<?php
require '../vendor/autoload.php'; // مسار مكتبة OpenAI

use OpenAI\OpenAI;

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$letter = $input['letter'] ?? '';

if(!$letter) {
    echo json_encode(['error' => 'لا يوجد حرف']);
    exit;
}

$client = new OpenAI([
    'api_key' => 'YOUR_OPENAI_API_KEY' // ضع مفتاحك هنا
]);

try {
    // إنشاء نطق TTS باستخدام نموذج الصوت
    $response = $client->audio()->speak([
        'model' => 'gpt-4o-mini-tts', // نموذج TTS
        'voice' => 'alloy',           // يمكنك تغييره
        'input' => $letter
    ]);

    // حفظ الملف الصوتي
    $audioData = base64_decode($response->audio);
    $fileName = 'audio/' . $letter . '_' . time() . '.mp3';
    file_put_contents($fileName, $audioData);

    echo json_encode(['audio_url' => $fileName]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
