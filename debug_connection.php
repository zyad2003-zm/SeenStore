<?php
// Debug database connection
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Database Connection</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

echo "<h2>Step 1: Testing Direct Connection</h2>";
try {
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Direct connection failed: " . $conn->connect_error . "</p>";
    } else {
        echo "<p class='success'>✅ Direct connection successful!</p>";
        
        // Test products query
        $result = $conn->query("SELECT COUNT(*) as count FROM products");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p class='success'>✅ Products table accessible. Count: {$row['count']}</p>";
        } else {
            echo "<p class='error'>❌ Products query failed: " . $conn->error . "</p>";
        }
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}

echo "<h2>Step 2: Testing db_connect.php</h2>";
try {
    include 'db_connect.php';
    
    if ($connection_error) {
        echo "<p class='error'>❌ db_connect.php error: $connection_error</p>";
    } else {
        echo "<p class='success'>✅ db_connect.php working!</p>";
        
        if (isset($conn)) {
            $result = $conn->query("SELECT COUNT(*) as count FROM products");
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<p class='success'>✅ Products accessible via db_connect.php. Count: {$row['count']}</p>";
            }
        }
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ db_connect.php exception: " . $e->getMessage() . "</p>";
}

echo "<h2>Step 3: Testing get_products.php</h2>";
echo "<p><a href='get_products.php' target='_blank'>Open get_products.php</a></p>";

echo "<h2>Step 4: Fix Suggestions</h2>";
echo "<p>If there are still issues:</p>";
echo "<ol>";
echo "<li><a href='test_port_3307.php'>Run full setup again</a></li>";
echo "<li>Check XAMPP MySQL is running on port 3307</li>";
echo "<li>Restart Apache in XAMPP</li>";
echo "</ol>";
?>