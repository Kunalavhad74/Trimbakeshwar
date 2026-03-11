<?php
require_once __DIR__ . '/config.php';
$r = $conn->query("SHOW CREATE TABLE darshan_tokens");
echo $r->fetch_row()[1];
?>
