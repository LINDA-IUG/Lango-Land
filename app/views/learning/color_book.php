<?php
$title = 'كتاب التلوين';
$css_file = 'story_detail';

$lang_code = $_GET['lang'] ?? 'ar';
$lang_file = "../app/lang/{$lang_code}.php";

// تحميل ملف اللغة
if (file_exists($lang_file)) {
    $lang = require $lang_file;
} else {
    $lang = require "../app/lang/ar.php";
}

require_once '../app/views/layouts/header.php';

// رابط الكتاب
$color_book_pdf = 'assets\pdf\coloring book.pdf';

$mascotImage = match ($lang_code) {
    'ar' => 'images/charachter/welcome_ar.png',
    'en' => 'images/charachter/welcome_en.png',
    'fr' => 'images/charachter/welcome_fr.png',
    default => 'images/charachter/welcome_ar.png'
};
?>


<!-- Overlay Blur Effects -->
<div class="my-kids-overlay-1"></div>
<div class="my-kids-overlay-2"></div>
<div class="my-kids-overlay-3"></div>
<div class="my-kids-overlay-4"></div>

<!-- Ellipses -->
<div class="my-kids-ellipse-222"></div>
<div class="my-kids-ellipse-223"></div>
<div class="my-kids-ellipse-224"></div>
<div class="my-kids-ellipse-219"></div>

<!-- أزرار التنقل -->
<div class="parent-header-buttons">
    <a href="index.php?controller=learning&action=storyDetail&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card story">
        <i class="fas fa-book-open"></i>
        <span><?= $lang['educational_story'] ?></span>
    </a>

    <a href="index.php?controller=learning&action=colorBook&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card book">
        <i class="fas fa-palette"></i>
        <span><?= $lang['coloring_book'] ?></span>
    </a>

    <a href="index.php?controller=learning&action=audio&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card audio">
        <i class="fa-solid fa-music"></i>
        <span><?= $lang['audios'] ?></span>
    </a>

    <a href="index.php?controller=game&action=index&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card game active">
        <i class="fas fa-gamepad"></i>
        <span><?= $lang['game'] ?></span>
    </a>

    <a href="index.php?controller=child&action=myKids&parent_id=1&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card list">
        <i class="fa-solid fa-reply"></i>
        <span><?= $lang['back_to_kids'] ?></span>
    </a>
</div>

<!-- Book / PDF Section -->
<div class="story-container" style="margin-top: 50px;">

    <h1 style="text-align:center;"><?= $lang['coloring_book'] ?></h1>

    <div class="pdf-mascot-wrapper">

        <!-- كتاب التلوين -->
        <iframe src="<?= $color_book_pdf ?>#page=1" 
                class="pdf-preview">
        </iframe>

        <!-- الشخصية حسب اللغة -->
        <div class="welcome-character-small">
            <img src="<?= $mascotImage ?>" alt="Mascot">
        </div>

    </div>

    <!-- زر التحميل -->
    <a href="<?= $color_book_pdf ?>" target="_blank" id="downloadBook" class="btn-card download-card">
        <i class="fas fa-download"></i>
        <span><?= $lang['download_book'] ?></span>
    </a>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const downloadBtn = document.getElementById('downloadBook');
    const childId = <?= $child['child_id'] ?? 0 ?>; // رقم الطفل
    const bookId = 1; // يمكنك تغيير رقم الكتاب حسب الحاجة

    downloadBtn.addEventListener('click', function() {
        fetch('index.php?controller=learning&action=markBookDownloaded', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ child_id: childId, book_id: bookId })
        })
        .then(response => response.json())
        .then(data => {
            console.log('تم تسجيل تحميل الكتاب:', data);
        })
        .catch(err => console.error('خطأ في تسجيل التحميل:', err));
    });
});
</script>


<?php
// Footer
$footer_path = __DIR__ . '/../layouts/footer.php';
if (file_exists($footer_path)) {
    require_once($footer_path);
} else {
    echo "<footer>Footer غير موجود</footer>";
}

?>
<style>
    /* صف PDF + الشخصية */
.pdf-mascot-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
    margin-top: 20px;
}

/* حجم عرض PDF */
.pdf-preview {
   width: 800px;
    max-width: 100%;
    border-radius: 16px;
}

/* الشخصية */
.welcome-character-small {
    width: 200px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.welcome-character-small img {
    width: 100%;
    height: auto;
    animation: float 2s infinite ease-in-out;
}

/* حركة لطيفة */
@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* زر التحميل */
.btn-card.download-card {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 25px;
    padding: 12px 20px;
    background: var(--gradient);
    color: #fff;
    border-radius: 14px;
    font-weight: bold;
    font-size: 1.1rem;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.btn-card.download-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-hover);
}

</style>