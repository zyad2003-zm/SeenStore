<?php
echo "<h1>👥 Setup Users Table</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "seenstore", 3307);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        echo "<p class='info'>💡 Try changing port to 3306 or check XAMPP MySQL service</p>";
        exit;
    }
    
    echo "<p class='success'>✅ Connected to database successfully!</p>";
    
    // Create users table
    $create_users = "CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL UNIQUE,
        `password` varchar(255) NOT NULL,
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($create_users)) {
        echo "<p class='success'>✅ Users table created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error creating users table: " . $conn->error . "</p>";
    }
    
    // Insert sample users
    echo "<h3>📝 Adding Sample Users...</h3>";
    
    $sample_users = [
        ['Test User', 'test@seenstore.com', 'password123'],
        ['John Doe', 'john@example.com', 'mypassword'],
        ['Jane Smith', 'jane@example.com', 'securepass']
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO users (name, email, password) VALUES (?, ?, ?)");
    
    $added_count = 0;
    foreach ($sample_users as $user) {
        $hashed_password = password_hash($user[2], PASSWORD_DEFAULT);
        $stmt->bind_param("sss", $user[0], $user[1], $hashed_password);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<p class='success'>✅ Added user: " . $user[0] . " (" . $user[1] . ")</p>";
                $added_count++;
            } else {
                echo "<p class='info'>ℹ️ User already exists: " . $user[1] . "</p>";
            }
        } else {
            echo "<p class='error'>❌ Failed to add user: " . $user[1] . " - " . $stmt->error . "</p>";
        }
    }
    
    echo "<h3>📊 Summary:</h3>";
    echo "<p><strong>Sample users added:</strong> $added_count</p>";
    
    // Check total users
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($result) {
        $total = $result->fetch_assoc()['count'];
        echo "<p><strong>Total users in database:</strong> $total</p>";
    }
    
    // Show current users
    echo "<h3>👥 Current Users:</h3>";
    $users_result = $conn->query("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC");
    if ($users_result && $users_result->num_rows > 0) {
        echo "<table border='1' style='border-collapse:collapse; width:100%; margin:10px 0;'>";
        echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Name</th><th>Email</th><th>Created</th></tr>";
        while ($row = $users_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . date('M j, Y g:i A', strtotime($row['created_at'])) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    echo "<p>";
    echo "<a href='register_db.php' target='_blank' style='background:#27ae60;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🔗 Test Register API</a>";
    echo "<a href='login_db.php' target='_blank' style='background:#3498db;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🔗 Test Login API</a>";
    echo "<a href='index.html' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin:5px;'>🏠 Back to Store</a>";
    echo "</p>";
    
    echo "<div style='background:#e8f5e8; padding:15px; border-radius:8px; margin:20px 0;'>";
    echo "<h4>🔐 Test Login Credentials:</h4>";
    echo "<p><strong>Email:</strong> test@seenstore.com<br><strong>Password:</strong> password123</p>";
    echo "<p><strong>Email:</strong> john@example.com<br><strong>Password:</strong> mypassword</p>";
    echo "</div>";
    
    echo "<p class='info'>💡 <strong>Note:</strong> Now when you register/login, users will be saved to the database!</p>";
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
}
?>