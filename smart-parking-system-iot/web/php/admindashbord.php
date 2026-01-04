<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: Smartparking.php'); // إذا لم يكن المستخدم قد سجل الدخول، يتم توجيهه مرة أخرى
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            text-align: center;
        }
        header {
            background: #007bff;
            color: white;
            padding: 20px;
            border-radius: 10px;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        nav ul li {
            display: inline;
            margin-right: 15px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            margin-top: 20px;
        }
        .options {
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 400px;
        }
        footer {
            margin-top: 20px;
            font-size: 0.8em;
        }
    </style>
</head>
<body>

<header>
    <h1>لوحة التحكم - المرآب الذكي</h1>
</header>

<main>
    <div class="options">
        <h3>اختر من الخيارات التالية:</h3>
        <ul>
            <li><a href="ReportCust.php">تقرير الاشتراكات</a></li>
            <li><a href="GeneralReport.php">تقرير عام</a></li>
            <li><a href="Move.php">إضافة حركة دخول</a></li>
            <li><a href="SynchronizeData.php">تزامن بيانات</a></li>
            <li><a href="index.php">تسجيل خروج</a></li>
        </ul>
    </div>
</main>

<footer>
    <p>&copy; 2025 المرآب الذكي. جميع الحقوق محفوظة.</p>
</footer>

</body>
</html>