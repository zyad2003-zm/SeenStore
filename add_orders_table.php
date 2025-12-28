<?php
// Add orders table to existing database
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Adding Orders Table</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

try {
    // Connect to database on port 3307
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        echo "<p>Make sure MySQL is running on port 3307</p>";
        exit;
    }
    
    echo "<p class='success'>✅ Connected to seenstore database</p>";
    
    // Create orders table
    $orders_sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_number VARCHAR(20) NOT NULL,
        customer_email VARCHAR(100),
        total_amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        order_items TEXT NOT NULL,
        order_status VARCHAR(50) DEFAULT 'completed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($orders_sql)) {
        echo "<p class='success'>✅ Orders table created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error creating orders table: " . $conn->error . "</p>";
        exit;
    }
    
    // Check if table exists and show structure
    $result = $conn->query("DESCRIBE orders");
    if ($result) {
        echo "<h3>📋 Orders Table Structure:</h3>";
        echo "<table border='1' style='border-collapse:collapse; margin:10px 0;'>";
        echo "<tr style='background:#f0f0f0;'><th style='padding:8px;'>Field</th><th style='padding:8px;'>Type</th><th style='padding:8px;'>Key</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td style='padding:8px;'>" . $row['Field'] . "</td>";
            echo "<td style='padding:8px;'>" . $row['Type'] . "</td>";
            echo "<td style='padding:8px;'>" . ($row['Key'] ? $row['Key'] : '-') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>🎯 Next Steps:</h3>";
    echo "<ol>";
    echo "<li><a href='save_order_db.php' target='_blank'>Test order saving</a></li>";
    echo "<li><a href='view_orders_db.php' target='_blank'>View saved orders</a></li>";
    echo "<li><a href='index.html'>Go shopping and test checkout</a></li>";
    echo "</ol>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>