<?php
$title = 'الصوتيات';
$css_file = 'story_detail';
$lang_code = $_GET['lang'] ?? 'ar';
$lang_file = __DIR__ . "/../../../app/lang/{$lang_code}.php";

// تحميل ملف اللغة
if (file_exists($lang_file)) {
    $lang = require $lang_file;
} else {
    $lang = require __DIR__ . "/../../../app/lang/ar.php";
}

// استدعاء الهيدر (من layouts)
require_once(__DIR__ . '/../layouts/header.php');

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

<!-- أزرار اللغة -->
<div class="language-switch" style="text-align:center; margin:20px;">
<?php
$currentUrl = strtok($_SERVER["REQUEST_URI"], '?');
$query = $_GET;
unset($query['lang']);
$baseUrl = $currentUrl . (count($query) ? '?' . http_build_query($query) . '&' : '?');
?>
<a href="<?= $baseUrl ?>lang=ar" class="lang">🇸🇦 عربي</a>
<a href="<?= $baseUrl ?>lang=en" class="lang">🇬🇧 English</a>
<a href="<?= $baseUrl ?>lang=fr" class="lang">🇫🇷 Français</a>
</div>

<!-- أزرار التنقل -->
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


<!-- Audio Section -->
<h1 id="audioSection" style="text-align:center; color:var(--primary-purple); margin-bottom:30px;">
    <?= $lang['audios'] ?>
</h1>

<div class="audio-mascot-wrapper">
    <!-- كروت الصوتيات -->
    <div class="audio-container" id="audioContainer"></div>

    <!-- الشخصية الترحيبية -->
    <div id="audioMascot" class="welcome-character-small">
        <img src="" alt="Mascot">
    </div>
</div>

<script src="https://code.responsivevoice.org/responsivevoice.js?key=7mh3euV3"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById("audioContainer");
    const lang = new URLSearchParams(window.location.search).get('lang') || 'ar';
    const childId = <?= $child['child_id'] ?? 0 ?>;

    const mascotImage = {
        ar: 'images/charachter/audio_ar.png',
        en: 'images/charachter/audio_en.png',
        fr: 'images/charachter/audio_fr.png'
    };
        // وضع الصورة في الـ div الخاص بالشخصية
    const mascotDiv = document.getElementById("audioMascot");
    mascotDiv.querySelector('img').src = mascotImage[lang] || mascotImage['ar'];
    const voiceMap = {
        ar: "Arabic Male",
        en: "UK English Male",
        fr: "French Female"
    };

    // الرسالة الثابتة بالعربي لجميع اللغات
    const arabicMessage = "لا، ارجع للحرف السابق إلى الحرف ";

    const lettersMap = {
        ar: ["أ","ب","ت","ث","ج","ح","خ","د","ذ","ر","ز","س","ش","ص","ض","ط","ظ","ع","غ","ف","ق","ك","ل","م","ن","ه","و","ي"],
        en: ["A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z"],
        fr: ["A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z"]
    };

    const letters = lettersMap[lang] || lettersMap['ar'];

    const colors = [
        "#7D4BC0", "#6B4E88", "#5A3A99", "#4E3570",
        "#FE602F", "#D94E1F", "#F6D052", "#E5B800",
        "#C76B00", "#8B2CBF", "#993366", "#CC3300",
        "#FF6600", "#996633", "#336699", "#003366"
    ];

    let lastUnlockedIndex = 0;
    const heardLetters = new Set();

    letters.forEach((letter, index) => {
        const card = document.createElement("div");
        card.className = "audio-card";

        // 👉 خلفية حسب الحرف
        card.style.backgroundImage = `url('/project/public/images/card_arabic/${letter}.png')`;

        card.addEventListener("click", () => {
            if(index === lastUnlockedIndex) {
                // 🔊 ينطق الحرف الصحيح
                responsiveVoice.speak(letter, voiceMap[lang]);

                if(!heardLetters.has(index)) {
                    heardLetters.add(index);

                    // 💾 فقط الحرف الصحيح يُرسل للداتا بيز
                    fetch('index.php?controller=learning&action=saveAudioProgress', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            child_id: childId,
                            letter_index: index,
                            letter: letter,
                            lang: lang
                        })
                    })
                    .then(res => res.json())
                    .then(data => console.log("Progress saved:", data))
                    .catch(err => console.error("Error saving progress:", err));

                    // السماح للحرف التالي بعد هذا
                    if(lastUnlockedIndex < letters.length - 1) lastUnlockedIndex++;
                }

            } else if(index > lastUnlockedIndex) {
                // 🔊 الحرف الخاطئ لا يُرسل للداتا بيز
                setTimeout(() => {
                    const prevLetter = letters[lastUnlockedIndex];
                    const message = arabicMessage + prevLetter;
                    responsiveVoice.speak(message, "Arabic Male");
                }, 500);
            } else {
                // إذا ضغط على حرف قديم، ينطق فقط دون إرسال
                responsiveVoice.speak(letter, voiceMap[lang]);
            }
        });

        container.appendChild(card);
    });
});
</script>

