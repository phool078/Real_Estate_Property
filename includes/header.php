<?php
// Session handling
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_name = $logged_in ? $_SESSION['user_name'] : '';
$user_role = $logged_in ? $_SESSION['user_role'] : '';

// Get current page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StaySmart - Global Living, Travel & Relocation Platform</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #ec4899;
            --dark-color: #1f2937;
            --light-color: #f3f4f6;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body>
<?php
// Display database error warning if needed
if (isset($db_error) && $db_error) {
    echo '<div style="background: #ffebee; border: 2px solid #f44336; color: #c62828; padding: 20px; margin: 20px; border-radius: 5px;">';
    echo '<h3>⚠️ Database Connection Error</h3>';
    echo '<p>' . htmlspecialchars($db_error_msg) . '</p>';
    echo '<p><strong>Please:</strong></p>';
    echo '<ol>';
    echo '<li>Make sure MySQL is running in XAMPP Control Panel</li>';
    echo '<li>Import the database files from: <code>database/staysmart_database.sql</code></li>';
    echo '<li>Check the <a href="test-db.php" style="color: #f44336; text-decoration: underline;">database test page</a></li>';
    echo '</ol>';
    echo '</div>';
}
?>
