<?php
session_start();
if (!isset($_SESSION['admin_id'])) die("Unauthorized");

$status = ($_GET['set'] === 'ON') ? 'ON' : 'OFF';
file_put_contents('live_status.txt', $status);

header("Location: admin_dashboard.php");
exit;
