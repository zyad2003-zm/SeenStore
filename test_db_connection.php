<?php
echo "<h1>🔍 Database Connection Test</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

try {
    echo "<h3>Testing Database Connection...</h3>";
    
    // Test connection
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        echo "<h3>Trying different configurations:</h3>";
        
        // Try without port
        $conn2 = new mysqli("localhost", "root", "", "seenstore");
        if ($conn2->connect_error) {
            echo "<p class='error'>❌ Default port failed: " . $conn2->connect_error . "</p>";
        } else {
            echo "<p class='success'>✅ Connected on default port (3306)</p>";
            $conn2->close();
        }
        
        // Try with password
        $conn3 = new mysqli("localhost", "root", "password", "seenstore", 3307);
        if ($conn3->connect_error) {
            echo "<p class='error'>❌ With password failed: " . $conn3->connect_error . "</p>";
        } else {
            echo "<p class='success'>✅ Connected with password</p>";
            $conn3->close();
        }
        
        exit;
    }
    
    echo "<p class='success'>✅ Connected to database successfully!</p>";
    echo "<p><strong>Server info:</strong> " . $conn->server_info . "</p>";
    
    // Check if database exists
    $db_check = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'seenstore'");
    if ($db_check->num_rows > 0) {
        echo "<p class='success'>✅ Database 'seenstore' exists</p>";
    } else {
        echo "<p class='error'>❌ Database 'seenstore' doesn't exist</p>";
        echo "<p>Creating database...</p>";
        if ($conn->query("CREATE DATABASE seenstore")) {
            echo "<p class='success'>✅ Database created successfully</p>";
        } else {
            echo "<p class='error'>❌ Failed to create database: " . $conn->error . "</p>";
        }
    }
    
    // Select database
    $conn->select_db("seenstore");
    
    // Check tables
    echo "<h3>📋 Checking Tables:</h3>";
    $tables = ['users', 'products', 'orders'];
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<p class='success'>✅ Table '$table' exists</p>";
            
            // Count records
            $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($count_result) {
                $count = $count_result->fetch_assoc()['count'];
                echo "<p>&nbsp;&nbsp;&nbsp;📊 Records: $count</p>";
            }
        } else {
            echo "<p class='error'>❌ Table '$table' doesn't exist</p>";
        }
    }
    
    echo "<hr>";
    echo "<p><a href='add_orders_table.php' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Create Missing Tables</a></p>";
    echo "<p><a href='view_orders_db.php' style='background:#27ae60;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>View Orders</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>