<?php
$title = 'اللعبة التعليمية';
$css_file = 'story_detail';
$lang_code = $_GET['lang'] ?? 'ar';
$child_id = $_GET['child_id'] ?? 0;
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

<!-- Overlay & Ellipses -->
<div class="my-kids-overlay-1"></div>
<div class="my-kids-overlay-2"></div>
<div class="my-kids-overlay-3"></div>
<div class="my-kids-overlay-4"></div>
<div class="my-kids-ellipse-222"></div>
<div class="my-kids-ellipse-223"></div>
<div class="my-kids-ellipse-224"></div>
<div class="my-kids-ellipse-219"></div>

<!-- أزرار اللغة -->
<div class="language-switch">
<?php
$currentUrl = strtok($_SERVER["REQUEST_URI"], '?');
$query = $_GET;
unset($query['lang']);
$baseUrl = $currentUrl . (count($query) ? '?' . http_build_query($query) . '&' : '?');
// اللغة الحالية من الرابط
$currentLang = $lang_code;

// تحديد الصورة حسب اللغة
$mascotImage = match ($currentLang) {
    'ar' => 'images/question_ar.png',
    'en' => 'images/question_en.png',
    'fr' => 'images/question_fr.png',
    default => 'images/question_ar.png'
};

?>
<a href="<?= $baseUrl ?>lang=ar" class="lang <?= $lang_code=='ar'?'active':'' ?>">🇸🇦 عربي</a>
<a href="<?= $baseUrl ?>lang=en" class="lang <?= $lang_code=='en'?'active':'' ?>">🇬🇧 English</a>
<a href="<?= $baseUrl ?>lang=fr" class="lang <?= $lang_code=='fr'?'active':'' ?>">🇫🇷 Français</a>
</div>

<!-- أزرار التنقل -->
<div class="parent-header-buttons">
    <a href="index.php?controller=learning&action=storyDetail&child_id=<?= $child_id ?>&lang=<?= $lang_code ?>" class="parent-nav-card story">
        <i class="fas fa-book-open"></i>
        <span><?= $lang['educational_story'] ?></span>
    </a>
    <a href="index.php?controller=learning&action=colorBook&child_id=<?= $child_id ?>&lang=<?= $lang_code ?>" class="parent-nav-card book">
        <i class="fas fa-palette"></i>
        <span><?= $lang['coloring_book'] ?></span>
    </a>
    <a href="index.php?controller=learning&action=audio&child_id=<?= $child_id ?>&lang=<?= $lang_code ?>" class="parent-nav-card audio">
        <i class="fa-solid fa-music"></i>
        <span><?= $lang['audios'] ?></span>
    </a>
    <a href="index.php?controller=game&action=index&child_id=<?= $child_id ?>&lang=<?= $lang_code ?>" class="parent-nav-card game active">
        <i class="fas fa-gamepad"></i>
        <span><?= $lang['game'] ?></span>
    </a>
    <a href="index.php?controller=child&action=myKids&parent_id=1&child_id=<?= $child_id ?>&lang=<?= $lang_code ?>" class="parent-nav-card list">
        <i class="fa-solid fa-reply"></i>
        <span><?= $lang['back_to_kids'] ?></span>
    </a>
</div>

<!-- اللعبة -->
<div class="story-container" data-child-id="<?= htmlspecialchars($child_id) ?>">

    <h1 id="gameSection"><?= $lang['game'] ?></h1>

    <!-- تخطيط اللعبة العمودي -->
    <div class="game-flex">

        <!-- 🟣 الشخصية على يسار البطاقات -->
        <div class="mascot-box game-flex1">
            <img src="<?= $mascotImage ?>" alt="Mascot">
        </div>

        <!-- بطاقات اللعبة -->
        <div class="game-container"></div>
    </div>

    <button id="gameCompleted" class="gameCompleted" style="display:none;">
        <span><?= $lang['game_Completed'] ?></span>
    </button>
</div>


<script src="https://code.responsivevoice.org/responsivevoice.js?key=7mh3euV3"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const currentLang = "<?= $lang_code ?>";
    const childId = "<?= $child_id ?>";
    const gameContainer = document.querySelector('.game-container');

