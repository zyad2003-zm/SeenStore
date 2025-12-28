<?php
/**
 * XML Products Endpoint
 * Returns products in XML format for AJAX requests
 */
header('Content-Type: application/xml; charset=UTF-8');

require_once 'db_connect.php';

try {
    // Check connection
    if (isset($connection_error)) {
        throw new Exception('Database connection failed: ' . $connection_error);
    }
    
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not established');
    }
    
    $stmt = $conn->query("SELECT id, name, description, price, image, category FROM products ORDER BY id");
    if (!$stmt) {
        throw new Exception('Query failed: ' . $conn->error);
    }
    
    $products = [];
    while ($row = $stmt->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
    
    // Create XML document
    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;
    
    $root = $xml->createElement('products');
    $xml->appendChild($root);
    
    foreach ($products as $product) {
        $productElement = $xml->createElement('product');
        $root->appendChild($productElement);
        
        $productElement->appendChild($xml->createElement('id', htmlspecialchars($product['id'])));
        $productElement->appendChild($xml->createElement('name', htmlspecialchars($product['name'])));
        $productElement->appendChild($xml->createElement('description', htmlspecialchars($product['description'])));
        $productElement->appendChild($xml->createElement('price', htmlspecialchars($product['price'])));
        $productElement->appendChild($xml->createElement('image', htmlspecialchars($product['image'])));
        $productElement->appendChild($xml->createElement('category', htmlspecialchars($product['category'])));
    }
    
    echo $xml->saveXML();
    
} catch (Exception $e) {
    http_response_code(500);
    $xml = new DOMDocument('1.0', 'UTF-8');
    $error = $xml->createElement('error', 'Database error: ' . htmlspecialchars($e->getMessage()));
    $xml->appendChild($error);
    echo $xml->saveXML();
}
?>

