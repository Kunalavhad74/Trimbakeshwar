<?php
require 'config.php';
$conn->query("ALTER TABLE donations MODIFY status VARCHAR(50) DEFAULT 'waiting for confirmation'");
$conn->query("UPDATE donations SET status='waiting for confirmation' WHERE status='' OR status='Pending'");
echo "Status updated successfully.";
?>
