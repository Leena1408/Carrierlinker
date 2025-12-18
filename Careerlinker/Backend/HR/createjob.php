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

session_start();
error_reporting(0);

if (isset($_POST['create'])) {
    // Fetch user's ID from the session
    $user_id = $_POST['user_id']; // Get user ID from the form

    $company_id = $_POST['company_id'];
    $experience_id = $_POST['experience_id'];
    $designation_id = $_POST['designation_id'];
    $vacancies = $_POST['vacancies'];
    $job_address = $_POST['job_address'];
    $job_timing = $_POST['job_timing'];
    $salary = $_POST['salary'];
    $communication_skill = $_POST['communication_skill'];
    $qualification = $_POST['qualification'];
    $job_type = $_POST['job_type'];
    $urls = $_POST['urls'];

    try {
        // Insert job data including user ID
        $sql = "INSERT INTO createjob (company_id, experience_id, designation_id, vacancies, job_address, job_timing, salary, communication_skill, qualification, job_type, url, user_id) 
                VALUES (:company_id, :experience_id, :designation_id, :vacancies, :job_address, :job_timing, :salary, :communication_skill, :qualification, :job_type, :urls, :user_id)";
        
        $query = $dbh->prepare($sql);
        $query->bindParam(':company_id', $company_id, PDO::PARAM_INT);
        $query->bindParam(':experience_id', $experience_id, PDO::PARAM_INT);
        $query->bindParam(':designation_id', $designation_id, PDO::PARAM_INT);
        $query->bindParam(':vacancies', $vacancies, PDO::PARAM_INT);
        $query->bindParam(':job_address', $job_address, PDO::PARAM_STR);
        $query->bindParam(':job_timing', $job_timing, PDO::PARAM_STR);
        $query->bindParam(':salary', $salary, PDO::PARAM_STR);
        $query->bindParam(':communication_skill', $communication_skill, PDO::PARAM_STR);
        $query->bindParam(':qualification', $qualification, PDO::PARAM_STR);
        $query->bindParam(':job_type', $job_type, PDO::PARAM_STR);
        $query->bindParam(':urls', $urls, PDO::PARAM_STR);
        $query->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user ID

        $query->execute();
        $lastInsertId = $dbh->lastInsertId();

        if ($lastInsertId) {
            $_SESSION['msg'] = "Job created successfully.";
            header('location:viewJobs.php'); // Redirect to the job management page
            exit();
        } else {
            $_SESSION['error'] = "Something went wrong. Please try again.";
            header('location:viewJobs.php');
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); // Output any SQL error messages
    }
}

// Fetch user data based on session identifier
$identifier = $_SESSION['login']; // Get the logged-in user's identifier
$sql = "SELECT * FROM hrusers WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$userData = $query->fetch(PDO::FETCH_ASSOC); // Fetch user data

if ($userData) {
    // Display user's FullName and ID
    $user_id = htmlspecialchars($userData['id']); // Get user ID
    // echo "ID: " . $user_id . "<br>";
    // echo "Full Name: " . htmlspecialchars($userData['FullName']); // Assuming 'FullName' is the column for user's name
} else {
    echo "No user data found.";
}
?>


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ProTag | Create a Job</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="../admin/css/style.css" rel="stylesheet" />
     <link rel="shortcut icon" href="../admin/img/logo.jpg" type="image/x-icon">
    <!-- GOOGLE FONT -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />

    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />

</head>
<body>
      <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Create A Job</h4>
                
                            </div>

</div>
<div class="row">
<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
<div class="panel panel-info">
<div class="panel-heading">
Create a job
</div>
<div class="panel-body">
<form role="form" method="post">

<input type="hidden" name="user_id" value="<?php echo isset($user_id) ? $user_id : ''; ?>">

<br>
<div class="col-md-6">  
    <div class="form-group">
        <label>Company <span style="color:red;">*</span></label>
        <select class="form-control" name="company_id" required>
            <option value="">Select Company</option>
            <?php 
            $sql = "SELECT * FROM company";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
                foreach ($results as $result) { ?>  
                    <option value="<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->companyname); ?></option>
                <?php }
            } ?>
        </select>
    </div>
</div>

<div class="col-md-6">  
    <div class="form-group">
        <label>Experience <span style="color:red;">*</span></label>
        <select class="form-control" name="experience_id" required>
            <option value="">Select Experience</option>
            <?php 
            $sql = "SELECT * FROM tblcategory";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
                foreach ($results as $result) { ?>  
                    <option value="<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->CategoryName); ?></option>
                <?php }
            } ?>
        </select>
    </div>
</div>

<div class="col-md-6">  
    <div class="form-group">
        <label>Designation <span style="color:red;">*</span></label>
        <select class="form-control" name="designation_id" required>
            <option value="">Select Designation</option>
            <?php 
            $sql = "SELECT * FROM joblist";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
                foreach ($results as $result) { ?>  
                    <option value="<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->jobname); ?></option>
                <?php }
            } ?>
        </select>
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Vacancies <span style="color:red;">*</span></label>
        <input class="form-control" type="number" name="vacancies" autocomplete="off" required />
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Job Address <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="job_address" autocomplete="off" required />
    </div>
</div>


<div class="col-md-6">   
    <div class="form-group">
        <label>Job Address Url <span style="color:red;">*</span></label>
        <input class="form-control" type="url" name="urls" autocomplete="off" required />
    </div>
</div>


<div class="col-md-6">   
    <div class="form-group">
        <label>Job Timing <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="job_timing" autocomplete="off" required />
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Salary <span style="color:red;">*</span></label>
        <input class="form-control" type="number" name="salary" step="0.01" autocomplete="off" required />
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Skills <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="communication_skill" autocomplete="off" required />
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Qualification <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="qualification" autocomplete="off" required />
    </div>
</div>

<div class="col-md-6">   
    <div class="form-group">
        <label>Job Type <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="job_type" autocomplete="off" required />
    </div>
</div>









<button type="submit" name="create" class="btn btn-info">Create </button>

                                    </form>
                            </div>
                        </div>
                            </div>

        </div>
   
    </div>
    </div>
     <!-- CONTENT-WRAPPER SECTION END-->
  <?php include('../admin/includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="../admin/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="../admin/js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="../admin/js/custom.js"></script>
</body>
</html>
<?php ?>
