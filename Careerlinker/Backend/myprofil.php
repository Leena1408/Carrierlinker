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

// Fetch logged-in user's details
$identifier = $_SESSION['login'];
$sql = "SELECT ID, FullName, photo, marksheet10, marksheet12, resume, graduation FROM users 
        WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$user = $query->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit;
}

    // Directory to store uploaded files
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

// Handle file upload
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $columns = ['photo', 'marksheet10', 'marksheet12', 'resume', 'graduation'];
    foreach ($columns as $column) {
        if (isset($_FILES[$column]) && $_FILES[$column]['error'] === UPLOAD_ERR_OK) {
            $targetFile = $uploadDir . basename($_FILES[$column]['name']);
            if (move_uploaded_file($_FILES[$column]['tmp_name'], $targetFile)) {
                // Update the file path in the users table
                $sql = "UPDATE users SET $column = :file_path WHERE ID = :user_id";
                $stmt = $dbh->prepare($sql);
                $stmt->bindParam(':file_path', $targetFile, PDO::PARAM_STR);
                $stmt->bindParam(':user_id', $user['ID'], PDO::PARAM_INT);
                $stmt->execute();

                echo "<p style='color: green;'>$column uploaded and saved successfully!</p>";
            } else {
                echo "<p style='color: red;'>Error uploading $column.</p>";
            }
        } elseif (isset($_FILES[$column]) && $_FILES[$column]['error'] !== UPLOAD_ERR_NO_FILE) {
            echo "<p style='color: red;'>Error uploading $column.</p>";
        }
    }
}

    // Refresh user details after upload
    $sql = "SELECT ID, FullName, photo, marksheet10, marksheet12, resume, graduation FROM users WHERE ID = :user_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':user_id', $user['ID'], PDO::PARAM_INT);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);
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




<div class="container mt-5">
    <h1>Welcome, <?php echo htmlspecialchars($user['FullName']); ?></h1>
    <b style="display:none;">(ID: <?php echo $user['ID']; ?>)</b> 
    <h3>Upload Your Documents</h3>
    <form action="" method="POST" enctype="multipart/form-data" class="mt-3">
        <div class="mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" name="photo" id="photo" class="form-control">
        </div>
        <div class="mb-3">
            <label for="marksheet10" class="form-label">10th Marksheet</label>
            <input type="file" name="marksheet10" id="marksheet10" class="form-control">
        </div>
        <div class="mb-3">
            <label for="marksheet12" class="form-label">12th Marksheet</label>
            <input type="file" name="marksheet12" id="marksheet12" class="form-control">
        </div>
        <div class="mb-3">
            <label for="resume" class="form-label">Resume</label>
            <input type="file" name="resume" id="resume" class="form-control">
        </div>
        <div class="mb-3">
            <label for="graduation" class="form-label">Graduation Certificate (Optional)</label>
            <input type="file" name="graduation" id="graduation" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <h3 class="mt-5">Uploaded Documents</h3>
    <div class="row">
        <?php foreach (['photo', 'marksheet10', 'marksheet12', 'resume', 'graduation'] as $column): ?>
            <?php if (!empty($user[$column])): ?>
                <div class="col-md-2"> <!-- Adjusted to display 5 images per row -->
                    <div class="card mb-3">
                        <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $user[$column])): ?>
                            <img src="<?php echo $user[$column]; ?>" class="card-img-top" alt="<?php echo ucfirst($column); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-body">
                                <p><strong><?php echo ucfirst($column); ?>:</strong></p>
                                <a href="<?php echo $user[$column]; ?>" target="_blank">View Document</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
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