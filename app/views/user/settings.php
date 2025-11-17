<?php
$title = 'الإعدادات';
$css_file = 'settings';
require_once '../app/views/layouts/header.php';
?>
<html>
<body>
    <!-- Overlay Blurs -->
    <div class="overlay-blur-1"></div>
    <div class="overlay-blur-2"></div>
    <div class="overlay-blur-3"></div>
    <div class="overlay-blur-4"></div>

    <!-- Ellipses -->
    <div class="ellipse-222"></div>
    <div class="ellipse-223"></div>

    <!-- Main Content -->
    <div class="settings-container">
        <!-- Header -->
        <div class="settings-header">
            <div class="user-icon">
                <?php echo substr($parent['full_name'], 0, 1); ?>
            </div>
            <div class="user-name"><?php echo $parent['full_name']; ?></div>
        </div>
        
        <!-- Form Container -->
        <form class="settings-form-container" id="settingsForm" method="POST">
            <!-- Form Fields -->
            <div class="settings-form-fields">
                <!-- Email and Name Row -->
                <div class="settings-field-row">
                    <div class="settings-input-field">
                        <input type="email" class="settings-input-text" id="email" name="email" value="<?php echo $parent['email']; ?>" required>
                    </div>
                    <div class="settings-input-field">
                        <input type="text" class="settings-input-text" id="name" name="full_name" value="<?php echo $parent['full_name']; ?>" required>
                    </div>
                </div>
                
                <!-- Phone Number Field -->
                <div class="settings-input-field full-width">
                    <input type="tel" class="settings-input-text" id="phone" name="phone" value="<?php echo $parent['phone']; ?>" required>
                </div>
                
                <!-- City Dropdown -->
                <div class="settings-dropdown-container">
                    <div class="settings-dropdown-field" id="cityDropdown">
                        <input type="text" class="settings-input-text" id="city" name="city" value="<?php echo $parent['city']; ?>" readonly>
                        <div class="settings-arrow-icon" id="dropdownToggle">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.28898 7.157L0.631985 1.5L2.04598 0.0859985L6.99599 5.036L11.946 0.0859985L13.36 1.5L7.70299 7.157C7.51546 7.34447 7.26115 7.44978 6.99599 7.44978C6.73082 7.44978 6.47651 7.34447 6.28898 7.157Z" fill="#627085"/>
                            </svg>
                        </div>
                    </div>
                    <div class="settings-dropdown-options" id="cityOptions">
                        <div class="settings-dropdown-option" data-value="الرياض">الرياض</div>
                        <div class="settings-dropdown-option" data-value="جدة">جدة</div>
                        <div class="settings-dropdown-option" data-value="الدمام">الدمام</div>
                        <div class="settings-dropdown-option" data-value="مكة">مكة</div>
                        <div class="settings-dropdown-option" data-value="المدينة">المدينة</div>
                    </div>
                </div>
            </div>
            
            <!-- Save Button -->
            <button type="submit" class="settings-save-button">
                <div class="settings-save-button-text">تعديل</div>
            </button>
            <a href="index.php?controller=parent&action=guide&parent_id=<?php echo $parent_id; ?>" class="back-button">
                <i class="fas fa-arrow-right"></i>
               رجوع
            </a>
        </form>
    </div>

    <!-- عرض رسائل النجاح والخطأ -->
    <?php if (isset($success)): ?>
        <div class="success-message" id="successMessage">
            <div class="success-icon">✓</div>
            <div class="success-text"><?php echo $success; ?></div>
        </div>
        
        <script>
            // إخفاء الرسالة تلقائياً بعد 5 ثواني
            setTimeout(function() {
                const successMsg = document.getElementById('successMessage');
                if (successMsg) {
                    successMsg.style.display = 'none';
                }
            }, 5000);
        </script>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="error-message">
            <div class="error-icon">⚠️</div>
            <div class="error-text"><?php echo $error; ?></div>
        </div>
    <?php endif; ?>

</body>
</html>