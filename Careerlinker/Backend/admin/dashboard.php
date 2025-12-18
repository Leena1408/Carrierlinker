<?php
session_start();
// Check if user is logged in
include('includes/config.php');

if (!isset($_SESSION['username'])) {
    header("Location: adminlogin.php");
    exit();
}


try {
    $stmt = $conn->prepare("SELECT * FROM admins");
    $stmt->execute();
    $result = $stmt->get_result();
    $admins = $result->fetch_all(MYSQLI_ASSOC); // Fetch all results as an associative array
} catch (mysqli_sql_exception $e) {
    echo "Error: " . $e->getMessage();
}

// Include HTML structure
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet" />
    <link href="css/font-awesome.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="../IMG/logo.jpg" type="image/x-icon">


    <title>Admin Dashboard</title>
    <style>
        .dashboard-container {
            width: 80%;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .dashboard-container a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #d9534f;
            color: white;
            border-radius: 3px;
            text-decoration: none;
        }

        .dashboard-container a:hover {
            background-color: #c9302c;
        }



    </style>
</head>
<body>



<?php

include("includes/header.php");
?>



    <div class="dashboard-container">
        <h2>Welcome to the Admin Dashboard</h2>
        <p style="text-transform:capitalize;">Hello, <?php echo htmlspecialchars($_SESSION['FullName']); ?>!</p> <!-- Show full name -->
    </div>



 

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Bootstrap JS and FontAwesome (for social icons) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js" crossorigin="anonymous"></script>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<br><br><br><br><br><br><br><br><br>
<br><br><br><br><br><br><br><br><br>
<?php
        include('includes/footer.php');
        ?>
</body>
</html>
