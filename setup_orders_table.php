<?php
echo "<h1>🔧 Setup Orders Table</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        echo "<p class='info'>💡 Try changing port to 3306 or check XAMPP MySQL service</p>";
        exit;
    }
    
    echo "<p class='success'>✅ Connected to database successfully!</p>";
    
    // Create orders table
    $create_orders = "CREATE TABLE IF NOT EXISTS `orders` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `order_number` varchar(20) NOT NULL,
        `customer_email` varchar(100) DEFAULT NULL,
        `total_amount` decimal(10,2) NOT NULL,
        `payment_method` varchar(50) NOT NULL,
        `order_items` text NOT NULL,
        `order_status` varchar(50) DEFAULT 'completed',
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `order_number` (`order_number`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($create_orders)) {
        echo "<p class='success'>✅ Orders table created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error creating orders table: " . $conn->error . "</p>";
    }
    
    // Insert sample data
    echo "<h3>📝 Adding Sample Orders...</h3>";
    
    $sample_orders = [
        [
            'order_number' => 'SEEN-20241221-1001',
            'customer_email' => 'test@seenstore.com',
            'total_amount' => 299.99,
            'payment_method' => 'credit-card',
            'order_items' => '[{"id":1,"name":"Wireless Headphones","price":99.99,"qty":1},{"id":2,"name":"Smart Watch","price":199.99,"qty":1}]'
        ],
        [
            'order_number' => 'SEEN-20241221-1002',
            'customer_email' => 'user@example.com',
            'total_amount' => 149.99,
            'payment_method' => 'paypal',
            'order_items' => '[{"id":3,"name":"Bluetooth Speaker","price":149.99,"qty":1}]'
        ],
        [
            'order_number' => 'SEEN-20241221-1003',
            'customer_email' => 'customer@seenstore.com',
            'total_amount' => 79.98,
            'payment_method' => 'credit-card',
            'order_items' => '[{"id":4,"name":"Phone Case","price":39.99,"qty":2}]'
        ]
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO orders (order_number, customer_email, total_amount, payment_method, order_items) VALUES (?, ?, ?, ?, ?)");
    
    $added_count = 0;
    foreach ($sample_orders as $order) {
        $stmt->bind_param("ssdss", 
            $order['order_number'], 
            $order['customer_email'], 
            $order['total_amount'], 
            $order['payment_method'], 
            $order['order_items']
        );
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<p class='success'>✅ Added order: " . $order['order_number'] . "</p>";
                $added_count++;
            } else {
                echo "<p class='info'>ℹ️ Order already exists: " . $order['order_number'] . "</p>";
            }
        } else {
            echo "<p class='error'>❌ Failed to add order: " . $order['order_number'] . " - " . $stmt->error . "</p>";
        }
    }
    
    echo "<h3>📊 Summary:</h3>";
    echo "<p><strong>Sample orders added:</strong> $added_count</p>";
    
    // Check total orders
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    if ($result) {
        $total = $result->fetch_assoc()['count'];
        echo "<p><strong>Total orders in database:</strong> $total</p>";
    }
    
    echo "<hr>";
    echo "<p>";
    echo "<a href='view_orders_db.php' style='background:#27ae60;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>📦 View Orders</a>";
    echo "<a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🏠 Back to Store</a>";
    echo "</p>";
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>