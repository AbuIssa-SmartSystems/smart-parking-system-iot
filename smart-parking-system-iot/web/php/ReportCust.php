<?php
// الاتصال بقاعدة البيانات
include 'db.php'; 
// الحصول على تاريخ اليوم
$currentDate = new DateTime();
// استعلام لعرض جميع الاشتراكات
$sql = "SELECT * FROM Cust";
$result = $conn->query($sql);
// عدادات الاشتراكات
$total = 0;
$activeCount = 0;
$expiredCount = 0;
// إنشاء مصفوفة لتخزين البيانات
$subscriptions = [];
while ($row = $result->fetch_assoc()) {
    $name = htmlspecialchars($row['Nam'] ?? 'غير متاح');
    $phone = htmlspecialchars($row['Phone'] ?? 'غير متاح');
    $type = htmlspecialchars($row['Type'] ?? 'غير متاح');
    $start = htmlspecialchars($row['Start'] ?? 'غير متاح');
    $end = htmlspecialchars($row['End'] ?? 'غير متاح');
    $carnum = htmlspecialchars($row['CarNum'] ?? 'غير متاح');
    $note = htmlspecialchars($row['Note'] ?? 'غير متاح');
    // تحويل تاريخ النهاية إلى كائن DateTime للمقارنة
    $endDate = ($end != 'غير متاح') ? new DateTime($end) : null;
    if ($endDate && $endDate < $currentDate) {
        $status = "منتهٍ";
        $statusClass = "expired";
        $expiredCount++;
    } else {
        $status = "نشط";
        $statusClass = "active";
        $activeCount++;
    }
    $total++;
    // تخزين البيانات في مصفوفة
    $subscriptions[] = [
        'name' => $name,
        'phone' => $phone,
        'type' => $type,
        'start' => $start,
        'end' => $end,
        'carnum' => $carnum,
        'note' => $note,
        'status' => $status,
        'statusClass' => $statusClass
    ];
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الاشتراكات</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background-color: #f4f4f4;
            direction: rtl;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); */
        }
        h1, h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .status {
            font-weight: bold;
        }
        .expired {
            color: red;
        }
        .active {
            color: green;
        }
        .back-button {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px;
            background-color: #007bff;
            color: white;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>تقرير الاشتراكات</h1>
    <?php if ($total > 0) : ?>
        <h3>إجمالي الاشتراكات: <?= $total ?> | نشطة: <?= $activeCount ?> | منتهية: <?= $expiredCount ?></h3>
        <table>
            <tr>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>نوع الاشتراك</th>
                <th>تاريخ البداية</th>
                <th>تاريخ النهاية</th>
                <th>رقم السيارة</th>
                <th>الملاحظات</th>
                <th>حالة الاشتراك</th>
            </tr>
            <?php foreach ($subscriptions as $sub) : ?>
            <tr>
                <td><?= $sub['name'] ?></td>
                <td><?= $sub['phone'] ?></td>
                <td><?= $sub['type'] ?></td>
                <td><?= $sub['start'] ?></td>
                <td><?= $sub['end'] ?></td>
                <td><?= $sub['carnum'] ?></td>
                <td><?= $sub['note'] ?></td>
                <td class="status <?= $sub['statusClass'] ?>"><?= $sub['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else : ?>
        <p>لا توجد اشتراكات في النظام.</p>
    <?php endif; ?>
    <a href="Cust.php" class="back-button">العودة إلى الصفحة الرئيسية</a>
</div>
</body>
</html>
<?php
$conn->close();
?>