<?php
session_start();

// DB config
$host = 'localhost';
$dbname = 'jobs';
$user = 'root';
$pass = '';

try {
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Load Composer autoload for QR Code library
require __DIR__ . '/vendor/autoload.php';

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Check login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Fetch user data
$identifier = $_SESSION['login'];
$sql = "SELECT ID, StudentId, FullName, MobileNumber, EmailId, DOB, Status, Status1 
        FROM users 
        WHERE EmailId = :identifier OR StudentId = :identifier OR MobileNumber = :identifier";
$query = $dbh->prepare($sql);
$query->bindParam(':identifier', $identifier, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

$statusUpdate = $_GET['statusUpdate'] ?? null;

// Make sure qrcodes folder exists
$qrDir = __DIR__ . "/qrcodes/";
if (!file_exists($qrDir)) {
    mkdir($qrDir, 0777, true);
}

// ✅ Check GD Extension before generating QR Codes
if (extension_loaded('gd')) {
    if ($query->rowCount() > 0) {
        foreach ($results as $user) {
            $url = "http://localhost/JobPortal/show_user_info.php?id=" . $user->ID;
            $filename = $qrDir . 'qrcode_' . $user->ID . '.png';

            $options = new QROptions([
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_L,
                'scale'      => 5,
            ]);

            // Generate QR Code and save as PNG
            (new QRCode($options))->render($url, $filename);
        }
    }
} else {
    echo "<div style='color:red;text-align:center;margin-top:20px;'>
            ⚠️ Error: GD extension is not enabled. Please enable it in php.ini
          </div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Pro Tag | Dashboard</title>
    <link href="admin/css/bootstrap.css" rel="stylesheet" />
    <link href="css/font-awesome.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="shortcut icon" href="./IMG/logo.jpg" type="image/x-icon">
    <style>
        .qr-container { cursor: pointer; }
        .card { position: relative; width: 100%; height: 100%; transform-style: preserve-3d; transition: transform 0.6s; }
        .card-front, .card-back { position: absolute; width: 100%; height: 100%; border-radius: 37px; backface-visibility: hidden; }
        .card-back { transform: rotateY(180deg); }
        .qr-container:hover .card { transform: rotateY(180deg); }
    </style>
</head>
<body>

<?php include ('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="container">
                <h1>Welcome to Your Dashboard</h1>

                <?php foreach ($results as $result): ?>
                <div class="col-md-4">
                    <div class="card" style="margin-bottom: 20px;">
                        <div class="card-body" id="capture-<?php echo $result->ID; ?>">
                            <h5 class="card-title">
                                Welcome To: <u style="color: green; font-weight: bold;"><?php echo htmlentities($result->FullName); ?></u>
                            </h5>
                            <p class="card-text">
                                Status: 
                                <span style="font-weight: bold; color: <?php echo htmlentities($result->Status1 == "2" ? 'green' : ($result->Status1 == "1" ? 'orange' : 'red')); ?>;">
                                    <?php 
                                        if ($statusUpdate) {
                                            echo $statusUpdate;
                                        } elseif ($result->Status1 == "2") {
                                            echo "Approved <br><a href='myprofil.php'>My Profile</a>";
                                        } elseif ($result->Status1 == "1") {
                                            echo "Complete your Verification <a href='verification.php?status=pending'>Click here</a>";
                                        } else {
                                            echo "Inactive"; 
                                        }
                                    ?>
                                </span>
                            </p>

                            <div class="qr-container" style="position: relative; width: 410px; height: 250px; perspective: 1000px;">
                                <div class="card" style="width: 100%; height: 100%; position: relative; transform-style: preserve-3d; transition: transform 0.6s;">
                                    <!-- Front Side -->
                                    <div class="card-front" style="background-image: url('IMG/Prota.jpg'); background-size: cover; background-position: center;">
                                        <div style="position: absolute; top: 15px; left: 50%; transform: translateX(-50%); border-radius: 30px; color: black; font-size: 18px; font-weight: bold;">
                                            <?php echo htmlentities($result->FullName); ?>
                                        </div>
                                        <img src="qrcodes/qrcode_<?php echo $result->ID; ?>.png" 
                                             alt="QR Code" 
                                             style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:120px;height:120px;" />
                                    </div>
                                    <!-- Back Side -->
                                    <div class="card-back" style="background-image: url('IMG/backprotag.jpeg'); background-size: cover; background-position: center;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>

<?php include ('admin/includes/footer.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
<script src="admin/js/jquery-1.10.2.js"></script>
<script src="admin/js/bootstrap.js"></script>
</body>
</html>
