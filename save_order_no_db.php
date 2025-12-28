<?php
// Save order without database - for demonstration
header('Content-Type: application/json');

try {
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
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'error' => 'No items in cart']);
        exit;
    }
    
    // Generate order ID
    $order_id = rand(100000, 999999);
    $order_number = "SEEN-" . str_pad($order_id, 6, "0", STR_PAD_LEFT);
    
    // Save to file for demonstration (simulating database)
    $order_data = [
        'order_id' => $order_number,
        'total_amount' => $total_amount,
        'payment_method' => $payment_method,
        'items' => $cart_items,
        'timestamp' => date('Y-m-d H:i:s'),
        'status' => 'completed'
    ];
    
    // Create orders directory if not exists
    if (!file_exists('orders')) {
        mkdir('orders', 0777, true);
    }
    
    // Save order to file
    $filename = 'orders/order_' . $order_id . '.json';
    file_put_contents($filename, json_encode($order_data, JSON_PRETTY_PRINT));
    
    echo json_encode([
        'success' => true,
        'order_id' => $order_number,
        'message' => 'Order saved successfully! (File-based storage)',
        'demo_mode' => true
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>