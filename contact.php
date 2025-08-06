<?php
// إعدادات اللغة والعنوان
header('Content-Type: text/html; charset=utf-8');
$page_title = "شكرًا لتواصلكم معنا";

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جمع البيانات من النموذج
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);
    
    // معلومات البريد الإلكتروني
    $to = "wadmouse2@gmail.com";
    $subject = "رسالة جديدة من موقع معرض السيارات";
    $headers = "From: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    
    // محتوى الرسالة
    $email_content = "اسم المرسل: $name\n";
    $email_content .= "البريد الإلكتروني: $email\n";
    $email_content .= "الهاتف: $phone\n\n";
    $email_content .= "الرسالة:\n$message\n";
    
    // إرسال البريد
    $mail_sent = mail($to, $subject, $email_content, $headers);
    
    // عرض رسالة الشكر
    echo "<!DOCTYPE html>
    <html lang='ar' dir='rtl'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <link rel='stylesheet' href='style1.css'>
        <title>$page_title</title>
    </head>
    <body>
        <header>
            <div class='container'>
                <h1>معرض السيارات</h1>
            </div>
        </header>
        
        <main class='container thank-you-message'>
            <h2>شكرًا لك $name</h2>
            <p>لقد تم استلام رسالتك بنجاح وسنتواصل معك قريبًا.</p>";
            
    if (!$mail_sent) {
        echo "<p class='error'>حدث خطأ أثناء إرسال الرسالة، يرجى المحاولة لاحقًا.</p>";
    }
    
    echo "<a href='index.html' class='btn'>العودة إلى الصفحة الرئيسية</a>
        </main>
        
        <footer>
            <div class='container'>
                <div class='copyright'>
                    <p>تصميم ابوعبيدة حسن موسى</p>
                    <p>جميع الحقوق محفوظة @ " . date('Y') . "</p>
                </div>
            </div>
        </footer>
    </body>
    </html>";
} else {
    // إذا حاول المستخدم الوصول مباشرة إلى الصفحة بدون إرسال النموذج
    header("Location: index.html");
    exit();
}
?>