<?php
session_start();
include 'conn.php';
$car1_id = $_GET['car1'];
$car2_id = isset($_GET['car2']) ? $_GET['car2'] : '';

if ($car2_id) {
    $car1 = $conn->query("SELECT * FROM cars WHERE id=$car1_id")->fetch_assoc();
    $car2 = $conn->query("SELECT * FROM cars WHERE id=$car2_id")->fetch_assoc();
} else {
    // Form to select second car
    $cars_sql = "SELECT id, brand, model FROM cars WHERE id != $car1_id";
    $cars = $conn->query($cars_sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Compare Cars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if ($car2_id): ?>
        <table border="1">
            <tr><th>Spec</th><th>Car 1: <?php echo $car1['brand'] . ' ' . $car1['model']; ?></th><th>Car 2: <?php echo $car2['brand'] . ' ' . $car2['model']; ?></th></tr>
            <tr><td>Price</td><td>$<?php echo $car1['price']; ?></td><td>$<?php echo $car2['price']; ?></td></tr>
            <tr><td>Year</td><td><?php echo $car1['year']; ?></td><td><?php echo $car2['year']; ?></td></tr>
            <tr><td>Transmission</td><td><?php echo $car1['transmission']; ?></td><td><?php echo $car2['transmission']; ?></td></tr>
            <tr><td>Description</td><td><?php echo $car1['description']; ?></td><td><?php echo $car2['description']; ?></td></tr>
        </table>
    <?php else: ?>
        <h1>Select Second Car for Comparison</h1>
        <?php while ($car = $cars->fetch_assoc()): ?>
            <a href="compare.php?car1=<?php echo $car1_id; ?>&car2=<?php echo $car['id']; ?>"><?php echo $car['brand'] . ' ' . $car['model']; ?></a><br>
        <?php endwhile; ?>
    <?php endif; ?>
</body>
</html>