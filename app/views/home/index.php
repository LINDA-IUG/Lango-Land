<?php
$title = 'منصة تعليم اللغات للأطفال';
$css_file = 'home';
require_once '../app/views/layouts/header.php';
?>

<!-- Header -->
<header>
    <div class="container">
        <div class="nav-container">
            <a href="index.php?controller=home&action=index" class="logo">
                <img src="../public/images/logo.jpg" alt="شعار منصة تعليم اللغات للأطفال">
            </a>
            <div class="nav-links">
                <a href="index.php?controller=home&action=index" class="active">الرئيسية</a>
                <a href="#about">من نحن</a>
                <a href="#features">لماذا نحن</a>
                <a href="#contact">تواصل معنا</a>
            </div>
            <?php if (isLoggedIn()): ?>
                <a href="index.php?controller=parent&action=guide" class="join-btn">لوحة التحكم</a>
            <?php else: ?>
                <a href="index.php?controller=auth&action=register" class="join-btn">انضم الآن</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>رحلة ممتعة لتعلّم اللغات تبدأ من هنا</h1>
            <p>اكتشف منصة تعليمية عصرية تساعد طفلك على تعلّم العربية، الإنجليزية، والفرنسية بأسلوب تفاعلي مليء بالألوان والألعاب. تعليم ممتع للأطفال، وراحة بال للأهالي مع متابعة دقيقة لتقدم أبنائهم</p>
            <div class="hero-buttons">
                <a href="#languages" class="btn btn-secondary">ابدأ رحلة التعلم الآن</a>
                <a href="#contact" class="btn btn-primary">تواصل معنا</a>                    
            </div>
        </div>
    </div>
    
    <div class="hero-images">
        <div class="image-container image-1">
            <img src="../public/images/hero-images/Picture4.png" alt="طفل يتعلم اللغات">
        </div>
        <div class="image-container image-2">
            <img src="../public/images/hero-images/Picture3.png" alt="طفلة تتعلم اللغات">
        </div>
        <div class="image-container image-3">
            <img src="../public/images/hero-images/Picture2.png" alt="أطفال يتعلمون معًا">
        </div>
        <div class="image-container image-4">
            <img src="../public/images/hero-images/Picture1.png" alt="طفل يلعب ويتعلم">
        </div>
    </div>
    
    <div class="blur-overlay blur-1"></div>
    <div class="blur-overlay blur-2"></div>
    <div class="blur-overlay blur-3"></div>
    <div class="blur-overlay blur-4"></div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <div class="about-container">
            <div class="about-content">
                <h2>مكان يطمنك … ويفرح طفلك</h2>
                <p>إحنا فريق مؤمن إن التعليم مش لازم يكون ممل. عشان كده صممنا منصّة حديثة بتجمع بين التعلّم والمرح، وبتخلي الأطفال يستمتعوا بكل لحظة وهما بيتعلموا. هدفنا إننا نسهّل على الأهالي متابعة رحلة أولادهم التعليمية خطوة بخطوة، ونوفر للأطفال تجربة ممتعة من خلال الحروف، الأصوات، الألعاب التفاعلية، ونظام مكافآت يشجعهم يكملوا. مع منصتنا، طفلك يقدر يتعلم العربية، الإنجليزية، والفرنسية بطريقة عصرية، آمنة، وشيّقة، تخليه يحب التعلّم ويستفيد منه في مستقبله.</p>
                
                <div class="about-goals">
                    <h3>هدفنا مع كل طفل</h3>
                    <div class="goal-item">
                        <div class="goal-icon"></div>
                        <span>ينمّي مهاراته من بدري.</span>
                    </div>
                    <div class="goal-item">
                        <div class="goal-icon"></div>
                        <span>يتعلم بأسلوب مرح يناسب سنه.</span>
                    </div>
                    <div class="goal-item">
                        <div class="goal-icon"></div>
                        <span>يلاقي مكان يحس فيه بالأمان والسعادة.</span>
                    </div>
                </div>
            </div>
            
            <div class="about-images">
                <div class="about-image about-image-1">
                    <img src="../public/images/about-images/Picture3.png" alt="عائلة تتعلم معًا">
                </div>
                <div class="about-image about-image-2">
                    <img src="../public/images/about-images/Picture2.png" alt="أطفال يتعلمون اللغات">
                </div>
                <div class="about-image about-image-3">
                    <img src="../public/images/about-images/Picture1.png" alt="طفل يستمتع بالتعلم">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="features">
    <div class="container">
        <div class="section-header">
            <h2>استكشف عوالم لغوية جديدة</h2>
            <p>كل لغة هي مغامرة فريدة تنتظر طفلك ليكتشفها.</p>
        </div>
        
        <div class="features-grid">
            
            <div class="feature-card">
                <div class="feature-icon icon-4">
                    <img src="../public/images/icons/icon1.png" alt="ألعاب تعليمية ممتعة">
                </div>
                <div class="feature-content">
                    <h3>ألعاب تعليمية ممتعة</h3>
                    <p>مجموعة واسعة من الألعاب التي تجعل التعلم مغامرة لا تُنسى.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-3">
                    <img src="../public/images/icons/icon2.png" alt="متابعة للآباء">
                </div>
                <div class="feature-content">
                    <h3>متابعة للآباء</h3>
                    <p>لوحة تحكم خاصة لمتابعة تقدم أطفالكم خطوة بخطوة.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-2">
                    <img src="../public/images/icons/icon3.png" alt="نظام مكافآت محفز">
                </div>
                <div class="feature-content">
                    <h3>نظام مكافآت محفز</h3>
                    <p>يحصل الأطفال على نجوم وجوائز تشجعهم على تحقيق المزيد.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-1">
                    <img src="../public/images/icons/icon4.png" alt="دعم لغات متعددة">
                </div>
                <div class="feature-content">
                    <h3>دعم لغات متعددة</h3>
                    <p>منهج متكامل لتعلم العربية، الإنجليزية، والفرنسية بكفاءة.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Languages Section -->