const letters = [
  { letter: { ar: "أ", en: "A", fr: "A" }, word: { ar: "أسد", en: "Apple", fr: "Avion" }, image: { ar: "images/game-images/اسد.jpeg", en: "images/game-images/تفاح.jfif", fr: "images/game-images/طائرة.png" } },
  { letter: { ar: "ب", en: "B", fr: "B" }, word: { ar: "بطة", en: "Ball", fr: "Bateau" }, image: { ar: "images/game-images/بطة.jfif", en: "images/game-images/ball.jpeg", fr: "images/game-images/قارب.jpeg" } },
  { letter: { ar: "ت", en: "T", fr: "T" }, word: { ar: "تفاح", en: "Tiger", fr: "Tomate" }, image: { ar: "images/game-images/تفاح.jfif", en: "images/game-images/نمر.png", fr: "images/game-images/tomate.jpeg" } },
  { letter: { ar: "ث", en: "Th", fr: "Th" }, word: { ar: "ثعلب", en: "Thermos", fr: "Thon" }, image: { ar: "images/game-images/ثعلب.png", en: "images/game-images/thermos.jpeg", fr: "images/game-images/thon.jpeg" } },
  { letter: { ar: "ج", en: "J", fr: "J" }, word: { ar: "جمل", en: "Juice", fr: "Jardin" }, image: { ar: "images/game-images/جمل.jfif", en: "images/game-images/juice.jpeg", fr: "images/game-images/jardin.jpeg" } },
  { letter: { ar: "ح", en: "H", fr: "H" }, word: { ar: "حصان", en: "Horse", fr: "Hippopotame" }, image: { ar: "images/game-images/حصان.png", en: "images/game-images/حصان.png", fr: "images/game-images/hippopotame.jpeg" } },
  { letter: { ar: "خ", en: "K", fr: "K" }, word: { ar: "خروف", en: "Koala", fr: "Kangourou" }, image: { ar: "images/game-images/خروف.png", en: "images/game-images/koala.jpeg", fr: "images/game-images/kangourou.jpeg" } },
  { letter: { ar: "د", en: "D", fr: "D" }, word: { ar: "ديك", en: "Duck", fr: "Dauphin" }, image: { ar: "images/game-images/ديك.jfif", en: "images/game-images/بطة.jfif", fr: "images/game-images/dauphin.jpeg" } },
  { letter: { ar: "ذ", en: "Z", fr: "Z" }, word: { ar: "ذئب", en: "Zebra", fr: "Zèbre" }, image: { ar: "images/game-images/ذئب.jfif", en: "images/game-images/zebra.jpeg", fr: "images/game-images/zebra.jpeg" } },
  { letter: { ar: "ر", en: "R", fr: "R" }, word: { ar: "روبوت", en: "Robot", fr: "Robot" }, image: { ar: "images/game-images/روبوت.jfif", en: "images/game-images/روبوت.jfif", fr: "images/game-images/روبوت.jfif" } },
  { letter: { ar: "ز", en: "G", fr: "G" }, word: { ar: "زرافة", en: "Giraffe", fr: "Girafe" }, image: { ar: "images/game-images/زرافة.png", en: "images/game-images/زرافة.png", fr: "images/game-images/زرافة.png" } },
  { letter: { ar: "س", en: "S", fr: "S" }, word: { ar: "سمكة", en: "Sun", fr: "Soleil" }, image: { ar: "images/game-images/سمكة.png", en: "images/game-images/sun.jpeg", fr: "images/game-images/sun.jpeg" } },
  { letter: { ar: "ش", en: "Sh", fr: "Ch" }, word: { ar: "شمعة", en: "Shark", fr: "Chat" }, image: { ar: "images/game-images/شمعة.png", en: "images/game-images/سمكة.png", fr: "images/game-images/قطة.png" } },
  { letter: { ar: "ص", en: "C", fr: "C" }, word: { ar: "صقر", en: "Cat", fr: "Cygne" }, image: { ar: "images/game-images/صقر.png", en: "images/game-images/قطة.png", fr: "images/game-images/بطة.jfif" } },
  { letter: { ar: "ض", en: "F", fr: "F" }, word: { ar: "ضفدع", en: "Frog", fr: "Fraise" }, image: { ar: "images/game-images/ضفدع.png", en: "images/game-images/ضفدع.png", fr: "images/game-images/fraise.jpeg" } },
  { letter: { ar: "ط", en: "P", fr: "P" }, word: { ar: "طائرة", en: "Plane", fr: "Poule" }, image: { ar: "images/game-images/طائرة.png", en: "images/game-images/طائرة.png", fr: "images/game-images/poule.jpeg" } },
  { letter: { ar: "ظ", en: "E", fr: "É" }, word: { ar: "ظرف", en: "Envelope", fr: "Éléphant" }, image: { ar: "images/game-images/ظرف.png", en: "images/game-images/ظرف.png", fr: "images/game-images/فيل.jfif" } },
  { letter: { ar: "ع", en: "B", fr: "O" }, word: { ar: "عصفور", en: "Bird", fr: "Oiseau" }, image: { ar: "images/game-images/عصفور.jfif", en: "images/game-images/عصفور.jfif", fr: "images/game-images/عصفور.jfif" } },
  { letter: { ar: "غ", en: "D", fr: "C" }, word: { ar: "غزال", en: "Deer", fr: "Cerf" }, image: { ar: "images/game-images/غزال.jfif", en: "images/game-images/غزال.jfif", fr: "images/game-images/cerf.jpeg" } },
  { letter: { ar: "ف", en: "E", fr: "É" }, word: { ar: "فيل", en: "Elephant", fr: "Éléphant" }, image: { ar: "images/game-images/فيل.jfif", en: "images/game-images/فيل.jfif", fr: "images/game-images/فيل.jfif" } },
  { letter: { ar: "ق", en: "C", fr: "C" }, word: { ar: "قطة", en: "Cat", fr: "Chat" }, image: { ar: "images/game-images/قطة.png", en: "images/game-images/قطة.png", fr: "images/game-images/قطة.png" } },
  { letter: { ar: "ك", en: "W", fr: "M" }, word: { ar: "كلب", en: "dog", fr: "chien" }, image: { ar: "images/game-images/كلب.png", en: "images/game-images/كلب.png", fr: "images/game-images/كلب.png" } },
  { letter: { ar: "ل", en: "L", fr: "C" }, word: { ar: "ليمون", en: "Lemon", fr: "Citron" }, image: { ar: "images/game-images/ليمون.png", en: "images/game-images/ليمون.png", fr: "images/game-images/ليمون.png" } },
  { letter: { ar: "م", en: "B", fr: "B" }, word: { ar: "موز", en: "Banana", fr: "Banane" }, image: { ar: "images/game-images/موز.png", en: "images/game-images/موز.png", fr: "images/game-images/موز.png" } },
  { letter: { ar: "ن", en: "T", fr: "T" }, word: { ar: "نمر", en: "Tiger", fr: "Tigre" }, image: { ar: "images/game-images/نمر.png", en: "images/game-images/نمر.png", fr: "images/game-images/نمر.png" } },
  { letter: { ar: "هـ", en: "H", fr: "H" }, word: { ar: "هدهد", en: "Hoopoe", fr: "Huppe" }, image: { ar: "images/game-images/هدهد.png", en: "images/game-images/هدهد.png", fr: "images/game-images/هدهد.png" } },
  { letter: { ar: "و", en: "R", fr: "R" }, word: { ar: "وردة", en: "Rose", fr: "Rose" }, image: { ar: "images/game-images/وردة.png", en: "images/game-images/وردة.png", fr: "images/game-images/وردة.png" } },
  { letter: { ar: "ي", en: "P", fr: "C" }, word: { ar: "يقطين", en: "Pumpkin", fr: "Citrouille" }, image: { ar: "images/game-images/يقطين.jfif", en: "images/game-images/يقطين.jfif", fr: "images/game-images/يقطين.jfif" } }
];


    let lastUnlockedIndex = 0;

    letters.forEach((item, index) => {
        const container = document.createElement('div');
        container.classList.add('game-item');
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.alignItems = 'center';
        container.style.marginBottom = '30px';

        const img = document.createElement('img');
        img.src = item.image[currentLang];
        img.alt = item.word[currentLang];
        img.style.width = "160px";
        img.style.height = "160px";
        img.style.borderRadius = "50%";
        img.style.objectFit = "cover";
        container.appendChild(img);

        const question = document.createElement('p');
        question.classList.add('game-question');
         question.textContent = currentLang==='ar'?`أي كلمة تبدأ بحرف ${item.letter.ar} ؟`
                                : currentLang==='en'?` ؟ ${item.letter.en}أي كلمة تبدأ بحرف    `
                                : ` ؟${item.letter.fr} أي كلمة تبدأ بحرف  `;
        question.dir = currentLang==='ar'?'rtl':'ltr';
        container.appendChild(question);

        const optionsContainer = document.createElement('div');
        optionsContainer.classList.add('game-options');
        optionsContainer.style.display = 'flex';
        optionsContainer.style.gap = '10px';

        const correctBtn = document.createElement('button');
        correctBtn.classList.add('game-option');
        correctBtn.dataset.correct = "true";
        correctBtn.textContent = item.word[currentLang];
        optionsContainer.appendChild(correctBtn);

        letters.filter(l => l.word[currentLang] !== item.word[currentLang])
               .sort(()=>0.5-Math.random())
               .slice(0,2)
               .forEach(wrong=>{
                   const btn = document.createElement('button');
                   btn.classList.add('game-option');
                   btn.textContent = wrong.word[currentLang];
                   optionsContainer.appendChild(btn);
               });

        // خلط الأزرار
        for(let i=optionsContainer.children.length;i>=0;i--){
            optionsContainer.appendChild(optionsContainer.children[Math.random()*i|0]);
        }

        container.appendChild(optionsContainer);

        const result = document.createElement('div');
        result.classList.add('game-result');
        result.style.marginTop = "10px";
        container.appendChild(result);

        gameContainer.appendChild(container);

        const handleClick = function(){
            if(index !== lastUnlockedIndex){
                const hint = {
                    ar: "ارجع جاوب على سؤال الحرف السابق",
                    en: "ارجع جاوب على سؤال الحرف السابق",
                    fr: "ارجع جاوب على سؤال الحرف السابق"
                };
                responsiveVoice.speak(hint[currentLang], currentLang==='ar'?"Arabic Male":currentLang==='en'?"UK English Male":"French Female");
                return;
            }

            const isCorrect = this.dataset.correct==="true";
            result.textContent = isCorrect ? "<?= $lang['correct_answer'] ?>" : "<?= $lang['wrong_answer'] ?>";
            result.style.color = isCorrect?"green":"red";
            responsiveVoice.speak(result.textContent, currentLang==='ar'?"Arabic Female":currentLang==='en'?"UK English Female":"French Female");

            if(isCorrect){
                // إرسال التقدم للداتا بيز
                fetch('index.php?controller=game&action=saveGameProgress',{
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify({child_id:childId, question_index:index, letter:this.textContent, lang:currentLang})
                }).catch(console.error);

                lastUnlockedIndex++;
                
                if(lastUnlockedIndex === letters.length){
                    document.getElementById('gameCompleted').style.display='inline-flex';
                }
            }
        };

        container.querySelectorAll('.game-option').forEach(btn => btn.addEventListener('click', handleClick));
    });
});
</script>



