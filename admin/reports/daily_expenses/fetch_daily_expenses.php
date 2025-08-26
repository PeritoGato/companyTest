<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

try {
    $conn = DatabaseConfig::getMySQLiConnection('daily_expenses');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

$sql = "SELECT ExpensesID, ExpensesDate, Particulars, SupplierID, CashOut, VAT FROM dailyexpenses_2024_01";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['ExpensesID']) . "</td>";
        echo "<td>" . htmlspecialchars($row['ExpensesDate']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Particulars']) . "</td>";
        echo "<td>" . htmlspecialchars($row['SupplierID']) . "</td>";
        echo "<td>" . htmlspecialchars($row['CashOut']) . "</td>";
        echo "<td>" . htmlspecialchars($row['VAT']) . "</td>";
        echo '<td><button class="edit-btn">Edit</button></td>';
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No data found</td></tr>";
}

$conn->close();
?>
