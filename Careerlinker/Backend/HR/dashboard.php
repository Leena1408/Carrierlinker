<?php
session_start();
error_reporting(0);

// Check if the user is logged in
if (!isset($_SESSION['login'])) {
    header('location:index.php'); // Redirect to login page if not logged in
    exit;
}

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
    die("Connection failed: " . $e->getMessage());
}

// Fetch user data based on session identifier
$identifier = $_SESSION['login']; // Get the logged-in user's identifier
$sql = "SELECT * FROM hrusers WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$userData = $query->fetch(PDO::FETCH_ASSOC); // Fetch user data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <link href="../admin/css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
</head>
<body>

    <?php
    include ('includes/header.php');
    ?>
    <div class="dashboard-wrapper">
        <h2 class="dashboard-header" style="text-align:center;">HR Dashboard</h2>
        <h4 style="text-align:center;">Welcome, <?php echo htmlspecialchars($userData['FullName']); ?></h4>
        
        <table class="table" style="display:none;">
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Email ID</td>
                    <td><?php echo htmlspecialchars($userData['EmailId']); ?></td>
                </tr>
                <tr>
                    <td>Mobile Number</td>
                    <td><?php echo htmlspecialchars($userData['MobileNumber']); ?></td>
                </tr>
                <tr>
                    <td>Student ID</td>
                    <td><?php echo htmlspecialchars($userData['StudentId']); ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><?php echo ($userData['Status'] == 1) ? 'Active' : 'Blocked'; ?></td>
                </tr>
                <tr>
                    <td>Other Info</td>
                    <td><?php echo htmlspecialchars($userData['OtherInfo']); // Replace 'OtherInfo' with your actual column name ?></td>
                </tr>
                <!-- Add more fields as necessary -->
            </tbody>
        </table>





        
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Bootstrap JS and FontAwesome (for social icons) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js" crossorigin="anonymous"></script>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
