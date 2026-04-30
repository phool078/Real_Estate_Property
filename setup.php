<!DOCTYPE html>
<html>
<head>
    <title>StaySmart - Startup Wizard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 700px; width: 90%; }
        h1 { color: #667eea; margin-bottom: 20px; }
        .step { margin: 20px 0; padding: 20px; background: #f5f5f5; border-left: 4px solid #667eea; border-radius: 5px; }
        .step h3 { color: #333; margin-bottom: 10px; font-size: 16px; }
        .step p { color: #666; font-size: 14px; line-height: 1.6; }
        .button-group { margin-top: 30px; display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #764ba2; }
        .btn-secondary { background: #ec4899; color: white; }
        .btn-secondary:hover { background: #db2777; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>
<div class="container">
    <h1>🚀 StaySmart Startup Wizard</h1>
    <p>Follow these steps to get your application running:</p>
    
    <div class="step">
        <h3>Step 1: Verify XAMPP is Running</h3>
        <p>
            Open XAMPP Control Panel and ensure:<br>
            ✓ Apache is running (green)<br>
            ✓ MySQL is running (green)
        </p>
    </div>
    
    <div class="step">
        <h3>Step 2: Check PHP Installation</h3>
        <p>
            <a href="test-php.php" class="btn btn-secondary" target="_blank">Click here to test PHP</a>
            <br><br>
            You should see: <span class="success">✓ PHP is Working!</span>
        </p>
    </div>
    
    <div class="step">
        <h3>Step 3: Import Database (VERY IMPORTANT)</h3>
        <p>
            You MUST import these SQL files in order:
        </p>
        <ol style="margin-left: 20px; color: #666;">
            <li>Go to: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
            <li>Click <span class="code">Import</span> tab</li>
            <li>Upload: <span class="code">real_estate/database/staysmart_database.sql</span></li>
            <li>Click <span class="code">Go</span> and wait for success ✓</li>
            <li>Upload: <span class="code">real_estate/database/sample_data.sql</span></li>
            <li>Click <span class="code">Go</span> and wait for success ✓</li>
        </ol>
    </div>
    
    <div class="step">
        <h3>Step 4: Test Database Connection</h3>
        <p>
            <a href="test-db.php" class="btn btn-secondary" target="_blank">Click here to test database</a>
            <br><br>
            You should see all tables with data.
        </p>
    </div>
    
    <div class="step">
        <h3>Step 5: View Error Log (if needed)</h3>
        <p>
            If you see errors, check the Apache error log:
            <a href="error-log.php" class="btn btn-secondary" target="_blank">View Error Log</a>
        </p>
    </div>
    
    <div class="button-group">
        <a href="http://localhost/real_estate/" class="btn btn-primary">Go to Home Page</a>
        <a href="test-php.php" class="btn btn-secondary">Test PHP</a>
        <a href="test-db.php" class="btn btn-secondary">Test Database</a>
    </div>
    
    <hr style="margin-top: 30px; border: none; border-top: 1px solid #ddd;">
    
    <h3 style="color: #667eea; margin-top: 20px;">🆘 If You Still Get Errors:</h3>
    <p style="color: #666;">
        1. Check if database was imported successfully in phpMyAdmin<br>
        2. Make sure MySQL is running<br>
        3. Restart Apache and MySQL in XAMPP Control Panel<br>
        4. Check the error log for details
    </p>
</div>
</body>
</html>
