<?php
session_start();
session_destroy(); // Destroy the session
header('location:index.php'); // Redirect to the login page
exit;
?>