<style>
/* ==============================
🎮 Game Section
============================== */
/* يحتوي الشخصية + البطاقات */
.game-flex {
    display: flex;
    justify-content: center;  /* توسيط كامل المحتوى */
    align-items: flex-start;  /* بداية من الأعلى */
    gap: 40px;                /* مسافة بين الشخصية والكروت */
    width: 100%;
    margin-top: 20px;
    padding: 10px 0;
   
}

/* صندوق الشخصية */
.mascot-box {
    width: 200px;
    flex-shrink: 0;
    position: sticky;
    top: 110px;
    display: flex;
    justify-content: center;
     direction: rtl;
}

/* صورة الشخصية */
.mascot-box img {
    width: 100%;
    max-width: 200px;
    height: auto;
}

/* بطاقات اللعبة */
.game-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-start;   /* الكروت تضل يمين */
    gap: 20px;
    max-width: 750px;              /* مساحة الكروت */
}


/* لو تريد أن تبقى الشخصية ثابتة أثناء Scroll */
.welcome-character-small {
    position: sticky;
    top: 100px; /* تقدر تغير القيمة */
}

.story-container {
    display: flex;
    flex-direction: column;      /* ترتيب العناصر: عنوان → البطاقات → زر */
    align-items: center;         /* توسيط أفقياً */
    gap: 30px;                   /* مسافة بين العنوان والبطاقات والزر */
}

