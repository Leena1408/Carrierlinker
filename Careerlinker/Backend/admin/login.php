<?php
session_start();
require 'includes/config.php'; // Include the config file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Query to get user
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify password (use plain text comparison here)
        if ($pass === $row['password']) { // Change this for security in production
            $_SESSION['username'] = $user;
            $_SESSION['FullName'] = $row['FullName']; // Store full name in session
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found.";
    }
}

$stmt->close();
$conn->close();
?>
