<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    error_log("Admin access denied - User ID: " . ($_SESSION['user_id'] ?? 'not set') . ", Role: " . ($_SESSION['role'] ?? 'not set'));
    header('Location: login.php');
    exit();
} else {
    error_log("Admin access granted - User ID: " . $_SESSION['user_id'] . ", Role: " . $_SESSION['role']);
}

include 'conn.php';

$success_msg = '';
$error_msg = '';

// Handle featured listings management
if (isset($_POST['set_featured'])) {
    $car_id = (int)$_POST['car_id'];
    $featured = (int)$_POST['featured'];
    
    // Debug information
    error_log("Admin featured update - Car ID: $car_id, Featured: $featured");
    
    $sql = "UPDATE cars SET featured = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ii", $featured, $car_id);
        
        if ($stmt->execute()) {
            $success_msg = "Featured status updated successfully!";
            error_log("Featured update successful for car ID: $car_id");
        } else {
            $error_msg = "Error updating featured status: " . $stmt->error;
            error_log("Featured update failed: " . $stmt->error);
        }
        $stmt->close();
    } else {
        $error_msg = "Error preparing statement: " . $conn->error;
        error_log("Statement preparation failed: " . $conn->error);
    }
} else {
    // Debug: Check if form was submitted but not processed
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        error_log("POST data received but set_featured not found: " . print_r($_POST, true));
    }
}

// Handle GET parameter updates (quick toggle)
if (isset($_GET['action']) && $_GET['action'] === 'update_featured' && isset($_GET['car_id']) && isset($_GET['featured'])) {
    $car_id = (int)$_GET['car_id'];
    $featured = (int)$_GET['featured'];
    
    $sql = "UPDATE cars SET featured = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ii", $featured, $car_id);
        
        if ($stmt->execute()) {
            $success_msg = "Featured status updated successfully!";
        } else {
            $error_msg = "Error updating featured status: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_msg = "Error preparing statement: " . $conn->error;
    }
    
    // Redirect to remove GET parameters
    header('Location: admin.php');
    exit();
}

// Handle review report actions
if (isset($_POST['review_action'])) {
    $review_id = (int)$_POST['review_id'];
    $action = $_POST['action'];
    
    if ($action === 'remove') {
        // Delete the reported review
        $sql = "DELETE FROM reviews WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $review_id);
        
        if ($stmt->execute()) {
            // Also delete the report
            $delete_report = "DELETE FROM reports WHERE review_id = ?";
            $report_stmt = $conn->prepare($delete_report);
            $report_stmt->bind_param("i", $review_id);
            $report_stmt->execute();
            
            $success_msg = "Review removed successfully and report resolved.";
        } else {
            $error_msg = "Error removing review: " . $conn->error;
        }
    } elseif ($action === 'warn') {
        // Mark report as resolved (warning sent)
        $sql = "DELETE FROM reports WHERE review_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $review_id);
        
        if ($stmt->execute()) {
            $success_msg = "Warning sent to user and report resolved.";
        } else {
            $error_msg = "Error resolving report: " . $conn->error;
        }
    }
}

// Handle price alert management
if (isset($_POST['manage_alerts'])) {
    $action = $_POST['alert_action'];
    $car_id = (int)$_POST['car_id'];
    
    if ($action === 'send_test') {
        // Send test alert notification
        $car_sql = "SELECT brand, model, price FROM cars WHERE id = ?";
        $car_stmt = $conn->prepare($car_sql);
        $car_stmt->bind_param("i", $car_id);
        $car_stmt->execute();
        $car_result = $car_stmt->get_result();
        
        if ($car = $car_result->fetch_assoc()) {
            // For testing purposes, we'll just show a success message
            // In production, you'd integrate with a notification service
            $success_msg = "Test alert prepared for {$car['brand']} {$car['model']} - Price: $" . number_format($car['price']);
        }
    }
}

