<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "parkings99");
if ($conn->connect_error) die("Connection failed");

$today = date("Y-m-d");
$sql = "SELECT card_number FROM cust WHERE card_number IS NOT NULL AND `End` >= '$today'";
$result = $conn->query($sql);

$cards = [];
while ($row = $result->fetch_assoc()) {
    $cards[] = $row['card_number'];
}

echo json_encode($cards);
$conn->close();
?>
