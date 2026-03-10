<?php
session_start();

/* Remove all session data */
$_SESSION = [];

/* Destroy the session */
session_destroy();

/* Disable browser cache */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

/* Redirect to login page */
header("Location: index.php");
exit();
?>
