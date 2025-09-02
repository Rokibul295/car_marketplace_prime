<?php
session_start();
session_destroy();
header('Location: login.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>Redirecting...</p>
</body>
</html>