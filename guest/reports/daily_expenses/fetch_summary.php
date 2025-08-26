<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

try {
    $conn = DatabaseConfig::getMySQLiConnection('daily_expenses');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

$sql = "SELECT SUM(CashOut) as TotalAmount, SUM(VAT) as TotalVAT FROM dailyexpenses_2024_01";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    // echo "Total Amount: ₱" . number_format($row['TotalAmount'], 2);
    // echo " | Total VAT: ₱" . number_format($row['TotalVAT'], 2);
}

$conn->close();
?>