<section class="languages" id="languages">
    <div class="container">
        <div class="languages-header">
            <h2>اختار اللغة اللي طفلك يحب يتعلمها</h2>
            <p>منصتنا بتقدّم تعليم تفاعلي لثلاث لغات أساسية، عشان تساعد طفلك يبدأ رحلته في تعلم اللغات بخطوات سهلة وممتعة</p>
        </div>
        
        <div class="languages-grid">                                               
            <div class="language-card">
                <div class="language-image">
                    <img src="../public/images/language-images/Picture1.png" alt="تعلم اللغة العربية">
                </div>
                <div class="language-content">
                    <div class="language-header">
                        <div class="language-name">العربية</div>
                    </div>
                    <p class="language-desc">رحلة ممتعة في أعماق لغة الضاد وثقافتها الغنية.</p>
                    <a href="http://localhost/project/public/index.php?controller=learning&action=storyDetail&lang=ar" class="language-btn">ابدأ</a>
                </div>
            </div>

            <div class="language-card">
                <div class="language-image">
                    <img src="../public/images/language-images/Picture2.png" alt="تعلم اللغة الإنجليزية">
                </div>
                <div class="language-content">
                    <div class="language-header">
                        <div class="language-name">English</div>
                    </div>
                    <p class="language-desc">اكتشف لغة العالم وتواصل مع ثقافات متنوعة.</p>
                    <a href="http://localhost/project/public/index.php?controller=learning&action=storyDetail&lang=en" class="language-btn">ابدأ</a>
                </div>
            </div>

            <div class="language-card">
                <div class="language-image">
                    <img src="../public/images/language-images/Picture3.png" alt="تعلم اللغة الفرنسية">
                </div>
                <div class="language-content">
                    <div class="language-header">
                        <div class="language-name">Français</div>
                    </div>
                    <p class="language-desc">تعلم لغة الفن والأناقة بأسلوب شيق ومبتكر.</p>
                    <a href="http://localhost/project/public/index.php?controller=learning&action=storyDetail&lang=fr" class="language-btn">ابدأ</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <div class="contact-container">
            <div class="contact-info">
                <h2>تواصل معنا</h2>
                <p>نحن هنا لمساعدتك املأ النموذج أو تواصل معنا مباشرة عبر القنوات المتاحة. فريقنا مستعد للإجابة على استفساراتك.</p>
                
                <div class="contact-details">
                    <div class="contact-item">                         
                        <div class="contact-icon">
                            <img src="../public/images/icons/icon5.png" alt="أيقونة الهاتف">
                        </div>
                        <div class="contact-text">0100 000 0000</div>
                    </div>
                    
                    <div class="contact-item">      
                        <div class="contact-icon">
                            <img src="../public/images/icons/icon6.png" alt="أيقونة البريد">
                        </div>
                        <div class="contact-text">info@kids.com</div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <form method="POST" action="index.php?controller=inquiry&action=process">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="parent_name" class="form-control" placeholder="الاسم بالكامل" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-control" placeholder="البريد الالكتروني" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="phone" class="form-control" placeholder="رقم الهاتف" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" class="form-control" placeholder="عنوان الرسالة" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" class="form-control" placeholder="الرسالة" required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn"> <img src="../public/images/icons/icon15.png" alt="إرسال" class="social-icon">أرسل رسالتك</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-container">
            <div class="footer-section footer-about">
                <div class="footer-logo"><a href="#" class="logo"><img src="../public/images/logo.jpg" alt="شعار منصة تعليم اللغات للأطفال"></a></div>
                <p>منصتنا بتساعد أطفالك يتعلموا اللغات (العربية – الإنجليزية – الفرنسية) بطريقة ممتعة وتفاعلية، تجمع بين اللعب والتعلم، عشان يبقوا مميزين من الصغر</p>
                <div class="footer-social">
                    <div class="social-icon"><a href="https://instagram.com" class="social-icon"><img src="../public/images/icons/icon7.png" alt="انستجرام"></a></div>
                    <div class="social-icon"><a href="https://twitter.com" class="social-icon"><img src="../public/images/icons/icon8.png" alt="تويتر"></a></div>
                    <div class="social-icon"><a href="https://web.whatsapp.com" class="social-icon"><img src="../public/images/icons/icon9.png" alt="واتساب"></a></div>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>روابط مهمة</h4>
                <div class="footer-links">
                    <a href="index.php?controller=home&action=index">الرئيسية</a>
                    <a href="#about">من نحن</a>
                    <a href="#features">لماذا نحن</a>
                    <a href="#contact">تواصل معنا</a>
                    <a href="https://policies.google.com/privacy">سياسة الخصوصية</a>
                </div>
            </div>

            <div class="footer-section">
                <h4>تواصل معنا</h4>
                <div class="footer-links">
                    <div class="contact-item">                          
                        <div class="contact-icon"><img src="../public/images/icons/icon13.png" alt="أيقونة البريد"></div>
                        <div class="contact-text">info@kids.com</div>
                    </div>
                    <div class="contact-item">            
                        <div class="contact-icon"><img src="../public/images/icons/icon14.png" alt="أيقونة الهاتف"></div>
                        <div class="contact-text">0100 000 0000</div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <div class="footer-bottom">
            <p>جميع الحقوق محفوظة ومسجلة.</p>
        </div>
    </div>
</footer>

</body>
</html>