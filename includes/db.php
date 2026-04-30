<?php
// Database Connection - StaySmart
// Configure your database credentials here

// Set error reporting - log errors without displaying on screen
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/../php-error.log');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'staysmart');

// Create connection with better error handling
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    error_log("Database Connection Error: " . $conn->connect_error);
    // Instead of dying, show a user-friendly message
    $db_error = true;
    $db_error_msg = "Database connection failed. Please check if MySQL is running and the database exists.";
} else {
    $db_error = false;
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Helper function to escape input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string($data);
}

// Helper function for prepared statements
function prepare_query($query) {
    global $conn;
    return $conn->prepare($query);
}

// Get user by ID
function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get property by ID
function getPropertyById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM properties WHERE id = ? AND status = 'active'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get all properties with filters
function getAllProperties($filters = []) {
    global $conn;
    
    $query = "SELECT * FROM properties WHERE status = 'active'";
    
    if (!empty($filters['city'])) {
        $city = $conn->real_escape_string($filters['city']);
        $query .= " AND city LIKE '%" . $city . "%'";
    }
    
    if (!empty($filters['type'])) {
        $type = $conn->real_escape_string($filters['type']);
        $query .= " AND type = '" . $type . "'";
    }
    
    if (!empty($filters['category'])) {
        $category = $conn->real_escape_string($filters['category']);
        $query .= " AND category = '" . $category . "'";
    }
    
    if (!empty($filters['min_price'])) {
        $min_price = (int)$filters['min_price'];
        $query .= " AND price >= " . $min_price;
    }
    
    if (!empty($filters['max_price'])) {
        $max_price = (int)$filters['max_price'];
        $query .= " AND price <= " . $max_price;
    }
    
    $query .= " ORDER BY created_at DESC LIMIT 50";
    
    $result = $conn->query($query);
    if (!$result) {
        error_log("Query error: " . $conn->error);
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Close connection on script end
register_shutdown_function(function() {
    global $conn;
    if ($conn) {
        $conn->close();
    }
});
?>
