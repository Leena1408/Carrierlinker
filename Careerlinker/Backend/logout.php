<?php
session_start();
session_destroy(); // Destroy session and redirect to login page
header('location:login.php');
exit;
?>
