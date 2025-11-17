<?php
$title = 'خطأ في كلمة المرور';
$css_file = 'error';
require_once '../app/views/layouts/header.php';
?>

<div class="error-container">
    <div class="error-image">
        <img src="../public/images/character.jpg" alt="شخصية الموقع" class="character-image">
    </div>
    
    <div class="error-content">
        <div class="error-text">
            <h1>عذرًا ، كلمة المرور غير صحيحة</h1>
            <p>يبدو إنك مش ولي الأمر الحقيقي. هذه المنطقة مخصصة فقط للأباء والأمهات لإدارة الحساب.</p>
        </div>
        
        <div class="error-button">
            <button class="btn btn-primary" onclick="goBack()">
                <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                رجوع للاختيار
            </button>
        </div>
    </div>
</div>

<script>
function goBack() {
    window.location.href = 'index.php?controller=userType&action=index';
}
</script>

</body>
</html>