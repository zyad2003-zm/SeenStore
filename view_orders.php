<?php
// View all orders from database
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Orders Database Viewer</h1>";
echo "<style>
body{font-family:Arial;margin:20px;} 
.success{color:green;} 
.error{color:red;}
table{border-collapse:collapse;width:100%;margin:20px 0;}
th,td{border:1px solid #ddd;padding:8px;text-align:left;}
th{background:#f2f2f2;}
.order-items{background:#f9f9f9;margin:5px 0;padding:5px;border-radius:3px;}
</style>";

try {
    require_once 'db_connect.php';
    
    if ($connection_error) {
        echo "<p class='error'>❌ Database connection failed: $connection_error</p>";
        echo "<p><a href='test_port_3307.php'>Setup Database</a></p>";
        exit;
    }
    
    echo "<p class='success'>✅ Database connected successfully!</p>";
    
    // Check if orders table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'orders'");
    if ($table_check->num_rows == 0) {
        echo "<p class='error'>❌ Orders table doesn't exist yet. Make a purchase first!</p>";
        echo "<p><a href='index.html'>Go Shopping</a></p>";
        exit;
    }
    
    // Get all orders
    $orders_sql = "SELECT * FROM orders ORDER BY created_at DESC";
    $orders_result = $conn->query($orders_sql);
    
    if (!$orders_result) {
        echo "<p class='error'>❌ Error fetching orders: " . $conn->error . "</p>";
        exit;
    }
    
    if ($orders_result->num_rows == 0) {
        echo "<p>📦 No orders found. <a href='index.html'>Start shopping!</a></p>";
        exit;
    }
    
    echo "<h2>📦 Orders Found: " . $orders_result->num_rows . "</h2>";
    
    echo "<table>";
    echo "<tr><th>Order ID</th><th>User ID</th><th>Total</th><th>Payment Method</th><th>Status</th><th>Date</th><th>Items</th></tr>";
    
    while ($order = $orders_result->fetch_assoc()) {
        $order_id = $order['id'];
        $order_number = "SEEN-" . str_pad($order_id, 6, "0", STR_PAD_LEFT);
        
        // Get order items
        $items_sql = "SELECT * FROM order_items WHERE order_id = ?";
        $items_stmt = $conn->prepare($items_sql);
        $items_stmt->bind_param("i", $order_id);
        $items_stmt->execute();
        $items_result = $items_stmt->get_result();
        
        $items_html = "";
        while ($item = $items_result->fetch_assoc()) {
            $items_html .= "<div class='order-items'>";
            $items_html .= "<strong>" . htmlspecialchars($item['product_name']) . "</strong><br>";
            $items_html .= "Qty: " . $item['quantity'] . " × $" . number_format($item['price'], 2);
            $items_html .= " = $" . number_format($item['quantity'] * $item['price'], 2);
            $items_html .= "</div>";
        }
        
        echo "<tr>";
        echo "<td><strong>" . $order_number . "</strong></td>";
        echo "<td>" . ($order['user_id'] ? $order['user_id'] : 'Guest') . "</td>";
        echo "<td><strong>$" . number_format($order['total_amount'], 2) . "</strong></td>";
        echo "<td>" . ucfirst($order['payment_method']) . "</td>";
        echo "<td>" . ucfirst($order['payment_status']) . "</td>";
        echo "<td>" . date('Y-m-d H:i', strtotime($order['created_at'])) . "</td>";
        echo "<td>" . $items_html . "</td>";
        echo "</tr>";
        
        $items_stmt->close();
    }
    
    echo "</table>";
    
    echo "<h3>🎯 How to Test Database Integration:</h3>";
    echo "<ol>";
    echo "<li><a href='index.html'>Go to SeenStore</a></li>";
    echo "<li>Add products to cart</li>";
    echo "<li>Login with: <code>test@seenstore.com</code> / <code>123456</code></li>";
    echo "<li>Complete checkout process</li>";
    echo "<li>Refresh this page to see new orders</li>";
    echo "</ol>";
    
    echo "<p><strong>✅ If you see orders here after checkout, the database is working!</strong></p>";
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}

if (isset($conn)) {
    $conn->close();
}
?>