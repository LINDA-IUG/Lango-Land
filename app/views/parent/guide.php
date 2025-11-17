<?php
$title = 'دليل ولي الأمر - لوحة التحكم';
$css_file = 'parent';
require_once '../app/views/layouts/header.php';
?>
<!-- Overlay Blur Effects -->
<div class="overlay-blur-1"></div>
<div class="overlay-blur-2"></div>
<div class="overlay-blur-3"></div>
<div class="overlay-blur-4"></div>

<!-- Ellipses -->
<div class="ellipse-222"></div>
<div class="ellipse-223"></div>

<!-- Main Container -->
<div class="parent-container">
    <!-- Header Buttons -->
    <div class="parent-header-buttons">
        <a href="index.php?controller=user&action=settings&parent_id=<?php echo $parent_id; ?>" class="parent-nav-button parent-settings-button">
            <i class="fas fa-cog"></i>
            الإعدادات
        </a>
        <a href="index.php?controller=child&action=add&parent_id=<?php echo $parent_id; ?>" class="parent-nav-button parent-add-child-button">
            <i class="fas fa-plus"></i>
            إضافة طفل
        </a>
        <a href="index.php?controller=child&action=myKids&parent_id=<?php echo $parent_id; ?>" class="parent-nav-button parent-my-children-button">
            <i class="fas fa-users"></i>
            أطفالي
        </a>
        <a href="index.php?controller=auth&action=logout" class="btn btn-primary">
            <i class="fas fa-sign-out-alt"></i>
            تسجيل الخروج 
        </a>
        <a href="index.php?controller=home&action=index" class="btn btn-secondary">
            <i class="fas fa-home"></i>
            العودة للرئيسية
        </a>
    </div>
    
    <!-- Header Section -->
    <div class="parent-header-section">
        <h1>مرحباً <?php echo $parent['full_name']; ?> 👋</h1>
        <div class="subtitle">نحن هنا لمساعدتك على توفير أفضل بيئة تعليمية لطفلك. استكشف نصائحنا وإرشاداتنا لتكون شريكًا فعالًا في مغامرته التعليمية.</div>
    </div>
    
    <!-- Cards Section -->
    <div class="parent-cards-section">

        <!-- Card 1 -->
        <div class="parent-guide-card">
            <div class="parent-card-content">
                <div class="parent-card-image">
                    <img src="../public/images/guide-cards/1.jpg" alt="نصائح لاستخدام الموقع بفعالية">
                </div>
                <div class="parent-card-text">
                    <div class="parent-card-title">نصائح لاستخدام الموقع بفعالية</div>
                    <div class="parent-card-description">تعلم كيف تحقق أقصى استفادة من منصتنا التعليمية لدعم طفلك.</div>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="parent-guide-card">
            <div class="parent-card-content">
                <div class="parent-card-image">
                    <img src="../public/images/guide-cards/2.jpg" alt="عدد الساعات المناسبة للمذاكرة">
                </div>
                <div class="parent-card-text">
                    <div class="parent-card-title">عدد الساعات المناسبة للمذاكرة</div>
                    <div class="parent-card-description">اكتشف التوازن المثالي بين التعلم واللعب لنمو صحي ومتكامل.</div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="parent-guide-card">
            <div class="parent-card-content">
                <div class="parent-card-image">
                    <img src="../public/images/guide-cards/3.jpg" alt="إرشادات للتشجيع والتعامل الإيجابي">
                </div>
                <div class="parent-card-text">
                    <div class="parent-card-title">إرشادات للتشجيع والتعامل الإيجابي</div>
                    <div class="parent-card-description">استخدم كلمات وأساليب إيجابية لتعزيز ثقة طفلك بنفسه وتحفيزه.</div>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="parent-guide-card">
            <div class="parent-card-content">
                <div class="parent-card-image">
                    <img src="../public/images/guide-cards/4.jpg" alt="نصائح لتربية طفل سعيد وواثق">
                </div>
                <div class="parent-card-text">
                    <div class="parent-card-title">نصائح لتربية طفل سعيد وواثق</div>
                    <div class="parent-card-description">نصائح عامة لبناء شخصية قوية ومستقلة لطفلك في عالم متغير.</div>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- CTA Section -->
    <div class="parent-cta-section">
        <div class="parent-cta-content">
            <div class="parent-cta-text">
                <div class="parent-cta-title">هل أنت مستعد لتكون الداعم الأول لطفلك؟</div>
                <div class="parent-cta-subtitle">انضم إلينا الآن وابدأ رحلة الدعم والتشجيع.</div>
            </div>
            <a href="index.php?controller=userType&action=index&parent_id=<?php echo $parent_id; ?>" class="parent-cta-button">
                ابدأ دعم طفلك الآن
            </a>
        </div>
    </div>
</div>

</body>
</html>