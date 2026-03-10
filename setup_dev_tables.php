<?php
$conn = new mysqli("localhost", "root", "", "trimbakeshwar");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// create devotees
$conn->query("CREATE TABLE IF NOT EXISTS devotees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    phone VARCHAR(50),
    password VARCHAR(255),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(20),
    country VARCHAR(100),
    gender VARCHAR(20),
    date_of_birth DATE,
    id_proof_type VARCHAR(100),
    id_proof_number VARCHAR(100),
    gotra VARCHAR(100),
    is_purohit TINYINT DEFAULT 0,
    is_trust_member TINYINT DEFAULT 0,
    profile_image VARCHAR(255),
    verification_token VARCHAR(255),
    account_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// create seva_types
$conn->query("CREATE TABLE IF NOT EXISTS seva_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT 1,
    seva_name VARCHAR(255),
    price DECIMAL(10,2),
    description TEXT,
    is_available TINYINT DEFAULT 1
)");

// Insert default sevas if empty
$res = $conn->query("SELECT COUNT(*) as c FROM seva_types");
$row = $res->fetch_assoc();
if ($row['c'] == 0) {
    $conn->query("INSERT INTO seva_types (seva_name, price, description) VALUES 
        ('Rudrabhishek', 501.00, 'Basic Rudrabhishekam'),
        ('Maha Rudrabhishek', 1100.00, 'Special Mahanyasa fasting puja'),
        ('Laghu Rudra', 2100.00, 'Laghu Rudrabhishekam'),
        ('Kalsarp Shanti', 5100.00, 'Kalsarp Dosh Nivaran Pooja')
    ");
}
echo "Tables devotees and seva_types created/verified successfully!";
?>
