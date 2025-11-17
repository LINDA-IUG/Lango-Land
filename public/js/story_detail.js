
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.story-container');
    const childId = container?.dataset.childId || 0;

    document.querySelectorAll('.play-sound').forEach(btn => {
        btn.addEventListener('click', function() {
            const audio = new Audio(this.dataset.sound);
            audio.play();

            audio.onended = () => {
                const card = this.closest('.letter-card');
                const options = card.querySelector('.answer-options');
                options.style.display = 'flex';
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

            card.querySelector('.answer-options').style.display = 'none';
        });
    });

    function sendProgress(childId, letter, correct) {
        if(childId === 0) return;
        fetch('index.php?controller=Learning&action=saveProgress', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `child_id=${childId}&letter=${letter}&chosen=${correct}`
        }).then(res => res.json()).then(data => console.log(data));
    }



});
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById("lettersContainer");
    const childId = document.querySelector('.story-container')?.dataset.childId || 0;
    const voiceMap = { ar: "Arabic Male", en: "UK English Male", fr: "French Male" };

  const lettersMap = [
  { letter: { ar: "أ", en: "A", fr: "A" }, image: { ar: "images/letters-arabic/alif.png", en: "images/game-images/apple.jpeg", fr: "images/game-images/avion.jpeg" } },
  { letter: { ar: "ب", en: "B", fr: "B" }, image: { ar: "images/game-images/بطة.jpeg", en: "images/game-images/ball.jpeg", fr: "images/game-images/bateau.jpeg" } },
  { letter: { ar: "ت", en: "T", fr: "T" }, image: { ar: "images/game-images/تفاح.jpeg", en: "images/game-images/tiger.jpeg", fr: "images/game-images/tomate.jpeg" } },
  { letter: { ar: "ث", en: "Th", fr: "Th" }, image: { ar: "images/game-images/ثعلب.jpeg", en: "images/game-images/thermos.jpeg", fr: "images/game-images/thon.jpeg" } },
  { letter: { ar: "ج", en: "J", fr: "J" }, image: { ar: "images/game-images/جمل.jpeg", en: "images/game-images/juice.jpeg", fr: "images/game-images/jardin.jpeg" } },
  { letter: { ar: "ح", en: "H", fr: "H" }, image: { ar: "images/game-images/حصان.jpeg", en: "images/game-images/horse.jpeg", fr: "images/game-images/hippopotame.jpeg" } },
  { letter: { ar: "خ", en: "K", fr: "K" }, image: { ar: "images/game-images/خروف.jpeg", en: "images/game-images/koala.jpeg", fr: "images/game-images/kangourou.jpeg" } },
  { letter: { ar: "د", en: "D", fr: "D" }, image: { ar: "images/game-images/ديك.jpeg", en: "images/game-images/duck.jpeg", fr: "images/game-images/dauphin.jpeg" } },
  { letter: { ar: "ذ", en: "Z", fr: "Z" }, image: { ar: "images/game-images/ذئب.jpeg", en: "images/game-images/zebra.jpeg", fr: "images/game-images/zebre.jpeg" } },
  { letter: { ar: "ر", en: "R", fr: "R" }, image: { ar: "images/game-images/روبوت.jpeg", en: "images/game-images/robot.jpeg", fr: "images/game-images/robot.jpeg" } },
  { letter: { ar: "ز", en: "G", fr: "G" }, image: { ar: "images/game-images/زرافة.jpeg", en: "images/game-images/giraffe.jpeg", fr: "images/game-images/girafe.jpeg" } },
  { letter: { ar: "س", en: "S", fr: "S" }, image: { ar: "images/game-images/سمكة.jpeg", en: "images/game-images/sun.jpeg", fr: "images/game-images/soleil.jpeg" } },
  { letter: { ar: "ش", en: "Sh", fr: "Ch" }, image: { ar: "images/game-images/شمعة.jpeg", en: "images/game-images/shark.jpeg", fr: "images/game-images/chat.jpeg" } },
  { letter: { ar: "ص", en: "C", fr: "C" }, image: { ar: "images/game-images/صقر.jpeg", en: "images/game-images/cat.jpeg", fr: "images/game-images/cygne.jpeg" } },
  { letter: { ar: "ض", en: "F", fr: "F" }, image: { ar: "images/game-images/ضفدع.jpeg", en: "images/game-images/frog.jpeg", fr: "images/game-images/fraise.jpeg" } },
  { letter: { ar: "ط", en: "P", fr: "P" }, image: { ar: "images/game-images/طائرة.jpeg", en: "images/game-images/plane.jpeg", fr: "images/game-images/poule.jpeg" } },
  { letter: { ar: "ظ", en: "E", fr: "É" }, image: { ar: "images/game-images/ظرف.jpeg", en: "images/game-images/envelope.jpeg", fr: "images/game-images/elephant.jpeg" } },
  { letter: { ar: "ع", en: "B", fr: "O" }, image: { ar: "images/game-images/عصفور.jpeg", en: "images/game-images/bird.jpeg", fr: "images/game-images/oiseau.jpeg" } },
  { letter: { ar: "غ", en: "D", fr: "C" }, image: { ar: "images/game-images/غزال.jpeg", en: "images/game-images/deer.jpeg", fr: "images/game-images/cerf.jpeg" } },
  { letter: { ar: "ف", en: "E", fr: "É" }, image: { ar: "images/game-images/فيل.jpeg", en: "images/game-images/elephant.jpeg", fr: "images/game-images/elephant.jpeg" } },
  { letter: { ar: "ق", en: "C", fr: "C" }, image: { ar: "images/game-images/قطة.jpeg", en: "images/game-images/cat.jpeg", fr: "images/game-images/chat.jpeg" } },
  { letter: { ar: "ك", en: "W", fr: "M" }, image: { ar: "images/game-images/كلمة.jpeg", en: "images/game-images/word.jpeg", fr: "images/game-images/mot.jpeg" } },
  { letter: { ar: "ل", en: "L", fr: "C" }, image: { ar: "images/game-images/ليمون.jpeg", en: "images/game-images/lemon.jpeg", fr: "images/game-images/citron.jpeg" } },
  { letter: { ar: "م", en: "B", fr: "B" }, image: { ar: "images/game-images/موز.jpeg", en: "images/game-images/banana.jpeg", fr: "images/game-images/banane.jpeg" } },
  { letter: { ar: "ن", en: "T", fr: "T" }, image: { ar: "images/game-images/نمر.jpeg", en: "images/game-images/tiger.jpeg", fr: "images/game-images/tigre.jpeg" } },
  { letter: { ar: "هـ", en: "H", fr: "H" }, image: { ar: "images/game-images/هدهد.jpeg", en: "images/game-images/hoopoe.jpeg", fr: "images/game-images/huppe.jpeg" } },
  { letter: { ar: "و", en: "R", fr: "R" }, image: { ar: "images/game-images/وردة.jpeg", en: "images/game-images/rose.jpeg", fr: "images/game-images/rose.jpeg" } },
  { letter: { ar: "ي", en: "P", fr: "C" }, image: { ar: "images/game-images/يقطين.jpeg", en: "images/game-images/pumpkin.jpeg", fr: "images/game-images/citrouille.jpeg" } }
 ];


   let pronouncedLetters = 0;
