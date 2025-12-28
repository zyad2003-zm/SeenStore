<?php
// Database Fix and Setup Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>SeenStore Database Fix & Setup</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

// Database configuration options
$configs = [
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3306],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3307],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'port' => 3306],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'port' => 3307],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'port' => 3306],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'mysql', 'port' => 3306],
];

$working_config = null;

echo "<h2>Step 1: Testing Database Connections</h2>";

foreach ($configs as $i => $config) {
    echo "<p class='info'>Testing: {$config['host']}:{$config['port']} with user '{$config['user']}'";
    if ($config['pass']) echo " and password";
    echo "...</p>";
    
    $conn = @new mysqli($config['host'], $config['user'], $config['pass'], '', $config['port']);
    
    if (!$conn->connect_error) {
        echo "<p class='success'>✅ Connection successful!</p>";
        $working_config = $config;
        break;
    } else {
        echo "<p class='error'>❌ Failed: " . $conn->connect_error . "</p>";
    }
}

if (!$working_config) {
    echo "<div class='error'>";
    echo "<h3>❌ No working database connection found!</h3>";
    echo "<p><strong>Please check:</strong></p>";
    echo "<ul>";
    echo "<li>Is XAMPP running?</li>";
    echo "<li>Is MySQL service started in XAMPP Control Panel?</li>";
    echo "<li>Try starting MySQL in XAMPP and refresh this page</li>";
    echo "</ul>";
    echo "</div>";
    exit;
}

echo "<h2>Step 2: Creating Database</h2>";

$conn = new mysqli($working_config['host'], $working_config['user'], $working_config['pass'], '', $working_config['port']);

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS seenstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql)) {
    echo "<p class='success'>✅ Database 'seenstore' created/verified</p>";
} else {
    echo "<p class='error'>❌ Error creating database: " . $conn->error . "</p>";
}

// Select database
$conn->select_db('seenstore');

echo "<h2>Step 3: Creating Tables</h2>";

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<p class='success'>✅ Users table created/verified</p>";
} else {
    echo "<p class='error'>❌ Error creating users table: " . $conn->error . "</p>";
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

if ($conn->query($sql)) {
    echo "<p class='success'>✅ Products table created/verified</p>";
} else {
    echo "<p class='error'>❌ Error creating products table: " . $conn->error . "</p>";
}

echo "<h2>Step 4: Inserting Sample Products</h2>";

// Check if products exist
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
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
    
    foreach ($products as $product) {
        $stmt->bind_param("ssdss", $product[0], $product[1], $product[2], $product[3], $product[4]);
        if ($stmt->execute()) {
            echo "<p class='success'>✅ Added: {$product[0]}</p>";
        } else {
            echo "<p class='error'>❌ Failed to add: {$product[0]} - " . $stmt->error . "</p>";
        }
    }
    $stmt->close();
} else {
    echo "<p class='info'>ℹ️ Products already exist ({$row['count']} products found)</p>";
}

echo "<h2>Step 5: Updating db_connect.php</h2>";

// Update db_connect.php with working configuration
$db_connect_content = "<?php
// Database connection configuration - Auto-generated by fix_database.php
\$servername = \"{$working_config['host']}\";
\$username = \"{$working_config['user']}\";
\$password = \"{$working_config['pass']}\";
\$dbname = \"seenstore\";
\$port = {$working_config['port']};

// Create connection
\$conn = new mysqli(\$servername, \$username, \$password, \$dbname, \$port);

// Check connection
if (\$conn->connect_error) {
    \$connection_error = \"Connection failed: \" . \$conn->connect_error;
} else {
    \$connection_error = null;
    // Set charset to utf8mb4
    \$conn->set_charset(\"utf8mb4\");
}
?>";

if (file_put_contents('db_connect.php', $db_connect_content)) {
    echo "<p class='success'>✅ db_connect.php updated with working configuration</p>";
} else {
    echo "<p class='error'>❌ Failed to update db_connect.php</p>";
}

echo "<h2>Step 6: Testing Final Connection</h2>";

include 'db_connect.php';

if (!$connection_error) {
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p class='success'>✅ Database connection working! Found {$row['count']} products.</p>";
    }
} else {
    echo "<p class='error'>❌ Connection still failing: $connection_error</p>";
}

echo "<h2>🎉 Setup Complete!</h2>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ul>";
echo "<li><a href='index.html'>Go to SeenStore Homepage</a></li>";
echo "<li><a href='get_products.php'>Test Products API</a></li>";
echo "<li><a href='login.html'>Test Login/Register</a></li>";
echo "</ul>";

$conn->close();
?>