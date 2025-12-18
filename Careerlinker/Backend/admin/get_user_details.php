<?php
// Database configuration
$host = 'localhost'; 
$dbname = 'jobs'; 
$user = 'root'; 
$pass = ''; 

try {
    // Creating a new PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Start the session
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure $id is an integer

    // Query to fetch user details
    $sql = "SELECT 
                users.StudentId,  
                users.id as id,
                users.FullName,  
                users.MobileNumber,
                users.EmailId,
                users.dob  
            FROM 
                users
            WHERE users.id = :id";

    // Query to fetch file paths
    $sqlFiles = "SELECT photo, marksheet10, marksheet12, resume, graduation FROM users WHERE id = :id";

    try {
        // Fetching user details
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $userDetails = $query->fetch(PDO::FETCH_OBJ);

        // Fetching uploaded file paths
        $fileQuery = $dbh->prepare($sqlFiles);
        $fileQuery->bindParam(':id', $id, PDO::PARAM_INT);
        $fileQuery->execute();
        $filePaths = $fileQuery->fetch(PDO::FETCH_ASSOC);

        if ($userDetails) {
            echo "<h2>User Details</h2>";
            echo "<div class='case-details'>";
            echo "<p><strong>Card ID:</strong> " . htmlspecialchars($userDetails->StudentId) . "</p>";
            echo "<p><strong>Full Name:</strong> " . htmlspecialchars($userDetails->FullName) . "</p>";
            echo "<p><strong>Mobile Number:</strong> " . htmlspecialchars($userDetails->MobileNumber) . "</p>";
            echo "<p><strong>Email ID:</strong> " . htmlspecialchars($userDetails->EmailId) . "</p>";
            echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($userDetails->dob) . "</p>";
            echo "</div>";

            // Display uploaded images
            echo "<h3>Uploaded Documents</h3>";
            echo "<div class='image-gallery'>";
            foreach ($filePaths as $fileType => $filePath) {
                if ($filePath) {
                    // Prepending the 'uploads/' directory path to the image file
                    $imagePath = './uploads/' . htmlspecialchars($filePath);
                    echo "<div class='image-item'>";
                    echo "<p><strong>" . ucfirst($fileType) . ":</strong></p>";
                    echo "<img src='" . $imagePath . "' alt='" . ucfirst($fileType) . "' class='case-image'>";
                    echo "</div>";
                }
            }
            echo "</div>";
        } else {
            echo "<p>No details found for this user.</p>";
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



    .image-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 20px;
}

.image-item {
    flex: 1;
    min-width: 200px;
    max-width: 300px;
    text-align: center;
}

.case-image {
    width: 100%;
    max-width: 180px;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    margin-bottom: 10px;
}

</style>
