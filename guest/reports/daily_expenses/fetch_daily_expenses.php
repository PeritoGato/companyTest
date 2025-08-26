<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Connect to the databases using centralized config
try {
    $dailyExpensesConn = DatabaseConfig::getMySQLiConnection('daily_expenses');
    $supplierConn = DatabaseConfig::getMySQLiConnection('supplier');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

$limit = 10; // Rows per page
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

// Use the filborn_supplier database for the join
$sql = "
    SELECT de.ExpensesID, de.ExpensesDate, de.Particulars, 
           s.SupplierName, s.SupplierTIN, s.SupplierAddress, de.CashOut, de.VAT, de.ProjectID
    FROM filborn_daily_expenses.dailyexpenses_2024_01 de
    JOIN filborn_supplier.supplier s 
    ON de.SupplierID = s.SupplierID
    LIMIT $limit OFFSET $offset";

$result = $dailyExpensesConn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        // echo "<td>" . htmlspecialchars($row['ExpensesID']) . "</td>";
        echo "<td>" . htmlspecialchars($row['ExpensesDate']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Particulars']) . "</td>";
        echo "<td>" . htmlspecialchars($row['SupplierName']) . "</td>";
        echo "<td>" . htmlspecialchars($row['SupplierTIN']) . "</td>";
        echo "<td>" . htmlspecialchars($row['SupplierAddress']) . "</td>";
        echo "<td>" . htmlspecialchars(number_format($row['CashOut'], 2)) . "</td>";
        echo "<td>" . htmlspecialchars(number_format($row['VAT'], 2)) . "</td>";
        echo "<td>" . htmlspecialchars($row['ProjectID']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>No expenses data available.</td></tr>";
}

// Close the connections
$dailyExpensesConn->close();
$supplierConn->close();
?>
