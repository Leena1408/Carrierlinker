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

if (isset($_POST['login'])) {
    $identifier = $_POST['identifier']; // This will hold email, student ID, or mobile number
    $password = $_POST['password'];

    // Query to check if the user exists with the provided credentials
    $sql = "SELECT * FROM users WHERE (EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier) AND Password = :password";
    $query = $dbh->prepare($sql);
    
    // Binding parameters
    $query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);

    $query->execute();
    
    // If the user exists, proceed to check status
    if ($query->rowCount() > 0) {
        $user = $query->fetch(PDO::FETCH_OBJ); // Fetch user details
        
        // Check user status
        if ($user->Status == 1) {
            $_SESSION['login'] = $identifier; // Save the user's identifier in session
            $_SESSION['success'] = 'Login successful!'; // Set a success message in session
            header('location:dashboard.php'); // Redirect to dashboard page
            exit;
        } else {
            echo '<script>alert("Your account is blocked. Please contact your admin.");</script>';
        }
        
    } else {
        echo '<script>alert("Invalid credentials. Please try again.");</script>';
    }

}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="admin/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="admin/css/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="IMG/logo.jpg" type="image/x-icon">

<style>
    body {
        background: #f7f7f7;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .login-wrapper {
        width: 400px;
        padding: 30px;
        background: #fff;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        text-align: center;
    }
    .login-wrapper h4 {
        margin-bottom: 20px;
    }
    .login-wrapper img {
        width: 150px;
        margin-bottom: 20px;
        border-radius: 50%;
        border: 2px solid #6fcf97;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .form-group {
        position: relative;
        margin-bottom: 20px;
    }
    .form-control {
        width: 100%;
        padding-right: 40px; /* For the icon space */
    }
    .forgot-password {
        display: block;
        margin-top: 15px;
        font-size: 14px;
        font-weight: bold;
        color: #56ccf2;
        text-decoration: none;
        transition: color 0.3s ease, transform 0.3s ease;
    }
    .forgot-password:hover {
        transform: scale(1.1);
        color: #2d9cdb;
    }
    button {
        width: 100%;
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
    <div class="login-wrapper">
        <h4>User Login</h4>
        <img src="IMG/logo.jpg" alt="User Logo">
        <form name="login" method="post">
            <div class="form-group">
                <label>Enter Email, Card ID, or Mobile Number</label>
                <input class="form-control" type="text" name="identifier" autocomplete="off" required />
            </div>
            <div class="form-group">
                <label>Enter Password</label>
                <input class="form-control" type="password" name="password" autocomplete="off" required />
            </div>
            <button type="submit" name="login" class="btn btn-info">Login Now</button>
            <a href="sign.php" class="forgot-password">Register</a>
        </form>

        <?php
        // Display success message if set
        if (isset($_SESSION['success'])) {
            echo '<script>alert("' . $_SESSION['success'] . '");</script>';
            unset($_SESSION['success']); // Clear the success message
        }
        ?>
    </div>
</body>
</html>
