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
    exit();
}

session_start();
error_reporting(0);

// Fetch user data based on session identifier
$identifier = $_SESSION['login']; // Get the logged-in user's identifier
$sql = "SELECT * FROM hrusers WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$userData = $query->fetch(PDO::FETCH_ASSOC); // Fetch user data

// Initialize variables for user data display
$user_id = '';

if ($userData) {
    // Get user ID
    $user_id = htmlspecialchars($userData['id']); // Get user ID
} else {
    echo "No user data found.";
}

// Fetch job listings from the database, filtered by user_id
$sql = "SELECT j.*, c.companyname, ex.CategoryName AS experience, d.jobname AS jobname 
        FROM createjob j
        JOIN company c ON j.company_id = c.id
        JOIN tblcategory ex ON j.experience_id = ex.id
        JOIN joblist d ON j.designation_id = d.id
        WHERE j.user_id = :user_id"; // Match jobs with user_id

$query = $dbh->prepare($sql);
$query->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user_id to the query
$query->execute();
$jobs = $query->fetchAll(PDO::FETCH_OBJ); // Fetch all matching jobs

// Delete job listing
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $sql = "DELETE FROM createjob WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    if ($query->execute()) {
        $_SESSION['delmsg'] = "Job deleted successfully.";
    } else {
        $_SESSION['delmsg'] = "Job deletion failed.";
    }
    header('location:viewJobs.php');
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Job Listings</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <link href="../admin/css/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="../admin/img/logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <style>
/* Custom styles for the container (responsivebox) */
/* Custom styles for the container (responsivebox) */
.responsivebox {
    padding: 0; /* Adjust padding as needed */
    display: flex;
    flex-wrap: wrap; /* Enable wrapping for responsive layout */
    gap: 20px; /* Add space between the cards */
    justify-content: center; /* Center cards horizontally */
}

/* Style for each card */
.card {
    border: none; /* Remove border for a cleaner look */
    border-radius: 15px; /* Smoother rounded corners */
    height: 650px; /* Fixed height to limit overflow */
    width: 270px; /* Fixed card width */
    background-color: #fff; /* White background for clean design */
    margin-bottom: 20px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); /* Add subtle shadow */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover effect */
    overflow: hidden; /* Hide the overflow by default */
    position: relative;
}

.card:hover {
    transform: scale(1.05); /* Slightly enlarge on hover */
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2); /* Add a larger shadow */
    overflow: auto; /* Allow scrolling on hover */
}

/* Smooth scrolling */
.card-body {
    padding: 20px; /* More padding inside the card body */
    display: flex;
    flex-direction: column;
    gap: 10px; /* Space between content blocks */
    justify-content: flex-start;
    max-height: 450px; /* Max height for content to control overflow */
    overflow-y: hidden; /* Hide overflow initially */
    scroll-behavior: smooth; /* Enable smooth scrolling */
}

/* Show scrollbar only on hover */
.card:hover .card-body {
    overflow-y: auto; /* Enable scrolling when hovering over the card */
}

/* Custom scrollbar styling */
.card-body::-webkit-scrollbar {
    width: 6px; /* Width of the scrollbar */
}

.card-body::-webkit-scrollbar-track {
    background: #f1f1f1; /* Light grey background */
}

.card-body::-webkit-scrollbar-thumb {
    background-color: #007bff; /* Brand color for the scrollbar */
    border-radius: 10px; /* Rounded scrollbar for a modern look */
}

/* Style for header */
.card-header {
    background-color: #007bff; /* Blue background for the header */
    color: white; /* White text for contrast */
    padding: 15px;
    text-align: center;
    font-weight: bold; /* Make the text bold */
    border-top-left-radius: 15px;
    border-top-right-radius: 15px; /* Rounded corners at the top */
}

/* Footer */
.card-footer {
    padding: 15px;
    text-align: center;
    background-color: #f9f9f9; /* Light grey background for footer */
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px; /* Rounded corners at the bottom */
}

/* Button styles in the card footer */
.btn {
    padding: 10px 25px;
    border-radius: 25px; /* Fully rounded buttons */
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
    opacity: 0.9; /* Hover effect for buttons */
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

</style>
</head>
<body>
    <?php include('includes/header.php'); ?>



    <div style="display:none;">
    <?php echo isset($user_id) ? $user_id : ''; ?>

    </div>

<div class="content-wrapper">
    <div class="container">
        <div class="row responsivebox">

            <?php if ($jobs): ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="card">
                            <div class="card-header">
                                <?php echo htmlentities($job->jobname ?? 'N/A'); ?>
                            </div>
                            <div class="card-body">
                                <h6>Company Name: <?php echo htmlentities($job->companyname ?? 'N/A'); ?></h6>
                                <p><b>Experience:</b> <?php echo htmlentities($job->experience ?? 'N/A'); ?></p>
                                <p><b>Vacancies:</b> <?php echo htmlentities($job->vacancies ?? 'N/A'); ?></p>
                                <p><b>Job Timing:</b> <?php echo htmlentities($job->job_timing ?? 'N/A'); ?></p>
                                <p><b>Salary:</b> <?php echo htmlentities($job->salary ?? 'N/A'); ?></p>
                                <p><b>Skills:</b> <?php echo htmlentities($job->communication_skill ?? 'N/A'); ?></p>
                                <p><b>Qualification:</b> <?php echo htmlentities($job->qualification ?? 'N/A'); ?></p>
                                <p><b>Job Type:</b> <?php echo htmlentities($job->job_type ?? 'N/A'); ?></p>
                                <p><b>Job Address:</b> <?php echo htmlentities($job->job_address ?? 'N/A'); ?></p>
                                <p><b>Job Address Map:</b> 
                                    <?php if (!empty($job->url)): ?>
                                        <a href="<?php echo htmlentities($job->url); ?>" target="_blank">View Map</a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <a href="editJob.php?id=<?php echo $job->id; ?>" class="btn btn-primary">Edit</a>
                                <!-- Uncomment to enable delete functionality -->
                                <!-- <a href="viewJobs.php?del=<?php echo $job->id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this job?');">Delete</a> -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="alert alert-warning">No job listings found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>





    <?php include('includes/footer.php'); ?>
    <script src="js/jquery-1.10.2.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>
