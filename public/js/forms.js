// دوال خاصة بالنماذج
class FormManager {
    constructor() {
        this.initDropdowns();
        this.initImageUpload();
        this.initLanguageSelect();
    }
    
    initDropdowns() {
        const dropdowns = document.querySelectorAll('.dropdown-field, .settings-dropdown-field, .child-language-field');
        
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.arrow-icon, .settings-arrow-icon, .dropdown-toggle, .child-language-arrow');
            const options = this.findDropdownOptions(dropdown);
            
            if (toggle && options) {
                toggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.toggleDropdown(dropdown, options);
                });
            }
            
            // إضافة حدث النقر على الحقل نفسه
            dropdown.addEventListener('click', (e) => {
                e.stopPropagation();
                const options = this.findDropdownOptions(dropdown);
                if (options) {
                    this.toggleDropdown(dropdown, options);
                }
            });
        });
        
        // إضافة أحداث النقر على الخيارات
        const allOptions = document.querySelectorAll('.dropdown-option, .settings-dropdown-option, .child-language-option');
        allOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();
                this.selectOption(option);
            });
        });
    }
    
    findDropdownOptions(dropdown) {
        // البحث عن عنصر الخيارات التالي
        let nextElement = dropdown.nextElementSibling;
        while (nextElement) {
            if (nextElement.classList.contains('dropdown-options') || 
                nextElement.classList.contains('settings-dropdown-options') ||
                nextElement.classList.contains('child-language-options')) {
                return nextElement;
            }
            nextElement = nextElement.nextElementSibling;
        }
        return null;
    }
    
    toggleDropdown(dropdown, options) {
        const isOpen = options.style.display === 'block' || options.classList.contains('active');
        this.closeAllDropdowns();
        
        if (!isOpen) {
            options.style.display = 'block';
            options.classList.add('active');
            dropdown.classList.add('active');
        }
    }
    
    closeAllDropdowns() {
        const dropdowns = document.querySelectorAll('.dropdown-options, .settings-dropdown-options, .child-language-options');
        const fields = document.querySelectorAll('.dropdown-field, .settings-dropdown-field, .child-language-field');
        
        dropdowns.forEach(dropdown => {
            dropdown.style.display = 'none';
            dropdown.classList.remove('active');
        });
        
        fields.forEach(field => {
            field.classList.remove('active');
        });
    }
    
    selectOption(option) {
        const value = option.getAttribute('data-value') || option.getAttribute('data-lang');
        const text = option.textContent || option.querySelector('.child-language-name')?.textContent;
        
        console.log('Option selected:', value, text);
        
        // البحث عن الحقل المرتبط
        const dropdownContainer = option.closest('.dropdown-container, .settings-dropdown-container, .child-language-container');
        if (dropdownContainer) {
            // البحث عن حقل الإدخال المخفي
            const hiddenInput = dropdownContainer.querySelector('input[type="hidden"]');
            if (hiddenInput) {
                hiddenInput.value = value;
                console.log('Hidden input updated:', hiddenInput.value);
            }
            
            // تحديث النص المعروض
            const displayElement = dropdownContainer.querySelector('.child-language-text span, .language-text span, .selected-value');
            if (displayElement) {
                displayElement.textContent = text;
                console.log('Display element updated:', displayElement.textContent);
            }
        }
        
        // إزالة التحديد من جميع الخيارات وإضافة التحديد للخيار الحالي
        const allOptions = option.parentElement.querySelectorAll('.dropdown-option, .settings-dropdown-option, .child-language-option');
        allOptions.forEach(opt => opt.classList.remove('selected'));
        option.classList.add('selected');
        
        this.closeAllDropdowns();
    }
    
    initImageUpload() {
        const uploadAreas = document.querySelectorAll('.profile-upload, .child-profile-upload');
        
        uploadAreas.forEach(area => {
            const fileInput = area.querySelector('input[type="file"]');
            let imagePreview = document.getElementById('imagePreview');
            
            // إذا لم يتم العثور على imagePreview بالـ ID، نبحث داخل المنطقة
            if (!imagePreview) {
                imagePreview = area.querySelector('.image-preview');
            }
            
            // النقر للرفع
            area.addEventListener('click', () => {
                fileInput.click();
            });
            
            // سحب وإفلات
            area.addEventListener('dragover', (e) => {
                e.preventDefault();
                area.classList.add('dragover');
                area.style.borderColor = 'var(--primary-purple)';
                area.style.background = 'var(--purple-light)';
            });
            
            area.addEventListener('dragleave', () => {
                area.classList.remove('dragover');
                area.style.borderColor = '';
                area.style.background = '';
            });
            
            area.addEventListener('drop', (e) => {
                e.preventDefault();
                area.classList.remove('dragover');
                area.style.borderColor = '';
                area.style.background = '';
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    this.handleImagePreview(fileInput.files[0], imagePreview, area);
                }
            });
            
            // تغيير الملف
            fileInput.addEventListener('change', () => {
                if (fileInput.files.length) {
                    this.handleImagePreview(fileInput.files[0], imagePreview, area);
                }
            });
        });
    }
    
    handleImagePreview(file, imagePreview, uploadArea) {
        if (file && this.validateImageFile(file)) {
            const reader = new FileReader();
            
            reader.onload = (e) => {
                if (imagePreview) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    
                    // إخفاء البلاسهولدر
                    const placeholder = uploadArea.querySelector('.image-placeholder');
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    
                    // إضافة تأثير النجاح
                    uploadArea.style.borderColor = 'var(--primary-purple)';
                    uploadArea.style.background = 'var(--purple-light)';
                }
            };
            
            reader.onerror = () => {
                this.showMessage('حدث خطأ في قراءة الملف', 'error');
            };
            
            reader.readAsDataURL(file);
        }
    }
    
    validateImageFile(file) {
        const maxSize = 1 * 1024 * 1024; // 1MB
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        
        if (!allowedTypes.includes(file.type)) {
            this.showMessage('نوع الملف غير مدعوم. يرجى اختيار صورة (JPG, JPEG, PNG)', 'error');
            return false;
        }
        
        if (file.size > maxSize) {
            this.showMessage('حجم الصورة كبير جداً. الحد الأقصى 1MB', 'error');
            return false;
        }
        
        return true;
    }
    
    initLanguageSelect() {
        const languageOptions = document.querySelectorAll('.language-option, .child-language-option');
        
        languageOptions.forEach(option => {
            option.addEventListener('click', function() {
                const lang = this.getAttribute('data-lang');
                const langName = this.querySelector('.language-name, .child-language-name')?.textContent || this.textContent;
                const selectedLanguage = document.getElementById('selectedLanguage') || document.querySelector('.child-language-text span');
                const languageInput = document.getElementById('languageInput');
                
                console.log('Language selected:', lang, langName);
                
                if (selectedLanguage) {
                    selectedLanguage.textContent = langName;
                    selectedLanguage.classList.add('child-selected-language');
                }
                
                if (languageInput) {
                    languageInput.value = lang;
                    console.log('Language input set to:', languageInput.value);
                }
                
                // إزالة التحديد من جميع الخيارات
                languageOptions.forEach(opt => {
                    opt.classList.remove('selected');
                    opt.querySelector('.child-language-name')?.classList.remove('child-selected-language');
                });
                
                // إضافة التحديد للخيار الحالي
                this.classList.add('selected');
                this.querySelector('.child-language-name')?.classList.add('child-selected-language');
                
                // إغلاق القائمة
                const languageField = document.getElementById('languageField') || document.querySelector('.child-language-field');
                const languageOptionsContainer = document.getElementById('languageOptions') || document.querySelector('.child-language-options');
                
                if (languageField) {
                    languageField.classList.remove('active');
                }
                
                if (languageOptionsContainer) {
                    languageOptionsContainer.style.display = 'none';
                    languageOptionsContainer.classList.remove('active');
                }
            });
        });
        
        const languageField = document.getElementById('languageField') || document.querySelector('.child-language-field');
        if (languageField) {
            languageField.addEventListener('click', function(e) {
                e.stopPropagation();
                this.classList.toggle('active');
                const options = document.getElementById('languageOptions') || document.querySelector('.child-language-options');
                if (options) {
                    const isVisible = options.style.display === 'block';
                    options.style.display = isVisible ? 'none' : 'block';
                    options.classList.toggle('active');
                }
            });
        }
    }
    
    showMessage(message, type = 'success') {
        // استخدام الدالة العامة من main.js إذا كانت متوفرة
        if (typeof showMessage === 'function') {
            showMessage(message, type);
        } else {
            // بديل بسيط
            const messageDiv = document.createElement('div');
            messageDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                z-index: 10000;
                font-family: 'Cairo', sans-serif;
                font-weight: 600;
                max-width: 400px;
                text-align: center;
            `;
            
            if (type === 'success') {
                messageDiv.style.background = 'var(--purple-normal, #7D4BC0)';
            } else {
                messageDiv.style.background = '#c62828';
            }
            
            messageDiv.textContent = message;
            document.body.appendChild(messageDiv);
            
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.parentNode.removeChild(messageDiv);
                }
            }, 4000);
        }
    }
}

// دوال خاصة بصفحة إضافة الطفل
class ChildFormManager extends FormManager {
    constructor() {
        super();
        this.initChildSpecificFeatures();
    }
    
    initChildSpecificFeatures() {
        this.initAgeValidation();
        this.initEnhancedImageUpload();
        this.initInteractiveElements();
        this.initFormValidation();
    }
    
    initAgeValidation() {
        const ageInput = document.querySelector('input[name="child_age"]');
        if (ageInput) {
            ageInput.addEventListener('input', (e) => {
                const age = parseInt(e.target.value);
                if (age < 3 || age > 12) {
                    this.showAgeWarning();
                } else {
                    this.hideAgeWarning();
                }
            });
            
            ageInput.addEventListener('blur', (e) => {
                const age = parseInt(e.target.value);
                if (age < 3) {
                    e.target.value = 3;
                    this.showAgeWarning();
                } else if (age > 12) {
                    e.target.value = 12;
                    this.showAgeWarning();
                } else {
                    this.hideAgeWarning();
                }
            });
        }
    }
    
    showAgeWarning() {
        let warning = document.querySelector('.age-warning');
        if (!warning) {
            warning = document.createElement('div');
            warning.className = 'age-warning';
            warning.style.cssText = `
                background: #FFF3E0;
                color: #E65100;
                padding: 8px 12px;
                border-radius: 6px;
                margin-top: 5px;
                font-size: 12px;
                border: 1px solid #FFB74D;
                font-family: 'Cairo', sans-serif;
                width: 100%;
                text-align: center;
            `;
            warning.textContent = 'العمر المناسب من 3 إلى 12 سنة';
            
            const ageInput = document.querySelector('input[name="child_age"]');
            if (ageInput) {
                ageInput.parentNode.appendChild(warning);
            }
        }
    }
    
    hideAgeWarning() {
        const warning = document.querySelector('.age-warning');
        if (warning) {
            warning.remove();
        }
    }
    
    initEnhancedImageUpload() {
        const uploadArea = document.querySelector('.child-profile-upload');
        const fileInput = document.querySelector('#fileInput');
        const imagePreview = document.querySelector('#imagePreview');
        
        if (uploadArea && fileInput) {
            console.log('Enhanced image upload initialized');
            
            // تحسين تأثيرات السحب والإفلات
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
                uploadArea.style.borderColor = 'var(--primary-purple)';
                uploadArea.style.background = 'var(--purple-light)';
            });
            
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
                uploadArea.style.borderColor = '';
                uploadArea.style.background = '';
            });
            
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                uploadArea.style.borderColor = '';
                uploadArea.style.background = '';
                
                if (e.dataTransfer.files.length) {
                    const file = e.dataTransfer.files[0];
                    if (this.validateImageFile(file)) {
                        fileInput.files = e.dataTransfer.files;
                        this.handleChildImagePreview(file, imagePreview, uploadArea);
                    }
                }
            });
            
            fileInput.addEventListener('change', () => {
                if (fileInput.files.length) {
                    const file = fileInput.files[0];
                    if (this.validateImageFile(file)) {
                        this.handleChildImagePreview(file, imagePreview, uploadArea);
                    }
                }
            });
        }
    }
    
    handleChildImagePreview(file, imagePreview, uploadArea) {
        const reader = new FileReader();
        
        reader.onload = (e) => {
            if (imagePreview) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                
                // إضافة تأثير الظهور
                imagePreview.style.animation = 'child-bounce-in 0.6s ease-out';
                
                // البحث عن image-placeholder في قسم الصورة الرئيسي
                const imageSection = document.querySelector('.child-image-section');
                const placeholder = imageSection ? imageSection.querySelector('.image-placeholder') : null;
                
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
                
                // إضافة تأثير النجاح لمنطقة الرفع
                if (uploadArea) {
                    uploadArea.style.borderColor = 'var(--primary-purple)';
                    uploadArea.style.background = 'var(--purple-light)';
                }
                
                setTimeout(() => {
                    imagePreview.style.animation = '';
                }, 600);
            }
        };
        
        reader.onerror = () => {
            this.showMessage('حدث خطأ في تحميل الصورة', 'error');
        };
        
        reader.readAsDataURL(file);
    }
    
    initInteractiveElements() {
        // إضافة تأثيرات تفاعلية للحقول
        const inputs = document.querySelectorAll('.child-input-field input');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'translateY(-2px)';
                input.parentElement.style.boxShadow = '0 6px 16px rgba(125, 75, 192, 0.2)';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = '';
                input.parentElement.style.boxShadow = '';
            });
        });
        
        // تأثيرات للأزرار
        const buttons = document.querySelectorAll('.child-back-button, .child-submit-button');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', () => {
                button.style.transform = 'translateY(-2px)';
                button.style.boxShadow = '0 6px 20px rgba(0, 0, 0, 0.15)';
            });
            
            button.addEventListener('mouseleave', () => {
                button.style.transform = '';
                button.style.boxShadow = '';
            });
        });
    }
    
    initFormValidation() {
        const form = document.querySelector('.child-form-content');
        if (form) {
            form.addEventListener('submit', (e) => {
                const languageInput = document.getElementById('languageInput');
                const childName = document.querySelector('input[name="child_name"]');
                const childAge = document.querySelector('input[name="child_age"]');
                
                let isValid = true;
                
                // التحقق من الاسم
                if (!childName || !childName.value.trim()) {
                    this.highlightError(childName, 'يرجى إدخال اسم الطفل');
                    isValid = false;
                } else {
                    this.clearError(childName);
                }
                
                // التحقق من العمر
                if (!childAge || !childAge.value) {
                    this.highlightError(childAge, 'يرجى إدخال عمر الطفل');
                    isValid = false;
                } else {
                    const age = parseInt(childAge.value);
                    if (age < 3 || age > 12) {
                        this.highlightError(childAge, 'العمر يجب أن يكون بين 3 و 12 سنة');
                        isValid = false;
                    } else {
                        this.clearError(childAge);
                    }
                }
                
                // التحقق من اللغة
                if (!languageInput || !languageInput.value) {
                    this.showMessage('يرجى اختيار اللغة', 'error');
                    isValid = false;
                    
                    // إظهار قائمة اللغة تلقائياً
                    const languageField = document.querySelector('.child-language-field');
                    const languageOptions = document.querySelector('.child-language-options');
                    if (languageField && languageOptions) {
                        languageField.classList.add('active');
                        languageOptions.style.display = 'block';
                        languageOptions.classList.add('active');
                    }
                }
                
                if (!isValid) {
                    e.preventDefault();
                    this.showMessage('يرجى ملء جميع الحقول المطلوبة بشكل صحيح', 'error');
                }
            });
        }
    }
    
    highlightError(field, message) {
        this.clearError(field);
        
        if (field) {
            field.parentElement.style.borderColor = '#c62828';
            field.parentElement.style.background = '#ffebee';
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'field-error-message';
            errorDiv.style.cssText = `
                color: #c62828;
                font-size: 12px;
                margin-top: 5px;
                text-align: right;
                font-family: 'Cairo', sans-serif;
            `;
            errorDiv.textContent = message;
            
            field.parentNode.appendChild(errorDiv);
        }
    }
    
    clearError(field) {
        if (field) {
            field.parentElement.style.borderColor = '';
            field.parentElement.style.background = '';
            
            const errorDiv = field.parentNode.querySelector('.field-error-message');
            if (errorDiv) {
                errorDiv.remove();
            }
        }
    }
}

// تهيئة مدير النماذج المناسب حسب الصفحة
document.addEventListener('DOMContentLoaded', function() {
    console.log('Forms.js loaded successfully');
    
    // اكتشاف نوع الصفحة وتهيئة المدير المناسب
    if (document.querySelector('.child-form-container')) {
        console.log('Initializing ChildFormManager for child add page');
        window.childFormManager = new ChildFormManager();
    } else {
        console.log('Initializing FormManager for general forms');
        window.formManager = new FormManager();
    }
    
    // إضافة حدث إغلاق القوائم عند النقر خارجها
    document.addEventListener('click', function(e) {
        // التحقق إذا كان النقر خارج أي dropdown
        if (!e.target.closest('.dropdown-field, .settings-dropdown-field, .child-language-field') && 
            !e.target.closest('.dropdown-options, .settings-dropdown-options, .child-language-options')) {
            
            const dropdowns = document.querySelectorAll('.dropdown-options, .settings-dropdown-options, .child-language-options');
            const fields = document.querySelectorAll('.dropdown-field, .settings-dropdown-field, .child-language-field');
            
            dropdowns.forEach(dropdown => {
                dropdown.style.display = 'none';
                dropdown.classList.remove('active');
            });
            
            fields.forEach(field => {
                field.classList.remove('active');
            });
        }
    });
    
    // منع إغلاق القوائم عند النقر داخلها
    document.addEventListener('click', function(e) {
        if (e.target.closest('.dropdown-options, .settings-dropdown-options, .child-language-options')) {
            e.stopPropagation();
        }
    });
});

// إضافة أنماط CSS ديناميكية للرسائل
const style = document.createElement('style');
style.textContent = `
    @keyframes child-bounce-in {
        0% { transform: scale(0.3); opacity: 0; }
        50% { transform: scale(1.05); opacity: 0.8; }
        100% { transform: scale(1); opacity: 1; }
    }
    
    .child-bounce-in {
        animation: child-bounce-in 0.6s ease-out;
    }
`;
document.head.appendChild(style);