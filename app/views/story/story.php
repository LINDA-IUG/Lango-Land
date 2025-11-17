<?php
// افترض أن $child و $story موجودين من Controller
?>
<div class="story-container">
    <h2>مرحبا <?= htmlspecialchars($child['child_name']) ?></h2>
    
    <!-- فيديو القصة -->
    <video width="640" height="360" controls>
        <source src="<?= $story['video'] ?>" type="video/mp4">
        متصفحك لا يدعم عرض الفيديو.
    </video>

    <!-- زر تحميل الكتاب -->
    <div class="download-book">
        <a href="<?= $story['pdf'] ?>" target="_blank" class="btn-download">تحميل الكتاب</a>
    </div>

    <!-- الصوتيات - مربعات الحروف -->
    <div class="letters-grid">
        <?php foreach ($story['letters'] as $letter): ?>
            <div class="letter-card" data-letter="<?= $letter ?>">
                <img src="/public/assets/letters/<?= $letter ?>.png" alt="<?= $letter ?>" />
                <button class="play-sound" data-sound="/public/assets/sounds/<?= $letter ?>.mp3">▶️</button>
                <div class="answer-options" style="display:none;">
                    <?php foreach ($story['letters'] as $opt): ?>
                        <button class="answer-btn" data-answer="<?= $opt ?>"><?= $opt ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="feedback"></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const childId = "<?= $child['child_id'] ?>";

    document.querySelectorAll('.play-sound').forEach(btn => {
        btn.addEventListener('click', function() {
            const audio = new Audio(this.dataset.sound);
            audio.play();

            // إظهار خيارات الإجابة بعد انتهاء الصوت
            audio.onended = () => {
                const card = this.closest('.letter-card');
                const options = card.querySelector('.answer-options');
                options.style.display = 'block';
            };
        });
    });

    document.querySelectorAll('.answer-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.letter-card');
            const selected = this.dataset.answer;
            const correct = card.dataset.letter;

            const feedback = card.querySelector('.feedback');

            if (selected === correct) {
                feedback.textContent = '✅ صح!';
                feedback.style.color = 'green';
                sendProgress(childId, correct, 1);
            } else {
                feedback.textContent = '❌ خطأ!';
                feedback.style.color = 'red';
                sendProgress(childId, correct, 0);
            }

            // إخفاء الخيارات بعد الاختيار
            card.querySelector('.answer-options').style.display = 'none';
        });
    });

    function sendProgress(childId, letter, correct) {
        fetch('index.php?controller=learning&action=saveProgress', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `child_id=${childId}&letter=${letter}&correct=${correct}`
        }).then(res => res.json()).then(data => {
            console.log(data);
        });
    }
});
</script>

<style>
.story-container { max-width: 700px; margin: 20px auto; font-family: 'Cairo', sans-serif; }
.download-book { margin: 10px 0; }
.btn-download { padding: 8px 15px; background: #7D4BC0; color: #fff; text-decoration: none; border-radius: 5px; }
.letters-grid { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
.letter-card { width: 100px; text-align: center; padding: 10px; border: 1px solid #ccc; border-radius: 8px; }
.letter-card img { width: 60px; height: 60px; }
.answer-options { margin-top: 5px; }
.answer-btn { margin: 2px; padding: 5px 8px; border-radius: 4px; border: 1px solid #333; cursor: pointer; }
.feedback { margin-top: 5px; font-weight: bold; }
</style>
