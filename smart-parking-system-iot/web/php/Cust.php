<?php
include 'db.php'; // تأكد من وجود اتصال بقاعدة البيانات هنا
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من النموذج
    $nam = $_POST['nam'];
    $phone = $_POST['Phone'];
    $type = $_POST['Type'];
    $start = $_POST['start'];
    $end = $_POST['End'];
    $carnum = $_POST['Carnum'];
    $note = $_POST['Note'];
    $card_number = $_POST['CardNumber'];
    $email = $_POST['email'];

    // التحقق من أن جميع الحقول غير فارغة
    if (empty($nam) || empty($phone) || empty($type) || empty($start) || empty($end) || empty($carnum) || empty($card_number) || empty($email)) {
        echo "يرجى كتابة كافة المعلومات";
    } else {
        // إدخال البيانات إلى قاعدة البيانات
        $sql = "INSERT INTO Cust (nam, phone, type, start, end, carnum, Note, card_number, email) 
                VALUES ('$nam', '$phone', '$type', '$start', '$end', '$carnum', '$note', '$card_number', '$email')";
        if ($conn->query($sql) === TRUE) {
            // تخزين المعلومات في الجلسة
            session_start();
            $_SESSION['user_data'] = [
                'name' => $nam,
                'phone' => $phone,
                'type' => $type,
                'start' => $start,
                'end' => $end,
                'carnum' => $carnum,
                'note' => $note,
                'card_number' => $card_number,
                'email' => $email,
                'amount' => ($type == 'monthly') ? 50000 : 500000 // تحديد المبلغ
            ];
            // إعادة التوجيه إلى صفحة cash.php
            header("Location: cash.php");
            exit();
        } else {
            echo "حدث خطأ: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Smart</title>
    <style>
       body {
    font-family: 'Cairo', sans-serif;
    background: linear-gradient(to right, #74ebd5, #ACB6E5);
    direction: rtl;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    max-width: 800px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 0 30px rgba(0,0,0,0.1);
    overflow: hidden;
}

.header {
    background-color: #007BFF;
    padding: 20px;
    color: white;
    border-radius: 15px 15px 0 0;
}

h1 {
    margin: 0;
    font-size: 28px;
}

.form-container table {
    width: 100%;
    padding: 20px;
}

th, td {
    padding: 10px;
    text-align: right;
}

input, select {
    width: 95%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.button {
    background-color: #28a745;
    color: white;
    padding: 10px 20px;
    margin-top: 15px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.button:hover {
    background-color: #218838;
}


    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>مرحبا بك في Parking Smart</h1>
        </div>
        <!-- خانات البيانات -->
        <div class="form-container">
            <form method="POST" action="cust.php" onreset="return confirm('هل تريد تأكيد مسح البيانات؟');">
                <table>
                    <tr>
                        <th><label for="nam">الاسم:</label></th>
                        <td><input type="text" name="nam" id="nam" required></td>
                    </tr>
                    <tr>
                        <th><label for="Phone">رقم الهاتف:</label></th>
                        <td><input type="text" name="Phone" id="Phone" required></td>
                    </tr>
                    <tr>
                        <th><label for="Type">نوع الاشتراك:</label></th>
                        <td>
                            <select name="Type" id="Type" required>
                                <option value="monthly">شهري</option>
                                <option value="yearly">سنوي</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="start">تاريخ البداية:</label></th>
                        <td><input type="date" name="start" id="start" required></td>
                    </tr>
                    <tr>
                        <th><label for="end">تاريخ النهاية:</label></th>
                        <td><input type="date" name="End" id="end" required></td>
                    </tr>
                    <tr>
                        <th><label for="CardNumber">رقم البطاقة:</label></th>
                        <td><input type="text" name="CardNumber" id="CardNumber" required></td>
                    </tr>
                    <tr>
                        <th><label for="Carnum">رقم السيارة:</label></th>
                        <td><input type="text" name="Carnum" id="Carnum" required></td>
                    </tr>
                    <tr>
                        <th><label for="Note">ملاحظات:</label></th>
                        <td><input type="text" name="Note" id="Note"></td>
                    </tr>
                    <tr>
                        <th><label for="email">البريد الإلكتروني:</label></th>
                        <td><input type="email" name="email" id="email" required></td>
                    </tr>
                    <tr class="submit-row">
                        <td colspan="2">
                            <input type="submit" value="تسجيل" class="button">
                            <input type="reset" value="جديد">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</body>
</html>