<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Clean any previous output
if (ob_get_length()) ob_clean();

try {
    // Test database connection first
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "seenstore";
    
    // Try different connection methods
    $conn = null;
    $connection_attempts = [
        ['localhost', 'root', ''],
        ['localhost', 'root', 'root'],
        ['localhost', 'root', 'mysql'],
        ['127.0.0.1', 'root', ''],
        ['127.0.0.1', 'root', 'root']
    ];
    
    foreach ($connection_attempts as $attempt) {
        try {
            $test_conn = new mysqli($attempt[0], $attempt[1], $attempt[2], $dbname);
            if (!$test_conn->connect_error) {
                $conn = $test_conn;
                break;
            }
        } catch (Exception $e) {
            continue;
        }
    }
    
    if (!$conn || $conn->connect_error) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed. Please check database setup.']);
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'Invalid request method']);
        exit;
    }

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'error' => 'Email and password are required']);
        exit;
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
        exit;
    }

    // Check if users table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'users'");
    if ($table_check->num_rows == 0) {
        // Create users table if it doesn't exist
        $create_table = "CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if (!$conn->query($create_table)) {
            echo json_encode(['success' => false, 'error' => 'Failed to create users table']);
            exit;
        }
    }

    $sql = "SELECT id, name, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'error' => 'Database prepare failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
        exit;
    }

    $user = $result->fetch_assoc();
    
    // Check password (assuming it's hashed with password_hash)
    if (password_verify($password, $user['password']) || $password === $user['password']) {
        echo json_encode([
            'success' => true, 
            'name' => $user['name'],
            'message' => 'Login successful'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>
    
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $stmt->close();
        echo json_encode(['success' => true, 'name' => $user['name']]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
    }

} catch (Exception $e) {
    // Log error (in production, log to file instead of outputting)
    error_log("Login error: " . $e->getMessage());
    $errorMsg = 'An error occurred. Please try again later.';
    
    // For debugging - show actual error (remove in production)
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        $errorMsg = $e->getMessage();
    }
    
    echo json_encode(['success' => false, 'error' => $errorMsg]);
} catch (Error $e) {
    // Catch fatal errors
    error_log("Login fatal error: " . $e->getMessage());
    $errorMsg = 'A system error occurred. Please contact support.';
    
    // For debugging
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        $errorMsg = $e->getMessage();
    }
    
    echo json_encode(['success' => false, 'error' => $errorMsg]);
}

exit;
?>