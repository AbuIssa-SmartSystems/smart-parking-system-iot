<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// التحقق من وجود بيانات
if (!isset($_SESSION['user_data']) || !isset($_POST['payment_method'])) {
    header("Location: cust.php");
    exit();
}

// استلام البيانات
$userData = $_SESSION['user_data'];
$paymentMethod = $_POST['payment_method'];
$paymentDetail = $_POST['payment_detail'];
$currency = $_POST['currency'];
$conversionRate = isset($_POST['conversion_rate']) ? floatval($_POST['conversion_rate']) : null;

// معالجة المبلغ
$amountSYP = floatval($userData['amount']);
$convertedUSD = ($currency === 'usd' && $conversionRate > 0) ? round($amountSYP / $conversionRate, 2) : 0;
$finalAmountText = ($currency === 'usd') ? "$convertedUSD دولار أمريكي" : "$amountSYP ليرة سورية";

// إعداد الإيميل
$toEmail = $userData['email'];
$subject = "تأكيد الدفع - اشتراكك";

// محتوى الرسالة
$message = "
تمت عملية الدفع بنجاح ✅

🧾 تفاصيل الاشتراك:

- الاسم: {$userData['name']}
- رقم الهاتف: {$userData['phone']}
- رقم السيارة: {$userData['carnum']}
- نوع الاشتراك: " . ($userData['type'] == 'monthly' ? 'شهري' : 'سنوي') . "
- من: {$userData['start']} إلى {$userData['end']}
- رقم البطاقة: {$userData['card_number']}
- الملاحظات: {$userData['note']}

💰 تفاصيل الدفع:

- طريقة الدفع: " . ($paymentMethod == 'bank' ? 'حوالة بنكية' : 'سيريتل كاش') . "
- " . ($paymentMethod == 'bank' ? "رقم الحساب: " : "رقم سيريتل كاش: ") . "$paymentDetail
- العملة: " . ($currency == 'usd' ? 'دولار أمريكي' : 'ليرة سورية') . "
" . ($currency == 'usd' ? "- سعر الصرف: $conversionRate\n" : "") . "
- المبلغ المدفوع: $finalAmountText
";

// إرسال الإيميل عبر PHPMailer
$mail = new PHPMailer(true);
$mailSent = false;

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';      // SMTP Google
    $mail->SMTPAuth = true;
    $mail->Username = 'mhdaz0189@gmail.com';         // بريدك الحقيقي
    $mail->Password = 'jlcb reyy lnwb iizu';            // كلمة مرور التطبيق من Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('mhdaz0189@gmial.com', 'SmartParking');
    $mail->addAddress($toEmail, $userData['name']);

    $mail->Subject = $subject;
    $mail->Body    = $message;
    $mail->CharSet = "UTF-8";

    $mail->send();
    $mailSent = true;
} catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تم الدفع بنجاح</title>
    <style>
        body {
            font-family: 'tahoma', sans-serif;
            background-color: #f5f5f5;
            text-align: center;
            padding: 80px 20px;
            direction: rtl;
        }
        .message-box {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        h2 {
            color: #28a745;
            margin-bottom: 15px;
        }
        p {
            font-size: 16px;
            color: #333;
        }
        .note {
            margin-top: 20px;
            color: #555;
            background: #e0f9e4;
            padding: 15px;
            border-radius: 8px;
        }
        a.button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h2>✅ تم الدفع بنجاح!</h2>
        <p>شكراً لك، <?php echo htmlspecialchars($userData['name']); ?>.</p>
        <div class="note">
            تم إرسال إيصال الدفع إلى بريدك الإلكتروني: <strong><?php echo htmlspecialchars($toEmail); ?></strong>
        </div>
        <a href="cust.php" class="button">رجوع للصفحة الرئيسية</a>
    </div>
</body>
</html>