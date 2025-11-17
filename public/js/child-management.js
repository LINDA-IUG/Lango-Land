// إدارة الأطفال
class ChildManagement {
    constructor() {
        this.selectedChild = null;
        this.selectedChildId = null;
        this.init();
    }
    
    init() {
        this.initChildSelection();
        this.initLanguageSelect();
        this.initImageUpload();
    }
    
    initChildSelection() {
        const cards = document.querySelectorAll('.child-card');
        const readyButton = document.getElementById('readyButton');
        
        cards.forEach(card => {
            card.addEventListener('click', () => {
                this.selectChild(card, cards, readyButton);
            });
            
            card.addEventListener('mouseenter', () => {
                if (!card.classList.contains('selected')) {
                    card.style.transform = 'translateY(-10px)';
                }
            });
            
            card.addEventListener('mouseleave', () => {
                if (!card.classList.contains('selected')) {
                    card.style.transform = 'translateY(0)';
                }
            });
        });
        
        if (readyButton) {
            readyButton.addEventListener('click', () => {
                this.navigateToChildDashboard();
            });
        }
    }
    
    selectChild(card, allCards, readyButton) {
        // إزالة التحديد من جميع البطاقات
        allCards.forEach(c => c.classList.remove('selected'));
        
        // إضافة التحديد للبطاقة المختارة
        card.classList.add('selected');
        
        // حفظ الطفل المختار
        this.selectedChild = card.getAttribute('data-child');
        this.selectedChildId = card.getAttribute('data-child-id');
        
        // تفعيل زر جاهز
        if (readyButton) {
            readyButton.disabled = false;
        }
        
        // تأثير النبض
        card.style.animation = 'pulse 0.5s ease-in-out';
        setTimeout(() => {
            card.style.animation = '';
        }, 500);
    }
    
    navigateToChildDashboard() {
        if (this.selectedChild && this.selectedChildId) {
            window.location.href = `index.php?controller=child&action=dashboard&child_id=${this.selectedChildId}`;
        }
    }
    
    initLanguageSelect() {
        const languageOptions = document.querySelectorAll('.language-option');
        const selectedLanguage = document.getElementById('selectedLanguage');
        const languageInput = document.getElementById('languageInput');
        const languageField = document.getElementById('languageField');
        
        if (!languageField) return;
        
        languageOptions.forEach(option => {
            option.addEventListener('click', () => {
                const lang = option.getAttribute('data-lang');
                const langName = option.querySelector('.language-name').textContent;
                
                if (selectedLanguage) {
                    selectedLanguage.textContent = langName;
                }
                
                if (languageInput) {
                    languageInput.value = lang;
                }
                
                languageOptions.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');
                
                languageField.classList.remove('active');
                const languageOptionsContainer = document.getElementById('languageOptions');
                if (languageOptionsContainer) {
                    languageOptionsContainer.classList.remove('active');
                }
            });
        });
        
        languageField.addEventListener('click', () => {
            languageField.classList.toggle('active');
            const options = document.getElementById('languageOptions');
            if (options) {
                options.classList.toggle('active');
            }
        });
    }
    
    initImageUpload() {
        const uploadAreas = document.querySelectorAll('.profile-upload');
        
        uploadAreas.forEach(area => {
            const fileInput = area.querySelector('input[type="file"]');
            const imagePreview = document.getElementById('imagePreview');
            
            area.addEventListener('click', () => {
                fileInput.click();
            });
            
            area.addEventListener('dragover', (e) => {
                e.preventDefault();
                area.classList.add('dragover');
            });
            
            area.addEventListener('dragleave', () => {
                area.classList.remove('dragover');
            });
            
            area.addEventListener('drop', (e) => {
                e.preventDefault();
                area.classList.remove('dragover');
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    this.handleImagePreview(fileInput.files[0], imagePreview, area);
                }
            });
            
            fileInput.addEventListener('change', () => {
                if (fileInput.files.length) {
                    this.handleImagePreview(fileInput.files[0], imagePreview, area);
                }
            });
        });
    }
    
    handleImagePreview(file, imagePreview, uploadArea) {
        if (file && imagePreview) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                
                const placeholder = uploadArea.querySelector('.image-placeholder');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            
            reader.readAsDataURL(file);
        }
    }
}

// تهيئة إدارة الأطفال عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    new ChildManagement();
});