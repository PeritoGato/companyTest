<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Establish database connections
try {
    $conn1 = DatabaseConfig::getPDOConnection('project_monitoring');
    $conn2 = DatabaseConfig::getPDOConnection('expense_details');

    // Pagination logic
    $limit = 10; // Number of records per page
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $start = ($page - 1) * $limit;

    // Query to retrieve data from `projectmonitoring_2024`
    $sql1 = "SELECT * FROM projectmonitoring_2024 LIMIT $start, $limit";
    $stmt1 = $conn1->prepare($sql1);
    $stmt1->execute();
    $projects = $stmt1->fetchAll(PDO::FETCH_ASSOC);

    // Pagination calculation
    $total_sql = "SELECT COUNT(*) AS total FROM projectmonitoring_2024";
    $total_result = $conn1->query($total_sql);
    $total_row = $total_result->fetch(PDO::FETCH_ASSOC);
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Reports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }

        /* Collapsing table rows */
        .collapsible {
            display: none;
            background-color: #f9f9f9;
            border-top: 1px solid #ddd;
        }

        /* Pagination Styling */
        .pagination {
            display: inline-block;
            margin-top: 10px;
        }

        .pagination a {
            padding: 8px 16px;
            margin: 0 4px;
            text-decoration: none;
            color: #007BFF;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .pagination a:hover {
            background-color: #ddd;
        }

        .pagination .active {
            background-color: #007BFF;
            color: white;
            border-color: #007BFF;
        }
    </style>
</head>
<body>

    <h1>Project Reports</h1>

    <!-- Table displaying reports -->
    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Report Description</th>
                <th>Project ID</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($projects) {
                foreach ($projects as $row) {
                    echo "<tr>";
                    echo "<td>" . $row['ReportID'] . "</td>";
                    echo "<td>" . $row['ReportDescription'] . "</td>";
                    echo "<td>" . $row['ProjectID'] . "</td>";
                    echo "<td>" . $row['DateStart'] . "</td>";
                    echo "<td>" . $row['DateFinish'] . "</td>";
                    echo "<td><button onclick='toggleDetails(" . $row['ReportID'] . ")'>Show Details</button></td>";
                    echo "</tr>";

                    // Collapsing details row (hidden by default)
                    echo "<tr id='details-" . $row['ReportID'] . "' class='collapsible'>";
                    echo "<td colspan='6'>Detailed information for Report ID: " . $row['ReportID'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <div class="pagination">
        <?php
        // Display pagination links
        for ($i = 1; $i <= $total_pages; $i++) {
            $active_class = ($i == $page) ? 'active' : '';
            echo "<a href='?page=$i' class='$active_class'>$i</a>";
        }
        ?>
    </div>

    <script>
        // JavaScript for collapsing rows
        function toggleDetails(reportID) {
            var row = document.getElementById('details-' + reportID);
            if (row.style.display === 'none' || row.style.display === '') {
                row.style.display = 'table-row';
            } else {
                row.style.display = 'none';
            }
        }
    </script>

</body>
</html>
