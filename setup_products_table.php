<?php
echo "<h1>🛍️ Setup Products Table</h1>";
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
    
    // Create products table
    $create_products = "CREATE TABLE IF NOT EXISTS `products` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `description` text,
        `price` decimal(10,2) NOT NULL,
        `image` varchar(255) DEFAULT NULL,
        `category` varchar(100) DEFAULT 'other',
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($create_products)) {
        echo "<p class='success'>✅ Products table created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error creating products table: " . $conn->error . "</p>";
    }
    
    // Insert sample products
    echo "<h3>📝 Adding Sample Products...</h3>";
    
    $sample_products = [
        ['Wireless Headphones', 'High-quality wireless headphones with noise cancellation', 99.99, 'assets/images/headphones.jpg', 'electronics'],
        ['Smart Watch', 'Advanced smartwatch with fitness tracking', 199.99, 'assets/images/smartwatch.jpg', 'electronics'],
        ['Bluetooth Speaker', 'Portable Bluetooth speaker with excellent sound quality', 149.99, 'assets/images/speaker.jpg', 'electronics'],
        ['Phone Case', 'Protective phone case with premium materials', 39.99, 'assets/images/phone_case.jpg', 'electronics'],
        ['Running Shoes', 'Comfortable running shoes for daily exercise', 89.99, 'assets/images/shoes.jpg', 'sports'],
        ['Yoga Mat', 'Non-slip yoga mat for home workouts', 29.99, 'assets/images/yoga_mat.jpg', 'sports'],
        ['Coffee Maker', 'Automatic coffee maker with programmable timer', 129.99, 'assets/images/coffee_maker.jpg', 'home'],
        ['Air Fryer', 'Healthy cooking with oil-free air frying technology', 179.99, 'assets/images/Air_Fryer.jpg', 'home'],
        ['T-Shirt', 'Comfortable cotton t-shirt in various colors', 24.99, 'assets/images/tshirt.jpg', 'fashion'],
        ['Jeans', 'Classic denim jeans with modern fit', 79.99, 'assets/images/jeans.jpg', 'fashion']
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
    
    $added_count = 0;
    foreach ($sample_products as $product) {
        $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<p class='success'>✅ Added product: " . $product[0] . " - $" . $product[2] . "</p>";
                $added_count++;
            } else {
                echo "<p class='info'>ℹ️ Product already exists: " . $product[0] . "</p>";
            }
        } else {
            echo "<p class='error'>❌ Failed to add product: " . $product[0] . " - " . $stmt->error . "</p>";
        }
    }
    
    echo "<h3>📊 Summary:</h3>";
    echo "<p><strong>Sample products added:</strong> $added_count</p>";
    
    // Check total products
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $total = $result->fetch_assoc()['count'];
        echo "<p><strong>Total products in database:</strong> $total</p>";
    }
    
    // Show current products with prices
    echo "<h3>💰 Current Products & Prices:</h3>";
    $products_result = $conn->query("SELECT id, name, price, category FROM products ORDER BY category, name");
    if ($products_result && $products_result->num_rows > 0) {
        echo "<table border='1' style='border-collapse:collapse; width:100%; margin:10px 0;'>";
        echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Name</th><th>Category</th><th>Price</th></tr>";
        while ($row = $products_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td style='text-align:right; font-weight:bold; color:#e74c3c;'>$" . number_format($row['price'], 2) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    echo "<p>";
    echo "<a href='get_products.php' target='_blank' style='background:#27ae60;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🔗 Test Database API</a>";
    echo "<a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🏠 Back to Store</a>";
    echo "</p>";
    
    echo "<p class='info'>💡 <strong>Note:</strong> Now when you change prices in phpMyAdmin, they will appear on the website!</p>";
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>