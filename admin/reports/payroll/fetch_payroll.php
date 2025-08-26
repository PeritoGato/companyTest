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
        echo "<td>" . htmlspecialchars($row['January15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['January30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['February15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['February30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['March15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['March30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['April15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['April30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['May15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['May30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['June15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['June30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['July15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['July30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['August15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['August30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['September15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['September30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['October15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['October30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['November15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['November30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['December15']) . "</td>";
        echo "<td>" . htmlspecialchars($row['December30']) . "</td>";
        echo "<td>" . htmlspecialchars($row['TotalPayroll']) . "</td>";
        echo '<td><button class="edit-btn">Edit</button></td>';
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='27'>No data found</td></tr>";
}

$conn->close();
?>
