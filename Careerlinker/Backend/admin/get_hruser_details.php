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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensuring $id is an integer

    // Corrected SQL query to join related tables
    $sql = "SELECT 
                hrusers.StudentId,  
                hrusers.id as id,
                hrusers.FullName,  
                hrusers.MobileNumber,
                hrusers.EmailId,
                hrusers.dob  
            FROM 
                hrusers
            WHERE hrusers.id = :id";  // Filter by user id

    try {
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);

        if ($result) {
            echo "<h2>User Details</h2>";
            echo "<div class='case-details'>";
            echo "<p><strong>Card ID:</strong> " . htmlspecialchars($result->StudentId) . "</p>";
            echo "<p><strong>Full Name:</strong> " . htmlspecialchars($result->FullName) . "</p>";
            echo "<p><strong>Mobile Number:</strong> " . htmlspecialchars($result->MobileNumber) . "</p>";
            echo "<p><strong>Email ID:</strong> " . htmlspecialchars($result->EmailId) . "</p>";
            echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($result->dob) . "</p>"; // Display DoB
            echo "</div>";
        } else {
            echo "<p>No details found for this case.</p>";
        }
    } catch (PDOException $e) {
        echo "Error: " . htmlspecialchars($e->getMessage());
    }
}
?>

<!-- CSS for Styling -->
<style>
    .case-details {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    .case-details p {
        font-size: 16px;
        margin: 5px 0;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .image-item {
        flex: 1;
        min-width: 200px;
        max-width: 300px;
    }

    .case-image {
        width: 180px;
        height: 180px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>
