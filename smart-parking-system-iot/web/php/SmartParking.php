


<?php
session_start();
include 'db.php'; // تأكد من الاتصال بقاعدة البيانات

// متغيرات للاشتراك
$subscriptionMessage = "";

// معالجة الاشتراك
if (isset($_POST['subscribe'])) {
    $email = $_POST['email'];
    // إدخال البريد الإلكتروني إلى قاعدة البيانات
   // $sql = "INSERT INTO customers (email) VALUES ('$email')";
  //  if ($conn->query($sql) === TRUE) {
  //      $subscriptionMessage = "تم الاشتراك بنجاح!";
  //  } else {
  //      $subscriptionMessage = "حدث خطأ أثناء الاشتراك.";
  //  }
}

// معالجة تسجيل الدخول
if (isset($_POST['admin_login'])) {
    $password = $_POST['password'];
    if ($password == '99') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admindashbord.php'); // توجه إلى صفحة لوحة التحكم
        exit();
    } else {
        $adminMessage = "كلمة المرور خاطئة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المرآب الذكي</title>
    <style>
        body {
            font-family: 'tahoma', sans-serif;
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
        .subscription-form, .admin-login-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 20px auto;
            width: 300px;
        }
        input[type="text"], input[type="email"], input[type="password"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        footer {
            margin-top: 20px;
            font-size: 0.8em;
        }
    </style>
</head>
<body>

<header>
    <h1>مرآب السيارات الذكي</h1>
    <nav>
        <ul>
            <li><a href="#">الصفحة الرئيسية</a></li>
            <li><a href="#subscribe">اشترك معنا</a></li>
            <li><a href="#admin">تسجيل دخول المسؤول</a></li>
        </ul>
    </nav>
</header>

<main>
    <h2>مرحبًا بك في مرآب السيارات الذكي</h2>
    <p>استمتع بخدماتنا الكثيرة وكن جزءًا من عالمنا الذكي في إدارة السيارات.</p>
    <img src="https://sensordynamics.com.au/wp-content/uploads/2023/06/smart-parking.jpeg" alt="صورة المرآب" style="width:80%; max-width:600px; border-radius: 10px;">

    <div id="subscribe" class="subscription-form">
        <h3>اشترك معنا</h3>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="submit" name="subscribe" value="اشتراك">

        </form>
        <p style="color:green;"><?php echo $subscriptionMessage; ?></p>
    </div>

    <div id="admin" class="admin-login-form">
        <h3>تسجيل دخول المسؤول</h3>
        <form method="POST" action="">
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="submit" name="admin_login" value="دخول">
        </form>
        <p style="color:red;"><?php if(isset($adminMessage)) echo $adminMessage; ?></p>
    </div>
</main>

<footer>
    <p>&copy; 2023 المرآب الذكي. جميع الحقوق محفوظة.</p>
</footer>

</body>
</html>