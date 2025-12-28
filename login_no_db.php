<?php
// Login system with file storage
header('Content-Type: application/json');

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

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email format']);
    exit;
}

// Load users from file
$users_file = 'users/users.json';

if (!file_exists($users_file)) {
    echo json_encode(['success' => false, 'error' => 'No users registered yet. Please register first.']);
    exit;
}

$users_data = file_get_contents($users_file);
$users = json_decode($users_data, true);

if (!$users || !is_array($users)) {
    echo json_encode(['success' => false, 'error' => 'User data corrupted. Please register again.']);
    exit;
}

// Find user by email
$found_user = null;
foreach ($users as $user) {
    if ($user['email'] === $email) {
        $found_user = $user;
        break;
    }
}

if (!$found_user) {
    echo json_encode(['success' => false, 'error' => 'Email not found. Please register first.']);
    exit;
}

// Verify password
if (password_verify($password, $found_user['password'])) {
    echo json_encode([
        'success' => true, 
        'name' => $found_user['name'],
        'email' => $found_user['email'],
        'id' => $found_user['id'],
        'message' => 'Login successful'
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Incorrect password']);
}
?>