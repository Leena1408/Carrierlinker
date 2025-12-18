<?php
session_start();
error_reporting(0);

// Database configuration
$host = 'localhost'; // Database host
$dbname = 'jobs'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password

try {
    // Creating a new PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Setting PDO error mode to exception for better error handling
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Output error message if connection fails
    echo "Connection failed: " . $e->getMessage();
}

// Handle form submission
if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    // Check if the email exists in the database
    $sql = "SELECT * FROM hrusers WHERE EmailId = :email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        // Generate a unique token for the password reset link
        $token = bin2hex(random_bytes(50));
        $expires = date("U") + 3600; // Token valid for 1 hour

        // Insert token into the database (assumes you have a password_resets table)
        $sql = "INSERT INTO password_resets (EmailId, Token, Expires) VALUES (:email, :token, :expires)";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->bindParam(':expires', $expires, PDO::PARAM_INT);
        $stmt->execute();

        // Send the reset email (you would need to set this up)
        $resetLink = "http://localhost/JobPortal/HR/reset-password.php?token=" . $token;
        $subject = "Password Reset Request";
        $message = "To reset your password, please click on the following link: " . $resetLink;
        $headers = "From: abhirajkumar3117@gmail.com";

        if (mail($email, $subject, $message, $headers)) {
            echo '<script>alert("A reset link has been sent to your email address.");</script>';
        } else {
            echo '<script>alert("Failed to send the email.");</script>';
        }
    } else {
        echo '<script>alert("No account found with that email address.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .forgot-password-wrapper {
            width: 400px;
            padding: 30px;
            background: #fff;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            text-align: center;
        }
        .forgot-password-wrapper h4 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        button {
            background-color: #56ccf2;
            border: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #2d9cdb;
        }
    </style>
</head>
<body>
    <div class="forgot-password-wrapper">
        <h4>Forgot Password</h4>
        <form method="post">
            <div class="form-group">
                <label for="email">Enter your Email Address</label>
                <input type="email" class="form-control" name="email" id="email" required />
            </div>
            <button type="submit" name="submit">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
