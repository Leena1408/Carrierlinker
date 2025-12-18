<?php
session_start(); // Start the session

// Database connection details
$host = 'localhost';
$dbname = 'jobs';
$user = 'root';
$pass = '';

try {
    // Establish a PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle connection error
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Check if job ID is provided via GET request
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $jobId = intval($_GET['id']); // Sanitize job ID

    // Debug: check if the job ID is captured correctly
    // echo "Job ID: " . $jobId; exit(); 

    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id']; // Get the logged-in user ID
        
        // Debug: check if the session user ID is set correctly
        // echo "User ID: " . $userId; exit();

        // Ensure the user hasn't applied for the same job already
        $checkQuery = "SELECT * FROM job_applications WHERE job_id = :job_id AND user_id = :user_id";
        $checkStmt = $dbh->prepare($checkQuery);
        $checkStmt->bindParam(':job_id', $jobId, PDO::PARAM_INT);
        $checkStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $checkStmt->execute();
        
        // Check if any records were returned
        if ($checkStmt->rowCount() > 0) {
            // User has already applied for this job
            $_SESSION['msg'] = "You have already applied for this job.";
            header('location:viewJobs.php'); // Redirect to the job listings page
            exit();
        }

        // If the user has not already applied, insert a new application
        $applyQuery = "INSERT INTO job_applications (job_id, user_id, apply_date) VALUES (:job_id, :user_id, NOW())";
        $applyStmt = $dbh->prepare($applyQuery);
        $applyStmt->bindParam(':job_id', $jobId, PDO::PARAM_INT);
        $applyStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

        // Execute the query and handle success or failure
        if ($applyStmt->execute()) {
            $_SESSION['msg'] = "You have successfully applied for the job.";
        } else {
            $_SESSION['msg'] = "There was an error applying for the job. Please try again.";
        }
    } else {
        // If the user is not logged in, redirect to login page
        $_SESSION['msg'] = "Please log in to apply for a job.";
        header('location:login.php'); // Adjust the location based on your login page
        exit();
    }
} else {
    // If no job ID is provided
    $_SESSION['msg'] = "Invalid job application request.";
}

// Redirect back to the job listings page
header('location:viewJobs.php');
exit();
