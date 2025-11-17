<?php
$title = 'لوحة تحكم الطفل';
$css_file = 'dashboard';
require_once '../app/views/layouts/header.php';
$parent_id = $_GET['parent_id'] ?? null;
// اللعبة: آخر حرف/سؤال محلول لكل لغة
$lastGameAr = $this->learningModel->getLastGameLetter($child_id, 'ar');
$lastGameEn = $this->learningModel->getLastGameLetter($child_id, 'en');
$lastGameFr = $this->learningModel->getLastGameLetter($child_id, 'fr');

// عدد الأسئلة المحلولة لكل لغة (لا نعرضه في الكارت، ممكن للـ modal)
$solvedGameAr = $this->learningModel->getGameCountByLang($child_id, 'ar');
$solvedGameEn = $this->learningModel->getGameCountByLang($child_id, 'en');
$solvedGameFr = $this->learningModel->getGameCountByLang($child_id, 'fr');

?>

<div class="dashboard-container">
    <h1 class="welcome-message">مرحباً <?php echo htmlspecialchars($child['child_name'] ?? ''); ?>! 👋</h1>

    <div class="child-info">
        <p>مرحبًا بك في منطقة التعلم! 🎉</p>
        <p>هنا يمكنك متابعة تقدمك ومشاهدة الإنجازات الخاصة بك.</p>
    </div>

    <!-- عرض المستوى -->
    <div class="stat-card" style="margin-bottom:20px;">
        <div class="stat-icon"><i class="fas fa-star"></i></div>
        <div class="stat-info">
            <h3>المستوى الحالي</h3>
            <p class="stat-number"><?php echo $level; ?></p>
            <p>عدد النقاط: <?php echo $totalXP ?? 0; ?></p>
        </div>
    </div>

    <div class="child-stats">
        <!-- القصص -->
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-video"></i></div>
            <div class="stat-info">
                <h3>القصص المشاهدة</h3>
                <p class="stat-number"><?php echo $storyPercent ?? 0; ?>%</p>
                <button class="btn btn-link" onclick="showDetails('story')" class="btn btn-primary">عرض التفاصيل</button>
            </div>
        </div>

        <!-- الكتب -->
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-book"></i></div>
            <div class="stat-info">
                <h3>الكتب المحمّلة</h3>
                <p class="stat-number"><?php echo $bookPercent ?? 0; ?>%</p>
                <button class="btn btn-link" onclick="showDetails('books')">عرض التفاصيل</button>
            </div>
        </div>

        <!-- الصوتيات -->
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-headphones"></i></div>
            <div class="stat-info">
                <h3>الصوتيات</h3>
                <p class="stat-number"><?php echo $audioPercent ?? 0; ?>%</p>
                
                <button class="btn btn-link" onclick="showDetails('audio')">عرض التفاصيل</button>
            </div>
        </div>
<!-- اللعبة -->
<div class="stat-card">
    <div class="stat-icon"><i class="fas fa-gamepad"></i></div>
    <div class="stat-info">
        <h3>اللعبة</h3>
<p class="stat-number"><?= $gamePercentOverall?>%</p>
        
        <button class="btn btn-link" onclick="showDetails('game')">عرض التفاصيل</button>
    </div>
</div>


    <!-- Modal details -->
    <div id="detailModal" class="detail-modal" style="display:none;">
        <div class="detail-modal-inner">
            <button class="modal-close" onclick="closeModal()">✕</button>
            <div id="detailContent"></div>
        </div>
    </div>
</div>

<style>
/* كروت ونسب */
.dashboard-container { max-width:1100px; margin:20px auto; padding:20px; }
.child-stats { display:grid; grid-template-columns: repeat(auto-fit,minmax(240px,1fr)); gap:18px; margin-top:18px; }
.stat-card { background:#fff; border-radius:12px; padding:16px; box-shadow:0 8px 20px rgba(0,0,0,0.06); display:flex; gap:12px; align-items:center; }
.stat-icon { font-size:28px; color:var(--primary-purple); width:48px; height:48px; display:flex; align-items:center; justify-content:center; }
.stat-info h3 { margin:0 0 6px 0; font-size:16px; }
.stat-number { font-size:20px; font-weight:700; color:var(--primary-purple); margin:8px 0; }

/* modal */
.detail-modal { position:fixed; inset:0; background:rgba(0,0,0,0.45); display:flex; align-items:center; justify-content:center; z-index:9999; }
.detail-modal-inner { width:90%; max-width:720px; background:#fff; padding:20px; border-radius:12px; position:relative; box-shadow:0 20px 40px rgba(0,0,0,0.2); }
.modal-close { position:absolute; right:12px; top:12px; border:none; background:transparent; font-size:18px; cursor:pointer; }
.btn-link { background:none; border:none; color:var(--primary-purple); cursor:pointer; text-decoration:underline; padding:0; }
</style>

<script>
function showDetails(section) {
    let content = '';
    if (section === 'story') {
        content += '<h2>تفاصيل القصص</h2>';
        content += '<p>ثواني القصة 1: <?= $story1Seconds ?? 0 ?> ثانية</p>';
        content += '<p>القصص المكتملة: <?= ($storiesCompleted ?? 0) ?> من <?= ($totalStories ?? 1) ?></p>';
    } else if (section === 'books') {
        content += '<h2>تفاصيل الكتب</h2>';
        content += '<p>كتب محمّلة: <?= ($booksDownloaded ?? 0) ?></p>';
    } else if (section === 'audio') {
        content += '<h2>تفاصيل الصوتيات</h2>';
        content += '<p>AR: <?= htmlspecialchars(implode(" , ", array_map(fn($r)=>$r["letter"], $audioListAr ?? []))) ?></p>';
        content += '<p>EN: <?= htmlspecialchars(implode(" , ", array_map(fn($r)=>$r["letter"], $audioListEn ?? []))) ?></p>';
        content += '<p>FR: <?= htmlspecialchars(implode(" , ", array_map(fn($r)=>$r["letter"], $audioListFr ?? []))) ?></p>';
    } else if (section === 'game') {
    content += '<h2>تفاصيل اللعبة</h2>';
    content += '<p>AR: <?php echo implode(" , ", $gameListAr ?? []); ?></p>';
    content += '<p>EN: <?php echo implode(" , ", $gameListEn ?? []); ?></p>';
    content += '<p>FR: <?php echo implode(" , ", $gameListFr ?? []); ?></p>';
}


    document.getElementById('detailContent').innerHTML = content;
    document.getElementById('detailModal').style.display = 'flex';
}


function closeModal() {
    document.getElementById('detailModal').style.display = 'none';
}
</script>
    <div class="actions">
        <a href="index.php?controller=child&action=myKids&parent_id=<?php echo $parent_id; ?>" class="btn btn-secondary">
            العودة لأطفالي
        </a>
        
        <a href="index.php?controller=auth&action=logout" class="btn btn-primary">
            <i class="fas fa-sign-out-alt"></i>
            تسجيل الخروج
        </a>
    </div>
</body>
</html>
