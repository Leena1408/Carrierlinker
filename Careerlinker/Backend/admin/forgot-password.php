<?php
session_start();
error_reporting(E_ALL); // Show all errors for debugging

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
    die("Connection failed: " . $e->getMessage());
}

$newPasswordFormVisible = false; // Flag to control visibility of the new password form
$fullName = ""; // Variable to store the user's full name
$email = ""; // Store email for the hidden form field
$message = ""; // Variable to store messages

// Handle form submission for verification
if (isset($_POST['verify'])) {
    $email = $_POST['email'];
    $mobileNumber = $_POST['mobileNumber'];

    // Corrected column names based on your database schema
    $sql = "SELECT FullName, Email, Number, username FROM admins WHERE Email = :email AND Number = :mobileNumber";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobileNumber', $mobileNumber, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        // Fetch the user's full name
        $result = $query->fetch(PDO::FETCH_ASSOC);
        $fullName = $result['FullName']; // Storing FullName for the user greeting
        $email = $result['Email']; // Storing Email for password change
        $newPasswordFormVisible = true; // Show the new password form
    } else {
        $message = "No account found with that email and mobile number.";
    }
}

// Handle form submission for changing the password
if (isset($_POST['changePassword'])) {
    $newPassword = $_POST['newPassword']; // Get the new password directly
    $email = $_POST['email']; // Get the email from the hidden form field

    try {
        // Update the password in the database (saving as plain text)
        $updateSql = "UPDATE admins SET password = :password WHERE Email = :email"; // Use 'Email' column
        $updateQuery = $dbh->prepare($updateSql);
        $updateQuery->bindParam(':password', $newPassword, PDO::PARAM_STR); // Save as plain text
        $updateQuery->bindParam(':email', $email, PDO::PARAM_STR);
        $updateQuery->execute();

        // Check if the password was updated successfully
        if ($updateQuery->rowCount() > 0) {
            $message = "Your password has been changed successfully.";
            session_destroy(); // Clear session after successful password change
            header("Location: index.php");
            exit();
        } else {
            $message = "No changes were made. Please check your email and mobile number.";
        }
    } catch (PDOException $e) {
        $message = "Error updating password: " . $e->getMessage();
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
    <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">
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
        
        <?php if (!$newPasswordFormVisible): ?>
            <form method="post">
                <div class="form-group">
                    <label for="mobileNumber">Enter your Mobile Number</label>
                    <input type="text" class="form-control" name="mobileNumber" id="mobileNumber" required />
                </div>
                <div class="form-group">
                    <label for="email">Enter your Email Address</label>
                    <input type="email" class="form-control" name="email" id="email" required />
                </div>
                <button type="submit" name="verify">Verify</button>
                <br>
                <b>Register <a href="index.php">An Account</a> </b>
            </form>
        <?php else: ?>
            <h5>Hello, <?php echo htmlspecialchars($fullName); ?>!</h5> <!-- Display user's full name -->
            <form method="post">
                <div class="form-group">
                    <label for="newPassword">Enter New Password</label>
                    <input type="password" class="form-control" name="newPassword" id="newPassword" required />
                </div>
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" /> <!-- Store email for the next form -->
                <button type="submit" name="changePassword">Change Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
