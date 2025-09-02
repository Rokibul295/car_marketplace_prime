<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') header('Location: login.php');
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    $transmission = $_POST['transmission'];
    $year = $_POST['year'];
    $description = $_POST['description'];
    $image = $_POST['image'];  // URL for simplicity
    $mileage = isset($_POST['mileage']) ? (int)$_POST['mileage'] : 0;
    $fuel_type = isset($_POST['fuel_type']) ? $_POST['fuel_type'] : 'Gasoline';
    $color = isset($_POST['color']) ? $_POST['color'] : 'Unknown';
    $engine_size = isset($_POST['engine_size']) ? $_POST['engine_size'] : 'N/A';
    $seller_id = $_SESSION['user_id'];

    $sql = "INSERT INTO cars (brand, model, price, transmission, year, description, image, mileage, fuel_type, color, engine_size, seller_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdssssssssi", $brand, $model, $price, $transmission, $year, $description, $image, $mileage, $fuel_type, $color, $engine_size, $seller_id);
    
    if ($stmt->execute()) {
        header('Location: index.php');
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Car</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <div class="form-group">
            <label>Brand: <input type="text" name="brand" required></label>
        </div>
        <div class="form-group">
            <label>Model: <input type="text" name="model" required></label>
        </div>
        <div class="form-group">
            <label>Price: <input type="number" name="price" required></label>
        </div>
        <div class="form-group">
            <label>Transmission: 
                <select name="transmission">
                    <option value="manual">Manual</option>
                    <option value="automatic">Automatic</option>
                </select>
            </label>
        </div>
        <div class="form-group">
            <label>Year: <input type="number" name="year" required></label>
        </div>
        <div class="form-group">
            <label>Mileage: <input type="number" name="mileage" value="0"></label>
        </div>
        <div class="form-group">
            <label>Fuel Type: 
                <select name="fuel_type">
                    <option value="Gasoline">Gasoline</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
            </label>
        </div>
        <div class="form-group">
            <label>Color: <input type="text" name="color" value="Unknown"></label>
        </div>
        <div class="form-group">
            <label>Engine Size: <input type="text" name="engine_size" placeholder="e.g., 2.0L I4"></label>
        </div>
        <div class="form-group">
            <label>Description: <textarea name="description"></textarea></label>
        </div>
        <div class="form-group">
            <label>Image URL: <input type="text" name="image" required></label>
        </div>
        <input type="submit" value="Add Car">
    </form>
</body>
</html>