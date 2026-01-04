<?php
session_start();
if (!isset($_SESSION['user_data'])) {
    header("Location: cust.php");
    exit();
}
$amount_syp = $_SESSION['user_data']['amount']; // المبلغ الأساسي
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الدفع</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to left, #f1f1f1, #e0e0e0);
            margin: 0;
            padding: 0;
            direction: rtl;
            text-align: right;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            background-color: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .header {
            background-color: #007bff;
            padding: 20px;
            color: white;
            border-radius: 8px;
            text-align: center;
        }

        .details p {
            margin: 8px 0;
            line-height: 1.6;
        }

        .form-section {
            margin-top: 30px;
        }

        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
        }

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .button {
            padding: 12px 25px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .button:hover {
            background-color: #218838;
        }

        .note {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 6px;
        }

        .hidden {
            display: none;
        }

        .back-btn {
            background-color: #6c757d;
            margin-right: 10px;
        }

        .back-btn:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>تفاصيل الدفع</h2>
    </div>

    <div class="details">
        <p><strong>الاسم:</strong> <?php echo $_SESSION['user_data']['name']; ?></p>
        <p><strong>رقم الهاتف:</strong> <?php echo $_SESSION['user_data']['phone']; ?></p>
        <p><strong>نوع الاشتراك:</strong> <?php echo $_SESSION['user_data']['type'] == 'monthly' ? 'شهري' : 'سنوي'; ?></p>
        <p><strong>تاريخ البداية:</strong> <?php echo $_SESSION['user_data']['start']; ?></p>
        <p><strong>تاريخ النهاية:</strong> <?php echo $_SESSION['user_data']['end']; ?></p>
        <p><strong>رقم السيارة:</strong> <?php echo $_SESSION['user_data']['carnum']; ?></p>
        <p><strong>ملاحظات:</strong> <?php echo $_SESSION['user_data']['note']; ?></p>
        <p><strong>رقم البطاقة:</strong> <?php echo $_SESSION['user_data']['card_number']; ?></p>
        <p><strong>المبلغ المطلوب ليرة سورية:</strong> <span id="original_amount"><?php echo $amount_syp; ?></span> ليرة</p>
    </div>

    <form action="payment.php" method="post" class="form-section">
        <label for="payment_method">طريقة الدفع:</label>
        <select id="payment_method" name="payment_method" onchange="togglePaymentFields()" required>
            <option value="">-- اختر --</option>
            <option value="bank">حوالة بنكية</option>
            <option value="syriatel">سيريتل كاش</option>
        </select>

        <label id="dynamic_label" for="payment_detail"></label>
        <input type="text" id="payment_detail" name="payment_detail" placeholder="" required>

        <label for="currency">اختر العملة:</label>
        <select id="currency" name="currency" onchange="toggleCurrencyFields()" required>
            <option value="">-- اختر --</option>
            <option value="syp">ليرة سورية</option>
            <option value="usd">دولار أمريكي</option>
        </select>

        <div id="conversion_rate_group" class="hidden">
            <label for="conversion_rate">سعر صرف الدولار (مثال: 14500):</label>
            <input type="text" id="conversion_rate" name="conversion_rate" placeholder="14500" oninput="calculateUSD()">
        </div>

        <div id="converted_amount" class="note hidden">
            المبلغ بعد التحويل: <span id="usd_result">0</span> دولار أمريكي 💵
        </div>

        <button type="submit" class="button">اتمام الدفع</button>
        <a href="cust.php" class="button back-btn">تعديل البيانات</a>
    </form>
</div>

<script>
    const dynamicLabel = document.getElementById("dynamic_label");
    const paymentDetail = document.getElementById("payment_detail");
    const conversionGroup = document.getElementById("conversion_rate_group");
    const usdNote = document.getElementById("converted_amount");
    const usdResult = document.getElementById("usd_result");
    const originalAmount = <?php echo $amount_syp; ?>;

    function togglePaymentFields() {
        const method = document.getElementById("payment_method").value;
        if (method === "bank") {
            dynamicLabel.textContent = "رقم الحساب البنكي:";
            paymentDetail.placeholder = "مثال: 123456789";
        } else if (method === "syriatel") {
            dynamicLabel.textContent = "رقم الموبايل (سيريتل كاش):";
            paymentDetail.placeholder = "مثال: 0988xxxxxx";
        } else {
            dynamicLabel.textContent = "";
            paymentDetail.placeholder = "";
        }
    }

    function toggleCurrencyFields() {
        const currency = document.getElementById("currency").value;
        if (currency === "usd") {
            conversionGroup.classList.remove("hidden");
            usdNote.classList.remove("hidden");
            calculateUSD();
        } else {
            conversionGroup.classList.add("hidden");
            usdNote.classList.add("hidden");
        }
    }

    function calculateUSD() {
        const rate = parseFloat(document.getElementById("conversion_rate").value);
        if (!isNaN(rate) && rate > 0) {
            const result = (originalAmount / rate).toFixed(2);
            usdResult.textContent = result;
        } else {
            usdResult.textContent = "0";
        }
    }
</script>
</body>
</html>
