<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact'])) {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = strip_tags(trim($_POST["message"]));
    
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "الرجاء ملء جميع الحقول بشكل صحيح";
    } else {
        $recipient = "mmllppoo5551@gmail.com";
        $subject = "رسالة جديدة من موقع القيصر اليماني";
        $email_content = "الاسم: $name\n";
        $email_content .= "البريد الإلكتروني: $email\n\n";
        $email_content .= "الرسالة:\n$message\n";
        
        $email_headers = "From: $name <$email>";
        
        if (mail($recipient, $subject, $email_content, $email_headers)) {
            $success_message = "تم إرسال رسالتك بنجاح! سيتم الرد عليك قريباً.";
        } else {
            $error_message = "حدث خطأ أثناء محاولة إرسال رسالتك. الرجاء المحاولة مرة أخرى.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إمبراطور المجال - القيصر اليماني</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* التنسيق العام - مع تحسينات للأداء */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }

        body {
            background-color: #0a0a0a;
            color: #00ff00;
            line-height: 1.6;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(0, 50, 0, 0.3) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(50, 0, 0, 0.3) 0%, transparent 40%),
                linear-gradient(rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.9)), 
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23000"/><path d="M0 0L100 100M100 0L0 100" stroke="%23003311" stroke-width="0.5"/><text x="50" y="50" font-family="monospace" font-size="3" fill="%23003311" text-anchor="middle" dominant-baseline="middle">0x55 0x4A 0x7F 0xE2</text></svg>');
        }

        /* تأثير الكتابة الخضراء */
        @keyframes flicker {
            0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% {
                text-shadow:
                    0 0 4px #00ff00,
                    0 0 11px #00ff00,
                    0 0 19px #00ff00;
            }
            20%, 24%, 55% {
                text-shadow: none;
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 255, 0, 0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(0, 255, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 255, 0, 0);
            }
        }

        @keyframes colorChange {
            0% { color: #00ff00; }
            25% { color: #ff0000; }
            50% { color: #00ffff; }
            75% { color: #ffff00; }
            100% { color: #00ff00; }
        }

        @keyframes glow {
            0% { text-shadow: 0 0 5px #00ff00; }
            50% { text-shadow: 0 0 20px #00ff00, 0 0 30px #ff0000; }
            100% { text-shadow: 0 0 5px #00ff00; }
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }

        /* شريط التنقل - مبسط */
        header {
            background: rgba(0, 0, 0, 0.8);
            color: #00ff00;
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #00ff00;
            backdrop-filter: blur(5px);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.5rem;
            animation: flicker 3s infinite alternate;
        }

        .logo h1 span {
            color: #ff0000;
        }

        .logo p {
            font-size: 0.8rem;
            opacity: 0.8;
            color: #0fa;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li a {
            color: #00ff00;
            text-decoration: none;
            margin-right: 1.2rem;
            font-weight: bold;
            transition: all 0.3s;
            position: relative;
        }

        nav ul li a:hover {
            color: #ff0000;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #ff0000;
            transition: width 0.3s;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* الصفحة الرئيسية - مبسطة للأداء */
        .hero {
            background: rgba(0, 0, 0, 0.85);
            height: 100vh;
            display: flex;
            align-items: center;
            text-align: center;
            padding: 0 2rem;
            color: #00ff00;
            margin-top: 60px;
            border-bottom: 1px solid #00ff00;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="none"/><path d="M0,0L200,200M200,0L0,200" stroke="%23003311" stroke-width="0.5"/></svg>');
            opacity: 0.3;
            z-index: -1;
        }

        .hero-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 0 10px #00ff00;
            animation: flicker 3s infinite alternate, float 4s ease-in-out infinite;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            color: #0fa;
        }

        .btn {
            background: transparent;
            color: #00ff00;
            padding: 0.8rem 1.8rem;
            border: 2px solid #00ff00;
            border-radius: 0;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: pulse 2s infinite;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: #00ff00;
            transition: all 0.4s;
            z-index: -1;
        }

        .btn:hover {
            color: #000;
            animation: none;
        }

        .btn:hover::before {
            left: 0;
        }

        /* الأقسام - مبسطة */
        section {
            padding: 4rem 1.5rem;
            border-bottom: 1px solid #222;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(3px);
            position: relative;
            overflow: hidden;
        }

        section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200"><rect width="200" height="200" fill="none"/><path d="M0,0L200,200M200,0L0,200" stroke="%23003311" stroke-width="0.5"/></svg>');
            opacity: 0.2;
            z-index: -1;
        }

        h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.2rem;
            color: #00ff00;
            position: relative;
            animation: flicker 3s infinite alternate;
        }

        h2::after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: #ff0000;
            margin: 15px auto;
            box-shadow: 0 0 15px #ff0000;
        }

        /* قسم "من أنا" */
        .about-content {
            display: flex;
            align-items: center;
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            flex-wrap: wrap;
            justify-content: center;
        }

        .profile-img {
            border-radius: 10px;
            border: 3px solid #00ff00;
            width: 300px;
            height: 300px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300"><rect width="300" height="300" fill="%23111"/><circle cx="150" cy="120" r="50" fill="%23333"/><rect x="100" y="180" width="100" height="80" fill="%23333"/><path d="M140,120 Q150,100 160,120" stroke="%23000" stroke-width="5" fill="none"/><rect x="140" y="140" width="20" height="10" fill="%23000"/><path d="M100,230 L130,250 L170,250 L200,230" fill="%23000"/></svg>') center/cover;
            box-shadow: 0 0 30px #00ff00;
            position: relative;
            overflow: hidden;
            animation: float 6s ease-in-out infinite;
        }

        .profile-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0,255,0,0.1), rgba(255,0,0,0.1));
            animation: scan 3s infinite linear;
        }

        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        .about-text {
            flex: 1;
            min-width: 300px;
            color: #0fa;
            font-size: 1rem;
            line-height: 1.8;
        }

        .name-highlight {
            font-size: 1.8rem;
            font-weight: bold;
            animation: colorChange 5s infinite, glow 3s infinite;
            display: inline-block;
            margin: 10px 0;
            text-transform: uppercase;
        }

        /* المدونة - مبسطة */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .blog-card {
            background: rgba(17, 17, 17, 0.8);
            padding: 2rem;
            border-radius: 5px;
            border: 1px solid #333;
            transition: all 0.3s;
            backdrop-filter: blur(2px);
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.2);
        }

        .blog-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(0,255,0,0.05), transparent);
            z-index: -1;
        }

        .blog-card:hover {
            transform: translateY(-15px);
            border-color: #ff0000;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.5);
        }

        .blog-card h3 {
            color: #00ff00;
            margin-bottom: 1.2rem;
            font-size: 1.3rem;
            position: relative;
            display: inline-block;
            animation: flicker 3s infinite alternate;
        }

        .blog-card h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #ff0000;
            box-shadow: 0 0 10px #ff0000;
        }

        .blog-card p, .blog-card li {
            color: #0fa;
            font-size: 1rem;
            margin-bottom: 0.8rem;
            line-height: 1.6;
        }

        .blog-card ul {
            padding-left: 1.5rem;
            margin-top: 1rem;
        }

        .blog-card a {
            color: #0fa;
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
            display: inline-block;
            padding: 2px 0;
        }

        .blog-card a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: #ff0000;
            transition: width 0.3s;
            box-shadow: 0 0 5px #ff0000;
        }

        .blog-card a:hover {
            color: #ff0000;
        }

        .blog-card a:hover::after {
            width: 100%;
        }

        /* تواصل - زر تلجرام */
        .telegram-section {
            text-align: center;
            padding: 3rem 1.5rem;
            background: rgba(0, 0, 0, 0.9);
            border-top: 2px solid #0088cc;
            position: relative;
            overflow: hidden;
        }

        .telegram-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 30% 40%, rgba(0, 136, 204, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 70% 60%, rgba(0, 136, 204, 0.1) 0%, transparent 40%);
            z-index: -1;
        }

        .telegram-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0088cc;
            color: white;
            padding: 1rem 2.5rem;
            font-size: 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 136, 204, 0.4);
            animation: pulse-telegram 2s infinite;
            margin-top: 1.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .telegram-btn i {
            margin-left: 10px;
            font-size: 1.5rem;
        }

        .telegram-btn:hover {
            background: #006699;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 136, 204, 0.6);
            animation: none;
        }

        @keyframes pulse-telegram {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 136, 204, 0.6);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(0, 136, 204, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 136, 204, 0);
            }
        }

        /* التذييل - مبسط */
        footer {
            background: rgba(0, 0, 0, 0.95);
            color: #00ff00;
            text-align: center;
            padding: 2.5rem;
            border-top: 1px solid #00ff00;
            backdrop-filter: blur(5px);
        }

        .social-icons {
            margin-top: 1.5rem;
        }

        .social-icons a {
            color: #00ff00;
            margin: 0 1rem;
            font-size: 1.8rem;
            transition: all 0.3s;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }

        .social-icons a:nth-child(1) { animation-delay: 0s; }
        .social-icons a:nth-child(2) { animation-delay: 0.2s; }
        .social-icons a:nth-child(3) { animation-delay: 0.4s; }
        .social-icons a:nth-child(4) { animation-delay: 0.6s; }

        .social-icons a:hover {
            color: #ff0000;
            transform: translateY(-10px);
            animation: none;
        }

        /* تأثيرات التمرير - مبسطة */
        .scroll-effect {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .scroll-effect.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* القائمة المتنقلة للهواتف */
        .menu-toggle {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: #00ff00;
        }

        /* صفحة الدخول - مع الرمز السري */
        .entry-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: #ff0000;
            text-align: center;
            font-family: 'Courier New', monospace;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 0, 0, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(255, 0, 0, 0.1) 0%, transparent 40%),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23000"/><path d="M0 0L100 100M100 0L0 100" stroke="%23330000" stroke-width="1"/><text x="50" y="30" font-family="monospace" font-size="4" fill="%23ff0000" text-anchor="middle" dominant-baseline="middle">[!]</text></svg>');
        }

        .entry-content {
            background: rgba(0, 0, 0, 0.9);
            padding: 3rem;
            border: 3px solid #ff0000;
            border-radius: 10px;
            box-shadow: 0 0 40px rgba(255, 0, 0, 0.8);
            max-width: 600px;
            width: 90%;
        }

        .entry-content h1 {
            font-size: 2.8rem;
            margin-bottom: 1.8rem;
            text-shadow: 0 0 15px #ff0000;
            animation: flicker 0.3s infinite alternate;
            color: #ff0000;
        }

        .entry-content p {
            font-size: 1.3rem;
            color: #ff5555;
            margin: 0.8rem 0;
            line-height: 1.8;
            text-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
        }

        .entry-content .highlight {
            color: #00ff00;
            font-weight: bold;
            text-shadow: 0 0 10px #00ff00;
            font-size: 1.4rem;
        }

        .code-input {
            margin: 2.5rem auto;
            display: flex;
            justify-content: center;
        }

        .code-input input {
            width: 220px;
            padding: 1rem;
            font-size: 1.8rem;
            text-align: center;
            background: #111;
            color: #ff0000;
            border: 3px solid #ff0000;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            letter-spacing: 8px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.7);
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.7);
        }

        .code-input input:focus {
            outline: none;
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.9);
        }

        .error-message {
            color: #ff0000;
            margin-top: 1.5rem;
            font-size: 1.2rem;
            height: 1.8rem;
            text-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
        }

        .access-denied {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            color: #ff0000;
            display: none;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.7);
        }

        .access-denied h2 {
            font-size: 3.5rem;
            animation: flicker 0.1s infinite alternate;
            margin-bottom: 1.5rem;
        }

        /* التجاوب مع الشاشات الصغيرة */
        @media (max-width: 768px) {
            nav ul {
                display: none;
                flex-direction: column;
                width: 100%;
                position: absolute;
                top: 60px;
                left: 0;
                background: rgba(0, 0, 0, 0.95);
                padding: 1rem;
                border: 1px solid #00ff00;
                backdrop-filter: blur(5px);
            }

            nav ul.show {
                display: flex;
            }

            nav ul li {
                margin: 1rem 0;
            }

            .menu-toggle {
                display: block;
            }

            .about-content {
                flex-direction: column;
                text-align: center;
            }

            .hero-content h2 {
                font-size: 2rem;
            }
            
            .entry-content {
                padding: 1.8rem;
            }
            
            .entry-content h1 {
                font-size: 2.2rem;
            }
            
            .name-highlight {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- صفحة الدخول -->
    <div class="entry-screen" id="entryScreen">
        <div class="entry-content">
            <h1>إمبراطور المجال</h1>
            <p>القيصر اليماني</p>
            <p class="highlight">موقع لتعلم أخطر أدوات الاختراق والتكنولوجيا المتقدمة</p>
            <p>مدخل إلى عالم القرصنة الأخلاقية والذكاء الاصطناعي</p>
            <p>للأشخاص ذوي الخبرة فقط</p>
            
            <div class="code-input">
                <input type="password" id="accessCode" placeholder="أدخل رمز الدخول" maxlength="4">
            </div>
            <div class="error-message" id="errorMsg"></div>
        </div>
        
        <div class="access-denied" id="accessDenied">
            <h2>تم رفض الوصول!</h2>
            <p>الرجاء المحاولة مرة أخرى</p>
        </div>
    </div>

    <!-- الموقع الرئيسي (مخفي في البداية) -->
    <div id="mainSite" style="display: none;">
        <!-- شريط التنقل -->
        <header>
            <nav>
                <div class="logo">
                    <h1><span>إمبراطور</span> المجال</h1>
                    <p>القيصر اليماني - سيد الشبكات المظلمة</p>
                </div>
                <div class="menu-toggle" id="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
                <ul id="nav-menu">
                    <li><a href="#home">الرئيسية</a></li>
                    <li><a href="#about">من أنا؟</a></li>
                    <li><a href="#cyber">الأمن السيبراني</a></li>
                    <li><a href="#ai">الذكاء الاصطناعي</a></li>
                </ul>
            </nav>
        </header>

        <!-- الصفحة الرئيسية -->
        <section id="home" class="hero">
            <div class="hero-content scroll-effect">
                <h2>مرحباً في عالم القيصر اليماني</h2>
                <p>حيث التقنية والأمن السيبراني والذكاء الاصطناعي تلتقي في مكان واحد. هنا تتعلم كيف تحمي نفسك وتطور مهاراتك في العالم الرقمي.</p>
                <a href="#about" class="btn">ابدأ الرحلة</a>
            </div>
        </section>

        <!-- قسم "من أنا" -->
        <section id="about" class="about">
            <h2>من أنا؟</h2>
            <div class="about-content scroll-effect">
                <div class="profile-img"></div>
                <div class="about-text">
                    <p>أنا <span class="name-highlight">القيصر اليماني</span>، مطور مواقع ويب، خبير أمن سيبراني، وباحث في مجال الذكاء الاصطناعي. هدفي نشر المعرفة التقنية وتطوير مهارات الأمن السيبراني في العالم العربي.</p>
                    <p>أعمل في مجال الاختراق الأخلاقي وتطوير أنظمة الحماية منذ أكثر من 7 سنوات. لدي خبرة واسعة في تأمين الشبكات والأنظمة ضد الهجمات السيبرانية.</p>
                    <p>اسمي ليس مجرد لقب، إنه رمز للتميز والتفوق في عالم التكنولوجيا المظلم. مهمتي هي تدريب الجيل القادم من محترفي الأمن السيبراني.</p>
                    <a href="#cyber" class="btn">استكشف أدواتي</a>
                </div>
            </div>
        </section>

        <!-- الأمن السيبراني -->
        <section id="cyber" class="blog">
            <h2>الأمن السيبراني</h2>
            <div class="blog-grid">
                <div class="blog-card scroll-effect">
                    <h3>أدوات اختبار اختراق وهمية</h3>
                    <p>جرب هذه الأدوات لاختبار مهاراتك في الاختراق الأخلاقي:</p>
                    <ul>
                        <li><a href="https://overthewire.org/wargames/" target="_blank">OverTheWire (ألعاب حرب)</a></li>
                        <li><a href="https://www.hackthebox.com/" target="_blank">Hack The Box</a></li>
                        <li><a href="https://tryhackme.com/" target="_blank">TryHackMe</a></li>
                        <li><a href="https://www.vulnhub.com/" target="_blank">VulnHub</a></li>
                    </ul>
                </div>
                <div class="blog-card scroll-effect" style="transition-delay: 0.2s">
                    <h3>مواقع تعلم الأمن السيبراني مجاناً</h3>
                    <p>أفضل المصادر لتعلم الأمن السيبراني:</p>
                    <ul>
                        <li><a href="https://www.cybrary.it/" target="_blank">Cybrary</a></li>
                        <li><a href="https://www.eccouncil.org/programs/certified-ethical-hacker-ceh/" target="_blank">CEH Ethical Hacking</a></li>
                        <li><a href="https://www.sans.org/cyber-security-courses/" target="_blank">SANS Cyber Aces</a></li>
                        <li><a href="https://www.coursera.org/specializations/intro-cyber-security" target="_blank">Coursera Cybersecurity</a></li>
                    </ul>
                </div>
                <div class="blog-card scroll-effect" style="transition-delay: 0.4s">
                    <h3>أدوات أمنية قوية</h3>
                    <p>مجموعة من الأدوات التي يستخدمها المحترفون:</p>
                    <ul>
                        <li>Kali Linux - نظام تشغيل للمختبرين الأمنيين</li>
                        <li>Metasploit - إطار اختبار الاختراق</li>
                        <li>Wireshark - محلل بروتوكولات الشبكات</li>
                        <li>Burp Suite - اختبار تطبيقات الويب</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- الذكاء الاصطناعي -->
        <section id="ai" class="blog">
            <h2>الذكاء الاصطناعي</h2>
            <div class="blog-grid">
                <div class="blog-card scroll-effect">
                    <h3>أدوات الذكاء الاصطناعي المتقدمة</h3>
                    <p>أقوى أدوات الذكاء الاصطناعي للاستخدامات المتقدمة:</p>
                    <ul>
                        <li><a href="https://openai.com/" target="_blank">OpenAI (مطور ChatGPT)</a></li>
                        <li><a href="https://www.midjourney.com/" target="_blank">Midjourney (لإنشاء الصور)</a></li>
                        <li><a href="https://github.com/features/copilot" target="_blank">GitHub Copilot (مبرمج الذكاء الاصطناعي)</a></li>
                        <li><a href="https://deepai.org/" target="_blank">DeepAI (أدوات متقدمة)</a></li>
                    </ul>
                </div>
                <div class="blog-card scroll-effect" style="transition-delay: 0.2s">
                    <h3>أدوات الذكاء الاصطناعي "الشريرة"</h3>
                    <p>أدوات يمكن استخدامها لأغراض غير أخلاقية:</p>
                    <ul>
                        <li><a href="https://deepfakesweb.com/" target="_blank">Deepfakes Web (إنشاء فيديوهات مزيفة)</a></li>
                        <li><a href="https://github.com/iperov/DeepFaceLab" target="_blank">DeepFaceLab (تطبيق سطح مكتب لإنشاء فيديوهات مزيفة)</a></li>
                        <li><a href="https://github.com/neonbjb/tortoise-tts" target="_blank">Tortoise TTS (استنساخ الأصوات)</a></li>
                        <li><a href="https://github.com/sensity-ai/dot" target="_blank">Sensity AI (كشف المحتوى المزيف)</a></li>
                    </ul>
                </div>
                <div class="blog-card scroll-effect" style="transition-delay: 0.4s">
                    <h3>مصادر تعلم الذكاء الاصطناعي</h3>
                    <p>مواقع لتعلم وتطوير مهارات الذكاء الاصطناعي:</p>
                    <ul>
                        <li><a href="https://www.deeplearning.ai/" target="_blank">DeepLearning.AI</a></li>
                        <li><a href="https://www.fast.ai/" target="_blank">Fast.ai</a></li>
                        <li><a href="https://www.kaggle.com/learn" target="_blank">Kaggle Learn</a></li>
                        <li><a href="https://www.coursera.org/specializations/deep-learning" target="_blank">Coursera Deep Learning</a></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- زر تواصل تلجرام -->
        <div class="telegram-section scroll-effect">
            <h2>تواصل مع القيصر اليماني</h2>
            <p>هل لديك استفسار أو ترغب في التعاون؟ تواصل معي مباشرة عبر تلجرام</p>
            <a href="https://t.me/ooppll2134bot" class="telegram-btn" target="_blank">
                <i class="fab fa-telegram"></i>
                تواصل معي الآن
            </a>
        </div>

        <!-- تذييل الصفحة -->
        <footer>
            <p>© 2023 إمبراطور المجال - القيصر اليماني. جميع الحقوق محفوظة.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
            </div>
        </footer>
    </div>

    <script>
        // صفحة الدخول والتحقق من الرمز
        const accessCode = '5551';
        const accessInput = document.getElementById('accessCode');
        const errorMsg = document.getElementById('errorMsg');
        const accessDenied = document.getElementById('accessDenied');
        const entryScreen = document.getElementById('entryScreen');
        const mainSite = document.getElementById('mainSite');
        
        accessInput.addEventListener('keyup', function(e) {
            if (this.value.length === 4) {
                if (this.value === accessCode) {
                    // دخول ناجح
                    entryScreen.style.animation = 'fadeOut 1s forwards';
                    setTimeout(() => {
                        entryScreen.style.display = 'none';
                        mainSite.style.display = 'block';
                    }, 1000);
                } else {
                    // رمز خاطئ
                    errorMsg.textContent = 'رمز الدخول غير صحيح!';
                    this.value = '';
                    this.focus();
                    
                    // عرض رسالة رفض الوصول
                    accessDenied.style.display = 'flex';
                    setTimeout(() => {
                        accessDenied.style.display = 'none';
                    }, 2000);
                }
            } else {
                errorMsg.textContent = '';
            }
        });

        // تأثيرات التمرير للعناصر
        const scrollElements = document.querySelectorAll('.scroll-effect');
        
        const handleScrollAnimation = () => {
            scrollElements.forEach((el) => {
                const elementTop = el.getBoundingClientRect().top;
                if (elementTop <= window.innerHeight * 0.85) {
                    el.classList.add('visible');
                }
            });
        };
        
        window.addEventListener('scroll', handleScrollAnimation);
        
        // تنعيم التمرير للروابط الداخلية
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
                
                // إغلاق القائمة المتنقلة إذا كانت مفتوحة
                if (document.getElementById('nav-menu').classList.contains('show')) {
                    document.getElementById('nav-menu').classList.remove('show');
                }
            });
        });

        // القائمة المتنقلة للهواتف
        document.getElementById('mobile-menu').addEventListener('click', function() {
            document.getElementById('nav-menu').classList.toggle('show');
        });

        // تحريك المؤثرات عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            // إضافة تأثيرات CSS
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; visibility: hidden; }
                }
            `;
            document.head.appendChild(style);
            
            // تنفيذ تأثيرات التمرير
            handleScrollAnimation();
        });
    </script>
</body>
</html>