<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

try {
    $conn = DatabaseConfig::getMySQLiConnection('daily_expenses');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

$sql = "SELECT COUNT(*) as total FROM dailyexpenses_2024_01";
$result = $conn->query($sql);
$totalRows = $result->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

for ($i = 1; $i <= $totalPages; $i++) {
    $class = ($i == $page) ? 'class="active"' : '';
    echo "<a href='?page=$i' $class>$i</a>";
}
?>