<?php
// Include the Composer autoload file
require 'vendor/autoload.php';

        // Database configuration
        $host = 'localhost';
        $dbname = 'jobs';
        $user = 'root';
        $pass = '';

        // Establish PDO connection
        try {
            $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            exit();
        }

// The rest of your download logic...

// Start session if not already started
session_start();

// Fetch user data based on session identifier
$identifier = $_SESSION['login']; // Get the logged-in user's identifier
$sql = "SELECT * FROM hrusers WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$userData = $query->fetch(PDO::FETCH_ASSOC); // Fetch user data

if ($userData) {
    // Get HR user ID and Full Name
    $hr_id = htmlspecialchars($userData['id']); // Get user ID
    $hr_full_name = htmlspecialchars($userData['FullName']); // Get HR Full Name
} else {
    echo "No user data found.";
    exit(); // Exit if no user data is found
}

// Fetch all job applications related to the logged-in HR user
$sql  = "SELECT ja.job_id, ja.user_id, ja.hr_id, ja.created_at,
               j.salary, j.communication_skill, 
               u.StudentId, u.FullName, u.MobileNumber,u.EmailId,
                 c.companyname
        FROM job_applications ja
        JOIN createjob j ON ja.job_id = j.id
        JOIN users u ON ja.user_id = u.ID
        JOIN company c ON j.company_id = c.id  -- Ensure this line correctly references your companies table
        WHERE ja.hr_id = :hr_id
        ORDER BY ja.created_at DESC"; // Order by created_at in descending order

$query = $dbh->prepare($sql);
$query->bindParam(':hr_id', $hr_id, PDO::PARAM_INT); // Make sure to bind the hr_id
$query->execute();
$applications = $query->fetchAll(PDO::FETCH_OBJ);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="Protag" content="" />
    <title>Pro Tag |</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <!-- DATATABLE STYLE  -->
    <link href="../admin/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="../admin/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
        <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">
        <link href="css/font-awesome.css" rel="stylesheet" />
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

    <div class="container">

    <h3>Job Applications for HR:<b> <?php echo $hr_full_name; ?></b></h3>

<?php if ($applications): ?>


     <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           User Approval data Listing
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">     
        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Card ID</th>
                <th>CompanyName</th>
                <th>Salary</th>
                <th>Communication Skill</th>
                <th>Full Name</th>
                <th>Number</th>
                <th>Email</th>
        
            </tr>
        </thead>
        <tbody>
            <?php 
            $serialNo = 1; // Initialize serial number
            foreach ($applications as $application): ?>
                <tr>
                    <td><?php echo $serialNo++; ?></td>
                    <td><?php echo htmlspecialchars($application->StudentId); ?></td>
                    <td><?php echo htmlspecialchars($application->companyname); ?></td>
                    <td><?php echo htmlspecialchars($application->salary); ?></td>
                    <td><?php echo htmlspecialchars($application->communication_skill); ?></td>
                    <td><?php echo htmlspecialchars($application->FullName); ?></td>
                    <td><?php echo htmlspecialchars($application->MobileNumber); ?></td>
                    <td><?php echo htmlspecialchars($application->EmailId); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


<?php else: ?>
    <div class="alert alert-warning">No job applications found.</div>
<?php endif; ?>
</div></div></div></div>




<?php // include('includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="../admin/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="../admin/js/bootstrap.js"></script>
    <!-- DATATABLE SCRIPTS  -->
    <script src="../admin/js/dataTables/jquery.dataTables.js"></script>
    <script src="../admin/js/dataTables/dataTables.bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="../admin/js/custom.js"></script>
</body>
</html>