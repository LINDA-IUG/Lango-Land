// الدوال العامة والمشتركة
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة التطبيق
    initApp();
});

function initApp() {
    // تهيئة جميع المكونات العامة
    initNavigation();
    initForms();
    initUIEffects();
}

function initNavigation() {
    // التنقل النشط
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-links a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
}

function initForms() {
    // التحقق الأساسي من النماذج
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showError(field, 'هذا الحقل مطلوب');
            isValid = false;
        } else {
            clearError(field);
        }
    });
    
    return isValid;
}

function showError(field, message) {
    clearError(field);
    field.style.borderColor = '#c62828';
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = '#c62828';
    errorDiv.style.fontSize = '12px';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

function clearError(field) {
    field.style.borderColor = '';
    const errorDiv = field.parentNode.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.remove();
    }
}

function initUIEffects() {
    // تأثيرات الواجهة العامة
    initFloatAnimations();
    initHoverEffects();
}

function initFloatAnimations() {
    const floatElements = document.querySelectorAll('.shape, .blur-overlay');
    floatElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.5}s`;
    });
}

function initHoverEffects() {
    const cards = document.querySelectorAll('.feature-card, .language-card, .guide-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

// دوال مساعدة عامة
function showLoading() {
    const loader = document.createElement('div');
    loader.className = 'loading-overlay';
    loader.innerHTML = `
        <div class="spinner"></div>
        <p>جاري التحميل...</p>
    `;
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.querySelector('.loading-overlay');
    if (loader) {
        loader.remove();
    }
}

function showMessage(message, type = 'success') {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.textContent = message;
    
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '20px';
    messageDiv.style.right = '20px';
    messageDiv.style.padding = '15px 20px';
    messageDiv.style.borderRadius = '8px';
    messageDiv.style.color = 'white';
    messageDiv.style.zIndex = '10000';
    messageDiv.style.opacity = '0';
    messageDiv.style.transition = 'opacity 0.3s ease';
    
    if (type === 'success') {
        messageDiv.style.background = 'var(--purple-normal)';
    } else if (type === 'error') {
        messageDiv.style.background = '#c62828';
    }
    
    document.body.appendChild(messageDiv);
    
    // إظهار الرسالة
    setTimeout(() => {
        messageDiv.style.opacity = '1';
    }, 100);
    
    // إخفاء الرسالة بعد 3 ثواني
    setTimeout(() => {
        messageDiv.style.opacity = '0';
        setTimeout(() => {
            messageDiv.remove();
        }, 300);
    }, 3000);
}