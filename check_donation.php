<?php
require 'config.php';
$rs = $conn->query("SELECT * FROM donations ORDER BY id DESC LIMIT 1");
print_r($rs->fetch_assoc());
?>
