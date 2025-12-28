<?php
/**
 * Debug Page - Shows all system information
 */
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug - SeenStore</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .success { color: green; padding: 10px; background: #d4edda; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; padding: 10px; background: #d1ecf1; border-radius: 5px; margin: 10px 0; }
        .warning { color: orange; padding: 10px; background: #fff3cd; border-radius: 5px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 SeenStore Debug Information</h1>
        
        <?php
        // Test 1: PHP Version
        echo '<div class="test-section">';
        echo '<h2>1. PHP Information</h2>';
        echo '<div class="info">PHP Version: ' . phpversion() . '</div>';
        echo '<div class="info">Server: ' . $_SERVER['SERVER_SOFTWARE'] . '</div>';
        echo '</div>';
        
        // Test 2: Database Connection
        echo '<div class="test-section">';
        echo '<h2>2. Database Connection</h2>';
        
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
            echo '<div class="info">Host Info: ' . htmlspecialchars($conn->host_info) . '</div>';
        }
        echo '</div>';
        
        // Test 3: Database Tables
        if (isset($conn) && !$conn->connect_error) {
            echo '<div class="test-section">';
            echo '<h2>3. Database Tables</h2>';
            $result = $conn->query("SHOW TABLES");
            if ($result) {
                echo '<table>';
                echo '<tr><th>Table Name</th><th>Rows</th><th>Status</th></tr>';
                while ($row = $result->fetch_array()) {
                    $tableName = $row[0];
                    $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
                    $countRow = $countResult->fetch_assoc();
                    $rowCount = $countRow['count'];
                    $status = $rowCount > 0 ? '<span style="color:green;">✓ Has Data</span>' : '<span style="color:orange;">⚠ Empty</span>';
                    echo '<tr><td>' . htmlspecialchars($tableName) . '</td><td>' . $rowCount . '</td><td>' . $status . '</td></tr>';
                }
                echo '</table>';
            }
            echo '</div>';
            
            // Test 4: User Table Structure
            echo '<div class="test-section">';
            echo '<h2>4. User Table Structure</h2>';
            $result = $conn->query("DESCRIBE user");
            if ($result) {
                echo '<table>';
                echo '<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>';
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['Field']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Type']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Null']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Key']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Default'] ?? 'NULL') . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<div class="error">Error describing user table: ' . $conn->error . '</div>';
            }
            echo '</div>';
            
            // Test 5: Products
            echo '<div class="test-section">';
            echo '<h2>5. Products</h2>';
            $result = $conn->query("SELECT COUNT(*) as count FROM products");
            if ($result) {
                $row = $result->fetch_assoc();
                $productCount = $row['count'];
                echo '<div class="info">Total Products: ' . $productCount . '</div>';
                
                if ($productCount > 0) {
                    echo '<h3>Sample Products (First 5):</h3>';
                    $products = $conn->query("SELECT id, name, price, category, image FROM products LIMIT 5");
                    echo '<table>';
                    echo '<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th></tr>';
                    while ($product = $products->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($product['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($product['name']) . '</td>';
                        echo '<td>$' . htmlspecialchars($product['price']) . '</td>';
                        echo '<td>' . htmlspecialchars($product['category']) . '</td>';
                        echo '<td>' . htmlspecialchars($product['image']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                } else {
                    echo '<div class="warning">⚠ No products found in database!</div>';
                    echo '<div class="info">Run <a href="setup_database.php">setup_database.php</a> to add products.</div>';
                }
            }
            echo '</div>';
            
            // Test 6: Test get_products.php
            echo '<div class="test-section">';
            echo '<h2>6. Test get_products.php API</h2>';
            $testUrl = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/get_products.php';
            echo '<div class="info">URL: <a href="get_products.php" target="_blank">' . $testUrl . '</a></div>';
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $testUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = @curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($response) {
                $data = json_decode($response, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    if (is_array($data)) {
                        echo '<div class="success">✓ API returns valid JSON array with ' . count($data) . ' products</div>';
                        echo '<pre>' . htmlspecialchars(substr($response, 0, 500)) . '...</pre>';
                    } else {
                        echo '<div class="warning">⚠ API returns JSON but not an array</div>';
                        echo '<pre>' . htmlspecialchars($response) . '</pre>';
                    }
                } else {
                    echo '<div class="error">✗ API returns invalid JSON</div>';
                    echo '<pre>' . htmlspecialchars($response) . '</pre>';
                }
            } else {
                echo '<div class="error">✗ Could not fetch from API (HTTP ' . $httpCode . ')</div>';
            }
            echo '</div>';
        }
        
        // Test 7: File Permissions
        echo '<div class="test-section">';
        echo '<h2>7. File Check</h2>';
        $files = [
            'index.html',
            'get_products.php',
            'register.php',
            'login.php',
            'db_connect.php',
            'js/app.js',
            'js/products.js',
            'css/main.css'
        ];
        
        echo '<table>';
        echo '<tr><th>File</th><th>Exists</th><th>Readable</th></tr>';
        foreach ($files as $file) {
            $exists = file_exists($file);
            $readable = $exists && is_readable($file);
            echo '<tr>';
            echo '<td>' . htmlspecialchars($file) . '</td>';
            echo '<td>' . ($exists ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>') . '</td>';
            echo '<td>' . ($readable ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
        ?>
        
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
            <h2>Quick Actions</h2>
            <p><a href="index.html">← Go to Homepage</a></p>
            <p><a href="check_connection.php">Check Connection (Detailed)</a></p>
            <p><a href="setup_database.php">Setup Database</a></p>
            <p><a href="get_products.php" target="_blank">Test Products API (JSON)</a></p>
            <p><a href="test_db.php">Test DB Connection (JSON)</a></p>
        </div>
    </div>
</body>
</html>




