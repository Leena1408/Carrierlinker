<?php
        // Start the session
        session_start();

        // Database configuration
        $host = 'localhost'; // Database host
        $dbname = 'jobs'; // Database name
        $user = 'root'; // Database username
        $pass = ''; // Database password

        try {
            // Creating a new PDO connection
            $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            exit(); // Stop the script if the connection fails
        }

        // Check if the session variable is set
        if (!isset($_SESSION['login'])) {
            header("Location: login.php"); // Redirect if not logged in
            exit;
        }

        // Fetching user data
        $identifier = $_SESSION['login'];
        $sql = "SELECT ID, StudentId, FullName, MobileNumber, EmailId, DOB, Status FROM users WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
        $query = $dbh->prepare($sql);
        $query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="Protag" content="" />
    <title>Pro Tag |</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="admin/css/bootstrap.css" rel="stylesheet" />
    <link href="css/font-awesome.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="./IMG/logo.jpg" type="image/x-icon">
    </head>
<body>

<?php include ('includes/header.php'); ?>


<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="container">
                <h1>Welcome to Your Dashboard</h1>
                <!-- Display each user's information and QR code overlayed on Protag.jpeg -->
               
               
           
                <div class="container mt-5" style="justify-content-center margin-left:1600px;">
    <div class="row justify-content-center text-center">
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $user): ?>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($user->FullName); ?></h5>
                            <p class="card-text"><strong>Student ID:</strong> <?php echo htmlspecialchars($user->StudentId); ?></p>
                            <p class="card-text"><strong>Mobile Number:</strong> <?php echo htmlspecialchars($user->MobileNumber); ?></p>
                            <p class="card-text"><strong>Email ID:</strong> <?php echo htmlspecialchars($user->EmailId); ?></p>
                            <p class="card-text"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user->DOB); ?></p>
                            <p class="card-text">
                            <p class="card-text">
    <strong>Status:</strong> 
    <?php 
    // Determine the status message and apply color
    if ($user->Status == "2") {
        echo '<span class="text-success" style="color: lightgreen;">Active</span>';
    } elseif ($user->Status == "3") {
        echo '<span class="text-primary">Approved</span>'; // You can choose another color
    } elseif ($user->Status == "1") {
        echo '<span class="text-warning">Pending for Verification</span>'; // Pending status
    } else {
        echo '<span class="text-secondary">Unknown Status</span>'; // Fallback for other values
    }
    ?>
</p>

                        </div>
                        <div class="card-footer">
                            <small class="text-muted">Last updated just now</small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center" role="alert">
                    No user data found.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Optional custom styles -->
<style>
    .card {
        transition: transform 0.2s; /* Animation on hover */
    }

    .card:hover {
        transform: scale(1.05); /* Slightly enlarge card on hover */
    }
</style>



<!-- Bootstrap JS and dependencies -->
</div>
        </div>
        </div>
        </div>
        </div>

<?php include ('admin/includes/footer.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>

<script src="admin/js/jquery-1.10.2.js"></script>
<script src="admin/js/bootstrap.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

