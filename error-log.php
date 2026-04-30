<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>XAMPP Apache Error Log Viewer</title>
    <style>
        body { font-family: monospace; margin: 20px; background: #1e1e1e; color: #00ff00; }
        .container { max-width: 1000px; margin: 0 auto; background: #000; padding: 20px; border: 2px solid #00ff00; }
        h1 { color: #ff6b6b; }
        .error-log { background: #000; padding: 15px; border: 1px solid #00ff00; height: 400px; overflow-y: auto; white-space: pre-wrap; word-wrap: break-word; }
        .note { color: #ffff00; margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Apache Error Log Viewer</h1>
    <p class="note">Last 100 lines of Apache error log:</p>
    
    <div class="error-log">
    <?php
    $error_log_path = 'C:\\xampp\\apache\\logs\\error.log';
    
    if (file_exists($error_log_path)) {
        $lines = file($error_log_path);
        $last_100 = array_slice($lines, -100);
        
        foreach ($last_100 as $line) {
            echo htmlspecialchars($line);
        }
    } else {
        echo "Error log not found at: " . $error_log_path;
    }
    ?>
    </div>
    
    <p class="note" style="margin-top: 20px;">
        If you see errors above, copy them and share with me!
    </p>
</div>
</body>
</html>
