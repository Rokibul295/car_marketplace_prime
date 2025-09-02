<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
include 'conn.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $car_id = $_GET['car_id'];
    $sql = "INSERT IGNORE INTO wishlists (user_id, car_id) VALUES ($user_id, $car_id)";
    $conn->query($sql);
    header('Location: wishlist.php');
}

if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $car_id = $_GET['car_id'];
    $sql = "DELETE FROM wishlists WHERE user_id=$user_id AND car_id=$car_id";
    $conn->query($sql);
    header('Location: wishlist.php');
}

$sql = "SELECT c.* FROM wishlists w JOIN cars c ON w.car_id = c.id WHERE w.user_id = $user_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist - Car Marketplace Prime</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-car"></i>
                <span>Car Marketplace Prime</span>
            </div>
            <nav class="main-nav">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <a href="index.php" class="nav-link">
                    <i class="fas fa-car"></i>
                    Browse Cars
                </a>
                <a href="wishlist.php" class="nav-link btn-primary">
                    <i class="fas fa-heart"></i>
                    Wishlist
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container" style="padding: 40px 20px;">
        <!-- Page Header -->
        <div class="section-header">
            <h2>
                <i class="fas fa-heart"></i>
                My Wishlist
            </h2>
            <p>Your saved cars and dream vehicles</p>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <!-- Wishlist Grid -->
            <div class="wishlist-grid">
                <?php while ($car = $result->fetch_assoc()): ?>
                    <div class="wishlist-card">
                        <div class="card-image">
                            <img src="<?php echo $car['image']; ?>" alt="<?php echo $car['brand'] . ' ' . $car['model']; ?>">
                            <div class="wishlist-badge">
                                <i class="fas fa-heart"></i>
                            </div>
                        </div>
                        <div class="card-content">
                            <h3><?php echo $car['brand'] . ' ' . $car['model']; ?></h3>
                            <div class="car-specs">
                                <div class="spec">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo $car['year']; ?></span>
                                </div>
                                <div class="spec">
                                    <i class="fas fa-cog"></i>
                                    <span><?php echo $car['transmission']; ?></span>
                                </div>
                                <div class="spec">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <span><?php echo number_format($car['mileage']); ?> km</span>
                                </div>
                            </div>
                            <div class="car-price">$<?php echo number_format($car['price']); ?></div>
                            <p class="car-description"><?php echo substr($car['description'], 0, 100) . '...'; ?></p>
                            <div class="card-actions">
                                <a href="view_car.php?id=<?php echo $car['id']; ?>" class="btn-primary">
                                    <i class="fas fa-eye"></i>
                                    View Details
                                </a>
                                <a href="wishlist.php?action=remove&car_id=<?php echo $car['id']; ?>" 
                                   class="btn-remove" 
                                   onclick="return confirm('Remove this car from your wishlist?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- Empty Wishlist -->
            <div class="empty-wishlist">
                <div class="empty-icon">
                    <i class="fas fa-heart-broken"></i>
                </div>
                <h3>Your wishlist is empty</h3>
                <p>Start building your dream car collection by browsing our amazing vehicles!</p>
                <a href="index.php" class="btn-primary">
                    <i class="fas fa-car"></i>
                    Browse Cars
                </a>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2024 Car Marketplace Prime. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>