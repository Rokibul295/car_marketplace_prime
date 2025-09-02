<?php
// Admin Configuration File
// Modify these values to change admin credentials
// WARNING: Keep this file secure and outside web root in production

// Fixed Admin Credentials
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// Reserved usernames that cannot be used by regular users
define('RESERVED_USERNAMES', ['admin', 'administrator', 'root', 'superuser', 'master']);

// Admin role name
define('ADMIN_ROLE', 'admin');

// Security settings
define('ADMIN_SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5); // Maximum failed login attempts
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes lockout after max attempts

// Email settings (if needed for notifications)
define('ADMIN_EMAIL', 'admin@carprime.com'); // Optional admin email
define('SITE_NAME', 'CarPrime');

// Database table names
define('USERS_TABLE', 'users');
define('CARS_TABLE', 'cars');
define('REVIEWS_TABLE', 'reviews');
define('REPORTS_TABLE', 'reports');
define('PRICE_ALERTS_TABLE', 'price_alerts');

// Feature toggles
define('ENABLE_EMAIL_NOTIFICATIONS', false); // Set to true if email is configured
define('ENABLE_MAINTENANCE_CALCULATOR', true);
define('ENABLE_REVIEW_REPORTS', true);
define('ENABLE_PRICE_ALERTS', true);
define('ENABLE_FEATURED_LISTINGS', true);

// Maintenance calculator settings
define('DEFAULT_ANNUAL_MILES', 12000);
define('DEFAULT_CAR_YEAR', 2020);
define('DEFAULT_MILEAGE', 50000);

// Price alert settings
define('PRICE_DROP_THRESHOLD', 0.05); // 5% price drop triggers alert
define('ALERT_CHECK_INTERVAL', 86400); // Check every 24 hours

// Logging settings
define('ENABLE_ADMIN_LOGGING', true);
define('LOG_FILE_PATH', 'admin_logs/');

// Session security
define('SESSION_REGENERATE_INTERVAL', 300); // Regenerate session ID every 5 minutes
define('ENABLE_CSRF_PROTECTION', true);

// File upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_DIRECTORY', 'uploads/');

// Cache settings
define('ENABLE_CACHING', false);
define('CACHE_DURATION', 3600); // 1 hour

// API settings (if implementing API endpoints)
define('ENABLE_API', false);
define('API_RATE_LIMIT', 100); // requests per hour
define('API_KEY_REQUIRED', true);

// Backup settings
define('ENABLE_AUTO_BACKUP', false);
define('BACKUP_INTERVAL', 86400); // Daily backup
define('BACKUP_RETENTION_DAYS', 30);

// Notification settings
define('ENABLE_PUSH_NOTIFICATIONS', false);
define('ENABLE_SMS_NOTIFICATIONS', false);
define('ENABLE_IN_APP_NOTIFICATIONS', true);

// Analytics settings
define('ENABLE_GOOGLE_ANALYTICS', false);
define('GOOGLE_ANALYTICS_ID', '');

// Social media integration
define('ENABLE_SOCIAL_LOGIN', false);
define('FACEBOOK_APP_ID', '');
define('GOOGLE_CLIENT_ID', '');
define('TWITTER_API_KEY', '');

// Payment gateway settings (if implementing payments)
define('ENABLE_PAYMENTS', false);
define('STRIPE_PUBLIC_KEY', '');
define('STRIPE_SECRET_KEY', '');
define('PAYPAL_CLIENT_ID', '');
define('PAYPAL_SECRET', '');

// Email service settings
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_ENCRYPTION', 'tls');

// Security headers
define('ENABLE_SECURITY_HEADERS', true);
define('CONTENT_SECURITY_POLICY', "default-src 'self'");
define('STRICT_TRANSPORT_SECURITY', 'max-age=31536000; includeSubDomains');
define('X_FRAME_OPTIONS', 'DENY');
define('X_CONTENT_TYPE_OPTIONS', 'nosniff');
define('X_XSS_PROTECTION', '1; mode=block');

// Rate limiting
define('ENABLE_RATE_LIMITING', true);
define('RATE_LIMIT_WINDOW', 3600); // 1 hour
define('MAX_REQUESTS_PER_WINDOW', 1000);

// Error reporting
define('DISPLAY_ERRORS', false);
define('LOG_ERRORS', true);
define('ERROR_LOG_FILE', 'error_logs/');

// Debug mode
define('DEBUG_MODE', false);
define('SHOW_QUERIES', false);
define('SHOW_EXECUTION_TIME', false);

// Maintenance mode
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'Site is under maintenance. Please check back later.');