const totalLetters = lettersMap.length;

function renderLetters(lang) {
    container.innerHTML = "";
    // مصفوفة ألوان متناسقة مع موقعك
    const colors = [
    "#7D4BC0", // primary-purple
    "#6B4E88", // secondary-purple
    "#5A3A99", // بنفسجي غامق أكثر
    "#4E3570", // بنفسجي غامق متوسط
    "#FE602F", // برتقالي
    "#D94E1F", // برتقالي غامق
    "#F6D052", // أصفر دافئ متوسط
    "#E5B800", // أصفر غامق
    "#C76B00", // برتقالي بني خفيف
    "#8B2CBF", // بنفسجي لامع
    "#993366", // وردي غامق
    "#CC3300", // أحمر برتقالي
    "#FF6600", // برتقالي مشرق
    "#996633", // بني غامق دافئ
    "#336699", // أزرق متوسط
    "#003366"  // أزرق داكن
];



   lettersMap.forEach(item => {
        const card = document.createElement("div");
        card.className = "letter-card";
        card.dataset.letter = item.letter[lang];

        const randomIndex = Math.floor(Math.random() * colors.length);
        card.style.backgroundColor = colors[randomIndex];
        card.style.color = "#7D4BC0";

        card.innerHTML = `
            <div class="letter-text">${item.letter[lang]}</div>
            <div class="answer-options" style="display:none;">
                <button class="answer-btn" data-answer="${item.letter[lang]}">✅ ${item.letter[lang]}</button>
                <button class="answer-btn" data-answer="wrong">❌ خطأ</button>
            </div>
            <div class="feedback"></div>
        `;

        card.addEventListener("click", () => {
            responsiveVoice.speak(item.letter[lang], voiceMap[lang]);
            pronouncedLetters++;
            if (pronouncedLetters === totalLetters) {
                sendProgress(document.querySelector('.story-container').dataset.childId, 'audio');
            }
        });

        container.appendChild(card);
    });

}


    function sendProgress(childId, letter, correct) {
        if(childId === 0) return;
        fetch('index.php?controller=Learning&action=saveProgress', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `child_id=${childId}&letter=${letter}&chosen=${correct}`
        }).then(res => res.json()).then(data => console.log(data));
    }

    // قراءة اللغة من الرابط
    function getLangFromURL() {
        const params = new URLSearchParams(window.location.search);
        const lang = params.get('lang');
        return ['ar','en','fr'].includes(lang) ? lang : 'ar';
    }

    // إنشاء البطاقات عند تحميل الصفحة
    renderLetters(getLangFromURL());

    // تغيير البطاقات عند الضغط على زر اللغة
    document.querySelectorAll('.language-switch .lang').forEach(link => {
        link.addEventListener('click', e => {
            const url = new URL(link.href);
            const newLang = url.searchParams.get('lang') || 'ar';

            // window.history.pushState({}, "", url); // تحديث الرابط
            renderLetters(newLang); // إعادة إنشاء البطاقات حسب اللغة الجديدة
        });
    });

});
