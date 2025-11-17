<?php
class GameModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // حفظ تقدم اللعبة
  
    public function saveGameProgress($child_id, $question_index, $letter, $lang = 'ar'){
        $stmt = $this->db->prepare("
            INSERT INTO game_progress (child_id, question_index, letter, lang, created_at)
            VALUES (:child_id, :question_index, :letter, :lang, NOW())
            ON DUPLICATE KEY UPDATE 
            letter = :letter2,
            lang = :lang2,
            created_at = NOW()
    ");

    return $stmt->execute([
        ':child_id' => $child_id,
        ':question_index' => $question_index,
        ':letter' => $letter,
        ':letter2' => $letter,
        ':lang' => $lang,
        ':lang2' => $lang
    ]);
}

    // جلب آخر تقدم
    public function getLastGameProgress($child_id, $lang)
    {
        $stmt = $this->db->prepare("
            SELECT question_index, letter 
            FROM game_progress 
            WHERE child_id = :child_id AND lang = :lang
            ORDER BY question_index DESC
            LIMIT 1
        ");
        $stmt->execute([
            ':child_id' => $child_id,
            ':lang' => $lang
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // عدد الأسئلة المحلولة
    public function getSolvedCount($child_id, $lang)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM game_progress
            WHERE child_id = :child_id AND lang = :lang
        ");
        $stmt->execute([
            ':child_id' => $child_id,
            ':lang' => $lang
        ]);

        return (int) $stmt->fetchColumn();
    }

    // جلب كل التقدم
    public function getAllProgress($child_id, $lang)
    {
        $stmt = $this->db->prepare("
            SELECT question_index, letter, created_at 
            FROM game_progress
            WHERE child_id = :child_id AND lang = :lang
            ORDER BY question_index ASC
        ");
        $stmt->execute([
            ':child_id' => $child_id,
            ':lang' => $lang
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
?>
