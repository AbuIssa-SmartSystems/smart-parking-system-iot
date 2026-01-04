<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nam = $_POST['nam'];
    $Phone = $_POST['Phone'];
    $type = $_POST['Type'];
    $start = $_POST['start'];
    $end = $_POST['End'];
    $CarNum = $_POST['CarNum'];
    $Note = $_POST['Note'];
    $sql = "INSERT INTO Cust (nam, phone, type, start, end, CarNum, Note) VALUES ('$nam', '$phone', '$type', '$start', '$end','$CarNum','$Note')";
    if ($conn->query($sql) === TRUE) {
        echo "New user registered successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Smart</title>
    <style>
        /* Inline CSS */
        body {
            font-family: tahoma, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            width: 80%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: white;
        }

        .button {
            background-color: rgb(255, 0, 0);
            /* Green */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 22px;
        }

        .button:hover {
            background-color: #45a049;
        }

        .form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            background-color: gray;
            border: 1 solid black;
            width: 100vw;
        }

        input[type=text] {
            width: 90%;

        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to Parking Smart</h1>
            <form method="POST" action="register.php">
                Name: <input type="text" name="nam"><br>
                phone: <input type="text" name="phone"><br>
                Type: <input type="text" name="type"><br>
                Start: <input type="date" name="start"><br>
                End: <input type="date" name="end"><br>
                CarNum: <input type="text" name="CarNum"><br>
                Note: <input type="text" name="note"><br>
                <input type="submit" value="Register" class="button">
            </form>
</body>

</html>