<style>
/* Wrapper أفقي مثل شاشة القصة */
.audio-mascot-wrapper {
    display: flex;
    align-items: flex-start;   /* بداية من الأعلى */
    gap: 20px;                 /* مسافة بين الكروت والشخصية */
    justify-content: center;
    margin-top: 20px;
}
.audio-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    justify-items: center;
    margin: 20px auto;
    max-width: 900px;
}

.audio-card {
    width: 180px;
    height: 220px;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    border-radius: 12px;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

.audio-card:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-hover);
}



/* شخصية الترحيب */
.welcome-character-small {
    width: 150px;   /* حجم مناسب للشاشة */
    height: auto;
    flex-shrink: 0; /* لا تصغر عند صغر الشاشة */
    position: sticky;
    top: 100px;     /* تتحرك مع السكول عند مرور الصفحة */
}
.welcome-character-small img {
    width: 100%;
    height: auto;
}

@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* كروت الصوتيات */
.audio-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    justify-items: center;
    max-width: 900px;
}

</style>


<script>
    // JS لتحريك الشخصية مع السكول
document.addEventListener('DOMContentLoaded', () => {
    const mascotDiv = document.getElementById("audioMascot");

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        mascotDiv.style.transform = `translateY(${scrollY * 0.3}px)`; // تعديل سرعة التحريك
    });
});
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById("audioContainer");
    const lang = new URLSearchParams(window.location.search).get('lang') || 'ar';
    const voiceMap = { ar: "Arabic Male", en: "UK English Male", fr: "French Male" };

  
    // 🎨 إنشاء الكروت
    lettersMap.forEach(item => {
        const card = document.createElement("div");
        card.className = "audio-card";
        card.innerHTML = `
            <img src="${item.image[lang]}" alt="${item.letter[lang]}" class="audio-img">
            <h3 class="audio-letter">${item.letter[lang]}</h3>
        `;

        // 🗣️ تشغيل الصوت عند الضغط
        card.addEventListener("click", () => {
            responsiveVoice.speak(item.letter[lang], voiceMap[lang]);
        });

        container.appendChild(card);
    });
});
</script>

<style>
/* ============================
🎵 قسم الصوتيات
============================ */
.audio-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    justify-items: center;
    margin: 0 auto;
    max-width: 900px;
}

.audio-card {
    width: 180px;
    background: var(--gradient);
    color: #fff;
    border-radius: 16px;
    box-shadow: var(--shadow);
    text-align: center;
    padding: 20px 10px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}

.audio-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}

.audio-img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    margin-bottom: 10px;
    border-radius: 12px;
    background-color: #fff;
    padding: 5px;
}

.audio-letter {
    font-size: 1.8rem;
    font-weight: bold;
    margin: 0;
}
</style>



<script>
    
