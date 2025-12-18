<?php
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
    die("Connection failed: " . $e->getMessage());
}

error_reporting(E_ALL);
ini_set('display_errors', 1);


if (isset($_POST['signup'])) {
    // Validate if passwords match
    if ($_POST['password'] !== $_POST['confirmpassword']) {
        echo '<script>alert("Passwords do not match!");</script>';
        exit();
    }

    // Code for generating Student ID
    $count_my_page = "card.txt";
    if (!file_exists($count_my_page)) {
        file_put_contents($count_my_page, "1000"); // Start from 1000 if file doesn't exist
    }
    $hits = file($count_my_page, FILE_IGNORE_NEW_LINES);
    $hits[0]++;
    file_put_contents($count_my_page, $hits[0]);
    $StudentId = $hits[0];

    // Get form data
    $fname = $_POST['fullanme']; // Ensure this matches the form field name
    $mobileno = $_POST['mobileno'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Storing plain text password (not secure)
    $dobs = $_POST['dobs'];
    $statu1 = $_POST['statu1']; // Ensure this field exists in DB

    $status = 1;

    // SQL Insert Query
// SQL Insert Query (only saving required fields)
$sql = "INSERT INTO users (StudentId, FullName, MobileNumber, EmailId, Password, dob, Status, Status1) 
        VALUES (:StudentId, :fname, :mobileno, :email, :password, :dobs, :status, :statu1)";

$query = $dbh->prepare($sql);
$query->bindParam(':StudentId', $StudentId, PDO::PARAM_STR);
$query->bindParam(':fname', $fname, PDO::PARAM_STR);
$query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
$query->bindParam(':email', $email, PDO::PARAM_STR);
$query->bindParam(':password', $password, PDO::PARAM_STR);
$query->bindParam(':dobs', $dobs, PDO::PARAM_STR);
$query->bindParam(':status', $status, PDO::PARAM_INT);
$query->bindParam(':statu1', $statu1, PDO::PARAM_INT);

if ($query->execute()) {
    echo '<script>alert("Registration successful! Your Student ID is ' . $StudentId . '")</script>';
    echo "<script>window.location.href='login.php'</script>";
} else {
    echo '<script>alert("Registration failed. Please try again.")</script>';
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
    <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <title>Login</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="admin/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="admin/css/style.css" rel="stylesheet" />
       <link rel="shortcut icon" href="IMG/logo.jpg" type="image/x-icon">
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
<script type="text/javascript">
function valid()
{
if(document.signup.password.value!= document.signup.confirmpassword.value)
{
alert("Password and Confirm Password Field do not match  !!");
document.signup.confirmpassword.focus();
return false;
}
return true;
}
</script>

<script>
function checkAvailability() {
    var emailid = $("#emailid").val();
    $.ajax({
        url: "check_availability.php",
        type: "POST",
        data: { emailid: emailid },
        success: function(data) {
            $("#user-availability-status").html(data);
        },
        error: function () {
            alert("Error checking email!");
        }
    });
}

function checkMobileAvailability() {
    var mobileno = $("#mobileno").val();
    $.ajax({
        url: "check_mobile_availability.php",
        type: "POST",
        data: { mobileno: mobileno },
        success: function(data) {
            $("#mobile-availability-status").html(data);
        },
        error: function () {
            alert("Error checking mobile number!");
        }
    });
}
</script>    

</head>
<body>
    <!------MENU SECTION START-->
<?php // include('includes/header.php');?>
<!-- MENU SECTION END-->
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">User Signup</h4>
                
                            </div>

        </div>

             <div class="row">
           
<div class="col-md-9 col-md-offset-1">
               <div class="panel panel-danger">
                        <div class="panel-heading">
                           SINGUP FORM
                        </div>
                        <div class="panel-body">
                            <form name="signup" method="post" onSubmit="return valid();">

                            <div class="form-group" style="display:none;">
<label>Status1</label>
<input class="form-control" type="text" name="statu1" value="0" required />
</div>


<div class="form-group">
<label>Enter Full Name</label>
<input class="form-control" type="text" name="fullanme" autocomplete="off" required />
</div>


<div class="form-group">
    <label>Mobile Number :</label>
    <input class="form-control" type="text" name="mobileno" id="mobileno" maxlength="10" autocomplete="off" onBlur="checkMobileAvailability()" required />
    <span id="mobile-availability-status" style="font-size:12px;"></span>
</div>

<div class="form-group">
    <label>Enter Email</label>
    <input class="form-control" type="email" name="email" id="emailid" onBlur="checkAvailability()"  autocomplete="off" required />
    <span id="user-availability-status" style="font-size:12px;"></span>
</div>


<div class="form-group">
<label>Enter date Of Birth</label>
<input class="form-control" type="date" name="dobs"   autocomplete="off" required  />
</div>


<div class="form-group">
<label>Enter Password</label>
<input class="form-control" type="password" name="password" autocomplete="off" required  />
</div>

<div class="form-group">
<label>Confirm Password </label>
<input class="form-control"  type="password" name="confirmpassword" autocomplete="off" required  />
</div>
                             
<button type="submit" name="signup" class="btn btn-danger" id="submit">Register Now </button>

                                    </form>
                            </div>
                        </div>
                            </div>
        </div>
    </div>
    </div>
     <!-- CONTENT-WRAPPER SECTION END-->
    <?php include('admin/includes/footer.php');?>
    <script src="admin/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="admin/js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="admin/js/custom.js"></script>
</body>
</html>
