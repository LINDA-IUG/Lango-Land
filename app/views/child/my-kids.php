<?php
$title = 'صفحة أطفالي';
$css_file = 'child';
require_once '../app/views/layouts/header.php';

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

<div class="my-kids-container">
    <!-- Header Section -->
    <div class="my-kids-header">
        <h1>مرحبًا بك في صفحة أطفالك</h1>
        <div class="my-kids-subtitle">هنا تقدر تتابع تقدّم أطفالك في تعلم اللغات، تشوف مستواهم، وتدير حساباتهم بسهولة.</div>
    </div>
    
    <!-- Cards Section -->
    <div class="my-kids-cards">
        <?php if (empty($children)): ?>
            <div class="no-children">
                <h3>لا يوجد أطفال مسجلين بعد! 🎈</h3>
                <p>لم يتم إضافة أي أطفال إلى حسابك بعد. يمكنك إضافة طفلك الآن للبدء في رحلة التعلم.</p>
                <a href="index.php?controller=child&action=add&parent_id=<?php echo $parent_id; ?>" class="btn">
                    <i class="fas fa-plus"></i>
                    إضافة طفل جديد
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($children as $index => $child): ?>
                <div class="child-card">
                    <div class="child-card-bg"></div>
                    
                    <!-- Card Content -->
                    <div class="child-card-content">
                        <div class="child-avatar" style="margin-top: 15px;">
                            <img src="<?php echo $child['photo'] ? '../public/' . $child['photo'] : '../public/images/Picture2.png'; ?>" alt="صورة <?php echo $child['child_name']; ?>">
                        </div>
                        <div class="child-info"style="margin-bottom: 12px;">
                            <div class="child-name"><?php echo $child['child_name']; ?></div>
                        <a href="index.php?controller=child&action=dashboard&child_id=<?= $child['child_id'] ?>&lang=<?= $child['language'] ?>&parent_id=<?php echo $parent_id; ?>" class="progress-button">
                          <div class="button-icon">
                              <i class="fas fa-chart-line"></i>
                          </div>
                          <div class="button-text">متابعة التقدّم</div>
                        </a>
                        <a href="index.php?controller=learning&action=storyDetail&child_id=<?php echo $child['child_id']; ?>&lang=<?php echo $child['language']; ?>" class="progress-button">
    <div class="button-icon">
        <i class="fas fa-chart-line"></i>
    </div>
    <div class="button-text">ابدأ التعلم</div>
</a>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <a href="index.php?controller=parent&action=guide&parent_id=<?php echo $parent_id; ?>" class="child-back-button">
        <i class="fas fa-arrow-right"></i>
        رجوع
    </a>
</div>

<script>
// تأثيرات إضافية للصفحة
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.child-card');
    
    cards.forEach((card, index) => {
        // تأثير عند التمرير
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
        
        // تأثير النقر
        card.addEventListener('click', function() {
            const childName = this.querySelector('.child-name').textContent;
            showMessage(`تم اختيار ${childName}`, 'success');
        });
    });
});

function showMessage(message, type) {
    // دالة لعرض الرسائل (موجودة في main.js)
    if (typeof window.showMessage === 'function') {
        window.showMessage(message, type);
    } else {
        alert(message);
    }
}
</script>

</body>
</html>