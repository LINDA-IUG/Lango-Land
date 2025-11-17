<?php
$title = 'اختر طريقة الدخول';
$css_file = 'child';
require_once '../app/views/layouts/header.php';
?>

<body class="user-type-body">
    <!-- تأثيرات الخلفية -->
    <div class="user-type-blur-overlay user-type-blur-1"></div>
    <div class="user-type-blur-overlay user-type-blur-2"></div>
    <div class="user-type-blur-overlay user-type-blur-3"></div>
    <div class="user-type-blur-overlay user-type-blur-4"></div>
    
    <!-- الأشكال -->
    <div class="user-type-shape user-type-shape-1"></div>
    <div class="user-type-shape user-type-shape-2"></div>

    <div class="user-type-container">
        <div class="user-type-header">
            <div class="user-type-text">
                <h1>اختر طريقتك للدخول</h1>
                <p>نوفّر لكل مستخدم تجربة مصممة خصيصًا له. من أنت اليوم؟</p>
            </div>
        </div>
        
        <!-- عرض معلومات الأطفال -->
        <?php if (!empty($children)): ?>
            <div class="child-info">
                <p>لديك <span class="children-count"><?php echo count($children); ?></span> طفل مسجل</p>
                <p>الأطفال: <?php echo implode('، ', array_column($children, 'child_name')); ?></p>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="user-type-form" novalidate>
            <div class="user-type-options">
                <div class="user-option parent-option" onclick="selectUserType('parent')">
                    <input type="radio" name="user_type" value="parent" id="parent" checked style="display: none;">
                    <div class="option-image">
                        <img src="../public/images/option-image/Picture2.png" alt="ولي أمر">
                    </div>
                    <div class="option-content">
                        <h2>أنا ولي أمر</h2>
                        <p>إدارة حساب أطفالك ومتابعة تقدمهم خطوة بخطوة.</p>
                    </div>
                </div>

                <div class="user-option child-option" onclick="selectUserType('child')">
                    <input type="radio" name="user_type" value="child" id="child" style="display: none;">
                    <div class="option-image">
                        <img src="../public/images/option-image/Picture1.png" alt="طفل">
                    </div>
                    <div class="option-content">
                        <h2>أنا طفل</h2>
                        <p>ابدأ رحلة التعلم واللعب بطريقة ممتعة وسهلة</p>
                    </div>
                </div>
            </div>
            
            <div class="password-section" id="passwordSection">
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="كلمه المرور" id="password" required>
                </div>
                
                <!-- ملاحظة تظهر فقط عند اختيار الطفل -->
                <div class="no-password-note" id="childNote">
                    ✅ سيتم نقلك مباشرة إلى صفحة الأطفال
                </div>
            </div>
            
            <button type="submit" class="submit-btn">دخول</button>
        </form>
    </div>

    <!--<script>
        function selectUserType(type) {
            // تحديث الـ radio buttons
            document.getElementById(type).checked = true;
            
            // إزالة التحديد من جميع البطاقات
            const options = document.querySelectorAll('.user-option');
            options.forEach(option => option.classList.remove('selected'));
            
            // إضافة التحديد للبطاقة المختارة
            document.querySelector(`.${type}-option`).classList.add('selected');
            
            const childNote = document.getElementById('childNote');
            const passwordInput = document.getElementById('password');
            
            if (type === 'child') {
                childNote.style.display = 'block';
                passwordInput.placeholder = "اضغط دخول للمتابعة";
                passwordInput.required = false;
                passwordInput.style.display = 'none'; // إخفاء حقل كلمة المرور للطفل
            } else {
                childNote.style.display = 'none';
                passwordInput.placeholder = "كلمه المرور";
                passwordInput.required = true;
                passwordInput.style.display = 'block'; // إظهار حقل كلمة المرور لولي الأمر
            }
        }
        
        // جعل حقل كلمة المرور غير إلزامي للطفل
        document.querySelector('form').addEventListener('submit', function(e) {
            const userType = document.querySelector('input[name="user_type"]:checked').value;
            const passwordInput = document.getElementById('password');
            
            /*if (userType === 'child') {
                passwordInput.required = false;
            }*/
           if (userType === 'child') {
            // منع الإرسال العادي للنموذج
            e.preventDefault();
            
            // التوجيه مباشرة إلى صفحة اختيار الطفل
            const parentId = '<?php echo $parent_id; ?>';
            if (parentId) {
                window.location.href = `index.php?controller=child&action=choose&parent_id=${parentId}`;
            } else {
                alert('حدث خطأ، يرجى المحاولة مرة أخرى');
            }
            
            return false;
        }
        });

        // تحديد ولي الأمر افتراضياً عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            selectUserType('parent');
        });
    </script>-->
    <!--<script>
        function selectUserType(type) {
            document.getElementById(type).checked = true;
            const options = document.querySelectorAll('.user-option');
            options.forEach(option => option.classList.remove('selected'));
            document.querySelector(`.${type}-option`).classList.add('selected');
            
            const childNote = document.getElementById('childNote');
            
            if (type === 'child') {
                childNote.style.display = 'block';
            } else {
                childNote.style.display = 'none';
            }
        }
        
        document.querySelector('form').addEventListener('submit', function(e) {
            const userType = document.querySelector('input[name="user_type"]:checked').value;
            
            if (userType === 'child') {
                e.preventDefault();
                
                const urlParams = new URLSearchParams(window.location.search);
                const parentId = urlParams.get('parent_id');
                
                window.location.href = parentId 
                    ? `index.php?controller=child&action=choose&parent_id=${parentId}`
                    : 'index.php?controller=child&action=choose';
                    
                return false;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            selectUserType('parent');
        });
    </script>-->
    <script>
        function selectUserType(type) {
            document.getElementById(type).checked = true;
            const options = document.querySelectorAll('.user-option');
            options.forEach(option => option.classList.remove('selected'));
            document.querySelector(`.${type}-option`).classList.add('selected');
            
            const childNote = document.getElementById('childNote');
            const passwordSection = document.getElementById('passwordSection');
            
            if (type === 'child') {
                childNote.style.display = 'block';
                passwordSection.style.maxHeight = '0';
                passwordSection.style.opacity = '0';
                passwordSection.style.overflow = 'hidden';
                passwordSection.style.transition = 'all 0.4s ease';
            } else {
                childNote.style.display = 'none';
                passwordSection.style.maxHeight = '200px';
                passwordSection.style.opacity = '1';
            }
        }
        
        document.querySelector('form').addEventListener('submit', function(e) {
            const userType = document.querySelector('input[name="user_type"]:checked').value;
            
            if (userType === 'child') {
                e.preventDefault();
                
                const urlParams = new URLSearchParams(window.location.search);
                const parentId = urlParams.get('parent_id');
                
                window.location.href = parentId 
                    ? `index.php?controller=child&action=choose&parent_id=${parentId}`
                    : 'index.php?controller=child&action=choose';
                    
                return false;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            selectUserType('parent');
            
            // تهيئة قسم كلمة المرور
            const passwordSection = document.getElementById('passwordSection');
            passwordSection.style.transition = 'all 0.4s ease';
        });
    </script>
</body>
</html>