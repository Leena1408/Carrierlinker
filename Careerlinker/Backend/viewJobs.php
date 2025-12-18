<?php
// Database configuration
$host = 'localhost';
$dbname = 'jobs';
$user = 'root';
$pass = '';

try {
    // Establish PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Start session if not already started
session_start();

// Check user login status (assuming user data is stored in $_SESSION['login'])
$identifier = $_SESSION['login'] ?? null;
if ($identifier) {
    // Fetch user data
    $sql = "SELECT ID, FullName FROM users WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
    $query = $dbh->prepare($sql);
    $query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_OBJ);
} else {
    echo "Please log in to apply for jobs.";
    exit();
}

// Handle job application process
if (isset($_GET['id']) && $user) {
    $jobId = intval($_GET['id']); // Get the job ID from the URL
    $userId = $user->ID;

    // Fetch the HR ID for the job before applying
    $hrQuery = $dbh->prepare("SELECT user_id AS hr_id FROM createjob WHERE id = :job_id");
    $hrQuery->bindParam(':job_id', $jobId, PDO::PARAM_INT);
    $hrQuery->execute();
    $hrResult = $hrQuery->fetch(PDO::FETCH_OBJ);
    $hrId = $hrResult->hr_id ?? null; // Get the HR ID from the job data

    // Check if the user has already applied for the job
    $checkQuery = $dbh->prepare("SELECT user_id FROM job_applications WHERE job_id = :job_id AND user_id = :user_id");
    $checkQuery->bindParam(':job_id', $jobId, PDO::PARAM_INT);
    $checkQuery->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $checkQuery->execute();
    $alreadyApplied = $checkQuery->fetch(PDO::FETCH_OBJ);

    if (!$alreadyApplied) {
        // Insert into job_applications table to mark the application
        $applyQuery = $dbh->prepare("INSERT INTO job_applications (job_id, user_id, hr_id, apply) VALUES (:job_id, :user_id, :hr_id, 1)");
        $applyQuery->bindParam(':job_id', $jobId, PDO::PARAM_INT);
        $applyQuery->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $applyQuery->bindParam(':hr_id', $hrId, PDO::PARAM_INT); // Bind the HR ID here

        if ($applyQuery->execute()) {
            $_SESSION['msg'] = "You have successfully applied for the job.";
        } else {
            $_SESSION['msg'] = "Failed to apply for the job. Please try again.";
        }
    } else {
        $_SESSION['msg'] = "You have already applied for this job.";
    }

    header('location:viewJobs.php'); // Redirect after the action
    exit();
}

// Fetch job listings from the database
$sql = "SELECT j.*, c.companyname, ex.CategoryName AS experience, d.jobname AS designation 
        FROM createjob j
        JOIN company c ON j.company_id = c.id
        JOIN tblcategory ex ON j.experience_id = ex.id
        JOIN joblist d ON j.designation_id = d.id";
$query = $dbh->prepare($sql);
$query->execute();
$jobs = $query->fetchAll(PDO::FETCH_OBJ);
?>


<?php
// Fetching user data
$identifier = $_SESSION['login'];
$sql = "SELECT ID, StudentId, FullName, MobileNumber, EmailId, DOB, Status, Status1 FROM users WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

// Check if the user data was fetched successfully
$user = !empty($results) ? $results[0] : null; // Get the first result if exists

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Pro Tag | Job Listings</title>
    <link href="admin/css/bootstrap.css" rel="stylesheet" />
    <link href="css/font-awesome.css" rel="stylesheet" />
    <link href="admin/css/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="img/logo.jpg" type="image/x-icon">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="IMG/logo.jpg" type="image/x-icon">
    <style>
/* Custom styles for the container (responsivebox) */
.responsivebox {
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

/* Style for each card */
.card {
    border: none;
    border-radius: 15px;
    height: 650px;
    width: 270px;
    background-color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    position: relative;
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    overflow: auto;
}

/* Smooth scrolling */
.card-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    justify-content: flex-start;
    max-height: 450px;
    overflow-y: hidden;
    scroll-behavior: smooth;
}

/* Show scrollbar only on hover */
.card:hover .card-body {
    overflow-y: auto;
}

/* Custom scrollbar styling */
.card-body::-webkit-scrollbar {
    width: 6px;
}

.card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.card-body::-webkit-scrollbar-thumb {
    background-color: #007bff;
    border-radius: 10px;
}

