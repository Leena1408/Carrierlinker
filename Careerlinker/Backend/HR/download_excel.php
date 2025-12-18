<?php
// Include the Composer autoload file
require '../vendor/autoload.php';

// Database configuration
$host = 'localhost';
$dbname = 'jobs';
$user = 'root';
$pass = '';

try {
    // Establish PDO connection
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Check if any IDs were selected
if (isset($_POST['selected_ids'])) {
    $selected_ids = $_POST['selected_ids'];
    
    // Prepare a comma-separated list of user IDs for the query
    $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));

    // Prepare the SQL to fetch the selected users' data
    $sql = "SELECT j.salary, j.communication_skill, 
                   u.StudentId, u.FullName, u.MobileNumber, u.EmailId, u.dob 
            FROM job_applications ja
            JOIN createjob j ON ja.job_id = j.id
            JOIN users u ON ja.user_id = u.ID 
            WHERE ja.user_id IN ($placeholders)";
    
    $query = $dbh->prepare($sql);
    $query->execute($selected_ids);
    $data = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Create a new Spreadsheet object
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set column headers
    $sheet->setCellValue('A1', 'Salary');
    $sheet->setCellValue('B1', 'Communication Skill');
    $sheet->setCellValue('C1', 'Student ID');
    $sheet->setCellValue('D1', 'Full Name');
    $sheet->setCellValue('E1', 'Mobile Number');
    $sheet->setCellValue('F1', 'Email ID');
    $sheet->setCellValue('G1', 'DOB');

    // Add data to the spreadsheet
    $row = 2; // Start from the second row
    foreach ($data as $item) {
        $sheet->setCellValue('A' . $row, $item['salary']);
        $sheet->setCellValue('B' . $row, $item['communication_skill']);
        $sheet->setCellValue('C' . $row, $item['StudentId']);
        $sheet->setCellValue('D' . $row, $item['FullName']);
        $sheet->setCellValue('E' . $row, $item['MobileNumber']);
        $sheet->setCellValue('F' . $row, $item['EmailId']);
        $sheet->setCellValue('G' . $row, $item['dob']);
        $row++;
    }

    // Set the header for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="job_applications.xlsx"');
    header('Cache-Control: max-age=0');

    // Write the file
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
} else {
    echo "No records selected.";
}
