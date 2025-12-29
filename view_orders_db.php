<?php
// ADMIN ONLY - View all orders from database
// This file should only be accessible by administrators

// Simple admin authentication (in production, use proper authentication)
session_start();

// Check if admin is logged in (you can implement proper admin authentication)
$admin_password = "admin123"; // Change this to a secure password
$is_admin_authenticated = isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;

// Handle admin login
if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_authenticated'] = true;
        $is_admin_authenticated = true;
    } else {
        $login_error = "Invalid admin password!";
    }
}

// Handle admin logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_authenticated']);
    $is_admin_authenticated = false;
}

// Show login form if not authenticated
if (!$is_admin_authenticated) {
    echo "<!DOCTYPE html><html><head><title>Admin Login - SeenStore</title>";
    echo "<style>body{font-family:Arial;background:#f5f5f5;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}";
    echo ".login-box{background:white;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);text-align:center;}";
    echo ".error{color:red;margin:10px 0;}</style></head><body>";
    echo "<div class='login-box'>";
    echo "<h2>🔐 Admin Access Required</h2>";
    echo "<p>This page contains sensitive customer data and is restricted to administrators only.</p>";
    if (isset($login_error)) {
        echo "<p class='error'>❌ $login_error</p>";
    }
    echo "<form method='POST'>";
    echo "<input type='password' name='admin_password' placeholder='Admin Password' required style='padding:10px;margin:10px;border:1px solid #ddd;border-radius:5px;'><br>";
    echo "<button type='submit' style='background:#667eea;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;'>Login</button>";
    echo "</form>";
    echo "<p><a href='index.html' style='color:#667eea;'>← Back to Store</a></p>";
    echo "</div></body></html>";
    exit;
}

// If authenticated, show the admin warning
echo "<div style='background:#ff6b6b;color:white;padding:10px;text-align:center;margin-bottom:20px;'>";
echo "⚠️ <strong>ADMIN MODE:</strong> You are viewing sensitive customer data. Handle with care!";
echo " <a href='?logout=1' style='color:white;text-decoration:underline;margin-left:20px;'>Logout</a>";
echo "</div>";

// Original view orders code continues below...
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>📦 Orders from Database</h1>";
echo "<style>
body{font-family:Arial;margin:20px;} 
.success{color:green;} 
.error{color:red;}
.order-card{background:white;border:1px solid #ddd;border-radius:8px;padding:15px;margin:15px 0;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.order-header{background:#667eea;color:white;padding:10px;border-radius:5px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;}
.order-items{background:#f9f9f9;padding:10px;border-radius:5px;margin:10px 0;}
.item{border-bottom:1px solid #eee;padding:8px 0;display:flex;justify-content:space-between;}
.item:last-child{border-bottom:none;}
.stats{background:#e8f5e8;padding:15px;border-radius:8px;margin:20px 0;}
</style>";

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Database connection failed: " . $conn->connect_error . "</p>";
        echo "<p><a href='add_orders_table.php'>Setup Orders Table</a></p>";
        exit;
    }
    
    echo "<p class='success'>✅ Connected to database successfully!</p>";
    
    // Check if orders table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'orders'");
    if ($table_check->num_rows == 0) {
        echo "<p class='error'>❌ Orders table doesn't exist.</p>";
        echo "<p><a href='add_orders_table.php' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Create Orders Table</a></p>";
        exit;
    }
    
    // Get all orders
    $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
    
    if (!$result) {
        echo "<p class='error'>❌ Error fetching orders: " . $conn->error . "</p>";
        exit;
    }
    
    $total_orders = $result->num_rows;
    
    if ($total_orders == 0) {
        echo "<div class='stats'>";
        echo "<h3>📊 No orders found yet</h3>";
        echo "<p><strong>How to create orders:</strong></p>";
        echo "<ol>";
        echo "<li><a href='index.html'>Go to SeenStore</a></li>";
        echo "<li>Add products to cart</li>";
        echo "<li>Login and complete checkout</li>";
        echo "<li>Orders will appear here automatically</li>";
        echo "</ol>";
        echo "</div>";
        exit;
    }
    
    // Calculate stats
    $total_revenue = 0;
    $orders_data = [];
    
    while ($row = $result->fetch_assoc()) {
        $orders_data[] = $row;
        $total_revenue += $row['total_amount'];
    }
    
    // Display stats
    echo "<div class='stats'>";
    echo "<h3>📊 Orders Statistics</h3>";
    echo "<p><strong>Total Orders:</strong> $total_orders</p>";
    echo "<p><strong>Total Revenue:</strong> $" . number_format($total_revenue, 2) . "</p>";
    echo "<p><strong>Average Order:</strong> $" . number_format($total_revenue / $total_orders, 2) . "</p>";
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
        echo "<span style='background:rgba(255,255,255,0.2);padding:5px 10px;border-radius:15px;font-size:0.9em;'>";
        echo ucfirst($order['order_status']);
        echo "</span>";
        echo "</div>";
        echo "</div>";
        
        echo "<p><strong>👤 Customer:</strong> " . htmlspecialchars($order['customer_email']) . "</p>";
        echo "<p><strong>💳 Payment:</strong> " . ucfirst(str_replace('-', ' ', $order['payment_method'])) . "</p>";
        echo "<p><strong>💰 Total:</strong> <span style='font-size:1.2em;color:#e74c3c;'>$" . number_format($order['total_amount'], 2) . "</span></p>";
        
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
                echo "<small>Qty: " . $item['qty'] . " × $" . number_format($item['price'], 2) . "</small>";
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
    
    echo "<hr style='margin:30px 0;'>";
    echo "<p style='text-align:center;'>";
    echo "<a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🏠 Back to Store</a>";
    echo "<a href='add_orders_table.php' style='background:#27ae60;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🔧 Manage Tables</a>";
    echo "</p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>