/* الصندوق الأبيض الذي يحتوي البطاقات */
.game-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 4 بطاقات في الصف */
    gap: 24px;
    justify-content: center;
    align-items: stretch; /* كل البطاقة تمتد لتساوي الصف */
}

.welcome-character-small {
    width: 100px;
    height: 100px;
    margin-right: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.welcome-character-small img {
    width: 100%;
    height: auto;
    animation: float 2s infinite ease-in-out;
}

@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* البطاقة */
/* كل بطاقة */
.game-item {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: center;
    border-radius: 24px;
    padding: 16px;
    box-shadow: var(--shadow);
    height: 380px;      /* ارتفاع ثابت */
    width: 250px;       /* عرض ثابت */
    box-sizing: border-box;
    overflow: hidden;   /* يخفي أي محتوى زائد */
}

.game-item button {
    min-height: 40px;         /* جميع الأزرار بنفس الارتفاع */
    padding: 8px 12px;        /* مسافة داخلية */
    font-size: 1rem;
    flex-shrink: 0;           /* يمنع الزر من الانكماش */
    white-space: nowrap;      /* النص لا ينكسر لسطور */
}


.game-item:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-hover);
}

/* الصور */
.game-item img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--primary-purple);
    margin-bottom: 12px;
}

/* السؤال */
.game-question {
    font-weight: bold;
    color: var(--secondary-purple);
    margin-bottom: 12px;
    line-height: 1.2;
    word-break: break-word;
    overflow-wrap: break-word;
}


