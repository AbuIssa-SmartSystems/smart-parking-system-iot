<?php
include 'db.php'; // الاتصال بقاعدة البيانات
// التحقق من وجود تواريخ للتصفية
$startDate = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$endDate = isset($_POST['end_date']) ? $_POST['end_date'] : '';
// إعداد متغيرات العد والتكلفة
$activeCount = 0;
$sharedCount = 0;
$closingSharedCount = 0;
$closingPaidCount = 0;
$totalCost = 0;
// إعداد استعلام افتراضي 
$query = "SELECT * FROM Movements";
$conditions = [];
if (!empty($startDate) && !empty($endDate)) {
    $conditions[] = "start >= '$startDate' AND end <= '$endDate'"; // تأكد من أن الحقول من نوع التاريخ
}
// إضافة الشروط إلى الاستعلام
if (count($conditions) > 0) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}
$result = $conn->query($query);
// معالجة النتائج
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // عد الحركات حسب الحالة
        if ($row['status'] == 'نشط') {
            $activeCount++;
        } elseif ($row['status'] == 'مشترك') {
            $sharedCount++;
        } elseif ($row['status'] == 'اغلاق مشترك') {
            $closingSharedCount++;
        } elseif ($row['status'] == 'اغلاق دافع') {
            $closingPaidCount++;
        }
        // جمع التكلفة
        $totalCost += $row['cost'];
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقرير العام</title>
    <style>
        body {
            font-family: 'tahoma', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            direction: rtl;
            text-align: right;
        }
        
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        input[type="date"], input[type="submit"] {
            padding: 10px;
            margin: 5px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .report {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <h1>التقرير العام للحركات</h1>
    <form method="POST" action="">
        <label for="start_date">تاريخ البداية:</label>
        <input type="date" name="start_date" id="start_date" required>

        <label for="end_date">تاريخ النهاية:</label>
        <input type="date" name="end_date" id="end_date" required>

        <input type="submit" value="تحديث">
    </form>

    <div class="report">
        <h2>نتائج التقرير</h2>
        <p>عدد الحركات النشطة: <?php echo $activeCount; ?></p>
        <p>عدد الحركات المشتركة: <?php echo $sharedCount; ?></p>
        <p>عدد حركات اغلاق مشترك: <?php echo $closingSharedCount; ?></p>
        <p>عدد حركات اغلاق دافع: <?php echo $closingPaidCount; ?></p>
        <p>الإجمالي: <?php echo $totalCost; ?> ل.س</p>
    </div>
</body>
</html>