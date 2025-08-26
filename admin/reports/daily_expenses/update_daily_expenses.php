<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);
try {
    $conn = DatabaseConfig::getMySQLiConnection('daily_expenses');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

$sql = "UPDATE dailyexpenses_2024_01 SET 
        ExpensesDate = ?, 
        Particulars = ?, 
        SupplierID = ?, 
        CashOut = ?, 
        VAT = ? 
        WHERE ExpensesID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssdds",
    $data['ExpensesDate'],
    $data['Particulars'],
    $data['SupplierID'],
    $data['CashOut'],
    $data['VAT'],
    $data['ExpensesID']
);

if ($stmt->execute()) {
    echo "Row updated successfully.";
} else {
    echo "Error updating row: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
