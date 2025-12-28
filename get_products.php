<?php
// Suppress warnings for cleaner output
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set JSON header first
header('Content-Type: application/json; charset=UTF-8');

// Clean any previous output
if (ob_get_length()) ob_clean();

try {
    require_once 'db_connect.php';

    // Check connection
    if (isset($connection_error)) {
        echo json_encode(['error' => 'Database connection failed: ' . $connection_error]);
        exit;
    }

    if (!isset($conn) || !$conn) {
        echo json_encode(['error' => 'Database connection not established']);
        exit;
    }

    if ($conn->connect_error) {
        echo json_encode(['error' => 'Database connection error: ' . $conn->connect_error]);
        exit;
    }

    $sql = "SELECT id, name, price, description, image, category FROM products ORDER BY id";
    $result = $conn->query($sql);

    if (!$result) {
        echo json_encode(['error' => 'Query failed: ' . $conn->error]);
        exit;
    }

    $products = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Ensure all fields are present
            $products[] = [
                'id' => (int)$row['id'],
                'name' => $row['name'] ?? '',
                'price' => (float)$row['price'],
                'description' => $row['description'] ?? '',
                'image' => $row['image'] ?? '',
                'category' => $row['category'] ?? 'other'
            ];
        }
    }

    // Always return array, even if empty
    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Exception: ' . $e->getMessage()]);
} catch (Error $e) {
    echo json_encode(['error' => 'Fatal error: ' . $e->getMessage()]);
}

exit;
?>