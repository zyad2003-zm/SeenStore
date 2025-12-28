<?php
/**
 * Check Database Connection
 * Test this file to see connection status
 */
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .success { color: green; padding: 10px; background: #d4edda; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; padding: 10px; background: #d1ecf1; border-radius: 5px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Connection Test</h1>
        
        <?php
        require_once 'db_connect.php';
        
        if (isset($connection_error)) {
            echo '<div class="error">✗ Connection Error: ' . htmlspecialchars($connection_error) . '</div>';
        } else if (!isset($conn) || !$conn) {
            echo '<div class="error">✗ Connection object not created</div>';
        } else if ($conn->connect_error) {
            echo '<div class="error">✗ Connection Error: ' . htmlspecialchars($conn->connect_error) . '</div>';
        } else {
            echo '<div class="success">✓ Database connection successful!</div>';
            echo '<div class="info">Server Info: ' . htmlspecialchars($conn->server_info) . '</div>';
            
            // Check tables
            echo '<h2>Database Tables:</h2>';
            $result = $conn->query("SHOW TABLES");
            if ($result) {
                echo '<table>';
                echo '<tr><th>Table Name</th><th>Rows</th></tr>';
                while ($row = $result->fetch_array()) {
                    $tableName = $row[0];
                    $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
                    $countRow = $countResult->fetch_assoc();
                    $rowCount = $countRow['count'];
                    echo '<tr><td>' . htmlspecialchars($tableName) . '</td><td>' . $rowCount . '</td></tr>';
                }
                echo '</table>';
            }
            
            // Check user table structure
            echo '<h2>User Table Structure:</h2>';
            $result = $conn->query("DESCRIBE user");
            if ($result) {
                echo '<table>';
                echo '<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>';
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['Field']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Type']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Null']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Key']) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<div class="error">Error: ' . $conn->error . '</div>';
            }
            
            // Check products
            echo '<h2>Products Count:</h2>';
            $result = $conn->query("SELECT COUNT(*) as count FROM products");
            if ($result) {
                $row = $result->fetch_assoc();
                echo '<div class="info">Total Products: ' . $row['count'] . '</div>';
                
                if ($row['count'] > 0) {
                    echo '<h3>Sample Products:</h3>';
                    $products = $conn->query("SELECT id, name, price, category FROM products LIMIT 5");
                    echo '<table>';
                    echo '<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th></tr>';
                    while ($product = $products->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($product['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($product['name']) . '</td>';
                        echo '<td>$' . htmlspecialchars($product['price']) . '</td>';
                        echo '<td>' . htmlspecialchars($product['category']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                } else {
                    echo '<div class="error">No products found in database!</div>';
                    echo '<div class="info">Run <a href="setup_database.php">setup_database.php</a> to add products.</div>';
                }
            }
        }
        ?>
        
        <div style="margin-top: 20px;">
            <a href="index.html">← Back to Homepage</a> | 
            <a href="test_db.php">Test DB (JSON)</a> | 
            <a href="setup_database.php">Setup Database</a>
        </div>
    </div>
</body>
</html>




