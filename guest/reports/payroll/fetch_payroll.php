<?php
include 'db_connection.php'; // Include the database connection

$sql = "SELECT ProjectID, January15, January30, February15, February30, March15, March30, April15, April30,
        May15, May30, June15, June30, July15, July30, August15, August30, September15, September30, October15, October30, 
        November15, November30, December15, December30, TotalPayroll FROM payroll_2024";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['ProjectID']) . "</td>";
        echo "<td>" . '₱' . number_format($row['January15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['January30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['February15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['February30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['March15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['March30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['April15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['April30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['May15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['May30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['June15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['June30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['July15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['July30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['August15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['August30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['September15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['September30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['October15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['October30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['November15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['November30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['December15'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['December30'], 2) . "</td>";
        echo "<td>" . '₱' . number_format($row['TotalPayroll'], 2) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='27'>No data found</td></tr>";
}

$conn->close();
?>
