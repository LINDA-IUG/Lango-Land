<?php
$title = 'تعرف علينا!';
$css_file = 'child';
require_once '../app/views/layouts/header.php';
?>

<!-- Overlay Blur Effects -->
<div class="choose-overlay-1"></div>
<div class="choose-overlay-2"></div>
<div class="choose-overlay-3"></div>

<!-- Ellipses -->
<div class="choose-ellipse-219"></div>
<div class="choose-ellipse-224"></div>
<div class="choose-ellipse-222"></div>
<div class="choose-ellipse-223"></div>

<div class="choose-container">
    <!-- Header Section -->
    <div class="choose-header">
        <h1>هاي 👋، يلا نتعرف عليك!</h1>
        <div class="choose-subtitle">اضغط على صورتك أو اسمك تحت علشان تدخل لحسابك</div>
    </div>
    
    <!-- Cards Section -->
    <div class="choose-cards">
        <?php if (empty($children)): ?>
            <div class="choose-no-children">
                <h3>لا يوجد أطفال مسجلين بعد! 🎈</h3>
                <p>لم يتم إضافة أي أطفال إلى حسابك بعد. يمكنك إضافة طفلك الآن للبدء في رحلة التعلم.</p>
                <a href="index.php?controller=child&action=add&parent_id=<?php echo $parent_id; ?>" class="choose-add-child-btn">
                    <i class="fas fa-plus"></i>
                    إضافة طفل جديد
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($children as $index => $child): ?>
                <!-- Child Card -->
                <div class="choose-child-card card-<?php echo ($index % 3) + 1; ?>" 
                     data-child="<?php echo $child['child_name']; ?>" 
                     data-child-id="<?php echo $child['child_id']; ?>">
                    <div class="choose-card-bg"></div>
                    
                    <!-- Selection Indicator -->
                    <div class="selection-indicator">
                        <i class="fas fa-check"></i>
                    </div>
                    
                    <!-- Card Content -->
                    <div class="choose-card-content">
                        <div class="choose-child-avatar">
                            <img src="<?php echo $child['photo'] ? '../public/' . $child['photo'] : '../public/images/Picture2.png'; ?>" 
                                 alt="صورة <?php echo $child['child_name']; ?>">
                        </div>
                        <div class="choose-child-info">
                            <div class="choose-child-name"><?php echo $child['child_name']; ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Buttons Section -->
    <div class="choose-buttons">
        <a href="index.php?controller=userType&action=index&parent_id=<?php echo $parent_id; ?>" class="choose-back-button">
            <i class="fas fa-arrow-right"></i>
            أرجع
        </a>
        <button class="choose-ready-button" id="readyButton" disabled>
            <i class="fas fa-check"></i>
            جاهز!
        </button>
    </div>
</div>

<script>
// اختيار الطفل
let selectedChild = null;
let selectedChildId = null;
const cards = document.querySelectorAll('.choose-child-card');
const readyButton = document.getElementById('readyButton');

cards.forEach(card => {
    card.addEventListener('click', function() {
        // إزالة التحديد من جميع البطاقات
        cards.forEach(c => c.classList.remove('selected'));
        
        // إضافة التحديد للبطاقة المختارة
        this.classList.add('selected');
        
        // حفظ الطفل المختار
        selectedChild = this.getAttribute('data-child');
        selectedChildId = this.getAttribute('data-child-id');
        
        // تفعيل زر جاهز
        readyButton.disabled = false;
        
        // تأثير النبض
        this.style.animation = 'pulse-selected 2s ease-in-out';
        
        // إظهار رسالة تأكيد
        showSelectionMessage(selectedChild);
    });
    
    card.addEventListener('mouseenter', function() {
        if (!this.classList.contains('selected')) {
            this.style.transform = 'translateY(-10px)';
        }
    });
    
    card.addEventListener('mouseleave', function() {
        if (!this.classList.contains('selected')) {
            this.style.transform = 'translateY(0)';
        }
    });
});

// زر جاهز
readyButton.addEventListener('click', function() {
    if (selectedChild && selectedChildId) {
        // إظهار رسالة تحميل
        showLoadingMessage(selectedChild);
        
        // الانتقال إلى لوحة تحكم الطفل بعد ثانيتين
        setTimeout(() => {
            window.location.href = `index.php?controller=child&action=dashboard&child_id=${selectedChildId}`;
        }, 2000);
    }
});

// زر الرجوع
document.querySelector('.choose-back-button').addEventListener('click', function(e) {
    if (selectedChild && !confirm('هل تريد الرجوع إلى الصفحة السابقة؟ سيتم إلغاء اختيارك الحالي.')) {
        e.preventDefault();
    }
});

// دوال المساعدة
function showSelectionMessage(childName) {
    // يمكنك استخدام مكتبة Toast أو إنشاء رسالة مخصصة
    if (typeof showMessage === 'function') {
        showMessage(`تم اختيار ${childName}!` + ' ✅', 'success');
    } else {
        // رسالة بسيطة إذا لم تكن الدالة موجودة
        const message = document.createElement('div');
        message.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary-purple);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        `;
        message.textContent = `تم اختيار ${childName}! ✅`;
        document.body.appendChild(message);
        
        setTimeout(() => {
            message.remove();
        }, 3000);
    }
}

function showLoadingMessage(childName) {
    const loading = document.createElement('div');
    loading.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        color: white;
        font-size: 20px;
    `;
    loading.innerHTML = `
        <div class="spinner" style="
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255,255,255,0.3);
            border-top: 5px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        "></div>
        <p>جاري تحميل حساب ${childName}...</p>
    `;
    document.body.appendChild(loading);
}

// تأثيرات تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.choose-child-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// إضافة أنيميشن للسبينر
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>

</body>
</html>