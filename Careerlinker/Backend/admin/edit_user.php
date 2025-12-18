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
// include('includes/config.php');

// Check if an ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensuring $id is an integer

    // Fetch the user details based on ID
    $sql = "SELECT * FROM users WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);

    // Check if user exists
    if (!$result) {
        echo "<p>User not found.</p>";
        exit;
    }
} else {
    echo "<p>No user ID provided.</p>";
    exit;
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['FullName'];
    $mobileNumber = $_POST['MobileNumber'];
    $emailId = $_POST['EmailId'];
    $dob = $_POST['dob'];
    $status = $_POST['Status'];
    $password = $_POST['Password'];

    // Build the SQL query dynamically, only updating the password if a new one is provided
    if (!empty($password)) {
        $sql = "UPDATE users SET FullName = :FullName, MobileNumber = :MobileNumber, EmailId = :EmailId, dob = :dob, Status = :Status, Password = :Password WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':Password', $password);
    } else {
        $sql = "UPDATE users SET FullName = :FullName, MobileNumber = :MobileNumber, EmailId = :EmailId, dob = :dob, Status = :Status WHERE id = :id";
        $query = $dbh->prepare($sql);
    }

    // Bind other parameters
    $query->bindParam(':FullName', $fullName);
    $query->bindParam(':MobileNumber', $mobileNumber);
    $query->bindParam(':EmailId', $emailId);
    $query->bindParam(':dob', $dob);
    $query->bindParam(':Status', $status);
    $query->bindParam(':id', $id);
    
    // Execute the query
    $query->execute();

    // Redirect to success page
    header("Location: usersdata.php?msg=User updated successfully");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pro Tag | Edit User</title>
    <!-- Include Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
    <link href="css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    
    <link rel="shortcut icon" href="img/logo.jpg" type="image/x-icon">
    
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


</head>
<?php include('includes/header.php');?>

<body>
<div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Edit User</h4>
                
                            </div>

</div>
<div class="row">
<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3"">
<div class="panel panel-info">
<div class="panel-heading">
User Info
</div>
<div class="container mt-5">
    <h2>Edit User</h2>
    <form method="POST" action="">

        <div class="form-group">
            <label for="FullName">Full Name:</label>
            <input type="text" id="FullName" class="form-control" name="FullName" value="<?php echo htmlspecialchars($result->FullName); ?>" required style="width:500px;">
        </div>

        <div class="form-group">
            <label for="MobileNumber">Mobile Number:</label>
            <input type="text" id="MobileNumber" class="form-control" name="MobileNumber" value="<?php echo htmlspecialchars($result->MobileNumber); ?>" required style="width:500px;">
        </div>

        <div class="form-group">
            <label for="EmailId">Email ID:</label>
            <input type="email" id="EmailId" class="form-control" name="EmailId" value="<?php echo htmlspecialchars($result->EmailId); ?>" required  style="width:500px;">
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" class="form-control" value="<?php echo htmlspecialchars($result->dob); ?>" required  style="width:500px;">
        </div>

        <div class="form-group">
            <label for="Status">Status:</label>
            <select id="Status" class="form-control" name="Status" style="width:500px;">
                <option value="1" <?php echo $result->Status == 1 ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo $result->Status == 0 ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
<!-- Old Password Field with Toggle -->
<div class="form-group">
    <label for="OldPassword">Old Password:</label>
    <div class="input-group" style="width: 500px;">
        <input type="password" id="OldPassword" class="form-control" value="<?php echo htmlspecialchars($result->Password); ?>" style="width:450px;">
        <span class="input-group-btn">
            <button id="toggleOldPassword" type="button" class="btn btn-secondary" style="border: 1px solid #ccc;">
                <i class="fa fa-eye" aria-hidden="true"></i>
            </button>
        </span>
    </div>
</div>

<!-- New Password Field with Toggle -->
<div class="form-group">
    <label for="Password">New Password:</label>
    <div class="input-group" style="width: 500px;">
        <input type="password" id="Password" class="form-control" name="Password" style="width:450px;">
        <span class="input-group-btn">
            <button id="toggleNewPassword" type="button" class="btn btn-secondary" style="border: 1px solid #ccc;">
                <i class="fa fa-eye" aria-hidden="true"></i>
            </button>
        </span>
    </div>
</div>

        <input type="submit" class="btn btn-primary" value="Update User">
    </form>


</div>
</div></div></div></div></div></div></div></div></div></div>
<script>
    // Toggle Old Password Visibility
    document.getElementById('toggleOldPassword').addEventListener('click', function () {
        var oldPasswordInput = document.getElementById('OldPassword');
        var icon = this.querySelector('i');
        
        if (oldPasswordInput.type === 'password') {
            oldPasswordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            oldPasswordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Toggle New Password Visibility
    document.getElementById('toggleNewPassword').addEventListener('click', function () {
        var newPasswordInput = document.getElementById('Password');
        var icon = this.querySelector('i');
        
        if (newPasswordInput.type === 'password') {
            newPasswordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            newPasswordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>


<?php include('includes/footer.php');?>

<!-- Include Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

