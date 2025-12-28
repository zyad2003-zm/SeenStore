<?php
// Registration system with file storage
header('Content-Type: application/json');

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

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email format']);
    exit;
}

if ($password !== $confirm) {
    echo json_encode(['success' => false, 'error' => 'Passwords do not match']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters']);
    exit;
}

// Create users directory if not exists
if (!file_exists('users')) {
    mkdir('users', 0777, true);
}

// Check if user already exists
$users_file = 'users/users.json';
$users = [];

if (file_exists($users_file)) {
    $users_data = file_get_contents($users_file);
    $users = json_decode($users_data, true) ?: [];
}

// Check for existing email
foreach ($users as $user) {
    if ($user['email'] === $email) {
        echo json_encode(['success' => false, 'error' => 'Email already registered']);
        exit;
    }
}

// Add new user
$new_user = [
    'id' => count($users) + 1,
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT), // Hash password for security
    'created_at' => date('Y-m-d H:i:s')
];

$users[] = $new_user;

// Save users to file
if (file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT))) {
    echo json_encode([
        'success' => true, 
        'message' => 'Account created successfully! You can now login with your credentials.'
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to save user data']);
}
?>