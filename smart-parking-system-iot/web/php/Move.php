<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $CarNum = $_GET['CarNum'] ?? 0;
    $cost = $_GET['cost'] === "null" ? date("Y-m-d-H:i:s") : $_GET['start'];
    $start = $_GET['start'] === "null" ? date("Y-m-d-H:i:s") : $_GET['end'];
    $end = $_GET['end'] ?? null;
    $status = $_GET['status'] ?? null;

    // ✅ إصلاح الشرط المنطقي:
    if (empty($CarNum) || empty($cost) || empty($start) || empty($end) || empty($status)) {
        echo "يرجى ملء جميع الحقول.";
    } else {
        $sql = "INSERT INTO Movements (CarNum, cost, start, end, status) 
 VALUES ('$CarNum', '$cost', '$start', '$end', '$status')";

        if ($conn->query($sql) === TRUE) {
            echo "<p class='message'>تم إضافة الحركة بنجاح!</p>";
            echo "تم ادخال البيانات بنجاح";
        } else {
            echo "<p class='error-message'>خطأ: " . $conn->error . "</p>";
        }
    }
}

// ✅ جلب الحركات:
$subscriptions = [];
$sql = "SELECT * FROM Movements ORDER BY CarNum DESC";
$result = $conn->query($sql);
$active_spaces = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subscriptions[] = [
            'CarNum' => htmlspecialchars($row['CarNum'] ?? 'غير متاح'),
            'cost' => htmlspecialchars($row['cost'] ?? 'غير متاح'),
            'start' => htmlspecialchars($row['start'] ?? 'غير متاح'),
            'end' => htmlspecialchars($row['end'] ?? 'غير متاح'),
            'status' => htmlspecialchars($row['status'] ?? 'غير متاح'),
        ];

        if ($row['status'] == 'نشط' || $row['status'] == 'مشترك') {
            $active_spaces++;
        }
    }
}

$total_spaces = 50;
$available_spaces = $total_spaces - $active_spaces;

// يمكن لاحقاً إرسال $available_spaces إلى Arduino
// $arduino_message = file_get_contents("sendArduino.php?remainingSpaces=" . $available_spaces);
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة حركة سيارة</title>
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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: right;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h1>إضافة حركة سيارة</h1>
    <form method="POST" action="">
        <label for="CarNum">رقم السيارة:</label>
        <input type="text" name="CarNum" id="CarNum" required>

        <label for="cost">التكلفة:</label>
        <input type="number" name="cost" id="cost" required step="0.01" min="0">

        <label for="start">وقت الدخول:</label>
        <input type="datetime-local" name="start" id="start" required>

        <label for="end">وقت الخروج:</label>
        <input type="datetime-local" name="end" id="end" required><label for="status">الحالة:</label>
        <select name="status" id="status" required>
            <option value="مشترك">مشترك</option>
            <option value="نشط">نشط</option>
            <option value="اغلاق دافع">اغلاق دافع</option>
            <option value="اغلاق مشترك">اغلاق مشترك</option>
        </select>
        <input type="submit" value="إضافة">
    </form>

    <h2>حركات المرآب المسجلة</h2>
    <table>
        <table>
            <tr>
                <th>رقم السيارة</th>
                <th>التكلفة</th>
                <th>البداية</th>
                <th>النهاية</th>
                <th>الحالة</th>
            </tr>
            <?php foreach ($subscriptions as $sub) : ?>
                <tr>
                    <td><?= $sub['CarNum'] ?></td>
                    <td><?= $sub['cost'] ?></td>
                    <td><?= $sub['start'] ?></td>
                    <td><?= $sub['end'] ?></td>
                    <td><?= $sub['status'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </table>
</body>

</html>