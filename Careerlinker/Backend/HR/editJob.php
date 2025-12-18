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

// Fetch job details for editing
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM createjob WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $job = $query->fetch(PDO::FETCH_OBJ);

    if (!$job) {
        echo "Job not found.";
        exit();
    }
}

// Handle the update logic
if (isset($_POST['update'])) {
    $company_id = $_POST['company_id'];
    $experience_id = $_POST['experience_id'];
    $designation_id = $_POST['designation_id'];
    $vacancies = $_POST['vacancies'];
    $job_timing = $_POST['job_timing'];
    $salary = $_POST['salary'];
    $communication_skill = $_POST['communication_skill'];
    $qualification = $_POST['qualification'];
    $job_type = $_POST['job_type'];
    $job_address = $_POST['job_address'];
    $url = $_POST['url'];

    // Update job query
    $sql = "UPDATE createjob SET company_id = :company_id, experience_id = :experience_id, 
            designation_id = :designation_id, vacancies = :vacancies, job_timing = :job_timing, 
            salary = :salary, communication_skill = :communication_skill, qualification = :qualification, 
            job_type = :job_type, job_address = :job_address, url = :url WHERE id = :id";

    $query = $dbh->prepare($sql);
    $query->bindParam(':company_id', $company_id, PDO::PARAM_INT);
    $query->bindParam(':experience_id', $experience_id, PDO::PARAM_INT);
    $query->bindParam(':designation_id', $designation_id, PDO::PARAM_INT);
    $query->bindParam(':vacancies', $vacancies, PDO::PARAM_INT);
    $query->bindParam(':job_timing', $job_timing, PDO::PARAM_STR);
    $query->bindParam(':salary', $salary, PDO::PARAM_STR);
    $query->bindParam(':communication_skill', $communication_skill, PDO::PARAM_STR);
    $query->bindParam(':qualification', $qualification, PDO::PARAM_STR);
    $query->bindParam(':job_type', $job_type, PDO::PARAM_STR);
    $query->bindParam(':job_address', $job_address, PDO::PARAM_STR);
    $query->bindParam(':url', $url, PDO::PARAM_STR);
    $query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($query->execute()) {
        $_SESSION['updatemsg'] = "Job updated successfully!";
        header('location:viewJobs.php');
        exit();
    } else {
        echo "Failed to update job.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Job</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet" />
    <link href="../admin/css/font-awesome.css" rel="stylesheet" />
    <link href="../admin/css/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="../admin/img/logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
<?php include('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="container">
        <div class="row responsivebox">
        <div class="row">
            <div class="col-md-12">
                <h2>Edit Job</h2>
                <?php if (isset($_SESSION['updatemsg'])): ?>
                    <div class="alert alert-success">
                        <?php echo htmlentities($_SESSION['updatemsg']); unset($_SESSION['updatemsg']); ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="row">
                        <!-- Company -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company <span style="color:red;">*</span></label>
                                <select class="form-control" name="company_id" required>
                                    <option value="">Select Company</option>
                                    <?php 
                                    $sql = "SELECT * FROM company";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    if ($query->rowCount() > 0) {
                                        foreach ($results as $result) { ?>
                                            <option value="<?php echo htmlentities($result->id); ?>" 
                                                <?php if ($result->id == $job->company_id) echo 'selected'; ?>>
                                                <?php echo htmlentities($result->companyname); ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Experience -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Experience <span style="color:red;">*</span></label>
                                <select class="form-control" name="experience_id" required>
                                    <option value="">Select Experience</option>
                                    <?php 
                                    $sql = "SELECT * FROM tblcategory";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    if ($query->rowCount() > 0) {
                                        foreach ($results as $result) { ?>
                                            <option value="<?php echo htmlentities($result->id); ?>" 
                                                <?php if ($result->id == $job->experience_id) echo 'selected'; ?>>
                                                <?php echo htmlentities($result->CategoryName); ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Designation -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Designation <span style="color:red;">*</span></label>
                                <select class="form-control" name="designation_id" required>
                                    <option value="">Select Designation</option>
                                    <?php 
                                    $sql = "SELECT * FROM joblist";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    if ($query->rowCount() > 0) {
                                        foreach ($results as $result) { ?>
                                            <option value="<?php echo htmlentities($result->id); ?>" 
                                                <?php if ($result->id == $job->designation_id) echo 'selected'; ?>>
                                                <?php echo htmlentities($result->jobname); ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Vacancies -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vacancies</label>
                                <input type="number" name="vacancies" class="form-control" value="<?php echo htmlentities($job->vacancies); ?>" required>
                            </div>
                        </div>

                        <!-- Job Timing -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Job Timing</label>
                                <input type="text" name="job_timing" class="form-control" value="<?php echo htmlentities($job->job_timing); ?>" required>
                            </div>
                        </div>

                        <!-- Salary -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Salary</label>
                                <input type="text" name="salary" class="form-control" value="<?php echo htmlentities($job->salary); ?>" required>
                            </div>
                        </div>

                        <!-- Communication Skill -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Communication Skill</label>
                                <input type="text" name="communication_skill" class="form-control" value="<?php echo htmlentities($job->communication_skill); ?>" required>
                            </div>
                        </div>

                        <!-- Qualification -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Qualification</label>
                                <input type="text" name="qualification" class="form-control" value="<?php echo htmlentities($job->qualification); ?>" required>
                            </div>
                        </div>

                        <!-- Job Type -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Job Type</label>
                                <input type="text" name="job_type" class="form-control" value="<?php echo htmlentities($job->job_type); ?>" required>
                            </div>
                        </div>

                        <!-- Job Address -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Job Address</label>
                                <textarea name="job_address" class="form-control" required><?php echo htmlentities($job->job_address); ?></textarea>
                            </div>
                        </div>

                        <!-- Job Address Map URL -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Job Address Map URL</label>
                                <input type="url" name="url" class="form-control" value="<?php echo htmlentities($job->url); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" name="update" class="btn btn-primary">Update Job</button>
                </form>
                </div>
        </div>
    </div>
    </div>
        </div>
    </div>

      <!-- CONTENT-WRAPPER SECTION END-->
      <?php include('../admin/includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="../admin/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="../admin/js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="../admin/js/custom.js"></script>
</body>
</html>