// Version information
define('ADMIN_PANEL_VERSION', '1.0.0');
define('REQUIRED_PHP_VERSION', '7.4.0');
define('REQUIRED_MYSQL_VERSION', '5.7.0');

// Custom settings (add your own here)
define('CUSTOM_SETTING_1', '');
define('CUSTOM_SETTING_2', '');
define('CUSTOM_SETTING_3', '');

// Function to check if admin credentials are valid
function validateAdminCredentials($username, $password) {
    return ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD);
}

// Function to check if username is reserved
function isReservedUsername($username) {
    return in_array(strtolower($username), RESERVED_USERNAMES);
}

// Function to get admin configuration
function getAdminConfig($key) {
    return defined($key) ? constant($key) : null;
}

// Function to check if feature is enabled
function isFeatureEnabled($feature) {
    $feature_constant = 'ENABLE_' . strtoupper($feature);
    return defined($feature_constant) ? constant($feature_constant) : false;
}

// Function to log admin actions
function logAdminAction($action, $details = '', $user_id = null) {
    if (!ENABLE_ADMIN_LOGGING) return false;
    
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'action' => $action,
        'details' => $details,
        'user_id' => $user_id,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ];
    
    $log_file = LOG_FILE_PATH . 'admin_actions_' . date('Y-m-d') . '.log';
    $log_data = json_encode($log_entry) . "\n";
    
    return file_put_contents($log_file, $log_data, FILE_APPEND | LOCK_EX);
}

// Function to check system requirements
function checkSystemRequirements() {
    $requirements = [];
    
    // PHP version check
    $requirements['php_version'] = [
        'required' => REQUIRED_PHP_VERSION,
        'current' => PHP_VERSION,
        'status' => version_compare(PHP_VERSION, REQUIRED_PHP_VERSION, '>=')
    ];
    
    // MySQL version check
    global $conn;
    if ($conn) {
        $mysql_version = $conn->server_info;
        $requirements['mysql_version'] = [
            'required' => REQUIRED_MYSQL_VERSION,
            'current' => $mysql_version,
            'status' => version_compare($mysql_version, REQUIRED_MYSQL_VERSION, '>=')
        ];
    }
    
    // Required extensions
    $required_extensions = ['mysqli', 'json', 'session'];
    foreach ($required_extensions as $ext) {
        $requirements['extensions'][$ext] = [
            'required' => true,
            'current' => extension_loaded($ext),
            'status' => extension_loaded($ext)
        ];
    }
    
    // Directory permissions
    $directories = [LOG_FILE_PATH, UPLOAD_DIRECTORY, 'admin_logs/', 'error_logs/'];
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $requirements['directories'][$dir] = [
            'required' => 'writable',
            'current' => is_writable($dir) ? 'writable' : 'not writable',
            'status' => is_writable($dir)
        ];
    }
    
    return $requirements;
}

// Function to get system status
function getSystemStatus() {
    $status = [];
    
    // Database connection
    global $conn;
    $status['database'] = $conn && !$conn->connect_error ? 'connected' : 'disconnected';
    
    // Admin user exists
    $admin_check = $conn ? $conn->query("SELECT id FROM " . USERS_TABLE . " WHERE role = '" . ADMIN_ROLE . "'") : false;
    $status['admin_user'] = $admin_check && $admin_check->num_rows > 0 ? 'exists' : 'missing';
    
    // Required tables
    $required_tables = [USERS_TABLE, CARS_TABLE, REVIEWS_TABLE, REPORTS_TABLE, PRICE_ALERTS_TABLE];
    foreach ($required_tables as $table) {
        $table_check = $conn ? $conn->query("SHOW TABLES LIKE '$table'") : false;
        $status['tables'][$table] = $table_check && $table_check->num_rows > 0 ? 'exists' : 'missing';
    }
    
    // File system
    $status['files'] = [
        'admin.php' => file_exists('admin.php'),
        'admin.css' => file_exists('admin.css'),
        'conn.php' => file_exists('conn.php')
    ];
    
    // Configuration
    $status['config'] = [
        'admin_username' => ADMIN_USERNAME,
        'admin_role' => ADMIN_ROLE,
        'version' => ADMIN_PANEL_VERSION
    ];
    
    return $status;
}

// Auto-include this file in admin.php
if (!defined('ADMIN_CONFIG_LOADED')) {
    define('ADMIN_CONFIG_LOADED', true);
}
?>
