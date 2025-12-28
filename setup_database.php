<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 * Access via: http://localhost/seenstore/setup_database.php
 */

// Database configuration
$servername = "127.0.0.1:3307";
$root_username = "root";  // Use root for setup
$root_password = "";  // Default XAMPP root password is empty
$dbname = "seenstore";

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - SeenStore</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .success { color: green; padding: 10px; background: #d4edda; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; padding: 10px; background: #d1ecf1; border-radius: 5px; margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>SeenStore Database Setup</h1>
        
        <?php
        try {
            // Connect to MySQL server (without database)
            $conn = new mysqli($servername, $root_username, $root_password);
            
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            
            echo '<div class="success">✓ Connected to MySQL server</div>';
            
            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            if ($conn->query($sql) === TRUE) {
                echo '<div class="success">✓ Database "seenstore" created or already exists</div>';
            } else {
                throw new Exception("Error creating database: " . $conn->error);
            }
            
            // Select database
            $conn->select_db($dbname);
            echo '<div class="success">✓ Selected database "seenstore"</div>';
            
            // Create users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            if ($conn->query($sql) === TRUE) {
                echo '<div class="success">✓ Table "users" created or already exists</div>';
            } else {
                throw new Exception("Error creating users table: " . $conn->error);
            }
            
            // Create products table
            $sql = "CREATE TABLE IF NOT EXISTS products (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(200) NOT NULL,
                description TEXT,
                price DECIMAL(10, 2) NOT NULL,
                image VARCHAR(255),
                category VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            if ($conn->query($sql) === TRUE) {
                echo '<div class="success">✓ Table "products" created or already exists</div>';
            } else {
                throw new Exception("Error creating products table: " . $conn->error);
            }
            
            // Check if products exist
            $result = $conn->query("SELECT COUNT(*) as count FROM products");
            $row = $result->fetch_assoc();
            $product_count = $row['count'];
            
            if ($product_count == 0) {
                // Insert sample products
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
                $inserted = 0;
                
                foreach ($products as $product) {
                    $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
                    if ($stmt->execute()) {
                        $inserted++;
                    }
                }
                $stmt->close();
                
                echo '<div class="success">✓ Inserted ' . $inserted . ' sample products</div>';
            } else {
                echo '<div class="info">ℹ Products table already contains ' . $product_count . ' products</div>';
            }
            
            // Create app_user if it doesn't exist
            $result = $conn->query("SELECT COUNT(*) as count FROM mysql.user WHERE user = 'app_user'");
            $row = $result->fetch_assoc();
            
            if ($row['count'] == 0) {
                echo '<div class="info">ℹ Note: You may need to create the MySQL user manually:</div>';
                echo '<div class="info">CREATE USER \'app_user\'@\'localhost\' IDENTIFIED BY \'123456\';<br>';
                echo 'GRANT ALL PRIVILEGES ON seenstore.* TO \'app_user\'@\'localhost\';<br>';
                echo 'FLUSH PRIVILEGES;</div>';
            } else {
                echo '<div class="success">✓ User "app_user" exists</div>';
            }
            
            echo '<div class="success" style="margin-top: 20px;"><strong>✓ Database setup completed successfully!</strong></div>';
            echo '<div class="info" style="margin-top: 10px;">You can now <a href="index.html">go to the homepage</a> or <a href="login.html">login page</a></div>';
            
        } catch (Exception $e) {
            echo '<div class="error">✗ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '<div class="info">Make sure MySQL is running in XAMPP and the port is correct (3307)</div>';
        }
        
        if (isset($conn)) {
            $conn->close();
        }
        ?>
    </div>
</body>
</html>




