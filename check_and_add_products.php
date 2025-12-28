<?php
// Check and add products if needed
require_once 'db_connect.php';

header('Content-Type: text/html; charset=UTF-8');
echo "<h2>Checking Products in Database</h2>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

if ($connection_error) {
    echo "<p class='error'>Database connection failed: $connection_error</p>";
    exit;
}

// Check if products exist
$result = $conn->query("SELECT COUNT(*) as count FROM products");
if (!$result) {
    echo "<p class='error'>Error checking products: " . $conn->error . "</p>";
    exit;
}

$row = $result->fetch_assoc();
$product_count = $row['count'];

echo "<p>Current products in database: <strong>$product_count</strong></p>";

if ($product_count == 0) {
    echo "<p>Adding sample products...</p>";
    
    $products = [
        ['Smart Watch', 'Advanced smartwatch with fitness tracking and notifications', 299.99, 'assets/Smart Watch.jpg', 'electronics'],
        ['Wireless Headphones', 'Premium noise-cancelling wireless headphones', 199.99, 'assets/Wireless Headphones.jpg', 'electronics'],
        ['4K Camera', 'Professional 4K video camera with advanced features', 899.99, 'assets/4K Camera.jpg', 'electronics'],
        ['Designer Sunglasses', 'Stylish designer sunglasses with UV protection', 149.99, 'assets/Designer Sunglasses.jpg', 'fashion'],
        ['Leather Jacket', 'Premium leather jacket with modern design', 399.99, 'assets/Leather Jacket.jpg', 'fashion'],
        ['Sports Shoes', 'High-performance sports shoes for running', 129.99, 'assets/Sports Shoes.jpg', 'fashion'],
        ['Robot Vacuum', 'Smart robot vacuum cleaner with app control', 349.99, 'assets/Robot Vacuum.jpg', 'home'],
        ['Air Fryer', 'Digital air fryer for healthy cooking', 179.99, 'assets/Air Fryer.jpg', 'home'],
        ['Blender', 'Professional blender for smoothies and more', 89.99, 'assets/Blender.jpg', 'home'],
        ['Dumbbell Set', 'Adjustable dumbbell set for home workouts', 249.99, 'assets/Dumbbell Set.jpg', 'sports'],
        ['Yoga Mat', 'Premium yoga mat with non-slip surface', 49.99, 'assets/Yoga Mat.jpg', 'sports'],
        ['Cycling Helmet', 'Safety-certified cycling helmet', 79.99, 'assets/Cycling Helmet.jpg', 'sports']
    ];
    
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo "<p class='error'>Prepare failed: " . $conn->error . "</p>";
        exit;
    }
    
    $added = 0;
    foreach ($products as $product) {
        $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
        if ($stmt->execute()) {
            echo "<p class='success'>✅ Added: {$product[0]}</p>";
            $added++;
        } else {
            echo "<p class='error'>❌ Failed to add: {$product[0]} - " . $stmt->error . "</p>";
        }
    }
    
    $stmt->close();
    echo "<p class='success'><strong>Added $added products successfully!</strong></p>";
} else {
    echo "<p class='success'>Products already exist in database.</p>";
    
    // Show first few products
    $result = $conn->query("SELECT name, price, category FROM products LIMIT 5");
    if ($result && $result->num_rows > 0) {
        echo "<h3>Sample products:</h3><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>{$row['name']} - $" . number_format($row['price'], 2) . " ({$row['category']})</li>";
        }
        echo "</ul>";
    }
}

echo "<h3>Testing API Endpoint:</h3>";
echo "<p><a href='get_products.php' target='_blank'>Test get_products.php</a></p>";
echo "<p><a href='index.html'>Go to SeenStore</a></p>";

$conn->close();
?>