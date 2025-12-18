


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
require_once("includes/config.php");

// code for mobile number availability
if (!empty($_POST["mobileno"])) {
    $mobileno = $_POST["mobileno"];
    if (!preg_match('/^[0-9]{10}$/', $mobileno)) {
        echo "error : Invalid mobile number.";
    } else {
        $sql = "SELECT MobileNumber FROM hrusers WHERE MobileNumber=:mobileno";
        $query = $dbh->prepare($sql);
        $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
        $query->execute();
        
        if ($query->rowCount() > 0) {
            echo "<span style='color:red'> Mobile number already exists.</span>";
            echo "<script>$('#submit').prop('disabled',true);</script>";
        } else {
            echo "<span style='color:green'> Mobile number available for Registration.</span>";
            echo "<script>$('#submit').prop('disabled',false);</script>";
        }
    }
}
?>
