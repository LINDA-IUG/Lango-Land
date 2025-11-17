<?php
$title = 'تسجيل الدخول';
$css_file = 'auth';
require_once '../app/views/layouts/header.php';
?>

<div class="container">
    <div class="auth-container">
        <div class="auth-form-section">
            <div class="auth-form-header">
                <h1>مرحباً بعودتك 👋</h1>
                <p>سجّل دخولك لمتابعة تقدم أطفالك في رحلة تعلم اللغات.</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form-container">
                <div class="form-group">
                    <input type="text" name="email_phone" class="form-control" placeholder="البريد الالكتروني / رقم الهاتف" required>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="كلمه المرور" required>
                </div>
                
                <div class="auth-form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">تذكرني</label>
                    </div>
                    <a href="#" class="forgot-password">لا تتذكر كلمة السر ؟</a>
                </div>

                <button type="submit" class="auth-submit-btn">تسجيل دخول</button>
            </form>
            
            <div class="register-link">
                <p>ليس لديك حساب ؟</p>
                <a href="index.php?controller=auth&action=register">إنشاء حساب جديد</a>
            </div>
        </div>
        
        <div class="auth-right-section">
            <div class="auth-shape auth-shape-1"></div>
            <div class="auth-shape auth-shape-2"></div>
            <div class="auth-shape auth-shape-3"></div>
            
            <div class="auth-image-grid">
                <div class="auth-image-item auth-image-1">
                    <img src="../public/images/image-grid/Picture2.png" alt="طفل يتعلم">
                </div>
                <div class="auth-image-item auth-image-2">
                    <img src="../public/images/image-grid/Picture1.png" alt="أم تستخدم اللابتوب">
                </div>
                <div class="auth-image-item auth-image-3">
                    <img src="../public/images/image-grid/Picture4.png" alt="أب مع أطفال">
                </div>
                <div class="auth-image-item auth-image-4">
                    <img src="../public/images/image-grid/Picture3.png" alt="طفل يفرح">
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>