/* Style for header */
.card-header {
    background-color: #007bff;
    color: white;
    padding: 15px;
    text-align: center;
    font-weight: bold;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

/* Footer */
.card-footer {
    padding: 15px;
    text-align: center;
    background-color: #f9f9f9;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
}

/* Button styles in the card footer */
.btn {
    padding: 10px 25px;
    border-radius: 25px;
    font-size: 0.85rem;
    transition: background-color 0.3s ease;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-primary:hover,
.btn-danger:hover {
    opacity: 0.9;
}

/* Responsive behavior */
@media (min-width: 1200px) {
    .col-md-3 {
        width: 23%;
    }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .col-md-4 {
        width: 31%;
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    .col-md-6 {
        width: 48%;
    }
}

@media (max-width: 767px) {
    .col-md-12 {
        width: 100%;
    }
}

.btn-custom {
    background-color: green; /* Green background */
    color: white;           /* White text */
    pointer-events: none;   /* Make it unclickable (disabled effect) */
    opacity: 0.65;          /* Make it look disabled */
    font-weight: bold;
    font-size: 16px;
}


</style>
</head>
<body>
    <?php include('includes/header.php'); ?>



    <?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Database connection and other initializations go here...

// Your existing code...
if (isset($_GET['id']) && isset($_GET['user_id'])) {
    $jobId = intval($_GET['id']); // Get the job ID from the URL
    $userId = intval($_GET['user_id']); // Get the user ID from the URL

    if ($jobId > 0 && $userId > 0) {
        // Check if the user has already applied for the job
        $checkQuery = $dbh->prepare("SELECT user_id FROM createjob WHERE id = :id AND user_id = :user_id");
        $checkQuery->bindParam(':id', $jobId, PDO::PARAM_INT);
        $checkQuery->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $checkQuery->execute();
        $alreadyApplied = $checkQuery->fetch(PDO::FETCH_OBJ);

        if (!$alreadyApplied) {
            // Save the application with the user ID
            $sql = "INSERT INTO createjob (id, user_id, apply) VALUES (:id, :user_id, 1)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':id', $jobId, PDO::PARAM_INT);
            $query->bindParam(':user_id', $userId, PDO::PARAM_INT);
            
            if ($query->execute()) {
                $_SESSION['msg'] = "You have successfully applied for the job.";
            } else {
                $_SESSION['msg'] = "Failed to apply for the job. Please try again.";
            }
        } else {
            $_SESSION['msg'] = "You have already applied for this job.";
        }
        header('location:viewJobs.php'); // Redirect after the action
        exit();
    }
}
?>


   
<div class="container">
    <?php if ($user): ?>
        <h5 class="mt-4">
            Welcome, <u><?php echo htmlentities($user->FullName); ?></u> (ID: <?php echo htmlentities($user->ID); ?>)
        </h5>
    <?php endif; ?>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-info mt-3">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="row mt-4">
    <?php if ($jobs): ?>
        <?php foreach ($jobs as $job): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-header">
                        <b><?php echo htmlentities($job->jobname ?? 'N/A'); ?></b>
                    </div>
                    <div class="card-body">
                        <p><b>Company Name:</b> <?php echo htmlentities($job->companyname ?? 'N/A'); ?></p>
                        <p><b>Experience:</b> <?php echo htmlentities($job->experience ?? 'N/A'); ?></p>
                        <p><b>Vacancies:</b> <?php echo htmlentities($job->vacancies ?? 'N/A'); ?></p>
                        <p><b>Job Timing:</b> <?php echo htmlentities($job->job_timing ?? 'N/A'); ?></p>
                        <p><b>Salary:</b> <?php echo htmlentities($job->salary ?? 'N/A'); ?></p>
                        <p><b>Skills:</b> <?php echo htmlentities($job->communication_skill ?? 'N/A'); ?></p>
                        <p><b>Qualification:</b> <?php echo htmlentities($job->qualification ?? 'N/A'); ?></p>
                        <p><b>Job Type:</b> <?php echo htmlentities($job->job_type ?? 'N/A'); ?></p>
                        <?php if ($user->Status1 == '2'): ?>
                            <p><b>Job Address:</b> <?php echo htmlentities($job->job_address ?? 'N/A'); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ($user->Status1 == '2'): ?>
                        <div class="card-footer">
                            <?php
                            // Check if the user has already applied for the job
                            $checkQuery = $dbh->prepare("SELECT user_id FROM job_applications WHERE job_id = :job_id AND user_id = :user_id");
                            $checkQuery->bindParam(':job_id', $job->id, PDO::PARAM_INT);
                            $checkQuery->bindParam(':user_id', $user->ID, PDO::PARAM_INT);
                            $checkQuery->execute();
                            $alreadyApplied = $checkQuery->fetch(PDO::FETCH_OBJ);
                            ?>

                            <?php if ($alreadyApplied): ?>
                                <button class="btn btn-secondary disabled">Already Applied</button>
                            <?php else: ?>
                                <a href="?id=<?php echo $job->id; ?>" class="btn btn-primary">Apply for Job</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-md-12">
            <div class="alert alert-warning">No job listings found.</div>
        </div>
    <?php endif; ?>
    </div></div></div></div>




    

    <?php include('admin/includes/footer.php'); ?>
    <script src="js/jquery-1.10.2.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>



<?php
// Delete job listing - This code can be uncommented when needed
// if (isset($_GET['del'])) {
//     $id = $_GET['del'];
//     $sql = "DELETE FROM createjob WHERE id = :id";
//     $query = $dbh->prepare($sql);
//     $query->bindParam(':id', $id, PDO::PARAM_INT);
//     if ($query->execute()) {
//         $_SESSION['delmsg'] = "Job deleted successfully.";
//     } else {
//         $_SESSION['delmsg'] = "Job deletion failed.";
//     }
//     header('location:viewJobs.php');
//     exit();
// }
?>