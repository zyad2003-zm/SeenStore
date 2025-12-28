<?php
// View orders from file storage (demo mode)
echo "<h1>📦 Orders Viewer (Demo Mode)</h1>";
echo "<style>
body{font-family:Arial;margin:20px;} 
.success{color:green;} 
.error{color:red;}
.info{color:blue;}
.order-card{background:white;border:1px solid #ddd;border-radius:8px;padding:15px;margin:10px 0;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.order-header{background:#667eea;color:white;padding:10px;border-radius:5px;margin-bottom:10px;}
.order-items{background:#f9f9f9;padding:10px;border-radius:5px;margin:10px 0;}
.item{border-bottom:1px solid #eee;padding:5px 0;}
.item:last-child{border-bottom:none;}
</style>";

if (!file_exists('orders')) {
    echo "<p class='info'>📁 No orders directory found. Make a purchase first!</p>";
    echo "<p><a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>🛒 Start Shopping</a></p>";
    exit;
}

$order_files = glob('orders/order_*.json');

if (empty($order_files)) {
    echo "<p class='info'>📦 No orders found yet.</p>";
    echo "<p><strong>How to create an order:</strong></p>";
    echo "<ol>";
    echo "<li><a href='index.html'>Go to SeenStore</a></li>";
    echo "<li>Add products to cart</li>";
    echo "<li>Login with: <code>test@seenstore.com</code> / <code>123456</code></li>";
    echo "<li>Complete checkout process</li>";
    echo "<li>Come back here to see the saved order</li>";
    echo "</ol>";
    exit;
}

echo "<p class='success'>✅ Found " . count($order_files) . " orders!</p>";

// Sort by newest first
usort($order_files, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

foreach ($order_files as $file) {
    $order_data = json_decode(file_get_contents($file), true);
    
    if (!$order_data) continue;
    
    echo "<div class='order-card'>";
    echo "<div class='order-header'>";
    echo "<h3>🧾 Order: " . $order_data['order_id'] . "</h3>";
    echo "<p>📅 Date: " . $order_data['timestamp'] . "</p>";
    echo "</div>";
    
    echo "<p><strong>💰 Total:</strong> $" . number_format($order_data['total_amount'], 2) . "</p>";
    echo "<p><strong>💳 Payment:</strong> " . ucfirst($order_data['payment_method']) . "</p>";
    echo "<p><strong>📊 Status:</strong> " . ucfirst($order_data['status']) . "</p>";
    
    echo "<div class='order-items'>";
    echo "<h4>🛍️ Items:</h4>";
    
    foreach ($order_data['items'] as $item) {
        $subtotal = $item['price'] * $item['qty'];
        echo "<div class='item'>";
        echo "<strong>" . htmlspecialchars($item['name']) . "</strong><br>";
        echo "Quantity: " . $item['qty'] . " × $" . number_format($item['price'], 2);
        echo " = <strong>$" . number_format($subtotal, 2) . "</strong>";
        echo "</div>";
    }
    
    echo "</div>";
    echo "</div>";
}

echo "<hr>";
echo "<h3>🎯 Demo Features Working:</h3>";
echo "<ul>";
echo "<li>✅ Product display (static data)</li>";
echo "<li>✅ Shopping cart functionality</li>";
echo "<li>✅ User login/register (demo users)</li>";
echo "<li>✅ Payment form validation</li>";
echo "<li>✅ Order processing and storage</li>";
echo "<li>✅ Order history viewing</li>";
echo "</ul>";

echo "<p><strong>🎉 All e-commerce features are working!</strong></p>";
echo "<p><a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>🏠 Back to Store</a></p>";
?>