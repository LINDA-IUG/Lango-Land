<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'منصة تعليم اللغات للأطفال'; ?></title>
    
    <!-- الخطوط -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ملفات CSS الأساسية -->
    <link rel="stylesheet" href="../public/css/main.css">
    <link rel="stylesheet" href="../public/css/forms.css">
    <link rel="stylesheet" href="../public/css/responsive.css">
    
    <!-- ملفات CSS الخاصة بالصفحات -->
    <?php if (isset($css_file)): ?>
        <link rel="stylesheet" href="../public/css/<?php echo $css_file; ?>.css">
    <?php endif; ?>
    
    <!-- ملفات JS الأساسية -->
    <script src="../public/js/main.js" defer></script>
    <script src="../public/js/forms.js" defer></script>
    
    <!-- ملفات JS الخاصة بالصفحات -->
    <?php if (isset($js_file)): ?>
        <script src="../public/js/<?php echo $js_file; ?>.js" defer></script>
    <?php endif; ?>
</head>
<body>