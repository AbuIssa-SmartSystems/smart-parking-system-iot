<?php
include 'db.php'; // تأكد من ربط قاعدة البيانات 
if (isset($_GET['remainingSpaces'])) {
    
    $remainingSpaces = $_GET['remainingSpaces'];
    
    // كود الاتصال بـ Arduino
    require_once "php_serial.php"; // تأكد من وجود المكتبة

    $serial = new phpSerial;
    $serial->setup('COM_PORT'); // استبدل بـ COM Port المناسب
    $serial->sendMessage($remainingSpaces);
    
    echo "تم إرسال عدد الصفات المتاحة إلى Arduino: " . $remainingSpaces;
} else {
    echo "لا يوجد عدد صفات متاحة لإرساله.";
}
?>

<?php
require_once 'php_serial.php'; // تأكد من تضمين المكتبة

$serial = new phpSerial;

// إعداد المنفذ التسلسلي
$serial->deviceSet("COM3"); // تغيير هذا إلى المنفذ المناسب (مثل COM1, /dev/ttyUSB0)
$serial->baudrate(9600); // تعيين سرعة الباود

$serial->deviceOpen(); // فتح الاتصال

// إرسال رسالة إلى Arduino
$serial->sendMessage("Hello, Arduino!");

// الانتظار لفترة وجيزة لاستقبال البيانات
sleep(1);

// قراءة البيانات الواردة
$response = $serial->readPort();
echo "Received from Arduino: " . $response;

// إغلاق الاتصال
$serial->deviceClose();
?>
