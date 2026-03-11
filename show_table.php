<?php
require 'config.php';
$rs = $conn->query("SHOW CREATE TABLE donations");
print_r($rs->fetch_assoc());
?>