/* الخيارات */
.game-options {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 أزرار في الصف */
    gap: 8px;
    margin-top: auto;         /* يضع الخيارات أسفل البطاقة */
    width: 100%;              /* تمدد الخيارات داخل البطاقة بالكامل */
    box-sizing: border-box;
}


.game-option {
    height: 40px;   
    width: 70px;          
    font-size: 6px;          /* الحجم الافتراضي */
    background: var(--gradient);
    color: #fff;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: var(--shadow);
    transition: var(--transition);
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    overflow: hidden;         
    white-space: nowrap;
    padding: 0 8px;           /* مسافة داخلية للزر */
}


.game-option:hover {
    background: #FE602F;
    transform: scale(1.05);
}

/* الأزرار */
.gameCompleted,
.audioDoneBtn {
    padding: 10px 20px;
    background: var(--gray-light);
    border: 2px solid var(--white);
    border-radius: 8px;
    font-family: 'Cairo';
    font-weight: 600;
    font-size: 14px;
    color: var(--white);
    cursor: pointer;
    transition: var(--transition);
}

.gameCompleted:hover,
.audioDoneBtn:hover {
    background: var(--white);
    border: 2px solid var(--gray-light);
    color: var(--gray-light);
}

/* النتيجة */
.game-result {
    margin-top: 16px;
    font-weight: bold;
    font-size: 1.2rem;
    color: var(--primary-purple);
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

/* 📱 Responsive */

@media (max-width: 1200px) {
    .game-container {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
}

@media (max-width: 900px) {
    .game-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .game-item img {
        width: 140px;
        height: 140px;
    }

    .game-question {
        font-size: 1.1rem;
    }
}

@media (max-width: 600px) {
    .game-container {
        grid-template-columns: 1fr;
        padding: 12px;
    }

    .game-item {
        padding: 12px;
    }

    .game-item img {
        width: 120px;
        height: 120px;
    }

    .game-question {
        font-size: 1rem;
    }

    .game-option {
        font-size: 0.9rem;
        padding: 6px 4px;
    }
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



