<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);
try {
    $conn = DatabaseConfig::getMySQLiConnection('payroll');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

// Prepare SQL query
$sql = "UPDATE payroll_2024 SET        
        January15 = ?,
        January30 = ?,
        February15 = ?,
        February30 = ?,
        March15 = ?,
        March30 = ?,
        April15 = ?,
        April30 = ?,
        May15 = ?,
        May30 = ?,
        June15 = ?,
        June30 = ?,
        July15 = ?,
        July30 = ?,
        August15 = ?,
        August30 = ?,
        September15 = ?,
        September30 = ?,
        October15 = ?,
        October30 = ?,
        November15 = ?,
        November30 = ?,
        December15 = ?,
        December30 = ?,
        TotalPayroll = ? 
        WHERE ProjectID = ?";

// Prepare the statement
$stmt = $conn->prepare($sql);

// Correct binding parameters based on type
$stmt->bind_param(
    "ssssssssssssssssssssssssss",  // types of the bound parameters
    // Map data values to parameters:
    $data['January15'],
    $data['January30'],
    $data['February15'],
    $data['February30'],
    $data['March15'],
    $data['March30'],
    $data['April15'],
    $data['April30'],
    $data['May15'],
    $data['May30'],
    $data['June15'],
    $data['June30'],
    $data['July15'],
    $data['July30'],
    $data['August15'],
    $data['August30'],
    $data['September15'],
    $data['September30'],
    $data['October15'],
    $data['October30'],
    $data['November15'],
    $data['November30'],
    $data['December15'],
    $data['December30'],    
    $data['TotalPayroll'],
    $data['ProjectID']
);

// Execute the query
if ($stmt->execute()) {
    echo "Row updated successfully.";
} else {
    echo "Error updating row: " . $stmt->error;
}

// Close the statement and the connection
$stmt->close();
$conn->close();
?>
