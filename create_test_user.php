<?php
// Create test user for login testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Create Test User</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;}</style>";

// Try different database connections
$connection_attempts = [
    ['localhost', 'root', ''],
    ['localhost', 'root', 'root'],
    ['localhost', 'root', 'mysql'],
    ['127.0.0.1', 'root', ''],
    ['127.0.0.1', 'root', 'root']
];

$conn = null;
foreach ($connection_attempts as $attempt) {
    try {
        echo "<p>Trying: {$attempt[0]} with user '{$attempt[1]}'...</p>";
        $test_conn = new mysqli($attempt[0], $attempt[1], $attempt[2], 'seenstore');
        if (!$test_conn->connect_error) {
            $conn = $test_conn;
            echo "<p class='success'>✅ Connected successfully!</p>";
            break;
        } else {
            echo "<p class='error'>❌ Failed: " . $test_conn->connect_error . "</p>";
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    }
}

if (!$conn) {
    echo "<p class='error'>❌ Could not connect to database. Please check XAMPP MySQL service.</p>";
    exit;
}

// Check if users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows == 0) {
    echo "<p>Creating users table...</p>";
    $create_table = "CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table)) {
        echo "<p class='success'>✅ Users table created</p>";
    } else {
        echo "<p class='error'>❌ Failed to create users table: " . $conn->error . "</p>";
        exit;
    }
} else {
    echo "<p class='success'>✅ Users table exists</p>";
}

// Create test user
$test_email = "test@seenstore.com";
$test_password = "123456";
$test_name = "Test User";

// Check if user already exists
$check_user = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check_user->bind_param("s", $test_email);
$check_user->execute();
$result = $check_user->get_result();

if ($result->num_rows > 0) {
    echo "<p class='success'>✅ Test user already exists</p>";
} else {
    // Hash password
    $hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
    
    // Insert test user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $test_name, $test_email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<p class='success'>✅ Test user created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Failed to create test user: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

$check_user->close();

// Also create a simple password user for easier testing
$simple_email = "admin@seenstore.com";
$simple_password = "admin123";
$simple_name = "Admin User";

$check_admin = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check_admin->bind_param("s", $simple_email);
$check_admin->execute();
$admin_result = $check_admin->get_result();

if ($admin_result->num_rows == 0) {
    $stmt2 = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt2->bind_param("sss", $simple_name, $simple_email, $simple_password);
    
    if ($stmt2->execute()) {
        echo "<p class='success'>✅ Admin user created (simple password)</p>";
    }
    $stmt2->close();
}

$check_admin->close();

echo "<h2>Test Users Created:</h2>";
echo "<div style='background:#f0f0f0; padding:15px; border-radius:5px;'>";
echo "<p><strong>User 1:</strong></p>";
echo "<p>Email: <code>test@seenstore.com</code></p>";
echo "<p>Password: <code>123456</code></p>";
echo "<br>";
echo "<p><strong>User 2:</strong></p>";
echo "<p>Email: <code>admin@seenstore.com</code></p>";
echo "<p>Password: <code>admin123</code></p>";
echo "</div>";

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li><a href='login.html'>Go to Login Page</a></li>";
echo "<li>Try logging in with one of the test users above</li>";
echo "<li>If it works, you can register new users normally</li>";
echo "</ol>";

$conn->close();
?>