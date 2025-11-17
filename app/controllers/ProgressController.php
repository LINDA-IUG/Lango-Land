<?php
require_once __DIR__ . '/../models/ProgressModel.php';

class ProgressController {
    private $db;
    private $progressModel; // لازم يكون موجود هنا

    public function __construct($db) {
        $this->db = $db;
        $this->progressModel = new ProgressModel($db); // وتهيئته هنا
    }

    public function update($data) {
        if (!isset($data['child_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Child ID missing']);
            return;
        }

        $childId = $data['child_id'];
        $storyWatched = $data['story_watched'] ?? false;
        $coloringDownloaded = $data['coloring_downloaded'] ?? false;
        $audioPracticed = $data['audio_practiced'] ?? false;
        $gamePlayed = $data['game_played'] ?? false;

        // التأكد أن progressModel موجود قبل الاستخدام
        if (!$this->progressModel) {
            echo json_encode(['status' => 'error', 'message' => 'Progress model not initialized']);
            return;
        }

        $result = $this->progressModel->updateProgress(
            $childId, $storyWatched, $coloringDownloaded, $audioPracticed, $gamePlayed
        );

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Progress updated']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Update failed']);
        }
    }
}