document.addEventListener('DOMContentLoaded', () => {
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    // إظهار/إخفاء الزر عند التمرير
    window.addEventListener('scroll', () => {
        if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
            scrollTopBtn.style.display = "flex";
        } else {
            scrollTopBtn.style.display = "none";
        }
    });

    // عند الضغط على الزر
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// تعريف اللغة الحالية من PHP
const currentLang = "<?= $lang_code ?>"; // ar, en, fr

</script>

<style>
.story-container {
    display: flex;
    flex-direction: column;      /* ترتيب العناصر: عنوان → البطاقات → زر */
    align-items: center;         /* توسيط أفقياً */
    gap: 30px;                   /* مسافة بين العنوان والبطاقات والزر */
}


/* أزرار اللغات */
.language-switch {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    margin: 20px auto;
    text-align: center;
    padding-top: 30px;
}

.lang {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 18px;
    height: 48px;
    min-width: 140px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-family: 'Cairo', sans-serif;
    font-weight: 700;
    font-size: 16px;
    color: var(--white);
    text-decoration: none;
    transition: var(--transition);
    background: var(--gradient);
}

/* Parent Header Buttons */
.parent-header-buttons {
    display: flex;
    flex-direction: row;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
    margin: 30px 0;
}

.parent-nav-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 180px;
    height: 120px;
    background: var(--gradient);
    border-radius: 15px;
    text-decoration: none;
    color: var(--white);
    font-family: 'Cairo';
    font-weight: 700;
    font-size: 16px;
    box-shadow: var(--shadow);
    transition: var(--transition);
    padding: 20px;
}


.parent-nav-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.parent-nav-card i {
    font-size: 24px;
    margin-bottom: 10px;
    transition: var(--transition);
}

.parent-nav-card:hover i {
    transform: scale(1.1);
}

.parent-nav-card span {
    text-align: center;
}


.story {
    background: linear-gradient(135deg, #7D4BC0 0%, #FE602F 100%);
    color: var(--white);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.story:hover {
    background: linear-gradient(135deg, #8C5CD9 0%, #FF7B42 100%);
    box-shadow: var(--shadow-hover);
    transform: translateY(-6px) scale(1.03);
}


.game {
    background: linear-gradient(135deg, #FE602F 0%, #FCD402 100%);
    color: #fffbea;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.game:hover {
    background: linear-gradient(135deg, #FF834B 0%, #FFE049 100%);
    box-shadow: var(--shadow-hover);
    transform: translateY(-6px) scale(1.03);
}

.book {
    background: linear-gradient(135deg, #6B4E88 0%, #F6D052 100%);
    color: var(--white);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.book:hover {
    background: linear-gradient(135deg, #825FA3 0%, #FBE47A 100%);
    box-shadow: var(--shadow-hover);
    transform: translateY(-6px) scale(1.03);
}


.audio {
    background: linear-gradient(135deg, #7D4BC0 0%, #FCD402 100%);
    color: var(--white);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.audio:hover {
    background: linear-gradient(135deg, #9263D8 0%, #FFE23A 100%);
    box-shadow: var(--shadow-hover);
    transform: translateY(-6px) scale(1.03);
}


.list {
    background: linear-gradient(135deg, #A3A3A3 0%, #627085 100%);
    color: var(--white);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.list:hover {
    background: linear-gradient(135deg, #B7B7B7 0%, #74839C 100%);
    box-shadow: var(--shadow-hover);
    transform: translateY(-6px) scale(1.03);
}

.parent-header-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    max-width: 727px;
}

.parent-header-section h1 {
    font-family: 'Cairo';
    font-weight: 700;
    font-size: 32px;
    line-height: 150%;
    color: var(--primary-purple);
}

.parent-header-section .subtitle {
    font-family: 'Cairo';
    font-weight: 400;
    font-size: 18px;
    line-height: 34px;
    color: var(--gray-light);
}



/* ألوان مخصصة حسب اللغة */
.lang[href*="lang=ar"] {
    background: var(--orange-gradient);
}

.lang[href*="lang=en"] {
    background: var(--gray-gradient);
}

.lang[href*="lang=fr"] {
    background: var(--gradient);
}

/* تأثير التحويم */
.lang:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
}

/* تمييز اللغة النشطة */
.lang.active {
    outline: 3px solid var(--yellow);
    transform: translateY(-2px);
} 

</style>

<!-- سكريبت اللعبة -->
<script src="https://code.responsivevoice.org/responsivevoice.js?key=7mh3euV3"></script>



