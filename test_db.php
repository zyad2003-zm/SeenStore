<?php
/**
 * Test Database Connection
 * Use this file to test if database connection is working
 * Access it via: http://localhost/seenstore/test_db.php
 */
require_once 'db_connect.php';

header('Content-Type: application/json');

if (isset($connection_error)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed',
        'error' => $connection_error,
        'config' => [
            'server' => '127.0.0.1:3307',
            'username' => 'app_user',
            'database' => 'seenstore'
        ]
    ]);
    exit;
}

if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Connection object not created'
    ]);
    exit;
}

// Test query
$test_query = "SELECT 1 as test";
$result = $conn->query($test_query);

if ($result) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Database connection successful',
        'server_info' => $conn->server_info,
        'host_info' => $conn->host_info
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Query failed',
        'error' => $conn->error
    ]);
}

$conn->close();
?>




