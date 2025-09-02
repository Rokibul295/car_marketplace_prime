<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
include 'conn.php';

$user_id = $_SESSION['user_id'];
$car_id = $_GET['car_id'];

$sql = "INSERT IGNORE INTO price_alerts (user_id, car_id) VALUES ($user_id, $car_id)";
$conn->query($sql);
header('Location: index.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Price Alert</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>Redirecting...</p>
</body>
</html>