<?php
include 'conn.php';

echo "=== Creating Admin User ===\n";

// Check if admin user already exists
$check_admin = $conn->query("SELECT id FROM users WHERE username = 'admin'");
if ($check_admin && $check_admin->num_rows > 0) {
    echo "✓ Admin user already exists\n";
} else {
    // Create admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, email, role) VALUES ('admin', ?, 'admin@example.com', 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $admin_password);
    
    if ($stmt->execute()) {
        echo "✓ Admin user created successfully\n";
        echo "Username: admin\n";
        echo "Password: admin123\n";
    } else {
        echo "✗ Error creating admin user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "\n=== Admin Setup Complete ===\n";
echo "You can now login with:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
echo "\nThen access the admin panel at: http://localhost/car_marketplace_prime/admin.php\n";
?>
