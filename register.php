<?php 
session_start();
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = array();
    
    // Check if username already exists
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "Username already exists!";
    }
    
    // Prevent registration of admin usernames
    if (file_exists('admin_config.php')) {
        include 'admin_config.php';
        if (isReservedUsername($username)) {
            $errors[] = "This username is reserved and cannot be used.";
        }
    } else {
        // Fallback if config file doesn't exist
        $admin_usernames = ['admin', 'administrator', 'root', 'superuser'];
        if (in_array(strtolower($username), $admin_usernames)) {
            $errors[] = "This username is reserved and cannot be used.";
        }
    }
    
    // Check if email already exists
    $email_sql = "SELECT id FROM users WHERE email = ?";
    $email_stmt = $conn->prepare($email_sql);
    $email_stmt->bind_param("s", $email);
    $email_stmt->execute();
    $email_result = $email_stmt->get_result();
    
    if ($email_result->num_rows > 0) {
        $errors[] = "Email already registered!";
    }
    
    // Validate password
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        // Hash password and insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration successful! Please login with your new account.";
            header('Location: login.php');
            exit();
        } else {
            $errors[] = "Registration failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CarPrime</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Decorative Elements -->
    <div class="decorative-circle"></div>
    <div class="decorative-circle"></div>
    
    <!-- Registration Container -->
    <div class="register-container">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo">
                <div class="logo-icon"></div>
                <span class="logo-text">CarPrime</span>
            </div>
            <p class="tagline">Join our car marketplace community</p>
        </div>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Registration Form -->
        <form method="post" class="register-form" id="registerForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Choose a unique username"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required
                    minlength="3"
                    maxlength="20"
                >
                <div class="validation-icon" id="username-icon"></div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Enter your email address"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required
                >
                <div class="validation-icon" id="email-icon"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Create a strong password"
                    required
                    minlength="6"
                >
                <div class="validation-icon" id="password-icon"></div>
                
                <!-- Password Strength Indicator -->
                <div class="password-strength">
                    <div class="password-strength-bar" id="password-strength-bar"></div>
                </div>
                <div class="password-strength-text" id="password-strength-text">Enter a password</div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Confirm your password"
                    required
                >
                <div class="validation-icon" id="confirm-password-icon"></div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <!-- Links Section -->
        <div class="links-section">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
            <p><a href="index.php">← Back to Homepage</a></p>
        </div>
    </div>

    <script>
        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength-text');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const submitBtn = document.getElementById('submitBtn');

        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = [];

            if (password.length >= 6) strength += 1;
            if (password.length >= 8) strength += 1;
            if (/[a-z]/.test(password)) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;

            if (strength <= 2) {
                strengthBar.className = 'password-strength-bar weak';
                strengthText.textContent = 'Weak password';
                strengthText.style.color = '#ff6b6b';
            } else if (strength <= 3) {
                strengthBar.className = 'password-strength-bar fair';
                strengthText.textContent = 'Fair password';
                strengthText.style.color = '#ffd93d';
            } else if (strength <= 4) {
                strengthBar.className = 'password-strength-bar good';
                strengthText.textContent = 'Good password';
                strengthText.style.color = '#4ecdc4';
            } else {
                strengthBar.className = 'password-strength-bar strong';
                strengthText.textContent = 'Strong password';
                strengthText.style.color = '#51cf66';
            }
        }

        // Real-time password strength checking
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            if (password.length > 0) {
                checkPasswordStrength(password);
            } else {
                strengthBar.className = 'password-strength-bar';
                strengthText.textContent = 'Enter a password';
                strengthText.style.color = '#666';
            }
        });

        // Password confirmation validation
        function validatePasswords() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const confirmIcon = document.getElementById('confirm-password-icon');
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    confirmPasswordInput.classList.remove('error');
                    confirmPasswordInput.classList.add('success');
                    confirmIcon.innerHTML = '<i class="fas fa-check"></i>';
                    confirmIcon.className = 'validation-icon valid';
                    return true;
                } else {
                    confirmPasswordInput.classList.remove('success');
                    confirmPasswordInput.classList.add('error');
                    confirmIcon.innerHTML = '<i class="fas fa-times"></i>';
                    confirmIcon.className = 'validation-icon invalid';
                    return false;
                }
            } else {
                confirmPasswordInput.classList.remove('error', 'success');
                confirmIcon.innerHTML = '';
                confirmIcon.className = 'validation-icon';
                return false;
            }
        }

        confirmPasswordInput.addEventListener('input', validatePasswords);

        // Username validation
        const usernameInput = document.getElementById('username');
        const usernameIcon = document.getElementById('username-icon');

        usernameInput.addEventListener('input', function() {
            const username = this.value;
            if (username.length >= 3) {
                usernameInput.classList.remove('error');
                usernameInput.classList.add('success');
                usernameIcon.innerHTML = '<i class="fas fa-check"></i>';
                usernameIcon.className = 'validation-icon valid';
            } else {
                usernameInput.classList.remove('success');
                usernameInput.classList.remove('error');
                usernameIcon.innerHTML = '';
                usernameIcon.className = 'validation-icon';
            }
        });

        // Email validation
        const emailInput = document.getElementById('email');
        const emailIcon = document.getElementById('email-icon');

        emailInput.addEventListener('input', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (emailRegex.test(email)) {
                emailInput.classList.remove('error');
                emailInput.classList.add('success');
                emailIcon.innerHTML = '<i class="fas fa-check"></i>';
                emailIcon.className = 'validation-icon valid';
            } else if (email.length > 0) {
                emailInput.classList.remove('success');
                emailInput.classList.add('error');
                emailIcon.innerHTML = '<i class="fas fa-times"></i>';
                emailIcon.className = 'validation-icon invalid';
            } else {
                emailInput.classList.remove('error', 'success');
                emailIcon.innerHTML = '';
                emailIcon.className = 'validation-icon';
            }
        });

        // Form submission with loading state
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!validatePasswords()) {
                e.preventDefault();
                alert('Please make sure passwords match!');
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
        });

        // Auto-focus username field
        usernameInput.focus();
    </script>
</body>
</html>
