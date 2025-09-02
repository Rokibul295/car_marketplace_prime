<?php
session_start();
include 'conn.php';
$seller_id = $_GET['seller_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT m.*, u.username FROM messages m JOIN users u ON m.from_id = u.id WHERE (m.from_id = $user_id AND m.to_id = $seller_id) OR (m.from_id = $seller_id AND m.to_id = $user_id) ORDER BY sent_time";
$result = $conn->query($sql);
while ($msg = $result->fetch_assoc()) {
    echo "{$msg['username']}: {$msg['message']} ({$msg['sent_time']})<br>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Messages will be loaded here via JavaScript -->
</body>
</html>