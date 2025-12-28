<?php
echo "<h1>MySQL User Setup Guide</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;} .code{background:#f0f0f0;padding:10px;border-radius:5px;margin:10px 0;}</style>";

echo "<h2>Step 1: Check phpMyAdmin Access</h2>";
echo "<p>First, let's see if you can access phpMyAdmin:</p>";
echo "<p><a href='http://localhost/phpmyadmin' target='_blank' style='background:#3498db;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Open phpMyAdmin</a></p>";

echo "<h2>Step 2: If phpMyAdmin Opens Successfully</h2>";
echo "<p>If phpMyAdmin opens, follow these steps:</p>";
echo "<ol>";
echo "<li>Click on <strong>'User accounts'</strong> tab at the top</li>";
echo "<li>Look for the <strong>'root'</strong> user</li>";
echo "<li>Click <strong>'Edit privileges'</strong> next to root user</li>";
echo "<li>Click <strong>'Change password'</strong></li>";
echo "<li>Choose <strong>'No password'</strong> option</li>";
echo "<li>Click <strong>'Go'</strong></li>";
echo "</ol>";

echo "<h2>Step 3: Alternative - Create New User</h2>";
echo "<p>Or create a new user specifically for this project:</p>";
echo "<div class='code'>";
echo "1. In phpMyAdmin, go to 'User accounts'<br>";
echo "2. Click 'Add user account'<br>";
echo "3. User name: <strong>seenstore_user</strong><br>";
echo "4. Host name: <strong>localhost</strong><br>";
echo "5. Password: <strong>seenstore123</strong><br>";
echo "6. Check 'Create database with same name and grant all privileges'<br>";
echo "7. Click 'Go'";
echo "</div>";

echo "<h2>Step 4: If phpMyAdmin Doesn't Open</h2>";
echo "<p>If phpMyAdmin doesn't open, try these solutions:</p>";

echo "<h3>Solution A: Reset MySQL Password</h3>";
echo "<ol>";
echo "<li>Stop MySQL in XAMPP Control Panel</li>";
echo "<li>Open Command Prompt as Administrator</li>";
echo "<li>Navigate to XAMPP MySQL bin folder:</li>";
echo "</ol>";
echo "<div class='code'>cd C:\\xampp\\mysql\\bin</div>";
echo "<ol start='4'>";
echo "<li>Start MySQL without password:</li>";
echo "</ol>";
echo "<div class='code'>mysqld --skip-grant-tables</div>";
echo "<ol start='5'>";
echo "<li>Open another Command Prompt and run:</li>";
echo "</ol>";
echo "<div class='code'>";
echo "mysql -u root<br>";
echo "USE mysql;<br>";
echo "UPDATE user SET password=PASSWORD('') WHERE user='root';<br>";
echo "FLUSH PRIVILEGES;<br>";
echo "EXIT;";
echo "</div>";

echo "<h3>Solution B: Use Different Port</h3>";
echo "<p>Sometimes MySQL runs on a different port. Try these URLs:</p>";
echo "<ul>";
echo "<li><a href='http://localhost:8080/phpmyadmin' target='_blank'>http://localhost:8080/phpmyadmin</a></li>";
echo "<li><a href='http://localhost:8888/phpmyadmin' target='_blank'>http://localhost:8888/phpmyadmin</a></li>";
echo "</ul>";

echo "<h2>Step 5: Test Database Connection</h2>";
echo "<p>After fixing MySQL, test the connection:</p>";

// Try to connect with common configurations
$test_configs = [
    ['localhost', 'root', '', 'No password'],
    ['localhost', 'seenstore_user', 'seenstore123', 'New user'],
    ['127.0.0.1', 'root', '', 'IP with no password'],
];

echo "<h3>Testing Connections:</h3>";
foreach ($test_configs as $config) {
    echo "<p class='info'>Testing: {$config[0]} / {$config[1]} / {$config[3]}...</p>";
    
    try {
        $conn = @new mysqli($config[0], $config[1], $config[2]);
        if (!$conn->connect_error) {
            echo "<p class='success'>✅ SUCCESS! This configuration works:</p>";
            echo "<div class='code'>";
            echo "Host: {$config[0]}<br>";
            echo "Username: {$config[1]}<br>";
            echo "Password: " . ($config[2] ? $config[2] : '(empty)') . "<br>";
            echo "</div>";
            
            // Update db_connect.php with working config
            $db_content = "<?php
\$servername = \"{$config[0]}\";
\$username = \"{$config[1]}\";
\$password = \"{$config[2]}\";
\$dbname = \"seenstore\";

\$conn = new mysqli(\$servername, \$username, \$password, \$dbname);

if (\$conn->connect_error) {
    \$connection_error = \"Connection failed: \" . \$conn->connect_error;
} else {
    \$connection_error = null;
    \$conn->set_charset(\"utf8mb4\");
}
?>";
            
            if (file_put_contents('db_connect.php', $db_content)) {
                echo "<p class='success'>✅ Updated db_connect.php automatically!</p>";
                echo "<p><a href='create_test_user.php'>Try creating test user again</a></p>";
            }
            
            $conn->close();
            break;
        } else {
            echo "<p class='error'>❌ Failed: " . $conn->connect_error . "</p>";
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Quick Fix Commands</h2>";
echo "<p>If nothing works, try these commands in XAMPP Shell:</p>";
echo "<div class='code'>";
echo "mysql -u root -p<br>";
echo "(Press Enter when asked for password)<br><br>";
echo "If that works, run:<br>";
echo "CREATE DATABASE seenstore;<br>";
echo "CREATE USER 'seenstore_user'@'localhost' IDENTIFIED BY 'seenstore123';<br>";
echo "GRANT ALL PRIVILEGES ON seenstore.* TO 'seenstore_user'@'localhost';<br>";
echo "FLUSH PRIVILEGES;<br>";
echo "EXIT;";
echo "</div>";

echo "<h2>Last Resort - Reinstall XAMPP</h2>";
echo "<p>If nothing works:</p>";
echo "<ol>";
echo "<li>Download fresh XAMPP from <a href='https://www.apachefriends.org/' target='_blank'>apachefriends.org</a></li>";
echo "<li>Uninstall current XAMPP</li>";
echo "<li>Install new XAMPP</li>";
echo "<li>Start Apache and MySQL</li>";
echo "</ol>";
?>