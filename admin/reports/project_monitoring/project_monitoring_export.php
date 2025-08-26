<?php
// Assuming you have a PDO connection already set up
include 'db_connection.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="project_reports.csv"');

$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['Report ID', 'Project Description', 'Start Date', 'End Date']);

// SQL Query to get all reports
$sql = "SELECT ReportID, ProjectDescription, StartDate, EndDate FROM projectmonitoring_2024";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Write data to CSV
foreach ($reports as $report) {
    fputcsv($output, $report);
}

fclose($output);
?>
