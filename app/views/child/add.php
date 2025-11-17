<?php
$title = 'إضافة بطل صغير جديد';
$css_file = 'child';
$js_file = 'child-management';
require_once '../app/views/layouts/header.php';
?>

<div class="child-form-container">
    <!-- Image Section -->
    <div class="child-image-section">
        <img id="imagePreview" class="image-preview" alt="صورة الطفل">
        <div class="image-placeholder">
            <i class="fas fa-child"></i>
            <span>سيظهر الطفل هنا</span>
        </div>
    </div>
    
    <!-- Form Section -->
    <div class="child-form-section">
        <!-- Header Section -->
        <div class="child-header-section">
            <div class="child-title-section">
                <h1>أضف بطل صغير جديد لرحلة التعلم</h1>
                <div class="child-subtitle">من هنا تقدر تسجل طفلك وتختار اللغة اللي حابب يبدأ يتعلمها.</div>
            </div>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="child-error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Form Content -->
        <form method="POST" enctype="multipart/form-data" class="child-form-content">
            <div class="child-form-fields">
                <!-- Name and Age Fields -->
                <div class="child-row-fields">
                    <div class="child-input-field">
                        <input type="text" name="child_name" placeholder="اسم الطفل" required>
                    </div>
                    <div class="child-input-field">
                        <input type="number" name="child_age" placeholder="العمر" required>
                    </div>
                </div>
                
                <!-- Language Field -->
                <div class="child-language-container">
                    <div class="child-language-field" id="languageField">
                        <div class="child-language-text">
                            <span id="selectedLanguage" class="child-selected-language">اختر اللغة</span>
                        </div>
                        <div class="child-language-arrow"></div>
                    </div>
                    <div class="child-language-options" id="languageOptions">
                        <div class="child-language-option" data-lang="ar">
                            <div class="child-language-flag">🇸🇦</div>
                            <div class="child-language-name">العربية</div>
                        </div>
                        <div class="child-language-option" data-lang="fr">
                            <div class="child-language-flag">🇫🇷</div>
                            <div class="child-language-name">الفرنسية</div>
                        </div>
                        <div class="child-language-option" data-lang="en">
                            <div class="child-language-flag">🇺🇸</div>
                            <div class="child-language-name">الإنجليزية</div>
                        </div>
                    </div>
                    <input type="hidden" name="language" id="languageInput" required>
                </div>
                
                <!-- Image Upload Section -->
                <div class="child-image-upload-section">
                    <div class="child-image-title">صورة الطفل</div>
                    <div class="child-add-image-section">
                        <div class="child-profile-upload" id="uploadArea">
                            <input type="file" name="photo" id="fileInput" accept="image/jpeg, image/jpg, image/png" style="display: none;">
                            <div class="child-upload-group">
                                <div class="child-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="child-text-group">
                                    <div class="child-text-links">
                                        <div class="child-click-upload">انقر للرفع</div>
                                        <div class="child-drag-drop">أو اسحب وأفلت</div>
                                    </div>
                                    <div class="child-file-types">JPG, JPEG, PNG أقل من 1MB</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Buttons Section -->
            <div class="child-buttons-section">
                <a href="index.php?controller=parent&action=guide&parent_id=<?php echo $parent_id; ?>" class="child-back-button">
                    <i class="fas fa-arrow-right"></i>
                    رجوع
                </a>
                <button type="submit" class="child-submit-button">
                    <div class="child-submit-text">
                        <i class="fas fa-plus"></i>
                        إضافة الطفل
                    </div>
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>