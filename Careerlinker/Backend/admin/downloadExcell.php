<?php
require 'vendor/autoload.php'; // Make sure this path is correct

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_GET['ids'])) {
    // Database connection
    $host = 'localhost'; // e.g. localhost
    $db   = 'jobs';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dbh = new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }

    // Get the selected IDs
    $ids = explode(',', $_GET['ids']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    // Prepare and execute SQL statement
    $sql = "SELECT * FROM users WHERE id IN ($placeholders)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute($ids);
    $users = $stmt->fetchAll();

    // Create a new Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set the header row
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Name');
    $sheet->setCellValue('C1', 'Number');
    $sheet->setCellValue('D1', 'Email');
    $sheet->setCellValue('E1', 'DOB');

    // Populate data
    $row = 2;
    foreach ($users as $user) {
        $sheet->setCellValue('A' . $row, $user['id']);
        $sheet->setCellValue('B' . $row, $user['fullname']);
        $sheet->setCellValue('C' . $row, $user['number']);
        $sheet->setCellValue('D' . $row, $user['email']);
        $sheet->setCellValue('E' . $row, date('d-m-Y', strtotime($user['dob'])));
        $row++;
    }

    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="selected_users.xlsx"');
    header('Cache-Control: max-age=0');

    // Write the file
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
} else {
    echo "No user IDs selected.";
}
?>