// Get platform statistics
$stats = [];
try {
    // Total cars
    $cars_result = $conn->query("SELECT COUNT(*) as count FROM cars");
    $stats['total_cars'] = $cars_result ? $cars_result->fetch_assoc()['count'] : 0;
    
    // Total users
    $users_result = $conn->query("SELECT COUNT(*) as count FROM users");
    $stats['total_users'] = $users_result ? $users_result->fetch_assoc()['count'] : 0;
    
    // Total reports
    $reports_result = $conn->query("SELECT COUNT(*) as count FROM reports");
    $stats['total_reports'] = $reports_result ? $reports_result->fetch_assoc()['count'] : 0;
    
    // Total price alerts
    $alerts_result = $conn->query("SELECT COUNT(*) as count FROM price_alerts");
    $stats['total_alerts'] = $alerts_result ? $alerts_result->fetch_assoc()['count'] : 0;
    
} catch (Exception $e) {
    $error_msg = "Error loading statistics: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CarPrime</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Admin Header -->
        <div class="admin-header">
            <h1><i class="fas fa-cog"></i> Admin Dashboard</h1>
            <p>Welcome back, Administrator! Manage your car marketplace from here.</p>
        </div>

        <!-- Success/Error Messages -->
        <?php if (!empty($success_msg)): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <!-- Platform Statistics -->
        <div class="admin-section">
            <h2><i class="fas fa-chart-bar"></i> Platform Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_cars'] ?? 0; ?></div>
                    <div class="stat-label">Total Cars</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_users'] ?? 0; ?></div>
                    <div class="stat-label">Registered Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_reports'] ?? 0; ?></div>
                    <div class="stat-label">Pending Reports</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_alerts'] ?? 0; ?></div>
                    <div class="stat-label">Price Alerts</div>
                </div>
            </div>
        </div>

        <!-- Featured Listings Management -->
        <div class="admin-section">
            <h2><i class="fas fa-star"></i> Manage Featured Listings</h2>
            <p>Control which cars appear as featured on the homepage.</p>
            
            <?php
            $cars_sql = "SELECT * FROM cars ORDER BY brand, model";
            $cars_result = $conn->query($cars_sql);
            
            if ($cars_result && $cars_result->num_rows > 0):
                while ($car = $cars_result->fetch_assoc()): ?>
                    <form method="post" class="featured-form">
                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                        <div class="car-info">
                            <strong><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></strong>
                            <span class="price">$<?php echo number_format($car['price']); ?></span>
                        </div>
                        <div class="featured-controls">
                            <label for="featured_<?php echo $car['id']; ?>">Featured:</label>
                            <select name="featured" id="featured_<?php echo $car['id']; ?>">
                                <option value="0" <?php echo !$car['featured'] ? 'selected' : ''; ?>>No</option>
                                <option value="1" <?php echo $car['featured'] ? 'selected' : ''; ?>>Yes</option>
                            </select>
                            <button type="submit" name="set_featured" class="btn-small btn-info">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="?action=update_featured&car_id=<?php echo $car['id']; ?>&featured=<?php echo $car['featured'] ? '0' : '1'; ?>" 
                               class="btn-small btn-success" 
                               onclick="return confirm('Update featured status?')">
                                <i class="fas fa-sync"></i> Quick Toggle
                            </a>
                        </div>
                    </form>
                <?php endwhile;
            else: ?>
                <div class="empty-state">
                    <i class="fas fa-car"></i>
                    <p>No cars found in the database.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Review Reports Management -->
        <div class="admin-section">
            <h2><i class="fas fa-flag"></i> Review Reports Management</h2>
            <p>Handle inappropriate content reports from users.</p>
            
            <?php
            $reports_sql = "SELECT rep.*, rev.review_text, rev.rating, u1.username AS reporter, u2.username AS reviewer, c.brand, c.model 
                           FROM reports rep 
                           JOIN reviews rev ON rep.review_id = rev.id 
                           JOIN users u1 ON rep.reporter_id = u1.id 
                           JOIN users u2 ON rev.user_id = u2.id
                           JOIN cars c ON rev.car_id = c.id
                           ORDER BY rep.id DESC";
            $reports_result = $conn->query($reports_sql);
            
            if ($reports_result && $reports_result->num_rows > 0):
                while ($report = $reports_result->fetch_assoc()): ?>
                    <div class="report-item">
                        <h4>Review by <?php echo htmlspecialchars($report['reviewer']); ?> on <?php echo htmlspecialchars($report['brand'] . ' ' . $report['model']); ?></h4>
                        <p><strong>Review:</strong> "<?php echo htmlspecialchars($report['review_text']); ?>" (Rating: <?php echo $report['rating']; ?>/5)</p>
                        <p><strong>Reported by:</strong> <?php echo htmlspecialchars($report['reporter']); ?></p>
                        <p><strong>Reason:</strong> <?php echo htmlspecialchars($report['reason']); ?></p>
                        
                        <form method="post" class="action-buttons">
                            <input type="hidden" name="review_id" value="<?php echo $report['id']; ?>">
                            <button type="submit" name="review_action" value="warn" class="btn-small btn-warning">
                                <i class="fas fa-exclamation-triangle"></i> Send Warning
                            </button>
                            <button type="submit" name="review_action" value="remove" class="btn-small btn-danger" 
                                    onclick="return confirm('Are you sure you want to remove this review? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Remove Review
                            </button>
                        </form>
                    </div>
                <?php endwhile;
            else: ?>
                <div class="empty-state">
                    <i class="fas fa-flag"></i>
                    <p>No pending reports at the moment. All reviews are clean!</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Price Drop Alerts Management -->
        <div class="admin-section">
            <h2><i class="fas fa-bell"></i> Price Drop Alerts Management</h2>
            <p>Monitor and manage price alert subscriptions.</p>
            
            <?php
            $alerts_sql = "SELECT pa.*, u.username, c.brand, c.model, c.price 
                          FROM price_alerts pa 
                          JOIN users u ON pa.user_id = u.id 
                          JOIN cars c ON pa.car_id = c.id
                          ORDER BY pa.user_id";
            $alerts_result = $conn->query($alerts_sql);
            
            if ($alerts_result && $alerts_result->num_rows > 0):
                while ($alert = $alerts_result->fetch_assoc()): ?>
                    <div class="alert-item">
                        <h4><?php echo htmlspecialchars($alert['username']); ?></h4>
                        <p><strong>Car:</strong> <?php echo htmlspecialchars($alert['brand'] . ' ' . $alert['model']); ?> - $<?php echo number_format($alert['price']); ?></p>
                        
                        <form method="post" class="action-buttons">
                            <input type="hidden" name="car_id" value="<?php echo $alert['car_id']; ?>">
                            <button type="submit" name="manage_alerts" value="send_test" class="btn-small btn-info">
                                <i class="fas fa-paper-plane"></i> Send Test Alert
                            </button>
                        </form>
                    </div>
                <?php endwhile;
            else: ?>
                <div class="empty-state">
                    <i class="fas fa-bell"></i>
                    <p>No price alerts configured at the moment.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Maintenance Calculator -->
        <div class="admin-section">
            <h2><i class="fas fa-calculator"></i> Maintenance Cost Calculator</h2>
            <p>Calculate estimated maintenance costs for different vehicle types.</p>
            
            <div class="maintenance-calc">
                <form id="maintenanceForm">
                    <div class="calc-inputs">
                        <div>
                            <label for="vehicle_type">Vehicle Type:</label>
                            <select id="vehicle_type" name="vehicle_type">
                                <option value="sedan">Sedan</option>
                                <option value="suv">SUV</option>
                                <option value="luxury">Luxury</option>
                                <option value="sports">Sports Car</option>
                                <option value="electric">Electric</option>
                                <option value="truck">Truck</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div>
                            <label for="car_year">Car Year:</label>
                            <input type="number" id="car_year" name="car_year" min="1990" max="2024" value="2020">
                        </div>
                        <div>
                            <label for="mileage">Current Mileage:</label>
                            <input type="number" id="mileage" name="mileage" min="0" step="1000" value="50000">
                        </div>
                        <div>
                            <label for="condition">Condition:</label>
                            <select id="condition" name="condition">
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="fair">Fair</option>
                                <option value="poor">Poor</option>
                            </select>
                        </div>
                        <div>
                            <label for="annual_miles">Annual Miles:</label>
                            <input type="number" id="annual_miles" name="annual_miles" min="5000" max="50000" step="1000" value="12000">
                        </div>
                        <div>
                            <label for="driving_style">Driving Style:</label>
                            <select id="driving_style" name="driving_style">
                                <option value="conservative">Conservative</option>
                                <option value="normal">Normal</option>
                                <option value="aggressive">Aggressive</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-calculator"></i> Calculate Maintenance Cost
                    </button>
                </form>
                
                <div id="calcResult" class="calc-result" style="display: none;">
                    <div id="resultText"></div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-section">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <div class="quick-actions">
                <a href="index.php" class="btn-primary">
                    <i class="fas fa-home"></i> View Homepage
                </a>
                <a href="add_car.php" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Car
                </a>
                <a href="maintenance_calculator.php" class="btn-info">
                    <i class="fas fa-tools"></i> Maintenance Calculator
                </a>
                <a href="logout.php" class="btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <script>
        // Maintenance Calculator
        document.getElementById('maintenanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const vehicleType = document.getElementById('vehicle_type').value;
            const carYear = parseInt(document.getElementById('car_year').value);
            const mileage = parseInt(document.getElementById('mileage').value);
            const condition = document.getElementById('condition').value;
            const annualMiles = parseInt(document.getElementById('annual_miles').value);
            const drivingStyle = document.getElementById('driving_style').value;
            
            // Calculate maintenance cost
            const currentYear = new Date().getFullYear();
            const age = currentYear - carYear;
            
            // Base costs by vehicle type
            const baseCosts = {
                'sedan': 300,
                'suv': 400,
                'luxury': 600,
                'sports': 800,
                'electric': 200,
                'truck': 500,
                'hybrid': 350
            };
            
            // Condition multipliers
            const conditionMultipliers = {
                'excellent': 0.8,
                'good': 1.0,
                'fair': 1.3,
                'poor': 1.8
            };
            
            // Driving style multipliers
            const drivingMultipliers = {
                'conservative': 0.9,
                'normal': 1.0,
                'aggressive': 1.4
            };
            
            let baseCost = baseCosts[vehicleType] || 300;
            let mileageCost = mileage * 0.003;
            let ageCost = age * 75;
            let annualMilesCost = annualMiles * 0.02;
            let conditionMultiplier = conditionMultipliers[condition] || 1.0;
            let drivingMultiplier = drivingMultipliers[drivingStyle] || 1.0;
            
            let total = (baseCost + mileageCost + ageCost + annualMilesCost) * conditionMultiplier * drivingMultiplier;
            
            // Additional factors
            if (vehicleType === 'electric') {
                total *= 0.7; // Electric cars have lower maintenance
            } else if (vehicleType === 'hybrid') {
                total *= 0.85; // Hybrids have moderate maintenance
            }
            
            // Display result
            document.getElementById('resultText').innerHTML = `
                <h3>Estimated Annual Maintenance Cost</h3>
                <p><strong>Vehicle:</strong> ${vehicleType.charAt(0).toUpperCase() + vehicleType.slice(1)}</p>
                <p><strong>Age:</strong> ${age} years</p>
                <p><strong>Condition:</strong> ${condition.charAt(0).toUpperCase() + condition.slice(1)}</p>
                <p><strong>Driving Style:</strong> ${drivingStyle.charAt(0).toUpperCase() + drivingStyle.slice(1)}</p>
                <p><strong>Annual Miles:</strong> ${annualMiles.toLocaleString()}</p>
                <h2>$${Math.round(total).toLocaleString()}</h2>
                <small>This is an estimate based on typical maintenance patterns for your vehicle type and usage.</small>
            `;
            
            document.getElementById('calcResult').style.display = 'block';
            
            // Smooth scroll to result
            document.getElementById('calcResult').scrollIntoView({ behavior: 'smooth' });
        });
        
        // Add loading states to forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add('btn-loading');
                    submitBtn.disabled = true;
                    
                    // Re-enable after 2 seconds in case of errors
                    setTimeout(() => {
                        submitBtn.classList.remove('btn-loading');
                        submitBtn.disabled = false;
                    }, 2000);
                }
            });
        });
        
        // Add confirmation for featured updates
        document.querySelectorAll('.featured-form').forEach(form => {
            const select = form.querySelector('select[name="featured"]');
            const submitBtn = form.querySelector('button[name="set_featured"]');
            
            if (select && submitBtn) {
                select.addEventListener('change', function() {
                    const carName = form.querySelector('strong').textContent;
                    const isFeatured = this.value === '1';
                    const action = isFeatured ? 'feature' : 'unfeature';
                    
                    submitBtn.innerHTML = `<i class="fas fa-save"></i> ${action.charAt(0).toUpperCase() + action.slice(1)}`;
                    submitBtn.classList.toggle('btn-success', isFeatured);
                    submitBtn.classList.toggle('btn-info', !isFeatured);
                });
            }
        });
        
        // Auto-refresh statistics every 30 seconds
        setInterval(function() {
            // You could implement AJAX refresh here
        }, 30000);
    </script>
</body>
</html>