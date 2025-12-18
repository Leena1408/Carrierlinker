<?php
session_start();
// Check if user is logged in
include('includes/config.php');

if (!isset($_SESSION['username'])) {
    header("Location: adminlogin.php");
    exit();
}

// Initialize variables for form values
$fullName = isset($_SESSION['FullName']) ? $_SESSION['FullName'] : '';  // Default to empty string if not set
$number = isset($_SESSION['Number']) ? $_SESSION['Number'] : '';        // Default to empty string if not set
$email = isset($_SESSION['Email']) ? $_SESSION['Email'] : '';           // Default to empty string if not set

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newFullName = trim($_POST['FullName']);
    $newNumber = trim($_POST['Number']);
    $newEmail = trim($_POST['Email']); // Capture the new email

    // Update the session variables
    $_SESSION['FullName'] = $newFullName;
    $_SESSION['Number'] = $newNumber;
    $_SESSION['Email'] = $newEmail; // Update the email session variable

    // Update the database
    try {
        $stmt = $conn->prepare("UPDATE admins SET FullName = ?, Number = ?, Email = ? WHERE username = ?");
        $stmt->bind_param("ssss", $newFullName, $newNumber, $newEmail, $_SESSION['username']);
        $stmt->execute();
        $stmt->close();

        // Redirect to the same page to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (mysqli_sql_exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="protag" content="" />
    <title>Pro Tag | Employee Signup</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">
</head>
<body>
    <!-- MENU SECTION START-->
    <?php include('includes/header.php');?>
    <!-- MENU SECTION END-->
    <div class="content-wrapper">
        <div class="container">
            <div class="row pad-botm">
                <div class="col-md-12">
                    <h4 class="header-line">My Profile</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-9 col-md-offset-1">
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            My Profile
                        </div>

                        <div class="panel-body">
                            <p>Name: <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>!</p> <!-- Show full name -->
                            <p>Number: <?php echo htmlspecialchars($number, ENT_QUOTES, 'UTF-8'); ?>!</p> <!-- Show number -->
                            <p>Email: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>!</p> <!-- Show email -->

                            <h5>Edit Profile</h5>
                            <form method="post" action="">
                                <div class="form-group">
                                    <label for="FullName">Full Name</label>
                                    <input type="text" class="form-control" id="FullName" name="FullName" value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" required />
                                </div>
                                <div class="form-group">
                                    <label for="Number">Number</label>
                                    <input type="text" class="form-control" id="Number" name="Number" value="<?php echo htmlspecialchars($number, ENT_QUOTES, 'UTF-8'); ?>" required />
                                </div>
                                <div class="form-group">
                                    <label for="Email">Email</label>
                                    <input type="email" class="form-control" id="Email" name="Email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required />
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT-WRAPPER SECTION END-->
    <?php include('includes/footer.php');?>
    <script src="js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="js/bootstrap.js"></script>
    <!-- CUSTOM SCRIPTS  -->
    <script src="js/custom.js"></script>
</body>
</html>
