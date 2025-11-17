<?php
class ProgressModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function updateProgress($childId, $data) {
        $sql = "INSERT INTO progress_test 
                (child_id, story_watched, coloring_downloaded, audio_practiced, game_played)
                VALUES (:child_id, :story_watched, :coloring_downloaded, :audio_practiced, :game_played)
                ON DUPLICATE KEY UPDATE
                story_watched = :story_watched,
                coloring_downloaded = :coloring_downloaded,
                audio_practiced = :audio_practiced,
                game_played = :game_played";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':child_id' => $childId,
            ':story_watched' => $data['story_watched'] ?? 0,
            ':coloring_downloaded' => $data['coloring_downloaded'] ?? 0,
            ':audio_practiced' => $data['audio_practiced'] ?? 0,
            ':game_played' => $data['game_played'] ?? 0
        ]);

        return $stmt->rowCount();
    }

    public function getProgress($childId) {
        $stmt = $this->db->prepare("SELECT * FROM progress_test WHERE child_id = :child_id");
        $stmt->execute([':child_id' => $childId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
