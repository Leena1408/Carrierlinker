<?php
// Start the session
session_start();

// Database configuration
$host = 'localhost'; // Database host
$dbname = 'jobs'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password

try {
    // Creating a new PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Fetch user data based on session or query parameters
$identifier = $_SESSION['login']; // or use another method to fetch user info
$sql = "SELECT ID, FullName FROM users WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$user = $query->fetch(PDO::FETCH_OBJ);

if (!$user) {
    // Handle case where user is not found
    echo "User not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Page</title>
    <link rel="stylesheet" href="path/to/bootstrap.css"> <!-- Add your CSS file -->
    <style>
        /* Add custom styles to resemble a payment gateway */
        .container {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-verify {
            background-color: #4CAF50; /* Green */
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Complete Your Verification</h2>
    </div>
    <p>Hello, <strong><?php echo htmlentities($user->FullName); ?></strong></p>
    <p>Please complete your verification process.</p>
    
    <!-- Display the QR Code -->
    <img src="IMG/pay.jpg" alt="Payment QR Code" id="qr-code" width="200px">

    <!-- Countdown Timer -->
    <p id="countdown" style="font-weight: bold;">Redirecting in <span id="time">180</span> seconds...</p>

    <form action="dashboard.php" method="POST">
        <!-- Add any necessary fields for verification -->
        <button type="submit" class="btn btn-verify">Verify Now</button>
    </form>
    
    <p>If you have any questions, contact support.</p>
    <p></p>
</div>

<script>
    // Set the countdown timer for 180 seconds (3 minutes)
    let timeLeft = 180; // 3 minutes in seconds

    // Update the countdown every second
    const countdownTimer = setInterval(() => {
        timeLeft--;
        document.getElementById('time').innerText = timeLeft;

        // Redirect after 3 minutes
        if (timeLeft <= 0) {
            clearInterval(countdownTimer); // Stop the countdown
            window.location.href = 'dashboard.php'; // Redirect to dashboard
        }
    }, 1000); // 1000 milliseconds = 1 second
</script>

</body>
</html>
