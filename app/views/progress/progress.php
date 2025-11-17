<?php
$title = 'تقدم الطفل';
$css_file = 'progress';
require_once '../layouts/header.php';
?>

<div class="progress-container">
    <h1>تقدم الطفل: <?= htmlspecialchars($child['child_name'] ?? 'غير معروف') ?></h1>
    <div class="progress-details">
        <p>القصة التعليمية: <?= $progress['story_watched'] ? '✅ مكتمل' : '⏳ غير مكتمل' ?></p>
        <p>كتاب التلوين: <?= $progress['coloring_downloaded'] ? '✅ تم التحميل' : '⏳ لم يُحمل' ?></p>
        <p>الصوتيات: <?= $progress['audio_practiced'] ? '✅ تمت الممارسة' : '⏳ لم تُمارس' ?></p>
        <p>اللعبة: <?= $progress['game_completed'] ? '✅ مكتملة' : '⏳ غير مكتملة' ?></p>
        <p>آخر تحديث: <?= $progress['updated_at'] ?? 'غير متوفر' ?></p>
    </div>
    <a href="index.php?controller=child&action=dashboard&child_id=<?= htmlspecialchars($child['child_id']) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        العودة إلى لوحة التحكم
    </a>
</div>

<style>
.progress-container {
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    font-family: 'Cairo', sans-serif;
}
.progress-details p {
    font-size: 1.2rem;
    margin: 10px 0;
}
.btn.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--gradient);
    color: white;
    border-radius: 8px;
    text-decoration: none;
}
.btn.btn-secondary:hover {
    transform: translateY(-3px);
}
</style>

</body>
</html>