<?php
require_once __DIR__ . '/config.php';

// Safe alter to ensure columns exist for new flow
$conn->query("CREATE TABLE IF NOT EXISTS `seva_bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` VARCHAR(50) NOT NULL,
    `full_name` VARCHAR(100),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `seva_id` INT,
    `booking_date` DATE,
    `people` INT,
    `total_amount` DECIMAL(10,2),
    `payment_id` VARCHAR(100),
    `payment_status` VARCHAR(50) DEFAULT 'waiting for confirmation',
    `payment_screenshot` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("ALTER TABLE seva_bookings ADD COLUMN IF NOT EXISTS payment_screenshot VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE seva_bookings MODIFY payment_status VARCHAR(50) DEFAULT 'waiting for confirmation'");

// Accommodation tables
$conn->query("CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    amenities TEXT,
    image_url VARCHAR(255)
)");

$conn->query("CREATE TABLE IF NOT EXISTS `room_bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` VARCHAR(50) NOT NULL,
    `room_id` INT,
    `full_name` VARCHAR(100),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `checkin` DATE,
    `checkout` DATE,
    `guests` INT,
    `total_amount` DECIMAL(10,2),
    `payment_id` VARCHAR(100),
    `payment_status` VARCHAR(50) DEFAULT 'waiting for confirmation',
    `payment_screenshot` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("ALTER TABLE room_bookings ADD COLUMN IF NOT EXISTS payment_screenshot VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE room_bookings MODIFY payment_status VARCHAR(50) DEFAULT 'waiting for confirmation'");

echo "Success!";
?>
