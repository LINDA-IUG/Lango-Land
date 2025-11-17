<?php
$title = 'مرحباً بك';
$css_file = 'welcome';
require_once '../app/views/layouts/header.php';
?>

<div class="welcome-container">
    <div class="welcome-image">
        <img src="../public/images/character.jpg" alt=" شخصية الموقع ترحب">
    </div>
    
    <div class="welcome-content">
        <div class="welcome-text">
            <h1>شكرًا لانضمامك لعائلتنا التعليمية!</h1>
            <p>دلوقتي تقدر تتابع أطفالك وتشوف تقدمهم خطوة بخطوة في تعلم اللغات.</p>
        </div>
        
        <div class="welcome-buttons">
            <a href="index.php?controller=child&action=add&parent_id=<?php echo $parent_id; ?>" class="btn btn-primary">أضف طفلك</a>
            <a href="index.php?controller=parent&action=guide&parent_id=<?php echo $parent_id; ?>" class="btn btn-secondary">ابدأ الآن</a>
        </div>
    </div>
</div>

</body>
</html>