<?php
// Secure user orders view - only shows orders for logged-in user
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    // Redirect to login if not authenticated
    header('Location: login.html?redirect=my_orders.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
$user_name = $_SESSION['user_name'] ?? 'User';

echo "<!DOCTYPE html>";
echo "<html><head>";
echo "<title>My Orders - SeenStore</title>";
echo "<style>
body{font-family:Arial;margin:20px;background:#f5f5f5;} 
.container{max-width:800px;margin:0 auto;background:white;padding:20px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
.header{background:#667eea;color:white;padding:20px;border-radius:8px;margin-bottom:20px;text-align:center;}
.success{color:green;} 
.error{color:red;}
.warning{color:orange;}
.order-card{background:#f9f9f9;border:1px solid #ddd;border-radius:8px;padding:15px;margin:15px 0;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.order-header{background:#667eea;color:white;padding:10px;border-radius:5px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;}
.order-items{background:white;padding:10px;border-radius:5px;margin:10px 0;border:1px solid #eee;}
.item{border-bottom:1px solid #eee;padding:8px 0;display:flex;justify-content:space-between;}
.item:last-child{border-bottom:none;}
.stats{background:#e8f5e8;padding:15px;border-radius:8px;margin:20px 0;}
.nav-buttons{text-align:center;margin:20px 0;}
.btn{background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;display:inline-block;}
.btn:hover{background:#5a6fd8;}
.empty-state{text-align:center;padding:40px;color:#666;}
</style>";
echo "</head><body>";

echo "<div class='container'>";
echo "<div class='header'>";
echo "<h1>📦 My Orders</h1>";
echo "<p>Welcome back, " . htmlspecialchars($user_name) . "!</p>";
echo "</div>";

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Database connection failed: " . $conn->connect_error . "</p>";
        echo "</div></body></html>";
        exit;
    }
    
    // Check if orders table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'orders'");
    if ($table_check->num_rows == 0) {
        echo "<p class='error'>❌ Orders table doesn't exist.</p>";
        echo "<p><a href='setup_orders_table.php' class='btn'>Setup Orders Table</a></p>";
        echo "</div></body></html>";
        exit;
    }
    
    // Get orders for this specific user only
    $stmt = $conn->prepare("SELECT * FROM orders WHERE customer_email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        echo "<p class='error'>❌ Error fetching orders: " . $conn->error . "</p>";
        echo "</div></body></html>";
        exit;
    }
    
    $total_orders = $result->num_rows;
    
    if ($total_orders == 0) {
        echo "<div class='empty-state'>";
        echo "<h3>📭 No orders found</h3>";
        echo "<p>You haven't placed any orders yet.</p>";
        echo "<p><a href='index.html' class='btn'>Start Shopping</a></p>";
        echo "</div>";
    } else {
        // Calculate user stats
        $total_spent = 0;
        $orders_data = [];
        
        while ($row = $result->fetch_assoc()) {
            $orders_data[] = $row;
            $total_spent += $row['total_amount'];
        }
        
        // Display user stats
        echo "<div class='stats'>";
        echo "<h3>📊 Your Order Statistics</h3>";
        echo "<p><strong>Total Orders:</strong> $total_orders</p>";
        echo "<p><strong>Total Spent:</strong> $" . number_format($total_spent, 2) . "</p>";
        echo "<p><strong>Average Order:</strong> $" . number_format($total_spent / $total_orders, 2) . "</p>";
        echo "</div>";
        
        // Display orders
        foreach ($orders_data as $order) {
            echo "<div class='order-card'>";
            
            echo "<div class='order-header'>";
            echo "<div>";
            echo "<h3>🧾 " . htmlspecialchars($order['order_number']) . "</h3>";
            echo "<small>📅 " . date('M j, Y - g:i A', strtotime($order['created_at'])) . "</small>";
            echo "</div>";
            echo "<div>";
            $status_color = $order['order_status'] == 'completed' ? '#27ae60' : '#f39c12';
            echo "<span style='background:$status_color;color:white;padding:5px 10px;border-radius:15px;font-size:0.9em;'>";
            echo ucfirst($order['order_status']);
            echo "</span>";
            echo "</div>";
            echo "</div>";
            
            echo "<p><strong>💳 Payment Method:</strong> " . ucfirst(str_replace('-', ' ', $order['payment_method'])) . "</p>";
            echo "<p><strong>💰 Total Amount:</strong> <span style='font-size:1.2em;color:#e74c3c;font-weight:bold;'>$" . number_format($order['total_amount'], 2) . "</span></p>";
            
            // Parse and display items
            $items = json_decode($order['order_items'], true);
            if ($items && is_array($items)) {
                echo "<div class='order-items'>";
                echo "<h4>🛍️ Items (" . count($items) . "):</h4>";
                
                foreach ($items as $item) {
                    $subtotal = $item['price'] * $item['qty'];
                    echo "<div class='item'>";
                    echo "<div>";
                    echo "<strong>" . htmlspecialchars($item['name']) . "</strong><br>";
                    echo "<small>Quantity: " . $item['qty'] . " × $" . number_format($item['price'], 2) . "</small>";
                    echo "</div>";
                    echo "<div style='text-align:right;'>";
                    echo "<strong>$" . number_format($subtotal, 2) . "</strong>";
                    echo "</div>";
                    echo "</div>";
                }
                
                echo "</div>";
            }
            
            echo "</div>";
        }
    }
    
    echo "<div class='nav-buttons'>";
    echo "<a href='index.html' class='btn'>🏠 Continue Shopping</a>";
    echo "<a href='login.html?action=logout' class='btn' style='background:#e74c3c;'>🚪 Logout</a>";
    echo "</div>";
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}

echo "</div>";
echo "</body></html>";
?>