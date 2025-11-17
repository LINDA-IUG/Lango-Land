<?php
$title = 'إنشاء حساب جديد';
$css_file = 'auth';
require_once '../app/views/layouts/header.php';
?>

<div class="container">
    <div class="auth-container">
        <div class="auth-form-section">
            <div class="auth-form-header">
                <h1>أنشئ حسابك وابدأ رحلة التعلم مع طفلك</h1>
                <p>سجّل حسابك كولي أمر، وأضف أطفالك لاختيار اللغة المناسبة لهم والبدء في التعلم بطريقة ممتعة وتفاعلية</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form-container">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="full_name" class="form-control" placeholder="الاسم بالكامل" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <input type="text" name="phone" class="form-control" placeholder="رقم الهاتف" required>
                </div>
                
                <div class="form-group">
                    <select name="city" class="form-control" required>
                        <option value="">المدينة</option>
                        <option value="الرياض">الرياض</option>
                        <option value="جدة">جدة</option>
                        <option value="الدمام">الدمام</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="كلمه المرور" required>
                </div>
                
                <div class="form-group">
                    <input type="password" name="confirm_password" class="form-control" placeholder="تأكيد كلمة المرور" required>
                </div>
                
                <button type="submit" class="auth-submit-btn">إنشاء الحساب</button>
            </form>
            
            <div class="login-link">
                <p>لديك حساب بالفعل ؟</p>
                <a href="index.php?controller=auth&action=login">سجّل الدخول</a>
            </div>
        </div>
        
        <div class="auth-right-section">
            <div class="auth-shape auth-shape-1"></div>
            <div class="auth-shape auth-shape-2"></div>
            <div class="auth-shape auth-shape-3"></div>

            <div class="auth-image-grid">
                <div class="auth-image-item auth-image-1">
                    <img src="../public/images/image-grid/Picture2.png" alt="طفل يحمل كتب">
                </div>
                <div class="auth-image-item auth-image-2">
                    <img src="../public/images/image-grid/Picture1.png" alt="أم تتعلم مع طفلها">
                </div>
                <div class="auth-image-item auth-image-3">
                    <img src="../public/images/image-grid/Picture4.png" alt="أب وأطفال">
                </div>
                <div class="auth-image-item auth-image-4">
                    <img src="../public/images/image-grid/Picture3.png" alt="طفل مبتسم">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <div class="blur-overlay blur-1"></div>
<div class="blur-overlay blur-2"></div>
<div class="blur-overlay blur-3"></div>
<div class="blur-overlay blur-4"></div>-->

</body>
</html>