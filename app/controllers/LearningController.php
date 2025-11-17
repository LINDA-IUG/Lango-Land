<?php
require_once BASE_PATH . '/app/models/LearningModel.php';

class LearningController {
    private $learningModel;

    public function __construct($db) {
        $this->learningModel = new LearningModel($db);
    }

    /**
     * عرض تفاصيل القصة
     */
    public function storyDetail($childId = null, $lang = 'ar') {
        if (isset($_GET['child_id']) && !empty($_GET['child_id'])) {
            $childId = $_GET['child_id'];
        }
        $lang = $_GET['lang'] ?? $lang;

        $child = $this->learningModel->getChild($childId);

        $story = [
            'id'    => 1,
            'video' => "public/assets/video/story_{$lang}.mp4",
            'pdf'   => "public/assets/books/story_{$lang}.pdf",
        ];

        require_once __DIR__ . '/../views/learning/story_detail.php';
    }

    /**
     * حفظ تقدم أي خطوة (Story / Audio / Game / Coloring)
     */
    public function saveProgress() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error','message'=>'Invalid request method']);
            return;
        }

        $childId = $_POST['child_id'] ?? '';
        $section = $_POST['section'] ?? '';

        if ($childId && $section && in_array($section, ['story','coloring','audio','game'])) {
            $success = $this->learningModel->saveProgress($childId, $section);
            echo json_encode([
                'status' => $success ? 'success' : 'error',
                'message' => $success ? 'Progress saved successfully' : 'Failed to save progress'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid child_id or section'
            ]);
        }
    }

    /**
     * عرض لوحة التحكم للطفل
     */
   public function dashboard($child_id) {
    $child = $this->learningModel->getChild($child_id);
    $progress = $this->learningModel->getProgress($child_id);

    $story1Seconds = $this->learningModel->getVideoWatchedSeconds($child_id, 1);

    // آخر حرف/سؤال محلول لكل لغة
    $lastAudioAr = $this->learningModel->getLastAudioLetter($child_id, 'ar');
    $lastAudioEn = $this->learningModel->getLastAudioLetter($child_id, 'en');
    $lastAudioFr = $this->learningModel->getLastAudioLetter($child_id, 'fr');

    $lastGameAr = $this->learningModel->getLastGameLetter($child_id, 'ar');
    $lastGameEn = $this->learningModel->getLastGameLetter($child_id, 'en');
    $lastGameFr = $this->learningModel->getLastGameLetter($child_id, 'fr');

    $storyXP = floor($story1Seconds / 10);
    $colorXP = $progress['coloring_downloaded'] ?? 0;
    $audioXP = $this->learningModel->getAudioCountByLang($child_id,'ar') +
               $this->learningModel->getAudioCountByLang($child_id,'en') +
               $this->learningModel->getAudioCountByLang($child_id,'fr');
    $gameXP = $this->learningModel->getGameCountByLang($child_id,'ar') +
              $this->learningModel->getGameCountByLang($child_id,'en') +
              $this->learningModel->getGameCountByLang($child_id,'fr');

    $totalXP = $storyXP + $colorXP + $audioXP + $gameXP;
    $level = max(1,floor($totalXP / 10));

    // **جلب قائمة الأسئلة محلولة لكل لغة**
    $gameListAr = $this->learningModel->getGameProgressList($child_id,'ar');
    $gameListEn = $this->learningModel->getGameProgressList($child_id,'en');
    $gameListFr = $this->learningModel->getGameProgressList($child_id,'fr');

    require_once BASE_PATH . '/app/views/child/dashboard.php';
}


    /**
     * حفظ تقدم الفيديو
     */
    public function saveVideoProgress() {
        $child_id = $_POST['child_id'] ?? 0;
        $story_id = $_POST['story_id'] ?? 0;
        $watched_seconds = $_POST['watched_seconds'] ?? 0;

        if (!$child_id || !$story_id) {
            echo json_encode(['status'=>'error','message'=>'Missing parameters']);
            return;
        }

        $result = $this->learningModel->updateVideoWatchedSeconds($child_id,$story_id,(int)$watched_seconds);
        echo json_encode(['status'=>$result ? 'success' : 'error']);
    }

    /**
     * تسجيل تحميل الكتاب
     */
    public function markBookDownloaded() {
        $data = json_decode(file_get_contents('php://input'), true);
        $child_id = $data['child_id'] ?? 0;
        $book_id = $data['book_id'] ?? 0;

        $this->learningModel->markBookDownloaded($child_id, $book_id);
        echo json_encode(['status'=>'success']);
    }

    /**
     * حفظ تقدم الصوتيات
     */
    public function saveAudioProgress() {
        $data = json_decode(file_get_contents('php://input'), true);
        $child_id = $data['child_id'] ?? '';
        $letter_index = $data['letter_index'] ?? '';
        $letter = $data['letter'] ?? '';
        $lang = $data['lang'] ?? 'ar';

        if ($child_id !== '' && $letter_index !== '' && $letter !== '') {
            $success = $this->learningModel->saveAudioProgress($child_id,$letter_index,$letter,$lang);
            echo json_encode(['status'=>$success?'success':'error','message'=>$success?'':'Cannot save progress']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Missing parameters']);
        }
    }

    /**
     * استرجاع تقدم الصوتيات
     */
    public function getAudioProgress() {
        $child_id = $_GET['child_id'] ?? '';
        $lang = $_GET['lang'] ?? 'ar';

        if ($child_id) {
            $letters = $this->learningModel->getAudioProgress($child_id,$lang);
            echo json_encode(['status'=>'success','letters'=>$letters]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Missing child_id']);
        }
    }

    /**
     * صفحة كتب التلوين
     */
    public function colorBook() {
        $childId = $_GET['child_id'] ?? null;
        if ($childId) $child = $this->learningModel->getChild($childId);
        require BASE_PATH.'/app/views/learning/color_book.php';
    }

    /**
     * صفحة الصوتيات
     */
    public function audio() {
        $childId = $_GET['child_id'] ?? null;
        if ($childId) $child = $this->learningModel->getChild($childId);
        require BASE_PATH.'/app/views/learning/audio.php';
    }

    /**
     * صفحة اللعبة
     */
    public function index() {
        $childId = $_GET['child_id'] ?? null;
        if ($childId) $child = $this->learningModel->getChild($childId);
        require BASE_PATH.'/app/views/learning/game.php';
    }
}
?>
