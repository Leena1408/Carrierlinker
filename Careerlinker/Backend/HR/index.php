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
    $sql = "SELECT * FROM hrusers WHERE (EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier) AND Password = :password";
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
        echo '<script>alert("Invalid User Id And Password. Please try again.");</script>';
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
    <title>HR Login</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="../admin/css/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">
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
            text-align: center;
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
        }
        .form-control {
            width: 100%;
            padding-right: 40px; /* For the icon space */
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 75%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
        }
        .forgot-password {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            color: transparent;
            background-image: linear-gradient(45deg, #ff6f61, #ffbc42, #6fcf97, #56ccf2, #9b51e0);
            -webkit-background-clip: text;
            background-clip: text;
            transition: color 0.3s ease, transform 0.3s ease;
            text-decoration: none;
        }
        .forgot-password:hover {
            color: #6fcf97;
            transform: scale(1.1);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        button {
            margin-top: 20px;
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
        <h4 class="header-line">HR Login</h4>
        <img src="../IMG/logo.jpg" alt="HR Logo">
        <form name="login" method="post">
            <div class="form-group">
                <label>Enter Email, Card ID, or Mobile Number</label>
                <input class="form-control" type="text" name="identifier" autocomplete="off" required />
            </div>
            <div class="form-group">
                <label>Enter Password</label>
                <input class="form-control" type="password" name="password" id="password" autocomplete="off" required />
                <span class="fas fa-eye toggle-password" onclick="togglePassword()"></span>
            </div>
            <button type="submit" name="login" class="btn btn-info btn-block">Login Now</button>
        </form>

        <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var icon = document.querySelector(".toggle-password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.add("fa-eye-slash");
                icon.classList.remove("fa-eye");
            } else {
                passwordField.type = "password";
                icon.classList.add("fa-eye");
                icon.classList.remove("fa-eye-slash");
            }
        }
    </script>
</body>
</html>

