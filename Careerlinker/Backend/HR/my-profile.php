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
if (isset($_SESSION['user_id'])) {
    $userid = $_SESSION['user_id']; 
    $sql = "SELECT * FROM hrusers WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $userid, PDO::PARAM_INT);
} else {
    $identifier = $_SESSION['login']; 
    $sql = "SELECT * FROM hrusers WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
    $query = $dbh->prepare($sql);
    $query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
}

$query->execute();
$userData = $query->fetch(PDO::FETCH_ASSOC);

if (!$userData) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <link href="../admin/css/style.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <style>
        .profile-card {
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
            background-color: #f8f9fa;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }

        .profile-card h4 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }

        .profile-card .table th, .profile-card .table td {
            border: none;
        }

        @media (max-width: 767px) {
            .profile-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <?php include('includes/header.php'); ?>

    <div class="container">
        <div class="profile-card">
            <h4>Welcome, <?php echo htmlspecialchars($userData['FullName']); ?></h4>
            <table class="table">
            <tbody>


                   <tr>
                    <th>Name:</th>
                    <td><?php echo htmlspecialchars($userData['FullName']); ?></td>
                </tr>

                <tr>
                    <th>Email ID:</th>
                    <td><?php echo htmlspecialchars($userData['EmailId']); ?></td>
                </tr>
                <tr>
                    <th>Mobile Number:</th>
                    <td><?php echo htmlspecialchars($userData['MobileNumber']); ?></td>
                </tr>
                <tr>
                    <th>Card ID:</th>
                    <td><?php echo htmlspecialchars($userData['StudentId']); ?></td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>
                        <span class="<?php echo ($userData['Status'] == 1) ? 'text-success' : 'text-danger'; ?>">
                            <?php echo ($userData['Status'] == 1) ? 'Active' : 'Blocked'; ?>
                        </span>
                    </td>
                </tr>

                <!-- Replace 'OtherInfo' with your actual column name -->
                <tr>
                    <th>Other Info:</th>
                    <td><?php echo htmlspecialchars($userData['OtherInfo']); ?></td>
                </tr>
            </tbody>
        </table>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
