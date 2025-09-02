<?php
session_start();
include 'conn.php';

// Check if database connection is working
if (!$conn) {
    die("Database connection failed");
}

// Check if cars table exists
$table_check = $conn->query("SHOW TABLES LIKE 'cars'");
if ($table_check->num_rows == 0) {
    echo "<h1>Database Setup Required</h1>";
    echo "<p>The cars table doesn't exist. Please import the schema.sql file into your database first.</p>";
    echo "<p>Steps:</p>";
    echo "<ol>";
    echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Create a database called 'car_marketplace'</li>";
    echo "<li>Import the schema.sql file</li>";
    echo "</ol>";
    exit();
}

// Filters with proper validation
$brand = isset($_GET['brand']) ? trim($_GET['brand']) : '';
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : 999999;
$transmission = isset($_GET['transmission']) ? trim($_GET['transmission']) : '';

// Build SQL query safely
$sql = "SELECT * FROM cars WHERE 1=1";
$params = array();

if ($min_price > 0) {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
}

if ($max_price < 999999) {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
}

if (!empty($brand)) {
    $sql .= " AND brand LIKE ?";
    $params[] = "%$brand%";
}

if (!empty($transmission)) {
    $sql .= " AND transmission = ?";
    $params[] = $transmission;
}

// Prepare and execute the statement
$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $types = str_repeat('s', count($params)); // All parameters are strings
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = null;
    error_log("SQL Error: " . $conn->error);
}

// Check if main query failed
if (!$result) {
    echo "<p>Error loading cars: " . $conn->error . "</p>";
    $result = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Marketplace - Find Your Dream Car</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-car"></i>
                <span>CarPrime</span>
            </div>
            <nav class="main-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php if ($_SESSION['role'] == 'seller'): ?>
                        <a href="add_car.php" class="nav-link"><i class="fas fa-plus"></i> Add Car</a>
                    <?php endif; ?>
                    <a href="wishlist.php" class="nav-link"><i class="fas fa-heart"></i> Wishlist</a>
                    <a href="maintenance_calculator.php" class="nav-link"><i class="fas fa-calculator"></i> Calculator</a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php" class="nav-link"><i class="fas fa-cog"></i> Admin</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="nav-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="nav-link btn-primary"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Find Your Dream Car</h1>
                <p>Discover the perfect vehicle from our extensive collection of premium cars</p>
                
                <!-- Search Form -->
                <div class="search-container">
                    <form method="get" class="search-form">
                        <div class="search-row">
                            <div class="search-group">
                                <label for="brand">Brand</label>
                                <input type="text" id="brand" name="brand" placeholder="Any brand" value="<?php echo htmlspecialchars($brand); ?>">
                            </div>
                            <div class="search-group">
                                <label for="min_price">Min Price</label>
                                <input type="number" id="min_price" name="min_price" placeholder="$0" value="<?php echo $min_price > 0 ? $min_price : ''; ?>">
                            </div>
                            <div class="search-group">
                                <label for="max_price">Max Price</label>
                                <input type="number" id="max_price" name="max_price" placeholder="$999,999" value="<?php echo $max_price < 999999 ? $max_price : ''; ?>">
                            </div>
                            <div class="search-group">
                                <label for="transmission">Transmission</label>
                                <select id="transmission" name="transmission">
                                    <option value="">Any</option>
                                    <option value="manual" <?php echo $transmission === 'manual' ? 'selected' : ''; ?>>Manual</option>
                                    <option value="automatic" <?php echo $transmission === 'automatic' ? 'selected' : ''; ?>>Automatic</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i> Search Cars
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Listings -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-star"></i> Featured Listings</h2>
                <p>Premium cars handpicked by our experts</p>
            </div>
            
            <div class="featured-grid">
                <?php
                $featured_sql = "SELECT * FROM cars WHERE featured=1";
                $featured_result = $conn->query($featured_sql);
                
                if ($featured_result && $featured_result->num_rows > 0) {
                    while ($car = $featured_result->fetch_assoc()): ?>
                        <div class="car-card featured-card">
                            <div class="card-badge">Featured</div>
                            <div class="card-image">
                                <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>">
                            </div>
                            <div class="card-content">
                                <h3><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>
                                <div class="car-specs">
                                    <span class="spec"><i class="fas fa-calendar"></i> <?php echo $car['year']; ?></span>
                                    <span class="spec"><i class="fas fa-cog"></i> <?php echo ucfirst($car['transmission']); ?></span>
                                </div>
                                <div class="car-price">$<?php echo number_format($car['price']); ?></div>
                                <a href="view_car.php?id=<?php echo $car['id']; ?>" class="btn-primary">View Details</a>
                            </div>
                        </div>
                    <?php endwhile;
                } else {
                    if (!$featured_result) {
                        echo "<p class='error-message'>Error loading featured cars: " . $conn->error . "</p>";
                    } else {
                        echo "<p class='no-cars'>No featured cars available at the moment.</p>";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- All Cars Section -->
    <section class="all-cars-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-cars"></i> All Available Cars</h2>
                <p>Browse our complete collection</p>
            </div>
            
            <div class="cars-grid">
                <?php 
                if ($result && $result->num_rows > 0) {
                    while ($car = $result->fetch_assoc()): ?>
                        <div class="car-card">
                            <div class="card-image">
                                <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>">
                            </div>
                            <div class="card-content">
                                <h3><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>
                                <div class="car-specs">
                                    <span class="spec"><i class="fas fa-calendar"></i> <?php echo $car['year']; ?></span>
                                    <span class="spec"><i class="fas fa-cog"></i> <?php echo ucfirst($car['transmission']); ?></span>
                                </div>
                                <div class="car-price">$<?php echo number_format($car['price']); ?></div>
                                <div class="card-actions">
                                    <a href="view_car.php?id=<?php echo $car['id']; ?>" class="btn-primary">View Details</a>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="wishlist.php?action=add&car_id=<?php echo $car['id']; ?>" class="btn-secondary" title="Add to Wishlist">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                        <a href="price_alert.php?action=subscribe&car_id=<?php echo $car['id']; ?>" class="btn-secondary" title="Price Alert">
                                            <i class="fas fa-bell"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;
                } else {
                    if (!$result) {
                        echo "<p class='error-message'>Error loading cars: " . $conn->error . "</p>";
                    } else {
                        echo "<p class='no-cars'>No cars available at the moment.</p>";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-car"></i> CarPrime</h3>
                    <p>Your trusted destination for finding the perfect car. Browse, compare, and make informed decisions.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="maintenance_calculator.php">Maintenance Calculator</a></li>

                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> info@carprime.com</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 CarPrime. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>