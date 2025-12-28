<?php
// Quick fix - create everything needed
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Quick Fix - Setting Up Everything</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

// Step 1: Test connection
echo "<h2>Step 1: Testing Connection</h2>";
try {
    $conn = new mysqli("localhost", "root", "", "", 3307);
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Cannot connect to MySQL: " . $conn->connect_error . "</p>";
        echo "<p><strong>Solution:</strong> Make sure MySQL is running in XAMPP on port 3307</p>";
        exit;
    }
    echo "<p class='success'>✅ MySQL connection successful</p>";
    
    // Step 2: Create database
    echo "<h2>Step 2: Creating Database</h2>";
    if ($conn->query("CREATE DATABASE IF NOT EXISTS seenstore")) {
        echo "<p class='success'>✅ Database 'seenstore' ready</p>";
    } else {
        echo "<p class='error'>❌ Failed to create database: " . $conn->error . "</p>";
    }
    
    $conn->select_db('seenstore');
    
    // Step 3: Create tables
    echo "<h2>Step 3: Creating Tables</h2>";
    
    // Users table
    $users_sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($users_sql)) {
        echo "<p class='success'>✅ Users table ready</p>";
    } else {
        echo "<p class='error'>❌ Users table failed: " . $conn->error . "</p>";
    }
    
    // Products table
    $products_sql = "CREATE TABLE IF NOT EXISTS products (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255),
        category VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($products_sql)) {
        echo "<p class='success'>✅ Products table ready</p>";
    } else {
        echo "<p class='error'>❌ Products table failed: " . $conn->error . "</p>";
    }
    
    // Step 4: Add test user
    echo "<h2>Step 4: Adding Test User</h2>";
    $check_user = $conn->query("SELECT id FROM users WHERE email = 'test@seenstore.com'");
    if ($check_user->num_rows == 0) {
        $password_hash = password_hash('123456', PASSWORD_DEFAULT);
        $insert_user = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $name = "Test User";
        $email = "test@seenstore.com";
        $insert_user->bind_param("sss", $name, $email, $password_hash);
        
        if ($insert_user->execute()) {
            echo "<p class='success'>✅ Test user created: test@seenstore.com / 123456</p>";
        } else {
            echo "<p class='error'>❌ Failed to create user: " . $insert_user->error . "</p>";
        }
        $insert_user->close();
    } else {
        echo "<p class='success'>✅ Test user already exists: test@seenstore.com / 123456</p>";
    }
    
    // Step 5: Add products
    echo "<h2>Step 5: Adding Products</h2>";
    $check_products = $conn->query("SELECT COUNT(*) as count FROM products");
    $product_count = $check_products->fetch_assoc()['count'];
    
    if ($product_count == 0) {
        $products = [
            ['Smart Watch', 'Advanced smartwatch with fitness tracking', 299.99, 'assets/Smart Watch.jpg', 'electronics'],
            ['Wireless Headphones', 'Premium noise-cancelling headphones', 199.99, 'assets/Wireless Headphones.jpg', 'electronics'],
            ['Designer Sunglasses', 'Stylish sunglasses with UV protection', 149.99, 'assets/Designer Sunglasses.jpg', 'fashion'],
            ['Leather Jacket', 'Premium leather jacket', 399.99, 'assets/Leather Jacket.jpg', 'fashion'],
            ['Robot Vacuum', 'Smart robot vacuum cleaner', 349.99, 'assets/Robot Vacuum.jpg', 'home'],
            ['Air Fryer', 'Digital air fryer for healthy cooking', 179.99, 'assets/Air Fryer.jpg', 'home']
        ];
        
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
        $added = 0;
        foreach ($products as $product) {
            $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
            if ($stmt->execute()) {
                $added++;
            }
        }
        echo "<p class='success'>✅ Added $added products</p>";
        $stmt->close();
    } else {
        echo "<p class='success'>✅ Products already exist ($product_count products)</p>";
    }
    
    // Step 6: Update db_connect.php
    echo "<h2>Step 6: Updating Connection File</h2>";
    $db_content = '<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "seenstore";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    $connection_error = "Connection failed: " . $conn->connect_error;
} else {
    $connection_error = null;
    $conn->set_charset("utf8mb4");
}
?>';
    
    if (file_put_contents('db_connect.php', $db_content)) {
        echo "<p class='success'>✅ db_connect.php updated</p>";
    } else {
        echo "<p class='error'>❌ Failed to update db_connect.php</p>";
    }
    
    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<div style='background:#e8f5e8; padding:15px; border-radius:5px; margin:20px 0;'>";
    echo "<h3>Test Login:</h3>";
    echo "<p><strong>Email:</strong> test@seenstore.com</p>";
    echo "<p><strong>Password:</strong> 123456</p>";
    echo "</div>";
    
    echo "<h3>Test Links:</h3>";
    echo "<p><a href='get_products.php' target='_blank'>Test Products API</a></p>";
    echo "<p><a href='login.html'>Go to Login Page</a></p>";
    echo "<p><a href='index.html'>Go to Homepage</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    echo "<p><strong>Make sure:</strong></p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>MySQL is running on port 3307</li>";
    echo "</ul>";
}
?>