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
error_reporting(0);
// include('includes/config.php');
if (isset($_GET['del'])) {
    $id = $_GET['del'];

    try {
        $sql = "DELETE FROM users WHERE id = :id"; // Use the correct column name
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();

        if ($query->rowCount() > 0) {
            $_SESSION['delmsg'] = "User data deleted successfully.";
        } else {
            $_SESSION['delmsg'] = "No user found with this ID.";
        }
    } catch (PDOException $e) {
        $_SESSION['delmsg'] = "Error: " . $e->getMessage();
    }

    header('location: rejecteduser.php');
    exit();
}



// code for block student    
// Handle status toggle (block/unblock)
// Handle status1 toggle (approve/disapprove)
// Handle the removal of a selected user (set hidden = 0)
if (isset($_GET['removeUserId'])) {
    $id = $_GET['removeUserId'];

    try {
        // Update the user's hidden status to 0 (removed)
        $sql = "UPDATE users SET hidden = 4 WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();

        $_SESSION['msg'] = "User removed successfully.";
    } catch (PDOException $e) {
        $_SESSION['msg'] = "Error: " . $e->getMessage();
    }

    // Redirect to avoid form resubmission
    header('location: rejecteduser.php');
    exit();
}


// HTML for displaying user data.........
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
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
    
                #add {
            margin-left:1010px;
  }
    

@media screen and (max-width: 1154px) {
  #add {
            margin-left:0px;
  }
}

</style>
</head>
<body>
      <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">User Approval Data</h4>
    </div>



     <div class="row">
    <?php if($_SESSION['error']!="")
    {?>
<div class="col-md-6">
<div class="alert alert-danger" >
 <strong>Error :</strong> 
 <?php echo htmlentities($_SESSION['error']);?>
<?php echo htmlentities($_SESSION['error']="");?>
</div>
</div>
<?php } ?>
<?php if($_SESSION['msg']!="")
{?>
<div class="col-md-6">
<div class="alert alert-success" >
 <strong>Success :</strong> 
 <?php echo htmlentities($_SESSION['msg']);?>
<?php echo htmlentities($_SESSION['msg']="");?>
</div>
</div>
<?php } ?>
<?php if($_SESSION['updatemsg']!="")
{?>
<div class="col-md-6">
<div class="alert alert-success" >
 <strong>Success :</strong> 
 <?php echo htmlentities($_SESSION['updatemsg']);?>
<?php echo htmlentities($_SESSION['updatemsg']="");?>
</div>
</div>
<?php } ?>


   <?php if($_SESSION['delmsg']!="")
    {?>
<div class="col-md-6">
<div class="alert alert-success" >
 <strong>Success :</strong> 
 <?php echo htmlentities($_SESSION['delmsg']);?>
<?php echo htmlentities($_SESSION['delmsg']="");?>
</div>
</div>
<?php } ?>

</div>


        </div>
            <div class="row">
                <!-- <button class=" btn btn-primary" id="add" ><a href="add-category.php" style="color:aliceblue;"><i class="fa fa-pencil "></i>Add</a></button> -->
                <div class="col-md-12">
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           User Approval data Listing
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                            
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Card No</th>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Email Id</th>
                                    <th>DoB</th>
                                    <th>Approval Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Query to select all users where hidden = 4 (Removed users)
                                $sql = "SELECT * FROM users WHERE hidden = 4"; // Filter users where hidden = 4
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);

                                $cnt = 1;
                                if ($query->rowCount() > 0) {
                                    foreach ($results as $result) { 
                                ?>                                     	
                                <tr class="odd gradeX">
                                    <td class="center"><?php echo htmlentities($cnt); ?></td>
                                    <td class="center">
                                        <p onclick="openModal(<?php echo $result->id; ?>)" style="cursor:pointer;"><?php echo htmlentities($result->StudentId); ?></p>
                                    </td>
                                    <td class="center"><?php echo htmlentities($result->FullName); ?></td>
                                    <td class="center"><?php echo htmlentities($result->MobileNumber); ?></td>
                                    <td class="center"><?php echo htmlentities($result->EmailId); ?></td>
                                    <td class="center"><?php echo htmlentities($result->dob); ?></td>
                                    <td class="center">
                                        <span class="btn btn-danger btn-xs">Removed</span> <!-- Display 'Removed' status -->
                                    </td>
                                    <td class="center">
                                        <!-- Option to restore (set hidden = 2 for selected candidates) -->
                                        <a href="rejecteduser.php?restoreUserId=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Are you sure you want to restore this user?');">
                                            <button class="btn btn-primary">Restore</button>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                        $cnt++; 
                                    } 
                                } 
                                ?>                                     
                            </tbody>
                        </table>




                    <!-- Modal -->
                    <div id="id01" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="modal-body"></div>
                        </div>
                    </div>

                    <script>
                        function openModal(userId) {
                            var modal = document.getElementById("id01");
                            var modalBody = document.getElementById("modal-body");

                            // Fetch data using AJAX
                            var xhr = new XMLHttpRequest();
                            xhr.open("GET", "get_user_details.php?id=" + userId, true);
                            xhr.onreadystatechange = function() {
                                if (xhr.readyState == 4 && xhr.status == 200) {
                                    modalBody.innerHTML = xhr.responseText;
                                    modal.style.display = "block";
                                }
                            };
                            xhr.send();
                        }

                        function closeModal() {
                            var modal = document.getElementById("id01");
                            modal.style.display = "none";
                        }

                        window.onclick = function(event) {
                            var modal = document.getElementById("id01");
                            if (event.target == modal) {
                                closeModal();
                            }
                        }
                    </script>

                    <!-- CSS for Styling -->
                    <style>
                        /* Modal styles */
                        .modal {
                            display: none; /* Hidden by default */
                            position: fixed; /* Stay in place */
                            z-index: 1; /* Sit on top */
                            left: 0;
                            top: 0;
                            width: 100%; /* Full width */
                            height: 100%; /* Full height */
                            overflow: auto; /* Enable scroll if needed */
                            background-color: rgba(0, 0, 0, 0.8); /* Black w/ opacity */
                        }

                        .modal-content {
                            background-color: #fefefe;
                            margin: 15% auto; /* 15% from the top and centered */
                            padding: 20px;
                            border: 1px solid #888;
                            width: 80%; /* Could be more or less, depending on screen size */
                            max-width: 600px; /* Max width for larger screens */
                        }

                        .close {
                            color: #aaa;
                            float: right;
                            font-size: 28px;
                            font-weight: bold;
                        }

                        .close:hover,
                        .close:focus {
                            color: black;
                            text-decoration: none;
                            cursor: pointer;
                        }

                        .case-details {
                            font-family: Arial, sans-serif;
                            margin: 20px;
                        }

                        .case-details p {
                            font-size: 16px;
                            margin: 5px 0;
                        }
                    </style>

                            </div>
                            
                        </div>
                    </div>
                    <!--End Advanced Tables -->
                </div>
            </div>


            
    </div>
    </div>



     <!-- Modal -->
     <!-- 
     CONTENT-WRAPPER SECTION END-->
  <?php include('includes/footer.php');?>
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
<?php 

// Assuming $dbh is the database connection (PDO)
// $query = $dbh->prepare('SELECT * FROM some_table'); // Example query

// // Execute the query
// $query->execute();

// // Fetch the results
// $results = $query->fetchAll(PDO::FETCH_OBJ);
// $cnt = 1;  // Initialize count

// if ($results) {  // If data is found
//     // Process data or do something with $results
// } else {
//     $cnt = 0;  // Set count to 0 if no data
// }

?>
