<?php
$title = 'لوحة التعلم';
$css_file = 'story_detail';

$story['pdf'] = 'assets/pdf/color_book.pdf';
$story['video'] = 'assets/video/final.mp4';

$lang_code = $_GET['lang'] ?? 'ar';
$lang_file = "../app/lang/{$lang_code}.php";

if (file_exists($lang_file)) {
    $lang = require $lang_file;
} else {
    $lang = require "../app/lang/ar.php";
}

require_once '../app/views/layouts/header.php';
?>
<?php
$mascotImage = match ($lang_code) {
    'ar' => 'images/charachter/story_ar.png',
    'en' => 'images/charachter/story_en.png',
    'fr' => 'images/charachter/story_fr.png',
    default => 'images/mascot_ar.png'
};
?>

<div class="my-kids-overlay-1"></div>
<div class="my-kids-overlay-2"></div>
<div class="my-kids-overlay-3"></div>
<div class="my-kids-overlay-4"></div>

<div class="my-kids-ellipse-222"></div>
<div class="my-kids-ellipse-223"></div>
<div class="my-kids-ellipse-224"></div>
<div class="my-kids-ellipse-219"></div>

<div class="story-container" 
     data-child-id="<?= htmlspecialchars($child['child_id'] ?? 0) ?>" 
     data-story-id="<?= $story['id'] ?? 1 ?>">

    <div class="parent-header-buttons">
  

        <a href="#storySection" class="parent-nav-card story">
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

<a href="index.php?controller=learning&action=index&child_id=<?= $child['child_id'] ?? 0 ?>&lang=<?= $lang_code ?>" class="parent-nav-card game">
    <i class="fas fa-gamepad"></i>
    <span><?= $lang['game'] ?></span>
</a>

        <a href="http://localhost/project/public/index.php?controller=child&action=myKids&parent_id=1" class="parent-nav-card list">
            <i class="fa-solid fa-reply"></i>
            <span><?= $lang['back_to_kids'] ?></span>
        </a>
    </div>

    <h1 id="storySection"><?= $lang['educational_story'] ?></h1>
<div class="video-mascot-wrapper">
    
    <div class="video-section" 
         data-child-id="<?= htmlspecialchars($child['child_id'] ?? 0) ?>" 
         data-story-id="<?= $story['id'] ?? 1 ?>">

        <video id="learningVideo" controls>
            <source src="<?= $story['video'] ?>" type="video/mp4">
        </video>
    </div>

    <!-- 🟣 الشخصية الترحيبية -->
    <div class="welcome-character-small">
        <img src="<?= $mascotImage ?>" alt="Mascot">
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    window.addEventListener('scroll', () => {
        if (!scrollTopBtn) return;
        if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
            scrollTopBtn.style.display = "flex";
        } else {
            scrollTopBtn.style.display = "none";
        }
    });
});

const learningVideo = document.getElementById('learningVideo');
if (learningVideo) {
    let lastSent = 0;
    learningVideo.addEventListener('timeupdate', () => {
        const current = Math.floor(learningVideo.currentTime);
        if (current - lastSent >= 10) {
            lastSent = current;
            sendVideoProgress(current);
        }
    });

    learningVideo.addEventListener('ended', () => {
        sendVideoProgress(Math.floor(learningVideo.duration));
        updateProgress('story');
    });
}

function sendVideoProgress(seconds) {
    const container = document.querySelector('.story-container');
    const childId = container.dataset.childId;
    const storyId = container.dataset.storyId;

    if (!childId || childId === '0') {
        console.error('childId غير صحيح، لا يمكن حفظ التقدم');
        return;
    }

    fetch('index.php?controller=learning&action=saveVideoProgress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `child_id=${childId}&story_id=${storyId}&watched_seconds=${seconds}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            console.log(`Watched seconds updated: ${seconds}`);
        } else {
            console.error('Error saving progress:', data.message);
        }
    })
    .catch(err => console.error(err));
}


const currentLang = "<?= $lang_code ?>";

const video = document.querySelector('.video-section video');
if (video) {
    video.addEventListener('ended', () => {
        updateProgress('story');
    });
}

function updateProgress(section) {
    const childId = document.querySelector('.story-container').dataset.childId;
    if (!childId || childId === '0') return;

    fetch('index.php?controller=learning&action=saveProgress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `child_id=${childId}&section=${section}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            console.log(`تم حفظ تقدم القسم: ${section}`);
        } else {
            console.error('خطأ في الحفظ');
        }
    })
    .catch(err => console.error(err));
}
</script>
<style>
/* حاوية الفيديو + الشخصية */
.video-mascot-wrapper {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-top: 20px;
}

/* حجم الفيديو */
.video-section video {
    width: 800px;
    max-width: 100%;
    border-radius: 16px;
}

/* الشخصية الترحيبية */
.welcome-character-small {
    width: 200px;
    height: 240px;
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


</style>
