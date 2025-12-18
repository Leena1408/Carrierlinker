<?php
// Database connection
$con = mysqli_connect("localhost", "u332799022_mahadev12", "Mahadevkrnke12#", "u332799022_mahadev");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// MD5 hash to find
$md5_hash = '1428bc7b8ffd916635d149ec7cf7efe7';

// Prepare response array
$response = array();

// SQL query to select all records from the tblstudents table
$sql = "SELECT * FROM tblstudents";
$result = mysqli_query($con, $sql);

if ($result) {
    // Iterate through each record
    while ($row = mysqli_fetch_assoc($result)) {
        // Extract plain text password from the database
        $plain_text_password = $row['Password'];
        
        // Check if the MD5 hash of the password matches the given hash
        if (md5($plain_text_password) === $md5_hash) {
            echo "The plain text password for MD5 hash {$md5_hash} is: " . $plain_text_password;
            mysqli_close($con);
            exit(); // Exit after finding the matching password
        }
        
        // Add record to response array
        $response[] = array(
            'id' => $row['id'],
            'FullName' => $row['FullName'],
            'EmailId' => $row['EmailId'],
            'MobileNumber' => $row['MobileNumber'],
            'Password' => $plain_text_password
        );
    }

    // If no matching password is found
    echo "Password not found in the database.";
    header("Content-Type: application/json");
    echo json_encode($response, JSON_PRETTY_PRINT);

} else {
    echo "Query failed: " . mysqli_error($con);
}

mysqli_close($con);
?>
