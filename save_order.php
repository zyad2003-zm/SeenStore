<?php
// Save order to database
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    require_once 'db_connect.php';
    
    if ($connection_error) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed']);
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'Invalid request method']);
        exit;
    }
    
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['success' => false, 'error' => 'No data received']);
        exit;
    }
    
    $user_id = isset($input['user_id']) ? (int)$input['user_id'] : null;
    $total_amount = isset($input['total_amount']) ? (float)$input['total_amount'] : 0;
    $payment_method = isset($input['payment_method']) ? $input['payment_method'] : 'credit-card';
    $cart_items = isset($input['cart_items']) ? $input['cart_items'] : [];
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'error' => 'No items in cart']);
        exit;
    }
    
    // Create orders table if not exists
    $create_orders = "CREATE TABLE IF NOT EXISTS orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        total_amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        payment_status VARCHAR(50) DEFAULT 'completed',
        order_status VARCHAR(50) DEFAULT 'processing',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($create_orders);
    
    // Create order_items table if not exists
    $create_order_items = "CREATE TABLE IF NOT EXISTS order_items (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        product_name VARCHAR(200) NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        price DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($create_order_items);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $user_id, $total_amount, $payment_method);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to create order");
        }
        
        $order_id = $conn->insert_id;
        
        // Insert order items
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($cart_items as $item) {
            $product_id = (int)$item['id'];
            $product_name = $item['name'];
            $quantity = (int)$item['qty'];
            $price = (float)$item['price'];
            
            $item_stmt->bind_param("iisid", $order_id, $product_id, $product_name, $quantity, $price);
            
            if (!$item_stmt->execute()) {
                throw new Exception("Failed to add order item: " . $product_name);
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        // Generate order ID
        $order_number = "SEEN-" . str_pad($order_id, 6, "0", STR_PAD_LEFT);
        
        echo json_encode([
            'success' => true,
            'order_id' => $order_number,
            'message' => 'Order saved successfully to database!'
        ]);
        
        $stmt->close();
        $item_stmt->close();
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => 'Transaction failed: ' . $e->getMessage()]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}

if (isset($conn)) {
    $conn->close();
}
?>