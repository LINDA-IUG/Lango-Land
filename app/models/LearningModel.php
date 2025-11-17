<?php
require_once BASE_PATH . '/app/models/ChildModel.php';

class LearningModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /** ====== بيانات الطفل ====== */
    public function getChild($childId) {
        $stmt = $this->db->prepare("SELECT child_id, child_name, child_age, photo, language FROM children WHERE child_id = ?");
        $stmt->execute([$childId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ====== التقدّم العام للطفل ====== */
    public function getProgress($childId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM child_video_progress WHERE child_id = ? AND watched_seconds > 0");
        $stmt->execute([$childId]);
        $storyWatched = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM book_downloads WHERE child_id = ?");
        $stmt->execute([$childId]);
        $booksDownloaded = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM audio_progress WHERE child_id = ?");
        $stmt->execute([$childId]);
        $audioPracticed = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM game_progress WHERE child_id = ?");
        $stmt->execute([$childId]);
        $gamesCompleted = (int)$stmt->fetchColumn();

        return [
            'story_watched' => $storyWatched,
            'coloring_downloaded' => $booksDownloaded,
            'audio_practiced' => $audioPracticed,
            'game_completed' => $gamesCompleted
        ];
    }

    /** ====== فيديو ====== */
    public function updateVideoWatchedSeconds($child_id, $story_id, $watched_seconds) {
        $stmt = $this->db->prepare("
            INSERT INTO child_video_progress (child_id, story_id, watched_seconds)
            VALUES (:child_id, :story_id, :watched_seconds)
            ON DUPLICATE KEY UPDATE watched_seconds = GREATEST(watched_seconds, :watched_seconds2), updated_at = NOW()
        ");
        return $stmt->execute([
            ':child_id' => $child_id,
            ':story_id' => $story_id,
            ':watched_seconds' => $watched_seconds,
            ':watched_seconds2' => $watched_seconds
        ]);
    }

    public function getVideoWatchedSeconds($child_id, $story_id) {
        $stmt = $this->db->prepare("
            SELECT watched_seconds 
            FROM child_video_progress 
            WHERE child_id = :child_id AND story_id = :story_id
        ");
        $stmt->execute([':child_id' => $child_id, ':story_id' => $story_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['watched_seconds'] ?? 0;
    }

    /** ====== الكتب ====== */
    public function markBookDownloaded($child_id, $book_id) {
        $status = 'تم تحميل الكتاب';
        $stmtCheck = $this->db->prepare("SELECT * FROM book_downloads WHERE child_id = :child_id AND book_id = :book_id");
        $stmtCheck->execute([':child_id' => $child_id, ':book_id' => $book_id]);
        $exists = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            $stmt = $this->db->prepare("UPDATE book_downloads SET status = :status, downloaded_at = NOW() WHERE child_id = :child_id AND book_id = :book_id");
        } else {
            $stmt = $this->db->prepare("INSERT INTO book_downloads (child_id, book_id, status, downloaded_at) VALUES (:child_id, :book_id, :status, NOW())");
        }

        return $stmt->execute([
            ':child_id' => $child_id,
            ':book_id' => $book_id,
            ':status' => $status
        ]);
    }

    /** ====== الصوتيات ====== */
    public function saveAudioProgress($child_id, $letter_index, $letter, $lang = 'ar') {
        if (!$child_id || $letter_index === '' || !$letter) return false;
        $stmt = $this->db->prepare("
            INSERT INTO audio_progress (child_id, letter_index, letter, lang, created_at)
            VALUES (:child_id, :letter_index, :letter, :lang, NOW())
            ON DUPLICATE KEY UPDATE letter = :letter2, lang = :lang2, created_at = NOW()
        ");
        return $stmt->execute([
            ':child_id' => $child_id,
            ':letter_index' => $letter_index,
            ':letter' => $letter,
            ':letter2' => $letter,
            ':lang' => $lang,
            ':lang2' => $lang
        ]);
    }

    public function getAudioProgress($child_id, $lang = 'ar') {
        $stmt = $this->db->prepare("SELECT * FROM audio_progress WHERE child_id = :child_id AND lang = :lang ORDER BY letter_index ASC");
        $stmt->execute([':child_id' => $child_id, ':lang' => $lang]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLastAudioLetter($child_id, $lang = 'ar') {
        $stmt = $this->db->prepare("SELECT * FROM audio_progress WHERE child_id = :child_id AND lang = :lang ORDER BY letter_index DESC LIMIT 1");
        $stmt->execute([':child_id' => $child_id, ':lang' => $lang]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAudioCountByLang($child_id, $lang) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM audio_progress WHERE child_id = :child_id AND lang = :lang");
        $stmt->execute([':child_id' => $child_id, ':lang' => $lang]);
        return (int)$stmt->fetchColumn();
    }

    public function getLastAudioIndex($child_id, $lang) {
        $last = $this->getLastAudioLetter($child_id, $lang);
        return $last ? (int)$last['letter_index'] : -1;
    }

    public function getAudioTotalByLang($lang) {
        $map = ['ar'=>28,'en'=>26,'fr'=>26];
        return $map[$lang] ?? 26;
    }

    public function getAudioTotalAllLangs() {
        return $this->getAudioTotalByLang('ar') + $this->getAudioTotalByLang('en') + $this->getAudioTotalByLang('fr');
    }

    /** ====== اللعبة ====== */
    public function getLastGameLetter($child_id, $lang = 'ar') {
        $stmt = $this->db->prepare("SELECT letter, question_index FROM game_progress WHERE child_id = :child_id AND lang = :lang ORDER BY question_index DESC LIMIT 1");
        $stmt->execute([':child_id' => $child_id, ':lang' => $lang]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getGameCountByLang($child_id, $lang) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM game_progress WHERE child_id=:child_id AND lang=:lang");
        $stmt->execute([':child_id'=>$child_id, ':lang'=>$lang]);
        return (int)$stmt->fetchColumn();
    }

    public function getGameSolvedCountByLang($child_id, $lang = 'ar') {
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT question_index) as solved FROM game_progress WHERE child_id = :child_id AND lang = :lang");
        $stmt->execute([':child_id' => $child_id, ':lang' => $lang]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($res['solved'] ?? 0);
    }

    public function getGameProgressList($child_id, $lang) {
        $stmt = $this->db->prepare("SELECT letter FROM game_progress WHERE child_id=:child_id AND lang=:lang ORDER BY question_index ASC");
        $stmt->execute([':child_id'=>$child_id, ':lang'=>$lang]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** ====== إجمالي الأسئلة ====== */
    public function getTotalGameQuestionsCount() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM game_questions");
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (Throwable $e) {
            try {
                $stmt = $this->db->prepare("SELECT MAX(question_index) as mx FROM game_progress");
                $stmt->execute();
                $mx = (int)$stmt->fetchColumn();
                return $mx > 0 ? ($mx+1) : 4;
            } catch (Throwable $e) {
                return 4;
            }
        }
    }

    public function getTotalStoriesCount() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM stories");
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (Throwable $e) {
            return 1;
        }
    }

    public function getTotalBooksCount() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM books");
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (Throwable $e) {
            return 1;
        }
    }
    public function getTotalGameQuestionsByLang($lang = 'ar') {
    $stmt = $this->db->prepare("SELECT MAX(question_index) as mx FROM game_progress WHERE lang = :lang");
    $stmt->execute([':lang' => $lang]);
    $mx = (int)$stmt->fetchColumn();
    return $mx > 0 ? ($mx + 1) : 4; // fallback 4 أسئلة
}

}
?>
