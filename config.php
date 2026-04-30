<?php
// StaySmart Configuration File
// Edit this file to customize your application

// Application Settings
define('APP_NAME', 'StaySmart');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'Global Living, Travel & Relocation Platform');
define('APP_AUTHOR', 'Your Name');
define('APP_URL', 'http://localhost/real_estate');

// Site Colors
define('PRIMARY_COLOR', '#6366f1');
define('SECONDARY_COLOR', '#ec4899');
define('DARK_COLOR', '#1f2937');
define('LIGHT_COLOR', '#f3f4f6');

// Email Settings (for future implementation)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_FROM', 'noreply@staysmart.com');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Session Settings
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Currency Settings
define('CURRENCY', 'USD');
define('CURRENCY_SYMBOL', '$');
define('DECIMAL_PLACES', 2);

// Booking Settings
define('MIN_BOOKING_DAYS', 1);
define('MAX_BOOKING_DAYS', 365);

// Roommate Matching Weights
define('BUDGET_WEIGHT', 0.30);      // 30%
define('LOCATION_WEIGHT', 0.40);    // 40%
define('LIFESTYLE_WEIGHT', 0.30);   // 30%

// Cost Calculator Percentages
define('RENT_PERCENTAGE', 0.40);          // 40%
define('FOOD_PERCENTAGE', 0.20);          // 20%
define('TRANSPORT_PERCENTAGE', 0.15);     // 15%
define('UTILITIES_PERCENTAGE', 0.10);     // 10%
define('ENTERTAINMENT_PERCENTAGE', 0.15); // 15%

// Image Settings
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('UPLOAD_DIR', 'assets/images/');

// Security
define('PASSWORD_MIN_LENGTH', 6);
define('PASSWORD_HASH_ALGO', PASSWORD_DEFAULT);

// Pagination
define('PROPERTIES_PER_PAGE', 12);
define('USERS_PER_PAGE', 20);
define('BOOKINGS_PER_PAGE', 15);

// API Keys (for future implementation)
define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');
define('STRIPE_PUBLIC_KEY', 'YOUR_PUBLIC_KEY_HERE');
define('STRIPE_SECRET_KEY', 'YOUR_SECRET_KEY_HERE');

// Feature Toggles
define('ENABLE_BOOKING', true);
define('ENABLE_REVIEWS', true);
define('ENABLE_ROOMMATE_MATCHING', true);
define('ENABLE_COST_CALCULATOR', true);
define('ENABLE_PAYMENT_GATEWAY', false); // Enable when ready
define('ENABLE_EMAIL_NOTIFICATIONS', false); // Enable when ready
define('ENABLE_SMS_NOTIFICATIONS', false);

// Admin Settings
define('ADMIN_DASHBOARD_REFRESH_RATE', 5); // minutes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900); // 15 minutes in seconds

// Logging
define('ENABLE_LOGGING', true);
define('LOG_FILE', 'logs/app.log');
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR

// Cache Settings (for future implementation)
define('ENABLE_CACHE', false);
define('CACHE_TTL', 3600); // 1 hour in seconds

// Function to get configuration
function getConfig($key, $default = null) {
    if (defined($key)) {
        return constant($key);
    }
    return $default;
}

// Function to format currency
function formatPrice($price) {
    return CURRENCY_SYMBOL . number_format($price, DECIMAL_PLACES);
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to validate password
function validatePassword($password) {
    return strlen($password) >= PASSWORD_MIN_LENGTH;
}

// Function to log events
function logEvent($level, $message, $data = []) {
    if (!ENABLE_LOGGING) return;
    
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$level] $message";
    
    if (!empty($data)) {
        $log_message .= ' | ' . json_encode($data);
    }
    
    $log_message .= "\n";
    
    error_log($log_message, 3, LOG_FILE);
}

// Timezone
date_default_timezone_set('UTC');
?>
