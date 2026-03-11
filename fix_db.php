<?php
require_once __DIR__ . '/config.php';

// If the users table is an old Google Auth version, it might not have email.
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
if ($result && $result->num_rows == 0) {
    // Drop and recreate to ensure clean schema since we switched from Google Auth to native login
    $conn->query("DROP TABLE IF EXISTS users");
    initializeUserAuthTables($conn);
    
    // Also recreate an admin account for testing purposes if it was lost
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, password_hash, role) VALUES ('Admin', 'admin@trimbakeshwar.com', '$password', 'admin')");
    
    echo "Users table dropped and recreated with email/password support.";
} else {
    echo "Users table already has email column.";
}
?>
