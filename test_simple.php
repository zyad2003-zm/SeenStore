<?php
// Simple test to check database and products
header('Content-Type: text/plain; charset=UTF-8');

echo "=== Database Connection Test ===\n\n";

// Test connection
$conn = @new mysqli("127.0.0.1", "root", "", "seenstore");
if ($conn->connect_error) {
    $conn = @new mysqli("127.0.0.1:3307", "root", "", "seenstore");
}

if ($conn->connect_error) {
    echo "ERROR: " . $conn->connect_error . "\n";
    exit;
}

echo "✓ Connected successfully\n\n";

// Check tables
echo "=== Tables ===\n";
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "\n";
}

// Check user table
echo "\n=== User Table ===\n";
$result = $conn->query("SELECT COUNT(*) as count FROM user");
$row = $result->fetch_assoc();
echo "Users: " . $row['count'] . "\n";

// Check products
echo "\n=== Products Table ===\n";
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $result->fetch_assoc();
echo "Products: " . $row['count'] . "\n";

if ($row['count'] > 0) {
    echo "\n=== Sample Products ===\n";
    $products = $conn->query("SELECT id, name, price FROM products LIMIT 3");
    while ($p = $products->fetch_assoc()) {
        echo "- " . $p['name'] . " ($" . $p['price'] . ")\n";
    }
}

$conn->close();
?>




