<?php
// ملف PHP يستقبل الحرف ويرسل ل API AI
$input = json_decode(file_get_contents('php://input'), true);
$letter = $input['letter'] ?? '';

if(!$letter) {
    echo json_encode(['error' => 'لا يوجد حرف']);
    exit;
}

// مثال باستخدام OpenAI TTS
require '../vendor/autoload.php';
use OpenAI\Client;

$client = new Client('OPENAI_API_KEY');

// إنشاء الصوت بصوت طفولي
$response = $client->audio()->textToSpeech([
    'model' => 'gpt-4o-mini-tts', // نموذج صوت
    'voice' => 'child_female',    // صوت طفولي
    'input' => $letter
]);

// حفظ الصوت مؤقت
$filename = 'assets/audio/temp_'.$letter.'.mp3';
file_put_contents($filename, $response);

// إرسال الرابط للمتصفح
echo json_encode(['audio_url' => $filename]);
