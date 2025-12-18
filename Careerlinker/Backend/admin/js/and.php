<?php
$con = mysqli_connect("localhost", "u332799022_mahadev12", "Mahadevkrnke12#", "u332799022_mahadev");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$response = array();

$sql = "SELECT * FROM admin";
$result = mysqli_query($con, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }

    header("Content-Type: application/json");
    echo json_encode($response, JSON_PRETTY_PRINT);
} else {
    echo "Query failed: " . mysqli_error($con);
}

mysqli_close($con); 
?>
