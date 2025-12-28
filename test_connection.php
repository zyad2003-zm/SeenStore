<?php
// Test different database connection configurations
echo "<h1>Testing Database Connections</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

// Different configurations to try
$configs = [
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'desc' => 'root with no password'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'desc' => 'root with password "root"'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'mysql', 'desc' => 'root with password "mysql"'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '123456', 'desc' => 'root with password "123456"'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'desc' => '127.0.0.1 root no password'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => 'root', 'desc' => '127.0.0.1 root with password "root"'],
];

$working_config = null;

foreach ($configs as $i => $config) {
    echo "<p class='info'>Testing: {$config['desc']}...</p>";
    
    try {
        $conn = new mysqli($config['host'], $config['user'], $config['pass']);
        
        if ($conn->connect_error) {
            echo "<p class='error'>❌ Failed: " . $conn->connect_error . "</p>";
        } else {
            echo "<p class='success'>✅ Connection successful!</p>";
            
            // Try to select the database
            if ($conn->select_db('seenstore')) {
                echo "<p class='success'>✅ Database 'seenstore' selected successfully!</p>";
                $working_config = $config;
                $conn->close();
                break;
            } else {
                echo "<p class='error'>❌ Database 'seenstore' not found. Error: " . $conn->error . "</p>";
                
                // Try to create the database
                if ($conn->query("CREATE DATABASE IF NOT EXISTS seenstore")) {
                    echo "<p class='success'>✅ Database 'seenstore' created!</p>";
                    $working_config = $config;
                    $conn->close();
                    break;
                } else {
                    echo "<p class='error'>❌ Failed to create database: " . $conn->error . "</p>";
                }
            }
            $conn->close();
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

if ($working_config) {
    echo "<h2 class='success'>🎉 Found Working Configuration!</h2>";
    echo "<p><strong>Host:</strong> {$working_config['host']}</p>";
    echo "<p><strong>User:</strong> {$working_config['user']}</p>";
    echo "<p><strong>Password:</strong> " . ($working_config['pass'] ? "'{$working_config['pass']}'" : "empty") . "</p>";
    
    // Update db_connect.php
    $db_content = "<?php
// Database connection configuration - Auto-detected
\$servername = \"{$working_config['host']}\";
\$username = \"{$working_config['user']}\";
\$password = \"{$working_config['pass']}\";
\$dbname = \"seenstore\";

// Create connection
\$conn = new mysqli(\$servername, \$username, \$password, \$dbname);

// Check connection
if (\$conn->connect_error) {
    \$connection_error = \"Connection failed: \" . \$conn->connect_error;
    error_log(\"Database connection error: \" . \$conn->connect_error);
} else {
    \$connection_error = null;
    // Set charset to utf8mb4
    \$conn->set_charset(\"utf8mb4\");
}
?>";
    
    if (file_put_contents('db_connect.php', $db_content)) {
        echo "<p class='success'>✅ Updated db_connect.php with working configuration</p>";
        
        // Now test the updated connection
        echo "<h3>Testing Updated Connection:</h3>";
        include 'db_connect.php';
        
        if (!$connection_error) {
            echo "<p class='success'>✅ db_connect.php is working!</p>";
            echo "<p><a href='check_and_add_products.php'>Continue to add products</a></p>";
        } else {
            echo "<p class='error'>❌ Still having issues: $connection_error</p>";
        }
    } else {
        echo "<p class='error'>❌ Failed to update db_connect.php</p>";
    }
    
} else {
    echo "<h2 class='error'>❌ No Working Configuration Found</h2>";
    echo "<p><strong>Possible solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running</li>";
    echo "<li>Make sure MySQL service is started in XAMPP Control Panel</li>";
    echo "<li>Try setting a password for root user in phpMyAdmin</li>";
    echo "<li>Check XAMPP MySQL configuration</li>";
    echo "</ul>";
    
    echo "<h3>Manual Steps:</h3>";
    echo "<ol>";
    echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>If it opens, note what username/password you used</li>";
    echo "<li>Go to 'User accounts' tab</li>";
    echo "<li>Edit 'root' user and set a password if needed</li>";
    echo "</ol>";
}
?>