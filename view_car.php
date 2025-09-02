<?php
session_start();
include 'conn.php';
$car_id = $_GET['id'];
$sql = "SELECT * FROM cars WHERE id=$car_id";
$car = $conn->query($sql)->fetch_assoc();

// Bidding
if (isset($_POST['bid'])) {
    $bid_amount = $_POST['bid_amount'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO bids (car_id, user_id, bid_amount) VALUES ($car_id, $user_id, $bid_amount)";
    $conn->query($sql);
}

// Review
if (isset($_POST['review'])) {
    $review_text = $_POST['review_text'];
    $rating = $_POST['rating'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO reviews (car_id, user_id, review_text, rating) VALUES ($car_id, $user_id, '$review_text', $rating)";
    $conn->query($sql);
}

// Report review
if (isset($_POST['report'])) {
    $review_id = $_POST['review_id'];
    $reason = $_POST['reason'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO reports (review_id, reporter_id, reason) VALUES ($review_id, $user_id, '$reason')";
    $conn->query($sql);
}

// Test drive
if (isset($_POST['book_test_drive'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO test_drives (car_id, user_id, drive_date, drive_time) VALUES ($car_id, $user_id, '$date', '$time')";
    $conn->query($sql);
}

// Chat (send message to seller)
if (isset($_POST['send_message'])) {
    $message = $_POST['message'];
    $from_id = $_SESSION['user_id'];
    $to_id = $car['seller_id'];
    $sql = "INSERT INTO messages (from_id, to_id, message) VALUES ($from_id, $to_id, '$message')";
    $conn->query($sql);
}

// Update price (seller only)
if (isset($_POST['update_price']) && $_SESSION['user_id'] == $car['seller_id']) {
    $new_price = $_POST['new_price'];
    if ($new_price < $car['price']) {
        // Send alerts
        $alert_sql = "SELECT u.email FROM price_alerts pa JOIN users u ON pa.user_id = u.id WHERE pa.car_id = $car_id";
        $alerts = $conn->query($alert_sql);
        while ($alert = $alerts->fetch_assoc()) {
            mail($alert['email'], "Price Drop Alert", "The price of {$car['brand']} {$car['model']} dropped to $new_price!");
        }
    }
    $sql = "UPDATE cars SET price = $new_price WHERE id = $car_id";
    $conn->query($sql);
    header('Location: view_car.php?id=' . $car_id);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $car['brand'] . ' ' . $car['model']; ?> - Car Marketplace Prime</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="javascript1.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        /*
        ==========================================
        📸 EASY IMAGE CUSTOMIZATION GUIDE
        ==========================================
        
        To change car images, edit the URLs below:
        
        Each car has 4 images that will be shown in the gallery:
        - Main display image
        - Gallery image 2 (different angle/size)
        - Gallery image 3 (different angle/size)  
        - Gallery image 4 (different angle/size)
        
        Just replace the URLs with your own image links!
        ==========================================
        */
        
        // Image Gallery JavaScript
        let currentImageIndex = 0;
        
        // Sample car images - you can easily change these URLs
        // This matches the images from index.php
        let carImages = {
            1: [ // Ferrari 458 Italia
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500&h=400',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500&h=300',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500&h=600'
            ],
            2: [ // Lamborghini Huracán
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&h=400',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&h=300',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&h=600'
            ],
            3: [ // Porsche 911 GT3
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=500',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=500&h=400',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=500&h=300',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=500&h=600'
            ],
            4: [ // BMW M3 Competition
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500',
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=400',
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=300',
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=600'
            ],
            5: [ // Mercedes-Benz AMG GT
                'https://images.unsplash.com/photo-1618843479618-39b4ee0a8b0b?w=500',
                'https://images.unsplash.com/photo-1618843479618-39b4ee0a8b0b?w=500&h=400',
                'https://images.unsplash.com/photo-1618843479618-39b4ee0a8b0b?w=500&h=300',
                'https://images.unsplash.com/photo-1618843479618-39b4ee0a8b0b?w=500&h=600'
            ],
            6: [ // Audi RS e-tron GT
                'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500',
                'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&h=400',
                'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&h=300',
                'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&h=600'
            ],
            7: [ // McLaren 720S
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=500',
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=500&h=400',
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=500&h=300',
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=500&h=600'
            ]
            8: [ // Tesla Model S
                'https://images.unsplash.com/photo-1610465299994-7d4955a7a27b?w=500',
                'https://images.unsplash.com/photo-1610465299994-7d4955a7a27b?w=500&h=400',
                'https://images.unsplash.com/photo-1610465299994-7d4955a7a27b?w=500&h=300',
                'https://images.unsplash.com/photo-1610465299994-7d4955a7a27b?w=500&h=600'
            ]

            

        };
        
        // Get car ID from URL or use default
        let carId = <?php echo $car_id ?? 1; ?>;
        let images = carImages[carId] || ['<?php echo $car['image']; ?>'];
        
        // Function to change image
        function changeImage(direction) {
            currentImageIndex += direction;
            
            // Loop around if we go past the end or beginning
            if (currentImageIndex >= images.length) {
                currentImageIndex = 0;
            } else if (currentImageIndex < 0) {
                currentImageIndex = images.length - 1;
            }
            
            updateMainImage();
            updateThumbnails();
            updateCounter();
        }
        
        // Function to select specific image
        function selectImage(index) {
            currentImageIndex = index;
            updateMainImage();
            updateThumbnails();
            updateCounter();
        }
        
        // Function to update main image
        function updateMainImage() {
            const mainImage = document.getElementById('main-car-image');
            mainImage.src = images[currentImageIndex];
            mainImage.alt = 'Car Image ' + (currentImageIndex + 1);
        }
        
        // Function to update thumbnail selection
        function updateThumbnails() {
            const thumbnails = document.querySelectorAll('.thumbnail');
            thumbnails.forEach((thumb, index) => {
                if (index === currentImageIndex) {
                    thumb.classList.add('active');
                } else {
                    thumb.classList.remove('active');
                }
            });
        }
        
        // Function to update counter
        function updateCounter() {
            document.getElementById('current-image').textContent = currentImageIndex + 1;
            document.getElementById('total-images').textContent = images.length;
        }
        
        // Function to populate thumbnails
        function populateThumbnails() {
            const thumbnailGallery = document.getElementById('thumbnail-gallery');
            thumbnailGallery.innerHTML = '';
            
            images.forEach((image, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = `thumbnail ${index === 0 ? 'active' : ''}`;
                thumbnail.onclick = () => selectImage(index);
                
                const img = document.createElement('img');
                img.src = image;
                img.alt = `Car Image ${index + 1}`;
                
                thumbnail.appendChild(img);
                thumbnailGallery.appendChild(thumbnail);
            });
        }
        
        // Initialize thumbnails when page loads
        document.addEventListener('DOMContentLoaded', function() {
            populateThumbnails();
            updateCounter();
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
                changeImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeImage(1);
            }
        });
        
        // Touch/swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        document.getElementById('main-car-image').addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        document.getElementById('main-car-image').addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swiped left - next image
                    changeImage(1);
                } else {
                    // Swiped right - previous image
                    changeImage(-1);
                }
            }
        }
    </script>
</head>
<body onload="loadChat(<?php echo $car['seller_id']; ?>)">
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="wishlist.php" class="nav-link">
                        <i class="fas fa-heart"></i>
                        Wishlist
                    </a>
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="nav-link btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container" style="padding: 40px 20px;">
        <!-- Car Details Section -->
        <div class="car-details-container">
            <!-- Car Image Gallery -->
            <div class="car-image-section">
                <div class="main-image">
                    <img id="main-car-image" src="<?php echo $car['image']; ?>" alt="<?php echo $car['brand'] . ' ' . $car['model']; ?>">
                    <div class="image-overlay">
                        <button class="gallery-nav prev-btn" onclick="changeImage(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="gallery-nav next-btn" onclick="changeImage(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        <div class="image-counter">
                            <span id="current-image">1</span> / <span id="total-images">1</span>
                        </div>
                    </div>
                </div>
                
                                 <!-- Thumbnail Gallery -->
                 <div class="thumbnail-gallery" id="thumbnail-gallery">
                     <!-- Thumbnails will be populated by JavaScript -->
                 </div>
                
                <div class="car-actions-top">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php
                        // Check if car is in user's wishlist
                        $wishlist_check = "SELECT * FROM wishlists WHERE user_id = {$_SESSION['user_id']} AND car_id = $car_id";
                        $wishlist_result = $conn->query($wishlist_check);
                        $in_wishlist = $wishlist_result->num_rows > 0;
                        ?>
                        <a href="wishlist.php?action=<?php echo $in_wishlist ? 'remove' : 'add'; ?>&car_id=<?php echo $car_id; ?>" 
                           class="wishlist-btn <?php echo $in_wishlist ? 'in-wishlist' : ''; ?>"
                           title="<?php echo $in_wishlist ? 'Remove from Wishlist' : 'Add to Wishlist'; ?>">
                            <i class="fas fa-heart"></i>
                        </a>
                    <?php endif; ?>
                    <a href="compare.php?car1=<?php echo $car_id; ?>" class="compare-btn" title="Compare">
                        <i class="fas fa-balance-scale"></i>
                    </a>
                </div>
            </div>

            <!-- Car Information -->
            <div class="car-info-section">
                <div class="car-header">
    <h1><?php echo $car['brand'] . ' ' . $car['model']; ?></h1>
                    <div class="car-price-large">$<?php echo number_format($car['price']); ?></div>
                </div>

                <div class="car-specs-grid">
                    <div class="spec-item">
                        <i class="fas fa-calendar"></i>
                        <div class="spec-content">
                            <span class="spec-label">Year</span>
                            <span class="spec-value"><?php echo $car['year']; ?></span>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-cog"></i>
                        <div class="spec-content">
                            <span class="spec-label">Transmission</span>
                            <span class="spec-value"><?php echo $car['transmission']; ?></span>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-tachometer-alt"></i>
                        <div class="spec-content">
                            <span class="spec-label">Mileage</span>
                            <span class="spec-value"><?php echo isset($car['mileage']) ? number_format($car['mileage']) : 'N/A'; ?> km</span>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-gas-pump"></i>
                        <div class="spec-content">
                            <span class="spec-label">Fuel Type</span>
                            <span class="spec-value"><?php echo isset($car['fuel_type']) ? $car['fuel_type'] : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>

    <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Interactive Features Section -->
            <div class="interactive-features">
                <!-- Bidding Section -->
                <div class="feature-card">
                    <div class="feature-header">
                        <i class="fas fa-gavel"></i>
                        <h3>Place Your Bid</h3>
                    </div>
                    <form method="post" class="feature-form">
                        <div class="form-group">
                            <label for="bid_amount">Your Bid Amount</label>
                            <div class="input-group">
                                <span class="input-prefix">$</span>
                                <input type="number" id="bid_amount" name="bid_amount" placeholder="Enter your bid" required min="<?php echo $car['price']; ?>">
                            </div>
                        </div>
                        <button type="submit" name="bid" class="btn-primary">
                            <i class="fas fa-gavel"></i>
                            Place Bid
                        </button>
        </form>

        <!-- Bids List -->
                    <div class="bids-list">
                        <h4>Recent Bids</h4>
        <?php
                        $bids_sql = "SELECT b.bid_amount, u.username, b.bid_time FROM bids b JOIN users u ON b.user_id = u.id WHERE car_id=$car_id ORDER BY bid_time DESC LIMIT 5";
        $bids = $conn->query($bids_sql);
                        if ($bids && $bids->num_rows > 0):
                        ?>
                            <div class="bids-container">
                                <?php while ($bid = $bids->fetch_assoc()): ?>
                                    <div class="bid-item">
                                        <div class="bid-user"><?php echo htmlspecialchars($bid['username']); ?></div>
                                        <div class="bid-amount">$<?php echo number_format($bid['bid_amount']); ?></div>
                                        <div class="bid-time"><?php echo date('M j, Y', strtotime($bid['bid_time'])); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="no-bids">No bids yet. Be the first to bid!</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="feature-card">
                    <div class="feature-header">
                        <i class="fas fa-star"></i>
                        <h3>Reviews & Ratings</h3>
                    </div>
                    
                    <!-- Add Review Form -->
                    <form method="post" class="feature-form">
                        <div class="form-group">
                            <label for="review_text">Write Your Review</label>
                            <textarea id="review_text" name="review_text" placeholder="Share your experience with this car..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating</label>
                            <div class="rating-input">
                                <?php for($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo $i == 5 ? 'checked' : ''; ?>>
                                    <label for="star<?php echo $i; ?>" class="star-label">
                                        <i class="fas fa-star"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <button type="submit" name="review" class="btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            Submit Review
                        </button>
                    </form>

                    <!-- Reviews List -->
                    <div class="reviews-list">
                        <h4>Customer Reviews</h4>
        <?php
                        $reviews_sql = "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE car_id=$car_id ORDER BY r.created_at DESC";
        $reviews = $conn->query($reviews_sql);
                        if ($reviews && $reviews->num_rows > 0):
                        ?>
                            <div class="reviews-container">
                                <?php while ($review = $reviews->fetch_assoc()): ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <div class="review-user"><?php echo htmlspecialchars($review['username']); ?></div>
                                            <div class="review-rating">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="review-text"><?php echo htmlspecialchars($review['review_text']); ?></div>
                                        <div class="review-actions">
                                            <form method="post" class="report-form">
                                                <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                                <input type="text" name="reason" placeholder="Report reason" class="report-input">
                                                <button type="submit" name="report" class="btn-report">
                                                    <i class="fas fa-flag"></i>
                                                    Report
                                                </button>
        </form>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="no-reviews">No reviews yet. Be the first to review!</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Test Drive Section -->
                <div class="feature-card">
                    <div class="feature-header">
                        <i class="fas fa-road"></i>
        <h3>Book Test Drive</h3>
                    </div>
                    <form method="post" class="feature-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date">Preferred Date</label>
                                <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="form-group">
                                <label for="time">Preferred Time</label>
                                <input type="time" id="time" name="time" required>
                            </div>
                        </div>
                        <button type="submit" name="book_test_drive" class="btn-primary">
                            <i class="fas fa-calendar-check"></i>
                            Book Test Drive
                        </button>
        </form>
                </div>

                <!-- Chat Section -->
                <div class="feature-card">
                    <div class="feature-header">
                        <i class="fas fa-comments"></i>
        <h3>Chat with Seller</h3>
                    </div>
                    <div id="chat_box" class="chat-container"></div>
                    <form method="post" class="chat-form">
                        <div class="input-group">
                            <input type="text" name="message" placeholder="Type your message..." required>
                            <button type="submit" name="send_message" class="btn-primary">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
        </form>
                </div>

                <!-- Seller Controls -->
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $car['seller_id']): ?>
                    <div class="feature-card seller-card">
                        <div class="feature-header">
                            <i class="fas fa-cog"></i>
                            <h3>Seller Controls</h3>
                        </div>
                        <form method="post" class="feature-form">
                            <div class="form-group">
                                <label for="new_price">Update Price</label>
                                <div class="input-group">
                                    <span class="input-prefix">$</span>
                                    <input type="number" id="new_price" name="new_price" placeholder="New price" required min="0">
                                </div>
                            </div>
                            <button type="submit" name="update_price" class="btn-primary">
                                <i class="fas fa-dollar-sign"></i>
                                Update Price
                            </button>
            </form>
                    </div>
        <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Login Prompt -->
            <div class="login-prompt">
                <div class="prompt-content">
                    <i class="fas fa-lock"></i>
                    <h3>Login Required</h3>
                    <p>Please login to bid, review, book test drives, and chat with sellers.</p>
                    <a href="login.php" class="btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login Now
                    </a>
                </div>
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