<?php
session_start();

// DB config
$host = 'localhost';
$dbname = 'jobs';
$user = 'root';
$pass = '';

try {
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    $sql = "SELECT ID, StudentId, FullName, MobileNumber, EmailId, DOB, Status 
            FROM users WHERE ID = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $userId, PDO::PARAM_INT);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_OBJ);

    if ($user) {
        echo "<h2>User Information</h2>";
        echo "<p><strong>Full Name:</strong> " . htmlspecialchars($user->FullName) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($user->EmailId) . "</p>";
        echo "<p><strong>Mobile Number:</strong> " . htmlspecialchars($user->MobileNumber) . "</p>";
        echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($user->DOB) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($user->Status) . "</p>";
    } else {
        echo "<h4>User not found.</h4>";
    }
} else {
    echo "<h4>No user ID provided.</h4>";
}
?>
