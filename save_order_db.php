<?php
// Save order to database table
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]);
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
    
    $total_amount = isset($input['total_amount']) ? (float)$input['total_amount'] : 0;
    $payment_method = isset($input['payment_method']) ? $input['payment_method'] : 'credit-card';
    $cart_items = isset($input['cart_items']) ? $input['cart_items'] : [];
    $customer_email = isset($input['customer_email']) ? $input['customer_email'] : 'guest@seenstore.com';
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'error' => 'No items in cart']);
        exit;
    }
    
    // Create orders table if not exists (just in case)
    $create_table = "CREATE TABLE IF NOT EXISTS orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_number VARCHAR(20) NOT NULL,
        customer_email VARCHAR(100),
        total_amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        order_items TEXT NOT NULL,
        order_status VARCHAR(50) DEFAULT 'completed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($create_table);
    
    // Prepare order data
    $order_items_json = json_encode($cart_items);
    
    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (order_number, customer_email, total_amount, payment_method, order_items) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    
    // Generate order number
    $order_number = "SEEN-" . date('Ymd') . "-" . rand(1000, 9999);
    
    $stmt->bind_param("ssdss", $order_number, $customer_email, $total_amount, $payment_method, $order_items_json);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'order_id' => $order_number,
            'message' => 'Order saved to database successfully!',
            'database_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save order: ' . $stmt->error]);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>