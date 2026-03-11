<?php
require_once __DIR__ . '/config.php';

$conn->query("DROP TABLE IF EXISTS seva_bookings");
$conn->query("DROP TABLE IF EXISTS room_bookings");

// Re-run the table creation script
require_once 'create_tables.php';

echo "Tables recreated successfully!";
?>
