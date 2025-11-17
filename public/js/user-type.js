// إدارة اختيار نوع المستخدم
class UserTypeManager {
    constructor() {
        this.init();
    }
    
    init() {
        this.initUserTypeSelection();
        this.initFormSubmission();
    }
    
    initUserTypeSelection() {
        const userOptions = document.querySelectorAll('.user-option');
        const childNote = document.getElementById('childNote');
        const passwordInput = document.getElementById('password');
        
        userOptions.forEach(option => {
            option.addEventListener('click', () => {
                this.selectUserType(option, userOptions, childNote, passwordInput);
            });
        });
        
        // التحديد الافتراضي
        this.selectUserType(
            document.querySelector('.parent-option'),
            userOptions,
            childNote,
            passwordInput
        );
    }
    
    selectUserType(selectedOption, allOptions, childNote, passwordInput) {
        const userType = selectedOption.getAttribute('data-type');
        
        // تحديد الـ radio button
        const radioInput = selectedOption.querySelector('input[type="radio"]');
        if (radioInput) {
            radioInput.checked = true;
        }
        
        // إزالة التحديد من جميع الخيارات
        allOptions.forEach(option => {
            option.style.transform = 'translateY(0)';
            option.style.boxShadow = 'none';
        });
        
        // إضافة التحديد للخيار المختار
        selectedOption.style.transform = 'translateY(-10px)';
        selectedOption.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.2)';
        
        // إدارة حقل كلمة المرور
        if (userType === 'child') {
            if (childNote) {
                childNote.style.display = 'block';
            }
            if (passwordInput) {
                passwordInput.placeholder = "اضغط دخول للمتابعة";
                passwordInput.required = false;
            }
        } else {
            if (childNote) {
                childNote.style.display = 'none';
            }
            if (passwordInput) {
                passwordInput.placeholder = "كلمه المرور";
                passwordInput.required = true;
            }
        }
    }
    
    initFormSubmission() {
        const form = document.querySelector('.user-type-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                const userType = form.querySelector('input[name="user_type"]:checked').value;
                const passwordInput = document.getElementById('password');
                
                if (userType === 'child') {
                    passwordInput.required = false;
                }
                
                // يمكن إضافة المزيد من التحقق هنا إذا لزم الأمر
                return true;
            });
        }
    }
}

// تهيئة مدير نوع المستخدم عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    new UserTypeManager();
});

// دوال مساعدة
function validateUserTypeForm() {
    const userType = document.querySelector('input[name="user_type"]:checked');
    const password = document.getElementById('password');
    
    if (!userType) {
        alert('يرجى اختيار نوع المستخدم');
        return false;
    }
    
    if (userType.value === 'parent' && (!password.value || password.value.trim() === '')) {
        alert('يرجى إدخال كلمة المرور');
        password.focus();
        return false;
    }
    
    return true;
}

// تأثيرات إضافية
function addHoverEffects() {
    const options = document.querySelectorAll('.user-option');
    
    options.forEach(option => {
        option.addEventListener('mouseenter', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(-5px)';
            }
        });
        
        option.addEventListener('mouseleave', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(0)';
            }
        });
    });
}

// إضافة تأثيرات عند التحميل
document.addEventListener('DOMContentLoaded', function() {
    addHoverEffects();
});