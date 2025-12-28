<?php
// Test connection on port 3307
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Testing MySQL on Port 3307</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

try {
    echo "<p>Attempting to connect to MySQL on port 3307...</p>";
    
    $conn = new mysqli("localhost", "root", "", "", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        exit;
    }
    
    echo "<p class='success'>✅ Connected to MySQL successfully!</p>";
    
    // Check if seenstore database exists
    $db_check = $conn->query("SHOW DATABASES LIKE 'seenstore'");
    if ($db_check->num_rows == 0) {
        echo "<p>Creating seenstore database...</p>";
        if ($conn->query("CREATE DATABASE seenstore")) {
            echo "<p class='success'>✅ Database 'seenstore' created!</p>";
        } else {
            echo "<p class='error'>❌ Failed to create database: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='success'>✅ Database 'seenstore' already exists!</p>";
    }
    
    // Select the database
    $conn->select_db('seenstore');
    
    // Check if users table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'users'");
    if ($table_check->num_rows == 0) {
        echo "<p>Creating users table...</p>";
        $create_users = "CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if ($conn->query($create_users)) {
            echo "<p class='success'>✅ Users table created!</p>";
        } else {
            echo "<p class='error'>❌ Failed to create users table: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='success'>✅ Users table exists!</p>";
    }
    
    // Check if products table exists
    $products_check = $conn->query("SHOW TABLES LIKE 'products'");
    if ($products_check->num_rows == 0) {
        echo "<p>Creating products table...</p>";
        $create_products = "CREATE TABLE products (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(200) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            image VARCHAR(255),
            category VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if ($conn->query($create_products)) {
            echo "<p class='success'>✅ Products table created!</p>";
            
            // Add sample products
            echo "<p>Adding sample products...</p>";
            $products = [
                ['Smart Watch', 'Advanced smartwatch with fitness tracking', 299.99, 'assets/Smart Watch.jpg', 'electronics'],
                ['Wireless Headphones', 'Premium noise-cancelling headphones', 199.99, 'assets/Wireless Headphones.jpg', 'electronics'],
                ['4K Camera', 'Professional 4K video camera', 899.99, 'assets/4K Camera.jpg', 'electronics'],
                ['Designer Sunglasses', 'Stylish sunglasses with UV protection', 149.99, 'assets/Designer Sunglasses.jpg', 'fashion'],
                ['Leather Jacket', 'Premium leather jacket', 399.99, 'assets/Leather Jacket.jpg', 'fashion'],
                ['Sports Shoes', 'High-performance running shoes', 129.99, 'assets/Sports Shoes.jpg', 'fashion'],
                ['Robot Vacuum', 'Smart robot vacuum cleaner', 349.99, 'assets/Robot Vacuum.jpg', 'home'],
                ['Air Fryer', 'Digital air fryer for healthy cooking', 179.99, 'assets/Air Fryer.jpg', 'home'],
                ['Blender', 'Professional blender for smoothies', 89.99, 'assets/Blender.jpg', 'home'],
                ['Dumbbell Set', 'Adjustable dumbbell set', 249.99, 'assets/Dumbbell Set.jpg', 'sports'],
                ['Yoga Mat', 'Premium yoga mat with non-slip surface', 49.99, 'assets/Yoga Mat.jpg', 'sports'],
                ['Cycling Helmet', 'Safety-certified cycling helmet', 79.99, 'assets/Cycling Helmet.jpg', 'sports']
            ];
            
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
            $added = 0;
            foreach ($products as $product) {
                $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
                if ($stmt->execute()) {
                    $added++;
                }
            }
            echo "<p class='success'>✅ Added $added products!</p>";
            $stmt->close();
        }
    } else {
        echo "<p class='success'>✅ Products table exists!</p>";
        $count_result = $conn->query("SELECT COUNT(*) as count FROM products");
        $count = $count_result->fetch_assoc()['count'];
        echo "<p>Products in database: <strong>$count</strong></p>";
    }
    
    // Create test users
    echo "<h2>Creating Test Users:</h2>";
    
    $test_users = [
        ['Test User', 'test@seenstore.com', '123456'],
        ['Admin User', 'admin@seenstore.com', 'admin123'],
        ['Demo User', 'demo@seenstore.com', 'demo123']
    ];
    
    foreach ($test_users as $user) {
        $check_user = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_user->bind_param("s", $user[1]);
        $check_user->execute();
        $result = $check_user->get_result();
        
        if ($result->num_rows == 0) {
            $hashed_password = password_hash($user[2], PASSWORD_DEFAULT);
            $insert_user = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert_user->bind_param("sss", $user[0], $user[1], $hashed_password);
            
            if ($insert_user->execute()) {
                echo "<p class='success'>✅ Created user: {$user[1]} / {$user[2]}</p>";
            }
            $insert_user->close();
        } else {
            echo "<p class='success'>✅ User exists: {$user[1]}</p>";
        }
        $check_user->close();
    }
    
    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<div style='background:#f0f0f0; padding:15px; border-radius:5px;'>";
    echo "<h3>Test Users:</h3>";
    echo "<p><strong>Email:</strong> test@seenstore.com <strong>Password:</strong> 123456</p>";
    echo "<p><strong>Email:</strong> admin@seenstore.com <strong>Password:</strong> admin123</p>";
    echo "<p><strong>Email:</strong> demo@seenstore.com <strong>Password:</strong> demo123</p>";
    echo "</div>";
    
    echo "<h3>Next Steps:</h3>";
    echo "<p><a href='get_products.php' target='_blank'>Test Products API</a></p>";
    echo "<p><a href='login.html'>Go to Login Page</a></p>";
    echo "<p><a href='index.html'>Go to SeenStore Homepage</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>