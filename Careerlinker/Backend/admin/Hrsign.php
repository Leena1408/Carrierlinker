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
    // Output error message if connection fails
    echo "Connection failed: " . $e->getMessage();
}
?>
<?php 
session_start();
error_reporting(0);
if(isset($_POST['signup']))
{
 
//Code for student ID
$count_my_page = ("card.txt");
$hits = file($count_my_page);
$hits[0] ++;
$fp = fopen($count_my_page , "w");
fputs($fp , "$hits[0]");
fclose($fp); 
$StudentId= $hits[0];   
$fname=$_POST['fullanme'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email']; 
$password=$_POST['password']; 
$dobs=$_POST['dobs']; 

$status=1;
$sql="INSERT INTO  hrusers(StudentId,FullName,MobileNumber,EmailId,Password,dob,Status) VALUES(:StudentId,:fname,:mobileno,:email,:password,:dobs,:status)";
$query = $dbh->prepare($sql);
$query->bindParam(':StudentId',$StudentId,PDO::PARAM_STR);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':password',$password,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam('dobs',$dobs,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
echo '<script>alert("Your Registration successfull and your student id is  "+"'.$StudentId.'")</script>';
echo "<script>window.location.href='managehr.php'</script>";
}
else 
{
    echo '<script>alert("Your Registration successfull and your student id is  "+"'.$StudentId.'")</script>';
    echo "<script>window.location.href='managehr.php'</script>";}
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="protag" content="" />
    <!--[if IE]>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <![endif]-->
    <title>Pro Tag |</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="css/style.css" rel="stylesheet" />
       <link rel="shortcut icon" href="IMG/logo.jpg" type="image/x-icon">
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <?php include('includes/header.php');?>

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
                <h4 class="header-line">Hr Signup</h4>
                
                            </div>

        </div>

             <div class="row">
           
<div class="col-md-9 col-md-offset-1">
               <div class="panel panel-danger">
                        <div class="panel-heading">
                          HR SINGUP FORM
                        </div>
                        <div class="panel-body">
                            <form name="signup" method="post" onSubmit="return valid();">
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
    <?php include('includes/footer.php');?>
    <script src="js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="js/custom.js"></script>
</body>
</html>
