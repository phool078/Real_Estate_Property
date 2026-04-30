<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/php-error.log');

echo "<h1>Debug Information</h1>";

// Test 1: Database connection
echo "<h2>Test 1: Database Connection</h2>";
$conn = new mysqli('localhost', 'root', '', 'staysmart');
if ($conn->connect_error) {
    echo "<p style='color: red;'><strong>❌ Connection Failed:</strong> " . htmlspecialchars($conn->connect_error) . "</p>";
} else {
    echo "<p style='color: green;'><strong>✓ Connected to database</strong></p>";
    
    // Test table count
    echo "<h2>Test 2: Table Record Counts</h2>";
    $tables = ['users', 'properties', 'hotels', 'bookings'];
    foreach ($tables as $table) {
        $result = $conn->query("SELECT COUNT(*) as cnt FROM $table");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p>$table: " . $row['cnt'] . " records</p>";
        } else {
            echo "<p style='color: red;'><strong>Error querying $table:</strong> " . htmlspecialchars($conn->error) . "</p>";
        }
    }
    
    $conn->close();
}

// Test 3: Include files
echo "<h2>Test 3: File Existence</h2>";
$files = [
    'includes/db.php',
    'includes/header.php',
    'includes/navbar.php',
    'assets/css/style.css'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>❌ $file NOT FOUND at $path</p>";
    }
}

// Test 4: PHP info
echo "<h2>Test 4: PHP Version</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Directory: " . getcwd() . "</p>";
?>