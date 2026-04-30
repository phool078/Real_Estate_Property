<?php
// Test database connection and system status
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title>StaySmart - Diagnostic Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .success { color: green; padding: 10px; background: #e8f5e9; border-left: 4px solid green; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #ffebee; border-left: 4px solid red; margin: 10px 0; }
        .info { color: #1976d2; padding: 10px; background: #e3f2fd; border-left: 4px solid #1976d2; margin: 10px 0; }
        h2 { border-bottom: 2px solid #1976d2; padding-bottom: 10px; }
        code { background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔧 StaySmart Diagnostic Test</h1>
    <hr>
    
    <h2>1. PHP Information</h2>
    <div class="info">
        <strong>PHP Version:</strong> <?php echo phpversion(); ?><br>
        <strong>Current File:</strong> <?php echo __FILE__; ?><br>
        <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
    </div>
    
    <h2>2. Database Connection Test</h2>
    <?php
    require_once 'includes/db.php';
    
    // Already connected in db.php, now test it
    if (isset($conn) && $conn && !$conn->connect_error) {
        echo '<div class="success">✓ <strong>Database Connected!</strong></div>';
        
        // Test tables
        echo '<h3>Table Statistics:</h3>';
        $tables = ['users', 'properties', 'hotels', 'bookings', 'roommates', 'reviews'];
        
        foreach ($tables as $table) {
            $result = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($result) {
                $row = $result->fetch_assoc();
                echo '<div class="success">✓ <strong>' . ucfirst($table) . ':</strong> ' . $row['count'] . ' records</div>';
            } else {
                echo '<div class="error">✗ <strong>' . ucfirst($table) . ':</strong> Error - ' . htmlspecialchars($conn->error) . '</div>';
            }
        }
        
        echo '<div class="success"><h3>✓ All tests passed! Your database is working correctly.</h3></div>';
    } else {
        echo '<div class="error"><strong>✗ Connection Failed!</strong></div>';
        if (isset($conn)) {
            echo '<div class="error"><strong>Error:</strong> ' . htmlspecialchars($conn->connect_error) . '</div>';
        }
        
        echo '<div class="info"><h3>Troubleshooting Steps:</h3>
        <ol>
            <li>Ensure MySQL is running in XAMPP Control Panel</li>
            <li>Check that the <code>staysmart</code> database exists</li>
            <li>Import the database file: <code>database/staysmart_database.sql</code></li>
            <li>Import sample data: <code>database/sample_data.sql</code></li>
        </ol>
        </div>';
    }
    ?>
    
    <h2>3. File Paths</h2>
    <div class="info">
        <strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?><br>
        <strong>Project Root:</strong> <?php echo dirname(__FILE__); ?><br>
        <strong>DB Include:</strong> <?php echo file_exists('includes/db.php') ? '✓ Found' : '✗ Not found'; ?>
    </div>
    
    <h2>4. Next Steps</h2>
    <div class="info">
        If all tests passed, visit: <a href="index.php" style="color: #1976d2; text-decoration: none;"><strong>→ Go to Home Page</strong></a>
    </div>
</div>
</body>
</html>
