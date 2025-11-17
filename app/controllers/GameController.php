<?php
require_once "../app/models/GameModel.php";

class GameController
{
    private $gameModel;

    public function __construct($db)
    {
        $this->gameModel = new GameModel($db);
    }

    // صفحة اللعبة
    public function index()
    {
        $child_id = $_GET['child_id'] ?? null;
        require_once '../app/views/learning/game.php';
    }

    // حفظ تقدم اللعبة
public function saveGameProgress()
{
    $data = json_decode(file_get_contents('php://input'), true);
    $child_id = $data['child_id'] ?? '';
    $question_index = $data['question_index'] ?? '';
    $letter = $data['letter'] ?? '';
    $lang = $data['lang'] ?? 'ar';

    if ($child_id !== '' && $question_index !== '' && $letter !== '') {
        $success = $this->gameModel->saveGameProgress($child_id, $question_index, $letter, $lang);
        echo json_encode(['status' => $success ? 'success' : 'error']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    }
}


    // آخر تقدم + عدد المحلولة
   public function getLastProgress()
{
    $child_id = $_GET['child_id'] ?? '';
    $lang = $_GET['lang'] ?? 'ar';

    if (!$child_id) {
        echo json_encode(['status'=>'error']);
        return;
    }

    $stmt = $this->db->prepare("SELECT question_index, letter FROM game_progress WHERE child_id=:child_id AND lang=:lang ORDER BY question_index DESC LIMIT 1");
    $stmt->execute([':child_id'=>$child_id, ':lang'=>$lang]);
    $last = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $this->db->prepare("SELECT COUNT(*) FROM game_progress WHERE child_id=:child_id AND lang=:lang");
    $stmt->execute([':child_id'=>$child_id, ':lang'=>$lang]);
    $count = $stmt->fetchColumn();

    echo json_encode(['status'=>'success','last'=>$last,'solved_count'=>$count]);
}


    // صفحة تفاصيل اللعبة
    public function details()
    {
        // اللعبة
$gameListAr = $this->learningModel->getGameProgress($child_id,'ar'); // array من الأسئلة المحلولة
$gameListEn = $this->learningModel->getGameProgress($child_id,'en');
$gameListFr = $this->learningModel->getGameProgress($child_id,'fr');

// عدد الأسئلة محلولة
$solvedGameAr = count($gameListAr);
$solvedGameEn = count($gameListEn);
$solvedGameFr = count($gameListFr);

// افتراضياً إجمالي الأسئلة لكل لغة
$totalGameAr = 10;
$totalGameEn = 10;
$totalGameFr = 10;

// نسبة الإنجاز لكل لغة
$gamePercentAr = $totalGameAr > 0 ? floor($solvedGameAr / $totalGameAr * 100) : 0;
$gamePercentEn = $totalGameEn > 0 ? floor($solvedGameEn / $totalGameEn * 100) : 0;
$gamePercentFr = $totalGameFr > 0 ? floor($solvedGameFr / $totalGameFr * 100) : 0;

// النسبة الإجمالية
$gamePercentOverall = floor(($gamePercentAr + $gamePercentEn + $gamePercentFr)/3);

        $child_id = $_GET['child_id'] ?? '';
        $lang = $_GET['lang'] ?? 'ar';

        $details = $this->gameModel->getAllProgress($child_id, $lang);

        require_once '../app/views/learning/game_details.php';
    }
}
?>
