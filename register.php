<?php
// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
ob_clean();

try {
    require_once 'db_connect.php';
    
    // Check if connection error occurred
    if (isset($connection_error)) {
        throw new Exception('Database connection failed: ' . $connection_error);
    }
    
    // Check if connection exists
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not established');
    }
    
    // Check connection status
    if ($conn->connect_error) {
        throw new Exception('Database connection error: ' . $conn->connect_error);
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'Invalid request method']);
        exit;
    }

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm-password']) ? $_POST['confirm-password'] : '';

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit;
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
        exit;
    }

    // Password match validation
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'error' => 'Passwords do not match']);
        exit;
    }

    // Password length validation
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters']);
        exit;
    }

    // Check if email already exists
    $sql = "SELECT id FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Database prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'error' => 'Email already registered']);
        exit;
    }
    $stmt->close();

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    if (!$hashed) {
        echo json_encode(['success' => false, 'error' => 'Password hashing failed']);
        exit;
    }

    // Insert new user
    $sql = "INSERT INTO user (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Database prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param('sss', $name, $email, $hashed);
    
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Registration successful', 'name' => $name]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'error' => 'Registration failed. Please try again.']);
    }

} catch (Exception $e) {
    // Log error (in production, log to file instead of outputting)
    error_log("Registration error: " . $e->getMessage());
    $errorMsg = 'An error occurred. Please try again later.';
    
    // For debugging - show actual error (remove in production)
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        $errorMsg = $e->getMessage();
    }
    
    echo json_encode(['success' => false, 'error' => $errorMsg]);
} catch (Error $e) {
    // Catch fatal errors
    error_log("Registration fatal error: " . $e->getMessage());
    $errorMsg = 'A system error occurred. Please contact support.';
    
    // For debugging
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        $errorMsg = $e->getMessage();
    }
    
    echo json_encode(['success' => false, 'error' => $errorMsg]);
}

exit;
?>