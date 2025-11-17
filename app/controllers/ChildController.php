<?php
require_once BASE_PATH . '/app/models/ChildModel.php';
require_once BASE_PATH . '/app/models/LearningModel.php';
require_once BASE_PATH . '/app/models/GameModel.php';

class ChildController {
    private $childModel;
    private $learningModel;
    private $gameModel;

    public function __construct() {
        global $pdo;
        $this->childModel = new ChildModel($pdo);
        $this->learningModel = new LearningModel($pdo);
        $this->gameModel = new GameModel($pdo);
    }

    public function add() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $child_name = sanitize($_POST['child_name']);
            $child_age = sanitize($_POST['child_age']);
            $language = sanitize($_POST['language']);
            $password = password_hash('123456', PASSWORD_DEFAULT);

            try {
                $child_id = $this->childModel->generateChildId($parent_id);

                $photo = null;
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    $target_dir = UPLOAD_DIR;
                    $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
                    $photo = $target_dir . $child_id . '.' . $file_extension;
                    move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);
                }

                $this->childModel->create($child_id, $parent_id, $child_name, $child_age, $photo, $language, $password);
                
                header("Location: index.php?controller=child&action=myKids&parent_id=$parent_id");
                exit;
            } catch(PDOException $e) {
                $error = "حدث خطأ في إضافة الطفل: " . $e->getMessage();
            }
        }
        
        $css_file = 'child';
        $js_file = 'child-management';

        require_once '../app/views/child/add.php';
    }

    public function choose() {
        $parent_id = $_GET['parent_id'] ?? getParentId();

        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }

        $children = $this->childModel->findByParentId($parent_id);

        $css_file = 'child';
        $js_file = 'child-management';

        require_once '../app/views/child/choose.php';
    }

    public function myKids() {
        $parent_id = $_GET['parent_id'] ?? getParentId();
        if (!$parent_id) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
        $children = $this->childModel->findByParentId($parent_id);
        $css_file = 'child';
        $js_file = 'child-management';
        require_once '../app/views/child/my-kids.php';
    }

    public function dashboard() {
        $child_id = $_GET['child_id'] ?? null;
        if (!$child_id) exit('Child ID missing');

        // بيانات الطفل
        $child = $this->childModel->findById($child_id);

        // بيانات التقدّم الخام
        $progress = $this->learningModel->getProgress($child_id);

        // ثواني الفيديو للقصة 1
        $story1Seconds = $this->learningModel->getVideoWatchedSeconds($child_id, 1);

        // آخر حرف سمعه الطفل لكل لغة
        $lastAudioAr = $this->learningModel->getLastAudioLetter($child_id, 'ar');
        $lastAudioEn = $this->learningModel->getLastAudioLetter($child_id, 'en');
        $lastAudioFr = $this->learningModel->getLastAudioLetter($child_id, 'fr');

        // آخر سؤال/حرف حلّه الطفل لكل لغة
        $lastGameAr = $this->learningModel->getLastGameLetter($child_id, 'ar');
        $lastGameEn = $this->learningModel->getLastGameLetter($child_id, 'en');
        $lastGameFr = $this->learningModel->getLastGameLetter($child_id, 'fr');

        // حساب النقاط
        $storyXP = floor($story1Seconds / 10);
        $colorXP = ($progress['coloring_downloaded'] ?? 0);
        $audioXP = $this->learningModel->getAudioCountByLang($child_id, 'ar') +
                   $this->learningModel->getAudioCountByLang($child_id, 'en') +
                   $this->learningModel->getAudioCountByLang($child_id, 'fr');
        $gameXP = $this->learningModel->getGameCountByLang($child_id, 'ar') +
                  $this->learningModel->getGameCountByLang($child_id, 'en') +
                  $this->learningModel->getGameCountByLang($child_id, 'fr');

        $totalXP = $storyXP + $colorXP + $audioXP + $gameXP;
        $level = $this->calculateLevel($totalXP);

        // إجمالي الموارد في النظام
        $totalStories = $this->learningModel->getTotalStoriesCount();
        $totalBooks = $this->learningModel->getTotalBooksCount();
        $totalAudioAll = $this->learningModel->getAudioTotalAllLangs();

        // ======= اللعبة: عدد الأسئلة لكل لغة =======
        $totalGameAr = $this->learningModel->getAudioTotalByLang('ar');
        $totalGameEn = $this->learningModel->getAudioTotalByLang('en');
        $totalGameFr = $this->learningModel->getAudioTotalByLang('fr');
        $totalGameAll = $totalGameAr + $totalGameEn + $totalGameFr;

        $solvedAr = $this->learningModel->getGameSolvedCountByLang($child_id, 'ar');
        $solvedEn = $this->learningModel->getGameSolvedCountByLang($child_id, 'en');
        $solvedFr = $this->learningModel->getGameSolvedCountByLang($child_id, 'fr');
        $gamesCompletedTotal = $solvedAr + $solvedEn + $solvedFr;

        $gamePercentOverall = $totalGameAll > 0 
            ? round(($gamesCompletedTotal / $totalGameAll) * 100) 
            : 0;

        // ======= النسب لكل قسم =======
        $storiesCompleted = $progress['story_watched'] ?? 0;
        $booksDownloaded = $progress['coloring_downloaded'] ?? 0;
        $audioPracticed = $progress['audio_practiced'] ?? 0;

        $storyPercent = $totalStories > 0 ? round(min(100, ($storiesCompleted / $totalStories) * 100)) : 0;
        $bookPercent  = $totalBooks > 0 ? round(min(100, ($booksDownloaded / $totalBooks) * 100)) : 0;
        $audioPercent = $totalAudioAll > 0 ? round(min(100, ($audioPracticed / $totalAudioAll) * 100)) : 0;

        // لإظهار تفاصيل الحروف المسموعة (قوائم)
        $audioListAr = $this->learningModel->getAudioProgress($child_id, 'ar');
        $audioListEn = $this->learningModel->getAudioProgress($child_id, 'en');
        $audioListFr = $this->learningModel->getAudioProgress($child_id, 'fr');

        // لإظهار تفاصيل اللعبة (قوائم)
        $gameListAr = $this->learningModel->getGameProgressList($child_id, 'ar');
        $gameListEn = $this->learningModel->getGameProgressList($child_id, 'en');
        $gameListFr = $this->learningModel->getGameProgressList($child_id, 'fr');

        // تمرير كل المتغيرات إلى الفيو
        require_once '../app/views/child/dashboard.php';
    }

    private function calculateLevel($xp) {
        return max(1, floor($xp / 10));
    }
}
?>
