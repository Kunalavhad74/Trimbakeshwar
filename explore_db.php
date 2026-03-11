<?php
require_once __DIR__ . '/config.php';
$check_sql = "SELECT id FROM users WHERE email = 'test'";
$check_stmt = $conn->prepare($check_sql);
if ($check_stmt) {
    echo "Success: email column exists!";
    
    // Create an admin user to make testing easy for the user
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, phone, password_hash, role) VALUES ('Admin User', 'admin@trimbak.com', '1234567890', '$password', 'admin')");
    
} else {
    echo "Fail: " . $conn->error;
}
?>
